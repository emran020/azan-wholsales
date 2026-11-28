<?php

namespace App\Http\Controllers;

use App\Models\Brand;
use App\Models\Category;
use App\Models\Coupon;
use App\Models\Customer;
use App\Models\CustomerAddress;
use App\Models\CustomerPayment;
use App\Models\Product;
use App\Models\ProductOrder;
use App\Models\ProductPrice;
use App\Models\TaxRate;
use App\Models\Common\StockHistory;
use App\Models\User;
use App\Models\District;
use App\Models\Warehouse;
use Illuminate\Http\Request;
use App\Models\ComboProduct;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use App\Services\Pos\PosCacheService;
use App\Services\Pos\ShippingChargeService;
use App\Http\Controllers\Pos\Concerns\ResolvesSalePrice;
use InventoryCore\Services\InventoryService;

class PosController extends Controller
{
    use ResolvesSalePrice;

    function __construct()
    {
    $this->middleware('permission:pos-list|pos-create|pos-edit|pos-delete', ['only' => ['index', 'show']]);
    $this->middleware('permission:pos-create', ['only' => ['create', 'store']]);
    $this->middleware('permission:pos-edit', ['only' => ['edit', 'update']]);
    $this->middleware('permission:pos-delete', ['only' => ['destroy']]);
    }


    public function index(Request $request)
    {
        $warehouses = Warehouse::where('status', 1)->get();
        $per_page = $request->get('per_page') ?: 20;
        $keyword = $request->get('keyword');
        $start_date = $request->get('start_date');
        $end_date = $request->get('end_date');
        $pos_orders =  ProductOrder::orderBy('id', 'DESC')
            ->where('pos', 1)
            ->WithSaleFilters($keyword)
            ->when($start_date, function ($query) use ($start_date) {
                $query->where('order_date', '>=', $start_date);
            })
            ->when($end_date, function ($query) use ($end_date) {
                $query->where('order_date', '<=', $end_date);
            })
            ->paginate($per_page)
            ->appends($request->except('page'));

        return view('admin.pages.pos.index', compact('pos_orders', 'warehouses', 'per_page'));
    }
    public function getDataByWarehouse(Request $request, $warehouse_id)
    {
        $warehouses = Warehouse::where('status', 1)->get();
        $per_page = $request->get('per_page') ?: 20;
        $keyword = $request->get('keyword');
        $start_date = $request->get('start_date');
        $end_date = $request->get('end_date');
        $pos_orders = ProductOrder::orderBy('id', 'DESC')
            ->with(['order_items', 'user', 'customer'])
            ->where('pos', 1)
            ->where('warehouse_id', $warehouse_id)
            ->WithSaleFilters($keyword)
            ->when($start_date, function ($query) use ($start_date) {
                $query->where('order_date', '>=', $start_date);
            })
            ->when($end_date, function ($query) use ($end_date) {
                $query->where('order_date', '<=', $end_date);
            })
            ->paginate($per_page)
            ->appends($request->except('page'));

        return view('admin.pages.pos.index', compact('pos_orders', 'warehouses', 'per_page'));
    }


    public function create()
    {
        // A cart suspended before the S3 migration still holds a bare
        // product_images path, which renders as a broken thumbnail. Heal those
        // entries once on page load rather than leaving the row blank.
        $this->refreshCartImageUrls();

        // Resolve warehouse id once
        $users = User::where('status', 1)->get();

        $taxes = TaxRate::where('status', 1)->orderBy('name', 'ASC')->get();

        // Warehouses (only needed columns)
        $warehouses = Warehouse::select('id', 'name')
            ->where('status', 1)
            ->where('id', '!=', 1)
            ->get();

        $warehouseId = (Auth::user()->warehouse_id && Auth::user()->warehouse_id != 1)
            ? Auth::user()->warehouse_id
            : ($warehouses->first()?->id ?? 2);

        // Brands (limit columns)
        $brands = Brand::select('id', 'brand_name','logo')
            ->where('status', 1)
            ->latest()
            ->limit(30)
            ->get();

        $districts = District::orderBy('district_name', 'ASC')->get();

        // Categories (top level)
        $categories = Category::select('id', 'name')
            ->where('status', 1)
            ->whereNull('parent_id')
            ->with(['subcategories' => function ($q) {
                $q->select('id', 'name', 'parent_id')
                    ->where('status', 1)
                    ->with(['subcategories' => function ($q2) {
                        $q2->select('id', 'name', 'parent_id')
                            ->where('status', 1);
                    }]);
            }])
            ->latest()
            ->limit(30)
            ->get();

        // Sub categories
        $subCategories = Category::select('id', 'name', 'parent_id')
            ->where('status', 1)
            ->whereNotNull('parent_id')
            ->latest()
            ->limit(10)
            ->get();

        // Products with stock > 50 (NO sub-query array)
        $products = Product::select('id', 'name', 'status')
            ->with([
                'files',
                'productImages',
                'productPrices' => function ($query) use ($warehouseId) {
                    $query->where('warehouse_id', $warehouseId);
                }
            ])
            ->where('status', 1)
            ->whereHas('productPrices', function ($q) use ($warehouseId) {
                $q->where('warehouse_id', $warehouseId)
                ->where('quantity', '>', 50);
            })
            ->latest('id')
            ->paginate(49);
        //return $products;
        $posCache = app(PosCacheService::class);
        return view('admin.pages.pos.old-create', [
            'data' => [
                'taxes' => $taxes,
                'users' => $users,
                'warehouses' => $warehouses,
                'brands' => $brands,
                'categories' => $categories,
                'sub_catgories' => $subCategories,
                'products' => $products,
                'districts' => $districts,
                'cart_products' => $posCache->getCartProducts(),
                'warehouse_customer' => $posCache->getWarehouseCustomer(),
            ]
        ]);
    }



    /**
     * Re-resolve any cart thumbnail that is not already an absolute url, so an
     * existing session picks up the S3 url (with the legacy fallback) instead
     * of the raw product_images path it was stored with.
     */
    private function refreshCartImageUrls(): void
    {
        $posCache = app(PosCacheService::class);
        $posList = $posCache->getCartProducts();

        if (empty($posList)) {
            return;
        }

        $idsToHeal = [];
        foreach ($posList as $key => $value) {
            if (!str_starts_with((string) ($value['image'] ?? ''), 'http')) {
                if (!empty($value['product_id'])) {
                    $idsToHeal[$key] = $value['product_id'];
                }
            }
        }

        if (empty($idsToHeal)) {
            return;
        }

        $products = Product::with(['files', 'productImages'])
            ->whereIn('id', array_unique($idsToHeal))
            ->get()
            ->keyBy('id');

        $healed = false;
        foreach ($idsToHeal as $key => $productId) {
            if (isset($products[$productId])) {
                $resolved = $products[$productId]->resolveFeatureImage();
                $posList[$key]['image'] = $resolved['url'] ?? null;
                $healed = true;
            }
        }

        if ($healed) {
            $posCache->setCartProducts($posList);
        }
    }

    public function store(Request $request)
    {
        // return $request->all();
        $warehouseId = (int) ($request->warehouse_id ?? (Auth::user()->warehouse_id ?? 0));
        $total_qty = $request->quantity1;
        $taxes_value =  $request->taxes_value ? $request->taxes_value : 0;
        $shipping = $request->shipping ? $request->shipping : 0;
        $total = $request->sub_total_amount + $taxes_value + $shipping;
        $order_discount = $request->ord_discount ? $request->ord_discount : 0;
        $coupon_discount = $request->coupon_discount ? $request->coupon_discount : 0;
        $grand_total = $total - $order_discount - $coupon_discount;
        $customer_id = $request->customer_id;
        $customer = Customer::findOrFail($customer_id);
        $customer_details = CustomerAddress::where('customer_id', $customer_id)->first();
        if ($grand_total > $request->total_payment) {
            $payment_status = 0;
        } elseif ($grand_total = $request->total_payment) {
            $payment_status = 1;
        } else {
            $payment_status = 2;
        }
        $products = [];
        if ($request->filled('cart_items_json')) {
            $products = json_decode($request->cart_items_json, true) ?: [];
        } else {
            $products = app(PosCacheService::class)->getCartProducts();
        }

        if (!empty($products)) {
            $product_items = [];
            foreach ($products as $product) {

                $product_item = [
                    'product_id' => $product['product_id'],
                    'warehouse_id' => intval($product['warehouse_id'] ?: $warehouseId),
                    'customer_id' => $request->customer_id,
                    'brand_id' => $product['brand_id'],
                    'product_name' => $product['name'],
                    'product_sku' => $product['sku'],
                    'product_type' => $product['product_type'],
                    'cost_price' => $product['cost_price'],
                    'product_size_id' => $product['product_size_id'],
                    'product_color_id' => $product['product_color_id'],

                    'unit_price' => $product['price'],
                    'price' => $product['sale_price'],
                    'quantity' => $product['sale_quantity'],
                    'sale_quantity' => $product['sale_quantity'],
                    'total_amount' => $product['sale_price'] * $product['sale_quantity'],
                ];
                array_push($product_items, $product_item);
            }

            $product_order = [
                'customer_id' => $request->customer_id,
                'biller_id' => Auth::user()->id,
                'warehouse_id' => $request->warehouse_id,
                'web_id' => $request->web_id,
                'division_id' => $customer_details ? $customer_details->division_id : NUll,
                'district_id' => $customer_details ? $customer_details->district_id : NUll,
                'area_id' => $customer_details ? $customer_details->area_id : NUll,

                'billing_division_id' => $customer_details ? $customer_details->division_id : NUll,
                'billing_district_id' => $customer_details ? $customer_details->district_id : NUll,
                'billing_area_id' => $customer_details ? $customer_details->area_id : NUll,

                'customer_type' => 'register',
                'pos' => 1,

                'name' => $customer->name,
                'phone' => $customer->phone,
                'email' => $customer->email,
                'address' => $customer_details ? $customer_details->address : NUll,
                'company' => NUll,
                'coupon_discount' => $request->coupon_discount,
                'coupon_code' => $request->coupon_code,
                'coupon_type' => $request->coupon_type,

                'billing_name' => $customer_details ? $customer_details->name : NUll,
                'billing_phone' => $customer_details ? $customer_details->phone : NUll,
                'billing_email' => $customer_details ? $customer_details->email : NUll,
                'billing_address' => $customer_details ? $customer_details->address : NUll,
                'billing_company' => NUll,

                'tax_rate_id' => $request->taxes,
                'taxes_value' => $request->taxes_value,

                'reference_no' => $request->reference_no,
                'total_qty' => $total_qty,

                'total_amount' => $request->sub_total_amount,
                'shipping_charge' => $shipping,
                'sub_total' => $total,
                'order_discount' => $order_discount,
                'grand_total' => $grand_total,

                'paid' => $request->total_payment ? $request->total_payment : 0,
                'due' => $grand_total - $request->total_payment,

                'order_status' => 1,
                'payment_term' => 'Cash',
                'payment_status' => $payment_status,

                'order_date' => date('Y-m-d'),
                'sale_note' => $request->sale_note,
                'staff_note' => $request->staff_note,
                'created_by' => Auth::user()->id,
                'trafic_source' => 'POS Sales',
                // 'product_items' => $product_items
            ];


            $checkQty = 1;
            $sku_list = "";
            foreach ($product_items as $item) {
                $itemWarehouseId = (int) ($item['warehouse_id'] ?: $warehouseId);
                $result = ProductPrice::where('product_id', $item['product_id'])
                    ->where('warehouse_id', $itemWarehouseId)->first();
                $qty = $result ? $result->quantity : 0;

                if ($warehouseId == 1) {
                    $totalStock = DB::table('product_prices')
                        ->where('product_id', $item['product_id'])
                        ->whereNull('deleted_at')
                        ->sum('quantity');

                    if ($item['quantity'] > $totalStock) {
                        $checkQty = 0;
                    }
                }

                if ($item['quantity'] > $qty) {
                    $checkQty = 0;
                    $sku_list .= $item['product_sku'];
                    $sku_list .= ",";
                }
            }

            if ($checkQty == 1) {
                $created_order = ProductOrder::create($product_order);
                $created_order->order_items()->createMany($product_items);

                // $extrastr = $created_order->id;
                // if (strlen($created_order->id) < 6) {
                //     $extrastr = substr('000000', 0, floor(6 - strlen($created_order->id)));
                // }
                // $ordId = 'ORD-' . date('Ymd', strtotime($request->order_date)) . '-' . $extrastr . $created_order->id;

                foreach ($request->amount as $key => $value) {
                    $customer_payment = [
                        'customer_id' => $request->customer_id,
                        'sales_id' => $created_order->id,
                        'amount' => $request->amount[$key],
                        'date' => now(),
                        'paid_by' => $request->paid_by[$key],
                        'pcc_no' => $request->pcc_no[$key],
                        'pcc_holder' => $request->pcc_holder[$key],
                        'phone' => $request->phone[$key],
                        'cheque_no' => $request->cheque_no[$key],
                        'gift_card_no' => $request->gift_card_no[$key],
                        'mobile_banking' => $request->mobile_banking[$key],
                        'note' => $request->note[$key],
                        'status' => 1,
                    ];
                    CustomerPayment::create($customer_payment);
                }

                foreach ($product_items as $item) {
                    $productPrice = ProductPrice::where('product_id', $item['product_id'])
                        ->where('warehouse_id', $item['warehouse_id'])
                        ->first();

                    if ($productPrice) {
                        if ($item['product_type'] == 3) {
                            $combo_products = ComboProduct::where('combo_product_id', $item['product_id'])->get();
                            foreach ($combo_products as $combo_item_data) {
                                $componentPrice = ProductPrice::where('product_id', $combo_item_data->product_id)
                                    ->where('warehouse_id', $item['warehouse_id'])
                                    ->first();

                                if ($componentPrice) {
                                    $componentProduct = Product::find($combo_item_data->product_id);
                                    $oldQuantity = $componentPrice->quantity;
                                    $changeQty = $item['quantity'] * $combo_item_data->offer_quantity;
                                    $currentQuantity = $oldQuantity - $changeQty;

                                    $componentPrice->decrement('quantity', $changeQty);
                                    $payload = [
                                        "sku" => $componentProduct->sku ?? '',
                                        "supplier" => 'AzanWholeSale',
                                        "name" => $componentProduct->name ?? '',
                                        "price" => $componentPrice->price_2 ?? '',
                                        "wholesale_price" => $componentProduct->wholesale_price ?? '',
                                        "stock" => $currentQuantity ?? 0,
                                    ];

                                    StockHistory::create([
                                        'reference_id'      => $created_order->id,
                                        'reference_type'    => 'sale',
                                        'action'            => 'store',
                                        'sku'               => $componentProduct->sku ?? '',
                                        'product_id'        => $combo_item_data->product_id,
                                        'warehouse_id'      => $item['warehouse_id'],
                                        'cost_price'        => $componentProduct->cost_price ?? 0,
                                        'old_cost_price'    => $componentProduct->cost_price ?? 0,
                                        'user_id'           => Auth::id(),
                                        'old_quantity'      => $oldQuantity,
                                        'current_quantity'  => $currentQuantity,
                                        'change_quantity'   => $changeQty,
                                        'note'              => "Stock change (Combo Component) for POS Order #{$created_order->id}",
                                    ]);
                                }
                            }
                        } else {
                            if ($warehouseId == 1) {
                                continue;
                            }

                            $oldQuantity = $productPrice->quantity;
                            $changeQty = $item['quantity'];
                            $currentQuantity = $oldQuantity - $changeQty;

                            $productPrice->decrement('quantity', $changeQty);
                            $payload = [
                                "sku" => $item['product_sku'] ?? '',
                                "supplier" => 'AzanWholeSale',
                                "name" => $item['product_name'] ?? '',
                                "price" => $productPrice->price_2 ?? '',
                                "wholesale_price" => $item['wholesale_price'] ?? '',
                                "stock" => $currentQuantity ?? 0,
                            ];

                            StockHistory::create([
                                'reference_id'      => $created_order->id,
                                'reference_type'    => 'sale',
                                'action'            => 'store',
                                'sku'               => $item['product_sku'],
                                'product_id'        => $item['product_id'],
                                'warehouse_id'      => $item['warehouse_id'],
                                'cost_price'        => $item['cost_price'],
                                'old_cost_price'    => $item['cost_price'],
                                'user_id'           => Auth::id(),
                                'old_quantity'      => $oldQuantity,
                                'current_quantity'  => $currentQuantity,
                                'change_quantity'   => $changeQty,
                                'note'              => "Stock change for POS Order #{$created_order->id}",
                            ]);
                        }



                    }
                }

                app(PosCacheService::class)->clearAll();
                return redirect()->route('admin.pos.printReciept', $created_order->id)
                    ->with('success', 'Product Sale Successfully!!!');
            } else {
                return redirect()->route('admin.pos.old-create')->with("error", "sku $sku_list Out of Stock recently!!!");
            }
        } else {
            app(PosCacheService::class)->clearAll();

            return redirect()->back()->with('error', 'Plese add minimum one items !!!');
        }
    }



    public function show(Request $request, $id)
    {
        $result = ProductOrder::with(['order_items' => function ($query) {
            $query->orderBy('id', 'DESC');
        }, 'user', 'area', 'district', 'warehouse', 'customer'])
            ->where('pos', 1)
            ->findOrFail($request->id);

        //return $result;

        // $sales_return = ProductReturn::with(['customer', 'user', 'warehouse', 'product_return_item' => function ($q) {
        //     $q->with(['product' => function ($q) {
        //         $q->with('brand');
        //     }]);
        // }])->where('order_id', $request->id)->get();

        $view = view('admin.pages.pos.show', compact('result'))->render();
        return response()->json(['html' => $view]);
    }

    public function printInvoice(Request $request, $id)
    {
        $result = ProductOrder::with(['order_items' => function ($query) {
            $query->orderBy('id', 'DESC');
        }, 'user', 'area', 'district', 'warehouse', 'customer'])
            ->where('pos', 1)
            ->findOrFail($request->id);
        return view('admin.pages.pos.printInvoice', compact('result'));
    }

    public function edit($id)
    {
        //
    }


    public function update(Request $request, $id)
    {
        //
    }


    public function destroy($id)
    {
        //
    }

    public function getPosProduct(Request $request)
    {
        if ($request->ajax()) {
            $warehouse_id = $this->resolvePosWarehouseId($request);
            $web_id = (int) $request->web_id;
            $keyword = $request->filled('keyword') ? (string) $request->keyword : null;
            $categoryId = $request->filled('id') ? $request->id : null;
            $type = (int) ($request->type ?? 2);

            // Every branch below shares the same select, eager loads and
            // ordering; only the filters differ. Building the query once keeps
            // the grid free of the duplicated queries that previously risked
            // drifting apart (and that each re-loaded the relations per branch).
            $query = Product::query()
                ->select('id', 'name', 'status', 'product_type', 'sku', 'weight')
                ->with($this->posProductRelations($warehouse_id))
                ->latest('id');

            if ($keyword !== null) {
                // The grid needs at least one price row to compute stock. The
                // old code plucked every id from product_prices into memory and
                // passed it to a giant whereIn() — whereHas() does the same
                // filtering in the database.
                $this->applyPosStockFilter($query, $warehouse_id, false);
                $query->where($warehouse_id == 1 && $web_id == 2 ? 'status_2' : 'status', 1)
                    ->where(function ($q) use ($keyword) {
                        $q->where('name', 'LIKE', '%' . $keyword . '%')
                          ->orWhere('sku', 'LIKE', '%' . $keyword . '%');
                    });
            } elseif ($categoryId !== null) {
                if ($type == 3) {
                    $query->where($web_id == 2 ? 'status_2' : 'status', 1)
                        ->whereHas('categories', function ($q) use ($categoryId) {
                            $q->where('categories.id', $categoryId);
                        });
                } else {
                    $this->applyPosStockFilter($query, $warehouse_id, true);
                    $query->where('status', 1)->where('brand_id', $categoryId);
                }
            } else {
                $this->applyPosStockFilter($query, $warehouse_id, true);
                $query->where('status', 1);
            }

            $data = $query->paginate(49);

            foreach ($data as $product) {
                if ($product->product_type == 3) {
                    $isAvailable = true;
                    $minQuantity = null;

                    foreach ($product->comboProducts as $combo_item) {
                        $componentPrice = $combo_item->product->productPrices->first();

                        if (!$componentPrice || $componentPrice->quantity < $combo_item->offer_quantity) {
                            $isAvailable = false;
                            $minQuantity = 0;
                            break;
                        }

                        $possibleCombos = floor($componentPrice->quantity / $combo_item->offer_quantity);
                        if ($minQuantity === null || $possibleCombos < $minQuantity) {
                            $minQuantity = $possibleCombos;
                        }
                    }

                    if (!$isAvailable) {
                        if ($product->productPrices->first()) {
                            $product->productPrices->first()->quantity = 0;
                        }
                    } else if ($minQuantity !== null) {
                         if ($product->productPrices->first()) {
                            $product->productPrices->first()->quantity = $minQuantity;
                        }
                    }
                }
            }

            // return $data;
            $view = view('admin.pages.pos.pos-sale-product', compact('data', 'warehouse_id'))->render();
            $isPaginator = $data instanceof \Illuminate\Pagination\LengthAwarePaginator;
            return response()->json([
                'html' => $view,
                'page' => $isPaginator ? $data->currentPage() : 1,
                'hasMore' => $isPaginator ? $data->hasMorePages() : false,
                'lastPage' => $isPaginator ? $data->lastPage() : 1,
                'total' => $isPaginator ? $data->total() : 0,
            ]);
        }
    }

    private function resolvePosWarehouseId(Request $request): int
    {
        if ($request->filled('warehouse_id')) {
            return (int) $request->warehouse_id;
        }

        return (int) (Auth::user()->warehouse_id ?: 1);
    }

    /**
     * Relations the POS product grid renders from (feature image + stock).
     * Eager loading them here is what keeps the per-product template free of
     * N+1 queries: resolveFeatureImage() and the combo-stock loop both read
     * from these already-loaded collections.
     *
     * @return array<int|string, mixed>
     */
    private function posProductRelations(int $warehouse_id): array
    {
        $relations = ['files', 'productImages'];

        if ($warehouse_id == 1) {
            // The online warehouse sums stock across every warehouse, so all
            // price rows are needed.
            $relations[] = 'productPrices';
            $relations[] = 'comboProducts.product.productPrices';

            return $relations;
        }

        $warehouseFilter = function ($q) use ($warehouse_id) {
            $q->where('warehouse_id', $warehouse_id);
        };

        $relations['productPrices'] = $warehouseFilter;
        $relations['comboProducts.product.productPrices'] = $warehouseFilter;

        return $relations;
    }

    private function applyPosStockFilter($query, int $warehouse_id, bool $requireStock): void
    {
        $query->whereHas('productPrices', function ($q) use ($warehouse_id, $requireStock) {
            if ($warehouse_id != 1) {
                $q->where('warehouse_id', $warehouse_id);
            }

            if ($requireStock) {
                $q->where('quantity', '>', 0);
            }
        });
    }

    /*public function product_delete(Request $request)
    {
        $product_id = $request->product_id;
        $customer_id = $request->customer_id;
		$warehouseId = (int) $request->warehouse_id;
		$webId       = (int) $request->web_id;
        $pos_list = $request->session()->get('pos_product_list');
        if (!$pos_list) {
            $request->session()->forget('pos_product_list');
            return 0;
        } else {
            foreach ($pos_list as $key => $value) {

                if ($value['product_id'] == $product_id) {
                } else {

                    $pos_product_list_ar = array(
                        "product_id" => $value['product_id'],
                        "warehouse_id" => $value['warehouse_id'],
                        "brand_id" => $value['brand_id'],
                        "sku" => $value['sku'],
                        "product_type" => $value['product_type'],
                        "product_size_id" => $value['product_size_id'],
                        "product_color_id" => $value['product_color_id'],
                        "cost_price" => $value['cost_price'],
                        "name" => $value['name'],
                        "image" => $value['image'] ?? null,
                        "price" => $value['price'],
                        "sale_price" => $value['sale_price'],
                        "offer_price" => $value['offer_price'],
                        "quantity" => $value['quantity'],
                        "sale_quantity" => $value['sale_quantity'],
                        "tax_rate" => $value['tax_rate'],
                        "offer_start_date" => $value['offer_start_date'],
                        "offer_end_date" => $value['offer_end_date'],

                        "customer_id" => $customer_id,
                    );
                    $pos_product_list[] = $pos_product_list_ar;
                }
            }
            $request->session()->forget('pos_product_list');

            $request->session()->put('pos_product_list', $pos_product_list);
            return response()->json($pos_product_list);
        }
    }*/

	public function product_delete(Request $request)
	{
		$product_id  = (int) $request->product_id;
		$warehouseId = (int) $request->warehouse_id;
		$webId       = (int) $request->web_id;
		$customer_id = $request->customer_id;

		// The session key uses the same composite format as search_product_details
		$deleteKey = $product_id . '_' . $warehouseId;

		$posCache = app(PosCacheService::class);
		$pos_list = $posCache->getCartProducts();

		if (empty($pos_list)) {
			$posCache->clearCart();
			return response()->json(0);
		}

		// Remove only the exact product+warehouse entry
		if (isset($pos_list[$deleteKey])) {
			unset($pos_list[$deleteKey]);
		} else {
			// Fallback: search by product_id alone (handles legacy numeric-keyed sessions)
			foreach ($pos_list as $key => $value) {
				if ((int)$value['product_id'] === $product_id) {
					unset($pos_list[$key]);
					break;
				}
			}
		}

		// If cart is now empty, clear cache and tell the frontend
		if (empty($pos_list)) {
			$posCache->clearCart();
			return response()->json(0);
		}

		// Persist updated list keeping the associative key structure intact
		$posCache->setCartProducts($pos_list);

		// Return as numerically-indexed array for the JS $.each() loop
		return response()->json(array_values($pos_list));
	}

    public function getCartProducts(Request $request)
    {
        $pos_list    = app(PosCacheService::class)->getCartProducts();
        $warehouseId = (int) $request->warehouse_id;
        $webId       = (int) $request->web_id;
        $today       = now()->toDateString();
        $image_web_id = 1;

        $updated_list = [];
        foreach ($pos_list as $key => $value) {
            $product = Product::select(
                'products.id',
                'products.name',
                'products.sku',
                'products.cost_price',
                'products.brand_id',
                'products.product_type',
                'products.product_size_id',
                'products.product_color_id',
                'product_prices.*',
                'product_images.image'
            )
            ->leftJoin('product_images', function ($q) use ($image_web_id) {
                $q->on('product_images.product_id', '=', 'products.id')
                ->where('product_images.web_id', $image_web_id)
                ->whereNull('product_images.deleted_at');
            })
            ->leftJoin('product_prices', function ($q) use ($warehouseId) {
                $q->on('product_prices.product_id', '=', 'products.id')
                ->where('product_prices.warehouse_id', $warehouseId)
                ->whereNull('product_prices.deleted_at');
            })
            ->where('products.id', $value['product_id'])
            ->first();

        if ($product) {
            // Resolve off a clean model: `product_prices.*` in the select above
            // overwrites products.id with the price row id, so $product->id is
            // NOT the product and would look up another product's files.
            $imageSource = Product::find($value['product_id']);
            $resolvedImage = $imageSource ? $imageSource->resolveFeatureImage() : null;
            $cartImage = $resolvedImage['url'] ?? null;

            $salePrice = $this->resolveSalePrice($product, $value['sale_quantity'], 1, $webId, $today, $warehouseId);
                $isWholesaleWarehouse = in_array($warehouseId, [2, 3]) || $warehouseId != 1 || $webId == 3;
                $isCustomPrice = $isWholesaleWarehouse ? (!empty($value['is_custom_price'])) : false;
                $finalSalePrice = $isCustomPrice ? (float)$value['sale_price'] : $salePrice;

                $totalStock = $product->quantity;
                if ($warehouseId == 1) {
                    $totalStock = DB::table('product_prices')
                        ->where('product_id', $value['product_id'])
                        ->whereNull('deleted_at')
                        ->sum('quantity');
                }

                $newKey = $value['product_id'] . '_' . $warehouseId;
                $updated_list[$newKey] = [
                    'product_id'       => $value['product_id'],
                    'warehouse_id'     => $warehouseId,
                    'brand_id'         => $product->brand_id,
                    'sku'              => $product->sku,
                    'product_type'     => $product->product_type,
                    'product_size_id'  => $product->product_size_id,
                    'product_color_id' => $product->product_color_id,
                    'name'             => $product->name,
                    // Resolved once here so the cart renders the S3 url (legacy fallback
                    // included) instead of the raw product_images path.
                    'image'            => $cartImage,
                    'cost_price'       => $product->cost_price,
                    'price'            => $product->price,
                    'price_2'          => $product->price_2,
                    'sale_price'       => $finalSalePrice,
                    'offer_price'      => $finalSalePrice,
                    'quantity'         => (int) $totalStock,
                    'sale_quantity'    => $value['sale_quantity'],
                    'tax_rate'         => $product->tax_rate,
                    'offer_start_date' => $product->offer_start_date,
                    'offer_end_date'   => $product->offer_end_date,
                    'offer_price_2'    => $product->offer_price_2,
                    'offer_start_date_2' => $product->offer_start_date_2,
                    'offer_end_date_2'   => $product->offer_end_date_2,
                    'special_price_eu' => $product->special_price_eu,
                    'special_price_start_date_eu' => $product->special_price_start_date_eu,
                    'special_price_end_date_eu' => $product->special_price_end_date_eu,
                    'special_price_sh' => $product->special_price_sh,
                    'special_price_start_date_sh' => $product->special_price_start_date_sh,
                    'special_price_end_date_sh' => $product->special_price_end_date_sh,
                    'tier_quantity_one'   => $product->tier_quantity_one,
                    'tier_price_one'      => $product->tier_price_one,
                    'tier_quantity_two'   => $product->tier_quantity_two,
                    'tier_price_two'      => $product->tier_price_two,
                    'tier_quantity_three' => $product->tier_quantity_three,
                    'tier_price_three'    => $product->tier_price_three,
                    'is_custom_price'  => $isCustomPrice,
                    'customer_id'      => $value['customer_id'],
                ];
            }
        }

        app(PosCacheService::class)->setCartProducts($updated_list);
        return response()->json(array_values($updated_list));
    }





    public function pos_session_destroy(Request $request)
    {
        app(PosCacheService::class)->clearAll();
        if ($request->ajax() || $request->wantsJson()) {
            return response()->json(['status' => 'success', 'message' => 'Session Clear Successfully!']);
        }
        return back()->with('info', 'Session Clear Successfully!');
    }

    public function clearCustomer(Request $request)
    {
        app(PosCacheService::class)->setWarehouseCustomer([
            'customer_id' => null,
            'shipping_charge' => 0,
        ]);

        return response()->json(['status' => 'success', 'message' => 'Customer cleared successfully!']);
    }

    public function checkCoupon(Request $request)
    {
        $code = $request->coupon_code;
        $customerId = $request->customer_id;
        $amount = $request->amount;
        $today = date('Y-m-d');

        $coupon = Coupon::where('coupon_code', $code)->first();

        if (!$coupon) {
            return response()->json(['status' => false, 'message' => 'Invalid Coupon Code!']);
        }

        if ($coupon->start_date > $today || $coupon->expired_date < $today) {
            return response()->json(['status' => false, 'message' => 'Coupon Expired or Not Started!']);
        }

        if ($coupon->status == 0) {
            return response()->json(['status' => false, 'message' => 'Coupon is Inactive!']);
        }

        if ($coupon->max_use <= $coupon->number_of_time_used) {
            return response()->json(['status' => false, 'message' => 'Coupon Usage Limit Exceeded!']);
        }

        // Check if specific customer is assigned
    if($coupon->customer_id && $coupon->customer_id != $customerId){
         return response()->json(['status' => false, 'message' => 'This coupon is not valid for this customer!']);
    }

    $discount = 0;
    $type = $coupon->coupon_type;

    if (stripos($type, 'Percentage') !== false || stripos($type, 'Percent') !== false) {
        $discount = round(($amount * $coupon->value) / 100);
    } elseif (stripos($type, 'freshipping') !== false) {
        $discount = 0; // Discount handled in frontend for shipping
    } else {
        // Flate, Fixed, or others treated as fixed amount
        $discount = $coupon->value;
    }

    if($coupon->max_amount_use && $discount > $coupon->max_amount_use){
        $discount = $coupon->max_amount_use;
    }

    record_activity(
        event: 'coupon_applied',
        description: "Coupon [{$coupon->coupon_code}] applied in POS",
        subject: $coupon,
        logName: 'coupon',
        extra: [
            'customer_id'  => $customerId,
            'order_amount' => $amount,
            'discount'     => $discount,
            'coupon_type'  => $type,
        ],
    );

    return response()->json([
        'status' => true,
        'discount' => $discount,
        'coupon_type' => $type,
        'message' => 'Coupon Applied Successfully!'
    ]);
}

    public function getShippingCharge(Request $request, ShippingChargeService $shipping)
    {
        $district_id = '';
        $posCache = app(PosCacheService::class);
        $whCust = $posCache->getWarehouseCustomer();
        $warehouse_id = (int) ($request->warehouse_id ?: ($whCust['warehouse_id'] ?? 1));
        $web_id = (int) ($request->web_id ?: ($whCust['web_id'] ?? 0));
        $sub_total = $request->filled('sub_total_amount')
            ? (float) $request->sub_total_amount
            : ($request->filled('sub_total') ? (float) $request->sub_total : null);

        if (!$district_id && $request->customer_id) {
            $customerAddress = CustomerAddress::where('customer_id', $request->customer_id)->first();
            if ($customerAddress) {
                $district_id = $customerAddress->district_id;
            }
        }

        // Only warehouse 1 calculates a charge, and the values come from the
        // system settings row of the selected website (web_id 1, 2 or 3).
        // A sub total at or above the free shipping threshold is charged 0.
        $charge = $shipping->calculate(
            $warehouse_id,
            $district_id ? (int) $district_id : null,
            $web_id,
            $sub_total
        );

        $whCustData = [
            'warehouse_id'    => $warehouse_id,
            'shipping_charge' => $charge
        ];
        if (!empty($request->customer_id)) {
            $whCustData['customer_id'] = $request->customer_id;
        }
        $posCache->setWarehouseCustomer($whCustData);

        return response()->json(['charge' => $charge]);
    }

    public function getBrands(Request $request)
    {
        if ($request->ajax()) {
            $brandsQuery = Brand::select('id', 'brand_name', 'logo')
                ->where('status', 1);

            if ($request->has('keyword') && $request->keyword != '') {
                $brandsQuery->where('brand_name', 'LIKE', '%' . $request->keyword . '%');
            }

            $brands = $brandsQuery->latest()->limit(30)->get();

            $view = view('admin.pages.pos.pos-sale-brand', compact('brands'))->render();
            return response()->json(['html' => $view]);
        }
    }

    public function getCategories(Request $request)
    {
        if ($request->ajax()) {
            $categoriesQuery = Category::select('id', 'name')
                ->where('status', 1)
                ->whereNull('parent_id')
                ->with(['subcategories' => function ($q) {
                    $q->select('id', 'name', 'parent_id')
                        ->where('status', 1)
                        ->with(['subcategories' => function ($q2) {
                            $q2->select('id', 'name', 'parent_id')
                                ->where('status', 1);
                        }]);
                }]);

            if ($request->has('keyword') && $request->keyword != '') {
                $categoriesQuery->where('name', 'LIKE', '%' . $request->keyword . '%');
            }

            $categories = $categoriesQuery->latest()->limit(30)->get();

            $view = view('admin.pages.pos.pos-sale-category', compact('categories'))->render();
            return response()->json(['html' => $view]);
        }
    }

    public function getCustomerDetailsOld(Request $request, $id)
    {
        $result = Customer::with('customer_address', 'customer_address.division', 'customer_address.district', 'customer_address.area')
            ->findOrFail($request->id);
        $view = view('admin.pages.pos.customer-details-old', compact('result'))->render();
        return response()->json(['html' => $view]);
    }

    public function getPosProductOld(Request $request)
    {
        if ($request->ajax()) {
            if ($request->filled('warehouse_id')) {
                $warehouse_id = (int) $request->warehouse_id;
            } elseif (Auth::check() && Auth::user()->warehouse_id) {
                $warehouse_id = (int) Auth::user()->warehouse_id;
            } else {
                $warehouse_id = 1;
            }

            if ($request->has('keyword') && $request->keyword != '') {
                $product_ids = ProductPrice::pluck('product_id')->unique();
            } else {
                if ($warehouse_id == 1) {
                    $product_ids = ProductPrice::pluck('product_id')->unique();
                } else {
                    $product_ids = ProductPrice::where('warehouse_id', $warehouse_id)
                        ->pluck('product_id');
                }
            }

            if ($request->has('keyword') && $request->keyword != '') {
                if ($warehouse_id == 1 && $request->web_id == 2) {
                    $data = Product::with(['files', 'productImages', 'productPrices.warehouse', 'comboProducts.product.productPrices.warehouse'])
                        ->select('id', 'name', 'status', 'product_type', 'sku', 'weight')
                        ->whereIn('id', $product_ids)
                        ->where('status_2', 1)
                        ->where(function ($q) use ($request) {
                            $q->where('name', 'LIKE', '%' . $request->keyword . '%')
                              ->orWhere('sku', 'LIKE', '%' . $request->keyword . '%');
                        })
                        ->latest('id')
                        ->paginate(49);
                } else {
                    $data = Product::with(['files', 'productImages', 'productPrices.warehouse', 'comboProducts.product.productPrices.warehouse'])
                        ->select('id', 'name', 'status', 'product_type', 'sku', 'weight')
                        ->whereIn('id', $product_ids)
                        ->where('status', 1)
                        ->where(function ($q) use ($request) {
                            $q->where('name', 'LIKE', '%' . $request->keyword . '%')
                              ->orWhere('sku', 'LIKE', '%' . $request->keyword . '%');
                        })
                        ->latest('id')
                        ->paginate(49);
                }
            } elseif ($request->has('id') && $request->id != '') {
                $type = $request->type ?? 2;
                if ($type == 3) {
                    if ($warehouse_id == 1) {
                        $data = Product::select('id', 'name', 'status', 'product_type', 'sku', 'weight')
                            ->with([
                                'files',
                                'productImages',
                                'productPrices.warehouse',
                                'comboProducts.product.productPrices.warehouse'
                            ])
                            ->where('status', 1)
                            ->whereHas('categories', function ($q) use ($request) {
                                $q->where('categories.id', $request->id);
                            })
                            ->whereHas('productPrices', function ($q) {
                                $q->where('quantity', '>', 0);
                            })
                            ->latest('id')
                            ->paginate(49);
                    } else {
                        $data = Product::select('id', 'name', 'status', 'product_type', 'sku', 'weight')
                            ->with([
                                'files',
                                'productImages',
                                'productPrices' => function ($q) use ($warehouse_id) {
                                    $q->where('warehouse_id', $warehouse_id);
                                },
                                'comboProducts.product.productPrices' => function ($q) use ($warehouse_id) {
                                    $q->where('warehouse_id', $warehouse_id);
                                }
                            ])
                            ->where('status', 1)
                            ->whereHas('categories', function ($q) use ($request) {
                                $q->where('categories.id', $request->id);
                            })
                            ->whereHas('productPrices', function ($q) use ($warehouse_id) {
                                $q->where('warehouse_id', $warehouse_id)
                                  ->where('quantity', '>', 0);
                            })
                            ->latest('id')
                            ->paginate(49);
                    }
                } else {
                    if ($warehouse_id == 1) {
                        $data = Product::select('id', 'name', 'status', 'product_type', 'sku', 'weight')
                            ->with([
                                'files',
                                'productImages',
                                'productPrices.warehouse',
                                'comboProducts.product.productPrices.warehouse'
                            ])
                            ->where('status', 1)
                            ->where('brand_id', $request->id)
                            ->whereHas('productPrices', function ($q) {
                                $q->where('quantity', '>', 0);
                            })
                            ->latest('id')
                            ->paginate(49);
                    } else {
                        $data = Product::select('id', 'name', 'status', 'product_type', 'sku', 'weight')
                            ->with([
                                'files',
                                'productImages',
                                'productPrices' => function ($q) use ($warehouse_id) {
                                    $q->where('warehouse_id', $warehouse_id);
                                },
                                'comboProducts.product.productPrices' => function ($q) use ($warehouse_id) {
                                    $q->where('warehouse_id', $warehouse_id);
                                }
                            ])
                            ->where('status', 1)
                            ->where('brand_id', $request->id)
                            ->whereHas('productPrices', function ($q) use ($warehouse_id) {
                                $q->where('warehouse_id', $warehouse_id)
                                  ->where('quantity', '>', 0);
                            })
                            ->latest('id')
                            ->paginate(49);
                    }
                }
            } else {
                if ($warehouse_id == 1) {
                    $data = Product::select('id', 'name', 'status', 'product_type', 'sku', 'weight')
                        ->with([
                            'files',
                            'productImages',
                            'productPrices.warehouse',
                            'comboProducts.product.productPrices.warehouse'
                        ])
                        ->where('status', 1)
                        ->whereHas('productPrices', function ($q) {
                            $q->where('quantity', '>', 0);
                        })
                        ->latest('id')
                        ->paginate(49);
                } else {
                    $data = Product::select('id', 'name', 'status', 'product_type', 'sku', 'weight')
                        ->with([
                            'files',
                            'productImages',
                            'productPrices' => function ($q) use ($warehouse_id) {
                                $q->where('warehouse_id', $warehouse_id);
                            },
                            'comboProducts.product.productPrices' => function ($q) use ($warehouse_id) {
                                $q->where('warehouse_id', $warehouse_id);
                            }
                        ])
                        ->where('status', 1)
                        ->whereHas('productPrices', function ($q) use ($warehouse_id) {
                            $q->where('warehouse_id', $warehouse_id)
                              ->where('quantity', '>', 0);
                        })
                        ->latest('id')
                        ->paginate(49);
                }
            }

            foreach ($data as $product) {
                if ($product->product_type == 3) {
                    $isAvailable = true;
                    $minQuantity = null;

                    foreach ($product->comboProducts as $combo_item) {
                        $componentPrice = $combo_item->product ? $combo_item->product->productPrices->first() : null;

                        if (!$componentPrice || $componentPrice->quantity < $combo_item->offer_quantity) {
                            $isAvailable = false;
                            $minQuantity = 0;
                            break;
                        }

                        $possibleCombos = floor($componentPrice->quantity / $combo_item->offer_quantity);
                        if ($minQuantity === null || $possibleCombos < $minQuantity) {
                            $minQuantity = $possibleCombos;
                        }
                    }

                    if (!$isAvailable) {
                        if ($product->productPrices->first()) {
                            $product->productPrices->first()->quantity = 0;
                        }
                    } elseif ($minQuantity !== null) {
                        if ($product->productPrices->first()) {
                            $product->productPrices->first()->quantity = $minQuantity;
                        }
                    }
                }
            }

            $view = view('admin.pages.pos.pos-sale-product-old', compact('data', 'warehouse_id'))->render();
            $isPaginator = $data instanceof \Illuminate\Pagination\LengthAwarePaginator;
            return response()->json([
                'html' => $view,
                'page' => $isPaginator ? $data->currentPage() : 1,
                'hasMore' => $isPaginator ? $data->hasMorePages() : false,
                'lastPage' => $isPaginator ? $data->lastPage() : 1,
                'total' => $isPaginator ? $data->total() : 0,
            ]);
        }
    }

    private function deductStock($items, $customerId = null, $orderId = null)
    {
        foreach ($items as $mainKey => $item) {
            $quantity = $item['quantity'];
            if ($item['product_type'] == 3) {
                $comboProducts = ComboProduct::where('combo_product_id', $item['product_id'])->get();
                foreach ($comboProducts as $key => $comboItem) {

                    $productId = $comboItem->product_id;
                    $offerQty = $comboItem->offer_quantity ?? 1;
                    $deductQty = $quantity * $offerQty;

                    $stockService = app(InventoryService::class);
                    $stockService->decreaseWithPriority($orderId, $productId, $deductQty);
                }
            } else {
                $productId = $item['product_id'];
                $stockService = app(InventoryService::class);
                $stockService->decreaseWithPriority($orderId, $productId, $quantity);
            }
        }
    }
}
