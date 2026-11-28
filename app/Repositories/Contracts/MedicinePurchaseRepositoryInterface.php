<?php

namespace App\Repositories\Contracts;

use App\Models\Purchase;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

interface MedicinePurchaseRepositoryInterface
{
    /**
     * Medicine purchases only, newest first.
     *
     * @param  array{keyword?: ?string, supplier_id?: ?int, warehouse_id?: ?int, payment_status?: ?string, start_date?: ?string, end_date?: ?string}  $filters
     */
    public function paginate(array $filters = [], int $perPage = 20): LengthAwarePaginator;

    /**
     * Totals across every medicine purchase matching the filters (not just the current page).
     *
     * @return array<string, float|int>
     */
    public function summary(array $filters = []): array;

    /**
     * A medicine purchase with its items, supplier, warehouse, biller and payments.
     */
    public function findWithDetails(int $id): Purchase;

    /**
     * Lookup data for the create form (suppliers, warehouses).
     *
     * @return array<string, mixed>
     */
    public function formOptions(): array;

    /**
     * Medicine products matching SKU, name or generic, shaped for the item search.
     *
     * @return array<int, array<string, mixed>>
     */
    public function searchMedicines(string $term, ?int $warehouseId = null, int $limit = 20): array;

    /**
     * The same item shape as searchMedicines(), keyed by product id, used to
     * re-render rows restored from a draft or a failed submit.
     *
     * @param  array<int>  $productIds
     * @return array<int, array<string, mixed>>
     */
    public function medicinesByIds(array $productIds, ?int $warehouseId = null): array;

    /**
     * Persist a medicine purchase, receive its stock and record any payment.
     * Line and invoice amounts are recalculated here; client totals are ignored.
     */
    public function store(array $data, int $userId): Purchase;

    /**
     * Update a medicine purchase, replacing its items and adjusting stock.
     * Line and invoice amounts are recalculated here; client totals are ignored.
     */
    public function update(Purchase $purchase, array $data, int $userId): Purchase;
}
