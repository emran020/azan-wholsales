<?php

namespace App\Http\Controllers;

use App\Models\Brand;
use App\Services\MeilisearchProductService;
use App\Models\Category;
use App\Models\ComboProduct;
use App\Models\ManufactureCountry;
use App\Models\Product;
use App\Exports\ComboExport;
use App\Models\ProductAvailability;
use App\Models\ProductColor;
use App\Models\ProductOrderItem;
use App\Models\ProductPrice;
use App\Models\ProductReturnItem;
use App\Models\ProductSize;
use App\Models\ProductUnit;
use App\Models\Warehouse;
use App\Services\ActivityLog\RecordActivityLog;
use App\Traits\RecordsProductActivity;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use PDF;

class ComboProductController extends Controller
{
    use RecordsProductActivity;

    private readonly ?RecordActivityLog $recordActivity;

    function __construct(?RecordActivityLog $recordActivity = null)
    {
        $this->recordActivity = $this->resolveRecordActivity($recordActivity);
        $this->middleware('permission:combo-products-list|combo-products-create|combo-products-edit|combo-products-delete', ['only' => ['index', 'show']]);
        $this->middleware('permission:combo-products-create', ['only' => ['create', 'store']]);
        $this->middleware('permission:combo-products-edit', ['only' => ['edit', 'update']]);
        $this->middleware('permission:combo-products-delete', ['only' => ['destroy']]);
    }
    public function index(Request $request)
    {
        $per_page = \Request::get('per_page') ?: 10;
        $keyword = $request->keyword;

        // Row thumbnails resolve S3 first with a legacy fallback, so load both
        // sources up front instead of querying per row.
        $products = Product::with(['brand', 'categories', 'unit', 'files', 'productImages', 'productPrices' => function ($query) {
            $query->with('warehouse');
        }])
            ->orderBy('id', 'DESC')
            ->where('product_type', 3)
            ->withFilters($keyword)
            ->paginate($per_page)
            ->withQueryString();
        return view('admin.pages.product.combo.combo-products', compact('products', 'per_page', 'keyword'));
    }
    public function comboExcel(Request $request)
    {
        $keyword = $request->keyword;

        $data = Product::with(['brand', 'categories', 'unit', 'productPrices' => function ($query) {
            $query->with('warehouse');
        }])
            ->orderBy('id', 'DESC')
            ->where('product_type', 3)
            ->get();
        //return $data;
        $exl = Excel::download(new ComboExport($data), 'Combo list.xlsx');
        ob_end_clean();
        return $exl;
    }


    public function create(Request $request)
    {
        if ($request->session()->has('product')) {
            $product = $request->session()->get('product');
        } else {
            $product = NULL;
        }

        $catgories = Category::with(['subcategories' => function ($query) {
            $query->with('subcategories');
        }, 'parent'])->orderBy('name', 'ASC')->whereNull('parent_id')->get();

        //$singleProducts = ComboProductsList::orderBy('id', 'DESC')->where('product_type', 1)->get();
        $singleProducts = [];
        $brands = Brand::orderBy('brand_name', 'ASC')->get();
        $colors = ProductColor::orderBy('name', 'ASC')->get();
        $sizes = ProductSize::orderBy('name', 'ASC')->get();
        $m_countries = ManufactureCountry::all();
        $warehouses = Warehouse::orderBy('id', 'ASC')->get();
        $product_units = ProductUnit::orderBy('name', 'ASC')->get();
        $product_availability = ProductAvailability::orderBy('title', 'ASC')->get();

        return view('admin.pages.product.combo.create-combo-product', compact(
            'brands',
            'catgories',
            'product',
            'colors',
            'sizes',
            'm_countries',
            'warehouses',
            'product_units',
            'product_availability',
            'singleProducts'
        ));
    }

    public function receiveData(Request $request)
    {
        $sdata = $request->session()->get('product');

        // return $request->all();
        switch ($request->step) {
            case ('step_1'):
                $data = $sdata;
                $data['product_type'] = $request->product_type;
                $data['name'] = $request->name;
                $data['sku'] = $request->sku;
                $data['slug'] = $request->slug;
                $data['brand_id'] = $request->brand_id;
                $data['product_size_id'] = $request->product_size_id;
                $data['product_color_id'] = $request->product_color_id;
                $data['top_selling'] = $request->top_selling;
                $data['stock_aleart'] = $request->stock_aleart;
                $data['shipping_type'] = $request->shipping_type;
                $data['flat_rate_value'] = $request->flat_rate_value;
                $data['product_availability_id'] = $request->product_availability_id;
                $data['stock_avilability'] = $request->stock_avilability;
                $data['manufacture_country_id'] = $request->manufacture_country_id;

                if ($request->category_id) {

                    $cc = [];
                    foreach ($request->category_id as $key => $value) {
                        $category = [
                            'category_id' => $request->category_id[$key],
                        ];
                        if (!in_array($category, $cc, true)) {
                            array_push($cc, $category);
                        }
                    }
                    $data['categories'] = $cc;
                } else {
                    $data['categories'] = [];
                }
                // Log::info($data);

                $request->session()->put('product', $data);
                break;

            case ('step_2'):
                $data = $sdata;

                $g_p = [];
                foreach ($request->product_id as $key => $value) {
                    $product = [
                        'product_id' => $request->product_id[$key],
                        'offer_quantity' => $request->quantity[$key],
                    ];
                    array_push($g_p, $product);
                }
                $data['product_id'] = $g_p;

                // Log::info($data);

                $request->session()->put('product', $data);
                break;

            case ('step_3'):
                $data = $sdata;

                $g_pp = [];

                $warehouses = Warehouse::where('status', 1)->get();
                foreach ($warehouses as $key => $value) {
                    if ($value->id == 1) {
                        $quantity = $request->quantity[$key];
                    } else {
                        $quantity = 0;
                    }

                    $price = [
                        'warehouse_id' => $value->id,
                        'price' => $request->price[$key],
                        'price_2' => $request->price_2[$key],
                        'offer_price' => $request->offer_price[$key],
                        'offer_price_2' => $request->offer_price_2[$key],
                        'quantity' => $quantity,
                        'offer_start_date' => $request->offer_start_date[$key],
                        'offer_start_date_2' => $request->offer_start_date_2[$key],
                        'offer_end_date' => $request->offer_end_date[$key],
                        'offer_end_date_2' => $request->offer_end_date_2[$key],
                        'tier_price_one' => 0,
                        'tier_quantity_one' => 0,
                        'tier_price_two' => 0,
                        'tier_quantity_two' => 0,
                        'tier_price_three' => 0,
                        'tier_quantity_three' => 0,
                    ];
                    array_push($g_pp, $price);
                }
                $data['prices'] = $g_pp;
                //print_r($data);exit;
                // Log::info($data);
                $request->session()->put('product',  $data);
                break;

            default:
                $data = NULL;
        }

        // print_r($data['product_id']);

        // return $sdata;


    }

    public function store(Request $request, MeilisearchProductService $meilisearchProductService)
    {
        $sdata = $request->session()->get('product');
        //echo 'teting<pre>';print_r($sdata);echo '</pre>';exit;
        $data = $sdata;
        $data['visibility'] = $request->visibility;
        $data['group_display_type'] = $request->group_display_type;
        $data['product_created_date'] = $request->product_created_date;
        $data['product_exp_date'] = $request->product_exp_date;
        $data['packaging'] = $request->packaging;

        $data['description'] = $request->description;
        $data['short_description'] = $request->short_description;
        $data['specifications'] = $request->specifications;
        $data['warning'] = $request->warning;

        $data['meta_title'] = $request->meta_title;
        $data['meta_keyword'] = $request->meta_keyword;
        $data['meta_description'] = $request->meta_description;

        $data['hide_pos'] = $request->has('hide_pos');
        $data['hide_shop'] = $request->has('hide_shop');

        $data['created_by'] = Auth::user()->id;

        $sProductId =  $data['product_id'][0]['product_id'];
        if ($data['brand_id'] == '' || $data['brand_id'] == NULL) {
            $singleProduct = Product::find($sProductId);
            $data['brand_id'] = $singleProduct->brand_id;
            // Log::info( $data['brand_id']);
        }
        if (empty($data['categories'])) {
            $cc = [];
            $singleProduct = Product::with('categories')->find($sProductId);
            foreach ($singleProduct->categories as $key => $value) {
                $category = [
                    'category_id' => $value->id,
                ];
                array_push($cc, $category);
            }
            $data['categories'] = $cc;
        }

        // Log::info($data);

        $product = Arr::only($data, [
            'product_type',
            'name',
            'sku',
            'slug',
            'brand_id',
            'product_size_id',
            'product_color_id',
            'manufacture_country_id',
            'top_selling',
            'stock_aleart',
            'product_availability_id',
            'stock_avilability',
            'shipping_type',
            'flat_rate_value',

            'visibility',
            'group_display_type',
            'product_created_date',
            'product_exp_date',
            'packaging',
            'description',
            'short_description',
            'specifications',
            'warning',
            'manual',
            'hide_pos',
            'hide_shop',
            'created_by',

            'meta_title',
            'meta_keyword',
            'meta_description',

        ]);

        // return $data;
        $brand = Brand::findOrFail($product['brand_id']);

        $saved_product = Product::create($product);

        $brand->categories()->attach($data['categories']);
        $saved_product->categories()->attach($data['categories']);

        $saved_product->comboProducts()->createMany($data['product_id']);
        $saved_product->productPrices()->createMany($data['prices']);

        $meilisearchProductService->indexProduct($saved_product);
        $this->recordProductCreated($saved_product);

        // Log::info($data);
        $request->session()->forget('product');
        return redirect()->route('admin.combo-products.index')->with('success', 'Combo Product Insert successfully!');
    }


    public function show($id)
    {
        $data['product_details'] = Product::with([
            'productImages',
            'categories' => function ($q) {
                $q->with('parent');
            },
            'brand',
            'productPrice' => function ($q) {
                $q->where('warehouse_id', 1);
            },
            'productPrices.warehouse',
            'comboProducts' => function ($q) {
                $q->with(['product' => function ($q) {
                    $q->with([
                        'brand',
                        'productPrice' => function ($q) {
                            $q->where('warehouse_id', 1);
                        },
                        'productPrices.warehouse',
                    ]);
                }]);
            }
        ])->findOrFail($id);

        $combo_product_id = ComboProduct::where('combo_product_id', $id)->pluck('product_id')->toArray();
        $data['min_price'] = ProductPrice::whereIn('product_id', $combo_product_id)
            ->min('price');
        $data['max_price'] = ProductPrice::whereIn('product_id', $combo_product_id)
            ->max('price');

        $data['sales'] = ProductOrderItem::orderBy('id', 'DESC')
            ->with(['order' => function ($query) {
                $query->with(['warehouse', 'customer', 'user']);
            }])
            ->where('product_id', $id)->get();
        request()->session()->put('combo_sales',  $data['sales']);

        $data['return'] = ProductReturnItem::with('product_return', 'customer', 'biller')->where('product_id', $id)->get();
        request()->session()->put('return',  $data['return']);


        return view('admin.pages.product.combo.combo-product-details', compact('data'));
    }


    public function edit(Request $request, $id)
    {
        if ($request->session()->has('product')) {
            $product = $request->session()->get('product');
        } else {
            $product = NULL;
        }

        $product = Product::with(['categories', 'productPrices', 'comboProducts'])->findOrFail($id);

        $comboIds = $product->comboProducts->pluck('product_id');

        $oldProduct = Product::join('combo_products', 'products.id', '=', 'combo_products.product_id')
            ->leftJoin('product_prices', function ($join) {
                $join->on('product_prices.product_id', '=', 'products.id')
                    ->where('product_prices.warehouse_id', '=', 1)
                    ->whereNull('product_prices.deleted_at');
            })
            ->where('combo_products.combo_product_id', $id)
            ->whereNull('combo_products.deleted_at')
            ->select(
                'products.id',
                'products.sku',
                'products.name',
                'combo_products.offer_quantity',
                'product_prices.price',
                'product_prices.offer_price',
                'product_prices.price_2',
                'product_prices.offer_price_2'
            )
            ->get();


        $catgories = Category::with(['subcategories' => function ($query) {
            $query->with('subcategories');
        }, 'parent'])->orderBy('name', 'ASC')->whereNull('parent_id')->get();

        $singleProducts = Product::with('brand', 'productColor', 'productSize')
            ->orderBy('id', 'DESC')->where('product_type', 1)
            ->where('group_display_type', 1)->get();
        $brands = Brand::orderBy('brand_name', 'ASC')->get();
        $colors = ProductColor::orderBy('name', 'ASC')->get();
        $sizes = ProductSize::orderBy('name', 'ASC')->get();
        $m_countries = ManufactureCountry::all();
        $warehouses = Warehouse::orderBy('id', 'ASC')->get();
        $product_units = ProductUnit::orderBy('name', 'ASC')->get();
        $product_availability = ProductAvailability::orderBy('title', 'ASC')->get();

        return view('admin.pages.product.combo.edit-combo-product', compact(
            'product',
            'catgories',
            'brands',
            'singleProducts',
            'colors',
            'sizes',
            'm_countries',
            'warehouses',
            'product_units',
            'product_availability',
            'oldProduct'
        ));
    }


    public function update(Request $request, $id, MeilisearchProductService $meilisearchProductService)
    {
        $sdata = $request->session()->get('product');
        $product_model = Product::findOrFail($id);
        $beforeSnapshot = $this->productSnapshot($product_model);

        $data = $sdata;
        $data['visibility'] = $request->visibility;
        $data['group_display_type'] = $request->group_display_type;
        $data['product_created_date'] = $request->product_created_date;
        $data['product_exp_date'] = $request->product_exp_date;
        $data['packaging'] = $request->packaging;

        $data['description'] = $request->description;
        $data['short_description'] = $request->short_description;
        $data['specifications'] = $request->specifications;
        $data['warning'] = $request->warning;

        $data['meta_title'] = $request->meta_title;
        $data['meta_keyword'] = $request->meta_keyword;
        $data['meta_description'] = $request->meta_description;

        $data['hide_pos'] = $request->has('hide_pos');
        $data['hide_shop'] = $request->has('hide_shop');

        $data['updated_by'] = Auth::id();

        $product = Arr::only($data, [
            'product_type',
            'name',
            'sku',
            'slug',
            'brand_id',
            'product_size_id',
            'product_color_id',
            'manufacture_country_id',
            'top_selling',
            'stock_aleart',
            'product_availability_id',
            'stock_avilability',
            'shipping_type',
            'flat_rate_value',

            'visibility',
            'group_display_type',
            'product_created_date',
            'product_exp_date',
            'packaging',
            'description',
            'short_description',
            'specifications',
            'warning',
            'manual',
            'hide_pos',
            'hide_shop',
            'updated_by',

            'meta_title',
            'meta_keyword',
            'meta_description',

        ]);

        // return $data;
        $brandId = $product['brand_id'] ?? $product_model->brand_id;
        $brand = $brandId ? Brand::find($brandId) : null;
        
        $product_model->update($product);

        if (isset($data['categories']) && $data['categories'] != []) {
            if ($brand) {
                $brand->categories()->detach();
                $brand->categories()->attach($data['categories']);
            }

            $product_model->categories()->detach();
            $product_model->categories()->attach($data['categories']);
        }

        if (isset($data['product_id']) && is_array($data['product_id']) && !empty($data['product_id'])) {
            $product_model->comboProducts()->delete();
            $product_model->comboProducts()->createMany($data['product_id']);
        }

        if (isset($data['prices']) && is_array($data['prices']) && !empty($data['prices'])) {
            $product_model->productPrices()->delete();
            $product_model->productPrices()->createMany($data['prices']);
        }

        $meilisearchProductService->indexProduct($product_model);
        $this->recordProductUpdated($product_model, $beforeSnapshot);

        // Log::info($data);
        $request->session()->forget('product');
        return redirect()->route('admin.combo-products.index')->with('info', 'Product Updated successfully!');
    }

    public function destroy($id, MeilisearchProductService $meilisearchProductService)
    {
        $product_model = Product::findOrFail($id);
        $snapshot = $this->productSnapshot($product_model);
        if ($product_model->productImages) {

            foreach ($product_model->productImages as $olditem) {

                Storage::delete('public' . $olditem->image);
                Storage::delete('public' . $olditem->large_image);
                Storage::delete('public' . $olditem->image_thumb);
                Storage::delete('public' . $olditem->image_thumb2);
            }
        }

        $product_model->delete();
        $product_model->categories()->detach();
        $product_model->productPrices()->delete();
        $product_model->productImages()->delete();
        $product_model->comboProducts()->delete();

        $meilisearchProductService->deleteProduct((int) $id);
        $this->recordProductDeleted($product_model, $snapshot);

        return redirect()->back()->with('error', 'Product Deleted successfully!');
    }

    public function productPublish($id)
    {
        $product = Product::findOrFail($id);
        $oldStatus = (int) $product->status;
        $product->update(['status' => 1, 'updated_by' => Auth::id()]);
        app(MeilisearchProductService::class)->indexProduct($product);
        $this->recordProductStatusChanged($product, 'status', $oldStatus, 1);
        return back();
    }
    public function productUnPublish($id)
    {
        $product = Product::findOrFail($id);
        $oldStatus = (int) $product->status;
        $product->update(['status' => 0, 'updated_by' => Auth::id()]);
        app(MeilisearchProductService::class)->indexProduct($product);
        $this->recordProductStatusChanged($product, 'status', $oldStatus, 0);
        return back();
    }
    public function productPublishForEurasia($id)
    {
        $product = Product::findOrFail($id);
        $oldStatus = (int) $product->status_2;
        $product->update(['status_2' => 1, 'updated_by' => Auth::id()]);
        app(MeilisearchProductService::class)->indexProduct($product);
        $this->recordProductStatusChanged($product, 'status_2', $oldStatus, 1);
        return back();
    }
    public function productUnPublishForEurasia($id)
    {
        $product = Product::findOrFail($id);
        $oldStatus = (int) $product->status_2;
        $product->update(['status_2' => 0, 'updated_by' => Auth::id()]);
        app(MeilisearchProductService::class)->indexProduct($product);
        $this->recordProductStatusChanged($product, 'status_2', $oldStatus, 0);
        return back();
    }

    public function getSingleProducts(Request $request)
    {
        $singleProducts = Product::with('brand', 'productColor', 'productSize')
            ->orderBy('name', 'ASC')
            ->withFilters($request->keyword)
            ->where('product_type', 1)->get();
        $view = view('admin.pages.product.combo.single-products-for-combo', compact('singleProducts'))->render();
        return response()->json(['html' => $view]);
    }
    public function combo_products_modal(Request $request)
    {
        $comboProductId = $request->id;

        $data['product_details'] = Product::with([
            'productImages',
            'categories' => function ($q) {
                $q->with('parent');
            },
            'brand',
            'productPrice' => function ($q) {
                $q->where('warehouse_id', 1);
            },
            'productPrices.warehouse',
            'comboProducts' => function ($q) {
                $q->with(['product' => function ($q) {
                    $q->with([
                        'brand',
                        'productPrice' => function ($q) {
                            $q->where('warehouse_id', 1);
                        },
                        'productPrices.warehouse',
                    ]);
                }]);
            }
        ])->findOrFail($comboProductId);

        $data['product'] = Product::combo()
            ->with(['brand', 'comboItems.prices', 'comboProducts'])
            ->find($comboProductId);

        $view = view('admin.pages.product.combo.combo-product-modal', compact('data'))->render();
        return response()->json(['html' => $view]);
    }


    /* this method is retured product details for sale or return sale or like that */
    public function search_product_details(Request $request)
    {

        $product_id = $request->id;
        $warehouse_id = $request->warehouse_id;
        $sale_quantity = $request->sale_quantity;
        $customer_id = $request->customer_id;
        $sale_price = $request->sale_price;
        $type = $request->type;

        $product_details = Product::join('product_prices', 'product_prices.product_id', '=', 'products.id')
            ->where('products.id', $product_id)
            ->where('product_prices.warehouse_id', 1)
            //  ->where('product_prices.warehouse_id', $warehouse_id)
            //  ->where('product_prices.quantity', '>', 0)
            ->where('product_prices.deleted_at', NULL)
            ->first();

        if ($product_details) {
            $order_warehouse_customer = $request->session()->get('order_warehouse_customer');
            if (!$order_warehouse_customer) {
                $order_warehouse_customers = array(

                    "warehouse_id" => $warehouse_id,
                    "customer_id" => $customer_id,

                );
                $request->session()->put('order_warehouse_customer', $order_warehouse_customers);
            }
            $cart_list = $request->session()->get('cart_product_list');
            if (!$cart_list) {
                // return strtotime($product_details->offer_end_date);
                if (strtotime($product_details->offer_start_date)  <= strtotime(date('Y-m-d')) && strtotime($product_details->offer_end_date) >= strtotime(date('Y-m-d'))) {
                    $offer_price = $product_details->offer_price;
                    $sale_price = $product_details->offer_price;
                } else {
                    $sale_price = $product_details->price;
                    $offer_price = 0;
                }
                $cart_product_list[] = array(
                    "product_id" => $product_details->product_id,
                    "warehouse_id" => $product_details->warehouse_id,
                    "brand_id" => $product_details->brand_id,
                    "product_size_id" => $product_details->product_size_id,
                    "product_color_id" => $product_details->product_color_id,
                    "name" => $product_details->name,
                    "sku" => $product_details->sku,
                    "product_type" => $product_details->product_type,
                    "cost_price" => $product_details->cost_price,
                    "price" => $product_details->price,
                    "sale_price" => $sale_price,
                    "offer_price" => $offer_price,
                    "quantity" => $product_details->quantity,
                    "sale_quantity" => $sale_quantity,
                    "tax_rate" => $product_details->tax_rate,
                    "offer_start_date" => $product_details->offer_start_date,
                    "offer_end_date" => $product_details->offer_end_date,
                    "customer_id" => $customer_id,
                );
                $request->session()->put('cart_product_list', $cart_product_list);
            } else {

                $product_has = 0;
                $cart_product_list_pp = Session::get('cart_product_list');
                foreach ($cart_list as $key => $value) {

                    if ($value['product_id'] == $product_id && $value['warehouse_id'] == $warehouse_id) {
                        if ($type == 1) {
                            $sale_quantity = $value['sale_quantity'] + $sale_quantity;
                        } else {
                            $sale_quantity = $sale_quantity;
                        }
                        if ($type != 3) {

                            if ($product_details->tier_quantity_three <= $sale_quantity && $product_details->tier_quantity_three != 0) {
                                $sale_price = $product_details->tier_price_three;
                            } elseif ($product_details->tier_quantity_two <= $sale_quantity && $product_details->tier_quantity_two != 0) {
                                $sale_price = $product_details->tier_price_two;
                            } elseif ($product_details->tier_quantity_one <= $sale_quantity && $product_details->tier_quantity_one != 0) {
                                $sale_price = $product_details->tier_price_one;
                            } elseif ($product_details->offer_price > 0) {
                                if ($type == 2) {
                                    $sale_price = $sale_price;
                                } else {
                                    if (strtotime($product_details->offer_start_date)  <= strtotime(date('Y-m-d')) && strtotime($product_details->offer_end_date) >= strtotime(date('Y-m-d'))) {
                                        $offer_price = $product_details->offer_price;
                                    } else {
                                        $offer_price = $product_details->price;
                                    }
                                    $sale_price = $offer_price;
                                }
                            } else {
                                $sale_price = $product_details->price;
                            }
                        }

                        $cart_product_list_ar = array(
                            "product_id" => $product_details->product_id,
                            "warehouse_id" => $product_details->warehouse_id,
                            "brand_id" => $product_details->brand_id,
                            "sku" => $product_details->sku,
                            "product_type" => $product_details->product_type,
                            "product_size_id" => $product_details->product_size_id,
                            "product_color_id" => $product_details->product_color_id,
                            "cost_price" => $product_details->cost_price,
                            "name" => $product_details->name,
                            "price" => $product_details->price,
                            "sale_price" => $sale_price,
                            "offer_price" => $sale_price,
                            "quantity" => $product_details->quantity,
                            "sale_quantity" => $sale_quantity,
                            "tax_rate" => $product_details->tax_rate,
                            "offer_start_date" => $product_details->offer_start_date,
                            "offer_end_date" => $product_details->offer_end_date,
                            "customer_id" => $customer_id,
                        );

                        $product_has = 1;
                    } else {

                        $cart_product_list_ar = array(
                            "product_id" => $value['product_id'],
                            "warehouse_id" => $value['warehouse_id'],
                            "brand_id" => $value['brand_id'],
                            "sku" => $value['sku'],
                            "product_type" => $value['product_type'],
                            "product_size_id" => $value['product_size_id'],
                            "product_color_id" => $value['product_color_id'],
                            "cost_price" => $value['cost_price'],
                            "name" => $value['name'],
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
                    }
                    $cart_product_list[] = $cart_product_list_ar;
                }

                $request->session()->forget('cart_product_list');

                $request->session()->put('cart_product_list', $cart_product_list);

                if ($product_has == 0) {
                    $cart_product_list = array(
                        "product_id" => $product_details->product_id,
                        "warehouse_id" => $product_details->warehouse_id,
                        "name" => $product_details->name,
                        "brand_id" => $product_details->brand_id,
                        "sku" => $product_details->sku,
                        "product_type" => $product_details->product_type,
                        "product_size_id" => $product_details->product_size_id,
                        "product_color_id" => $product_details->product_color_id,
                        "cost_price" => $product_details->cost_price,
                        "price" => $product_details->price,
                        "sale_price" => $product_details->price,
                        "offer_price" => $product_details->offer_price,
                        "quantity" => $product_details->quantity,
                        "sale_quantity" => $sale_quantity,
                        "tax_rate" => $product_details->tax_rate,
                        "offer_start_date" => $product_details->offer_start_date,
                        "offer_end_date" => $product_details->offer_end_date,
                        "customer_id" => $customer_id,
                    );
                    $request->session()->push('cart_product_list', $cart_product_list);
                }
            }
            //$request->session()->forget('cart_product_list');
            //return $cart_product_list;

            return response()->json($product_details);
        } else {
            // $request->session()->forget('order_warehouse_customer');
            // $request->session()->forget('cart_product_list');

            $msg = ['msg' => "Quantity not found!", 'data' => 0];
            return response()->json($msg);
        }
    }
}
