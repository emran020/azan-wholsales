<?php

namespace App\Repositories;

use App\Models\Common\StockHistory;
use App\Models\Product;
use App\Models\ProductPrice;
use App\Models\Purchase;
use App\Models\PurchaseItem;
use App\Models\Supplier;
use App\Models\SupplierPayment;
use App\Models\Warehouse;
use App\Repositories\Contracts\MedicinePurchaseRepositoryInterface;
use App\Services\MedicinePurchase\MedicinePurchaseCalculator;
use App\Services\MedicinePurchase\MedicinePurchasePackaging;
use App\Services\PurchaseService;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;

class MedicinePurchaseRepository implements MedicinePurchaseRepositoryInterface
{
    private const PRODUCT_TYPE = 4;

    public function __construct(
        protected MedicinePurchaseCalculator $calculator,
        protected PurchaseService $purchaseService,
    ) {}

    public function paginate(array $filters = [], int $perPage = 20): LengthAwarePaginator
    {
        return $this->filteredQuery($filters)
            ->with(['supplier:id,name,company,phone', 'warehouse:id,name'])
            ->withCount('purchase_items')
            ->withSum('purchase_items as free_qty_sum', 'free_qty')
            ->orderByDesc('purchase_date')
            ->orderByDesc('id')
            ->paginate($perPage)
            ->withQueryString();
    }

    public function summary(array $filters = []): array
    {
        $row = $this->filteredQuery($filters)->toBase()->selectRaw('
            COUNT(*) as invoices,
            COALESCE(SUM(total_tp_amount), 0) as total_tp,
            COALESCE(SUM(total_item_discount + discount_amount), 0) as total_discount,
            COALESCE(SUM(total_vat_amount), 0) as total_vat,
            COALESCE(SUM(net_total_amount), 0) as grand_total,
            COALESCE(SUM(paid), 0) as paid,
            COALESCE(SUM(due), 0) as due
        ')->first();

        return array_map(fn ($value) => (float) $value, (array) $row);
    }

    public function findWithDetails(int $id): Purchase
    {
        return Purchase::medicine()
            ->with([
                'supplier',
                'warehouse:id,name',
                'biller:id,name',
                'supplierPayments',
                'purchase_items' => fn ($query) => $query->orderBy('id'),
                'purchase_items.product' => fn ($query) => $query->withTrashed()
                    ->select(['id', 'sku', 'name', 'generic_id', 'strength', 'product_form_id', 'brand_id', 'box_size', 'pack_size', 'product_unit_id']),
                'purchase_items.product.generic:id,name',
                'purchase_items.product.productForm:id,name',
                'purchase_items.product.brand:id,brand_name',
                'purchase_items.product.unit:id,name',
            ])
            ->findOrFail($id);
    }

    public function formOptions(): array
    {
        return [
            'suppliers' => Supplier::orderBy('name')->get(['id', 'name', 'company', 'phone']),
            'warehouses' => Warehouse::where('status', 1)->orderBy('id')->get(['id', 'name']),
        ];
    }

    public function searchMedicines(string $term, ?int $warehouseId = null, int $limit = 20): array
    {
        $term = trim($term);
        if ($term === '') {
            return [];
        }

        $products = $this->medicineQuery()
            ->where(function ($query) use ($term) {
                $query->where('sku', 'LIKE', "%{$term}%")
                    ->orWhere('name', 'LIKE', "%{$term}%")
                    ->orWhereHas('generic', fn ($generic) => $generic->where('name', 'LIKE', "%{$term}%"));
            })
            ->orderByRaw('CASE WHEN sku = ? THEN 0 WHEN name LIKE ? THEN 1 ELSE 2 END', [$term, "{$term}%"])
            ->orderBy('name')
            ->limit($limit)
            ->get();

        return array_values($this->present($products, $warehouseId));
    }

    public function medicinesByIds(array $productIds, ?int $warehouseId = null): array
    {
        $productIds = array_values(array_filter(array_map('intval', $productIds)));
        if (empty($productIds)) {
            return [];
        }

        return $this->present($this->medicineQuery()->whereIn('id', $productIds)->get(), $warehouseId);
    }

    public function store(array $data, int $userId): Purchase
    {
        $lines = $this->calculator->lines($data['items']);
        $totals = $this->calculator->totals($lines, $data['mpo_discount_type'] ?? null, $data['mpo_discount_value'] ?? 0);

        $paid = min(max(0.0, (float) ($data['paid'] ?? 0)), $totals['grand_total']);
        $due = round($totals['grand_total'] - $paid, 2);

        $products = $this->productsForLines($lines);

        $purchaseData = $this->purchaseData($data, $totals, $paid, $due, $userId);
        $purchaseItems = $this->buildItems($lines, $data, $userId, $products);

        return $this->purchaseService->store($purchaseData, $purchaseItems);
    }

    public function update(Purchase $purchase, array $data, int $userId): Purchase
    {
        $lines = $this->calculator->lines($data['items']);
        $totals = $this->calculator->totals($lines, $data['mpo_discount_type'] ?? null, $data['mpo_discount_value'] ?? 0);

        $paid = min(max(0.0, (float) ($data['paid'] ?? 0)), $totals['grand_total']);
        $due = round($totals['grand_total'] - $paid, 2);

        $products = $this->productsForLines($lines);

        return DB::transaction(function () use ($purchase, $data, $totals, $paid, $due, $userId, $lines, $products) {
            $purchase->load('purchase_items');
            $oldProductIds = $purchase->purchase_items->pluck('product_id')->unique()->all();

            // Reverse the stock received by the old lines before applying the new ones.
            foreach ($purchase->purchase_items as $oldItem) {
                $this->removeStock($purchase, $oldItem, $userId);
                $oldItem->delete();
            }

            $purchase->update($this->purchaseData($data, $totals, $paid, $due, $userId, false));

            $purchaseItems = $this->buildItems($lines, $data, $userId, $products);
            $purchase->purchase_items()->createMany($purchaseItems);

            foreach ($purchaseItems as $item) {
                $this->addStock($purchase, $item, $userId);
            }

            // Products dropped from the invoice still need their average cost refreshed.
            $newProductIds = array_column($lines, 'product_id');
            foreach (array_diff($oldProductIds, $newProductIds) as $productId) {
                [$productAvgCost] = $this->purchaseService->calculateAverageCost($productId);
                Product::whereKey($productId)->update(['cost_price' => convertToInt($productAvgCost)]);
            }

            $this->recordPaymentDifference($purchase, $paid, $data);

            return $purchase->refresh();
        });
    }

    /**
     * @param  array<int, array<string, mixed>>  $lines
     */
    private function productsForLines(array $lines): Collection
    {
        return Product::whereIn('id', array_column($lines, 'product_id'))
            ->with('unit:id,name')
            ->get(['id', 'brand_id', 'cost_price', 'box_size', 'pack_size', 'product_unit_id'])
            ->keyBy('id');
    }

    /**
     * @param  array<string, mixed>  $data
     * @param  array<string, mixed>  $totals
     * @return array<string, mixed>
     */
    private function purchaseData(array $data, array $totals, float $paid, float $due, int $userId, bool $creating = true): array
    {
        $purchaseData = [
            'purchase_type' => Purchase::TYPE_MEDICINE,
            'supplier_id' => $data['supplier_id'],
            'warehouse_id' => $data['warehouse_id'],
            'biller_id' => $userId,
            'purchase_date' => $data['purchase_date'],
            'purchase_order_publish' => 1,
            'reference_no' => $data['reference_no'] ?? null,
            'note' => $data['note'] ?? null,
            'payment_term' => $data['payment_term'] ?? null,
            'payment_gateway' => $data['payment_gateway'] ?? null,
            'transaction_id' => $data['transaction_id'] ?? null,
            'total_qty' => $totals['total_received_qty'],
            'total_tp_amount' => $totals['total_tp_amount'],
            'total_item_discount' => $totals['total_item_discount'],
            'total_vat_amount' => $totals['total_vat_amount'],
            'total_amount' => $totals['sub_total'],
            'mpo_discount_type' => $totals['mpo_discount_type'],
            'mpo_discount_value' => $totals['mpo_discount_value'],
            'discount_amount' => $totals['mpo_discount_amount'],
            'net_total_amount' => $totals['grand_total'],
            'paid' => $paid,
            'due' => $due,
            'due_date' => $data['due_date'] ?? null,
            'status' => $data['status'],
            'payment_status' => $this->paymentStatus($paid, $due),
            'process_by' => $userId,
        ];

        if ($creating) {
            $purchaseData['created_by'] = $userId;
        }

        return $purchaseData;
    }

    /**
     * @param  array<int, array<string, mixed>>  $lines
     * @return array<int, array<string, mixed>>
     */
    private function buildItems(array $lines, array $data, int $userId, Collection $products): array
    {
        $purchaseItems = [];
        foreach ($lines as $line) {
            $product = $products->get($line['product_id']);

            if ($product && empty($product->box_size)) {
                $box = (float) ($line['box'] ?? 0);
                if ($box > 0 && $line['quantity'] >= $box) {
                    $unitsPerPack = MedicinePurchasePackaging::unitsPerPack($product->pack_size, $product->unit?->name);
                    $boxSize = (int) round($line['quantity'] / $box / $unitsPerPack);
                    if ($boxSize >= 1 && $boxSize <= 65535) {
                        Product::whereKey($product->id)
                            ->where(function ($query) {
                                $query->whereNull('box_size')->orWhere('box_size', 0);
                            })
                            ->update(['box_size' => $boxSize]);
                        $product->box_size = $boxSize;
                    }
                }
            }

            $purchaseItems[] = [
                'product_id' => $line['product_id'],
                'brand_id' => $product?->brand_id,
                'warehouse_id' => $data['warehouse_id'],
                'supplier_id' => $data['supplier_id'],
                'purchase_date' => $data['purchase_date'],
                'batch_no' => $line['batch_no'] ?? null,
                'expire_date' => $line['exp_date'] ?? null,
                // Stock is received for paid + free units, valued at the landed unit cost.
                'quantity' => $line['received_qty'],
                'quantity_received' => $line['received_qty'],
                'free_qty' => $line['free_qty'],
                'purchase_cost' => $line['unit_cost'],
                'previous_average_cost' => $product?->cost_price ?? 0,
                'tp' => $line['tp'],
                'medicine_packaging' => MedicinePurchasePackaging::snapshot(
                    $line['quantity'],
                    $line['tp'],
                    $product?->pack_size,
                    $product?->box_size,
                    $product?->unit?->name,
                ),
                'r_discount' => $line['r_discount'],
                'f_discount_percent' => $line['f_discount_percent'],
                'f_discount_amount' => $line['f_discount_amount'],
                'vat_percent' => $line['vat_percent'],
                'vat_amount' => $line['vat_amount'],
                'vat_on_free' => $line['vat_on_free'],
                'total_cost' => $line['amount'],
                'created_by' => $userId,
                'status' => 3,
            ];
        }

        return $purchaseItems;
    }

    /**
     * Put the received quantity of a new line into stock and log the movement.
     */
    private function addStock(Purchase $purchase, array $item, int $userId): void
    {
        $product = Product::find($item['product_id']);

        $price = ProductPrice::firstOrNew([
            'product_id' => $item['product_id'],
            'warehouse_id' => $item['warehouse_id'],
        ]);

        [$productAvgCost] = $this->purchaseService->calculateAverageCost($item['product_id']);

        $oldQty = (int) ($price->quantity ?? 0);
        $newQty = $oldQty + (int) $item['quantity'];

        $price->quantity = $newQty;
        $price->save();

        if ($product) {
            $product->update([
                'cost_price' => convertToInt($productAvgCost),
                'last_cost_price' => $item['purchase_cost'],
            ]);
        }

        StockHistory::create([
            'reference_id' => $purchase->id,
            'reference_type' => 'purchase',
            'sku' => $product?->sku ?? '',
            'product_id' => $item['product_id'],
            'warehouse_id' => $item['warehouse_id'],
            'user_id' => $userId,
            'action' => 'update',
            'old_quantity' => $oldQty,
            'current_quantity' => $newQty,
            'change_quantity' => $item['quantity'],
            'old_cost_price' => $item['previous_average_cost'],
            'cost_price' => convertToInt($productAvgCost),
            'total_cost' => $item['total_cost'],
            'note' => "Purchase #{$purchase->id} updated",
        ]);
    }

    /**
     * Take the received quantity of an old line back out of stock and log the movement.
     */
    private function removeStock(Purchase $purchase, PurchaseItem $item, int $userId): void
    {
        $product = Product::withTrashed()->find($item->product_id);

        $price = ProductPrice::firstOrNew([
            'product_id' => $item->product_id,
            'warehouse_id' => $item->warehouse_id,
        ]);

        $oldQty = (int) ($price->quantity ?? 0);
        $newQty = $oldQty - (int) $item->quantity;

        $price->quantity = $newQty;
        $price->save();

        StockHistory::create([
            'reference_id' => $purchase->id,
            'reference_type' => 'purchase',
            'sku' => $product?->sku ?? '',
            'product_id' => $item->product_id,
            'warehouse_id' => $item->warehouse_id,
            'user_id' => $userId,
            'action' => 'update',
            'old_quantity' => $oldQty,
            'current_quantity' => $newQty,
            'change_quantity' => -1 * (int) $item->quantity,
            'old_cost_price' => $item->purchase_cost,
            'cost_price' => convertToInt($product?->cost_price ?? 0),
            'total_cost' => $item->total_cost,
            'note' => "Purchase #{$purchase->id} updated (old line reversed)",
        ]);
    }

    /**
     * Top up the supplier payment history when the edited paid amount is higher.
     *
     * @param  array<string, mixed>  $data
     */
    private function recordPaymentDifference(Purchase $purchase, float $paid, array $data): void
    {
        $alreadyPaid = (float) SupplierPayment::where('purchase_id', $purchase->id)->sum('amount');
        $difference = round($paid - $alreadyPaid, 2);

        if ($difference <= 0) {
            return;
        }

        SupplierPayment::create([
            'supplier_id' => $data['supplier_id'],
            'purchase_id' => $purchase->id,
            'amount' => $difference,
            'paid_by' => $data['payment_gateway'] ?? null,
            'mobile_banking' => $data['transaction_id'] ?? null,
            'date' => now(),
            'note' => "This payment on updated Purchase #{$purchase->id}",
            'status' => 1,
        ]);
    }

    private function filteredQuery(array $filters): Builder
    {
        $keyword = trim((string) ($filters['keyword'] ?? ''));
        $paymentStatus = $filters['payment_status'] ?? null;

        return Purchase::query()
            ->medicine()
            ->when($keyword !== '', function (Builder $query) use ($keyword) {
                // Invoice numbers are shown as PRS-YYYYMMDD-000123.
                if (preg_match('/^PRS-\d{8}-(\d+)$/i', $keyword, $matches)) {
                    $query->whereKey((int) $matches[1]);

                    return;
                }

                $like = "%{$keyword}%";
                $query->where(function (Builder $query) use ($keyword, $like) {
                    if (ctype_digit($keyword)) {
                        $query->orWhere('id', (int) $keyword);
                    }
                    $query->orWhere('reference_no', 'LIKE', $like)
                        ->orWhereHas('supplier', fn ($supplier) => $supplier->where('name', 'LIKE', $like)
                            ->orWhere('company', 'LIKE', $like)
                            ->orWhere('phone', 'LIKE', $like))
                        ->orWhereHas('purchase_items.product', fn ($product) => $product->where('name', 'LIKE', $like)
                            ->orWhere('sku', 'LIKE', $like));
                });
            })
            ->when($filters['supplier_id'] ?? null, fn ($query, $id) => $query->where('supplier_id', $id))
            ->when($filters['warehouse_id'] ?? null, fn ($query, $id) => $query->where('warehouse_id', $id))
            ->when($paymentStatus !== null && $paymentStatus !== '', fn ($query) => $query->where('payment_status', (int) $paymentStatus))
            ->when($filters['start_date'] ?? null, fn ($query, $date) => $query->whereDate('purchase_date', '>=', $date))
            ->when($filters['end_date'] ?? null, fn ($query, $date) => $query->whereDate('purchase_date', '<=', $date));
    }

    private function medicineQuery()
    {
        return Product::query()
            ->with(['brand:id,brand_name', 'generic:id,name', 'productForm:id,name', 'unit:id,name'])
            ->where('product_type', self::PRODUCT_TYPE)
            ->select(['id', 'sku', 'name', 'brand_id', 'generic_id', 'product_form_id', 'product_unit_id', 'strength', 'pack_size', 'box_size']);
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    private function present(Collection $products, ?int $warehouseId): array
    {
        $ids = $products->pluck('id')->all();
        $lastTerms = $this->lastPurchaseTerms($ids);

        $stock = $warehouseId
            ? ProductPrice::whereIn('product_id', $ids)->where('warehouse_id', $warehouseId)->pluck('quantity', 'product_id')
            : collect();

        $presented = [];
        foreach ($products as $product) {
            $last = $lastTerms->get($product->id);

            $presented[$product->id] = [
                'id' => $product->id,
                'sku' => $product->sku,
                'name' => $product->name,
                'generic' => $product->generic?->name,
                'strength' => $product->strength,
                'form' => $product->productForm?->name,
                'brand' => $product->brand?->brand_name,
                'pack' => $product->pack_label,
                'unit' => $product->unit?->name,
                'pack_size' => $product->pack_size ? (int) $product->pack_size : null,
                'box_size' => $product->box_size ? (int) $product->box_size : null,
                'stock' => (int) ($stock[$product->id] ?? 0),
                'last_tp' => $last ? (float) $last->tp : null,
                'last_vat_percent' => $last ? (float) $last->vat_percent : null,
            ];
        }

        return $presented;
    }

    /**
     * Latest medicine-purchase TP / VAT% per product, used to prefill new rows.
     */
    private function lastPurchaseTerms(array $productIds): Collection
    {
        if (empty($productIds)) {
            return new Collection();
        }

        $latestIds = PurchaseItem::whereIn('product_id', $productIds)
            ->where('tp', '>', 0)
            ->groupBy('product_id')
            ->selectRaw('MAX(id) as id')
            ->pluck('id');

        return PurchaseItem::whereIn('id', $latestIds)
            ->get(['id', 'product_id', 'tp', 'vat_percent'])
            ->keyBy('product_id');
    }

    private function paymentStatus(float $paid, float $due): int
    {
        if ($due <= 0) {
            return 1; // paid
        }

        return $paid > 0 ? 2 : 0; // partial : due
    }
}
