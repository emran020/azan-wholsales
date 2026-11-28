<?php

namespace App\Http\Controllers;

use App\Exports\ProductPurchaseReportExport;
use App\Exports\ProductPurchaseReturnReportExport;
use App\Exports\ProductQuantityAdjustmentReportExport;
use App\Exports\ProductQuatationReportExport;
use App\Exports\ProductReturnReportExport;
use App\Exports\ProductSalesReportExport;
use App\Services\MeilisearchProductService;
use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Brand;
use App\Models\Category;
use App\Models\ManufactureCountry;
use App\Models\ProductAvailability;
use App\Models\ProductColor;
use App\Models\ProductPrice;
use App\Models\ProductSize;
use App\Models\ProductUnit;
use App\Models\Warehouse;
use App\Models\ComboProduct;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Storage;
use App\Imports\ImportProduct;
use App\Models\ProductImage;
use App\Models\ProductOrderItem;
use App\Models\ProductReturnItem;
use App\Models\PurchaseItem;
use App\Models\PurchaseReturnItem;
use App\Models\QuantityAdjustmentItem;
use App\Models\QuotationItem;
use App\Models\TransferItem;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Support\Str;
use PDF;
use App\Models\File;
use App\Contracts\FileManagerServiceInterface;
use App\Services\ActivityLog\RecordActivityLog;
use App\Traits\RecordsProductActivity;


class ProductController extends Controller
{
    use RecordsProductActivity;

    private readonly ?RecordActivityLog $recordActivity;

    // for controller Permission manage
    function __construct(?RecordActivityLog $recordActivity = null)
    {
        $this->recordActivity = $this->resolveRecordActivity($recordActivity);
        $this->middleware('permission:products-list|products-create|products-edit|products-delete', ['only' => ['index', 'show', 'getDataByWarehouse']]);
        $this->middleware('permission:products-create', ['only' => ['create', 'store', 'importProduct']]);
        $this->middleware('permission:products-edit', ['only' => ['edit', 'update']]);
        $this->middleware('permission:products-delete', ['only' => ['destroy',]]);
    }

    public function index(Request $request)
    {
        $warehouses = Warehouse::where('status', 1)->get();
        $per_page = \Request::get('per_page') ?: 10;
        $keyword = $request->keyword;
        $products = Product::with([
            'brand',
            'unit'

        ])
            ->where('product_type', 1)
            ->orderBy('id', 'DESC')
            ->withFilters($keyword)
            ->paginate($per_page)
            ->withQueryString();
        //return $products;
        //exit;
        return view('admin.pages.product.index', compact('products', 'warehouses', 'per_page', 'keyword'));

        // ,'productPrices' => function ($query) {
        // $query->with('warehouse');
        // }
    }
    // for get filtered result by warehouse
    public function getDataByWarehouse(Request $request, $warehouse_id)
    {
        $warehouses = Warehouse::where('status', 1)->get();
        $current_warehouse = $warehouses->firstWhere('id', $warehouse_id);
        $per_page = $request->get('per_page') ?: 10;
        $keyword = $request->keyword;

        $result = ProductPrice::where('warehouse_id', $warehouse_id)
            ->where('quantity', '>', 0)
            ->pluck('product_id')->toArray();

        $products = Product::with([
            'brand',
            'unit'
        ])
            ->where('product_type', 1)
            ->whereIn('id', $result)
            ->withFilters($keyword)
            ->orderBy('id', 'DESC')
            ->paginate($per_page)
            ->withQueryString();

        return view('admin.pages.product.index', compact('products', 'warehouses', 'per_page', 'keyword', 'warehouse_id', 'current_warehouse'));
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

        $brands = Brand::orderBy('brand_name', 'ASC')->get();
        $colors = ProductColor::orderBy('name', 'ASC')->get();
        $sizes = ProductSize::orderBy('name', 'ASC')->get();
        $m_countries = ManufactureCountry::all();
        $warehouses = Warehouse::orderBy('id', 'ASC')->get();
        $product_units = ProductUnit::orderBy('id', 'ASC')->get();
        $product_availability = ProductAvailability::orderBy('title', 'ASC')->get();

        return view('admin.pages.product.create', compact(
            'brands',
            'catgories',
            'product',
            'colors',
            'sizes',
            'm_countries',
            'warehouses',
            'product_units',
            'product_availability'
        ));
    }

    /*
    for get sub categories result under parent category, it's return sub categories html by render.
    */

    public function getSubCategories(Request $request)
    {
        if ($request->ajax()) {
            $id = $request->id;
            $subcategories = Category::where('parent_id', $id)->get();
            $view = view('admin.pages.product.sub_category_data', compact('subcategories'))->render();
            return response()->json(['html' => $view]);
        }
    }

    /*
    this method used for create product data, at first received data and store in session click step by step using by step-from ajax.
    */
    public function receiveData(Request $request)
    {
        $sdata = $request->session()->get('product');
        switch ($request->step) {
            case ('step_1'):
                $data = $sdata;
                $data['product_type'] = $request->product_type;
                $data['nameeditcheck'] = $request->nameeditcheck;
                $data['name'] = $request->name;
                $data['skueditcheck'] = $request->skueditcheck;
                $data['sku'] = $request->sku;
                $data['slug'] = $request->slug;
                $data['slugeditcheck'] = $request->slugeditcheck;
                $data['brand_id'] = $request->brand_id;
                $data['product_size_id'] = $request->product_size_id;
                $data['product_color_id'] = $request->product_color_id;
                $data['top_selling'] = $request->top_selling;
                $data['stock_aleart'] = $request->stock_aleart;
                $data['buy_with_point'] = $request->buy_with_point;
                $data['shipping_type'] = $request->shipping_type;
                $data['flat_rate_value'] = $request->flat_rate_value;
                $data['product_availability_id'] = $request->product_availability_id;
                $data['stock_avilability'] = $request->stock_avilability;
                $data['manufacture_country_id'] = $request->manufacture_country_id;
                $data['cost_price'] = $request->cost_price != NULL ? $request->cost_price : 0;
                $data['wholesale_price'] = $request->wholesale_price != NULL ? $request->wholesale_price : 0;
                $data['status'] = $request->cost_price == 0 ? 0 : 1;
                $data['status_2'] = 0;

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

                $pp = [];
                $warehouses = Warehouse::where('status', 1)->get();
                foreach ($warehouses as $key => $value) {
                    if($value->id==3){
                        $price = [
                            'warehouse_id' => $value->id,
                            'price' => $request->price[$key],
                            'price_2' => $request->price_2[$key],
                            'offer_price' => $request->offer_price[$key],
                            'offer_price_2' => $request->offer_price_2[$key],
                            'offer_start_date' => $request->offer_start_date[$key],
                            'offer_start_date_2' => $request->offer_start_date_2[$key],
                            'offer_end_date' => $request->offer_end_date[$key],
                            'offer_end_date_2' => $request->offer_end_date_2[$key],
                            'tier_price_one' => $request->tier_price_one[$key],
                            'tier_quantity_one' => $request->tier_quantity_one[$key],
                            'tier_price_two' => $request->tier_price_two[$key],
                            'tier_quantity_two' => $request->tier_quantity_two[$key],
                            'tier_price_three' => $request->tier_price_three[$key],
                            'tier_quantity_three' => $request->tier_quantity_three[$key],
                            'special_price_sh' => $request->special_price_sh[$key]??null,
                            'special_price_eu' => $request->special_price_eu[$key]??null,
                            'special_price_start_date_sh' => $request->special_price_start_date_sh[$key]??null,
                            'special_price_end_date_sh' => $request->special_price_end_date_sh[$key]??null,
                            'special_price_start_date_eu' => $request->special_price_start_date_eu[$key]??null,
                            'special_price_end_date_eu' => $request->special_price_end_date_eu[$key]??null,
                        ];
                    }else{
                        $price = [
                            'warehouse_id' => $value->id,
                            'price' => $request->price[$key],
                            'price_2' => $request->price_2[$key],
                            'offer_price' => $request->offer_price[$key],
                            'offer_price_2' => $request->offer_price_2[$key],
                            'offer_start_date' => $request->offer_start_date[$key],
                            'offer_start_date_2' => $request->offer_start_date_2[$key],
                            'offer_end_date' => $request->offer_end_date[$key],
                            'offer_end_date_2' => $request->offer_end_date_2[$key],
                            'tier_price_one' => $request->tier_price_one[$key],
                            'tier_quantity_one' => $request->tier_quantity_one[$key],
                            'tier_price_two' => $request->tier_price_two[$key],
                            'tier_quantity_two' => $request->tier_quantity_two[$key],
                            'tier_price_three' => $request->tier_price_three[$key],
                            'tier_quantity_three' => $request->tier_quantity_three[$key],
                            'special_price_sh' => $request->special_price_sh[$key]??null,
                            'special_price_eu' => $request->special_price_eu[$key]??null,
                            'special_price_start_date_sh' => $request->special_price_start_date_sh[$key]??null,
                            'special_price_end_date_sh' => $request->special_price_end_date_sh[$key]??null,
                            'special_price_start_date_eu' => $request->special_price_start_date_eu[$key]??null,
                            'special_price_end_date_eu' => $request->special_price_end_date_eu[$key]??null,
                        ];
                    }

                    array_push($pp, $price);
                }
                $data['prices'] = $pp;

                //Log::info($data);
                $request->session()->put('product',  $data);
                break;

            case ('step_3'):
                $data = $sdata;
                $data['product_unit_id'] = $request->product_unit_id;
                $data['weight'] = $request->weight;
                $data['length'] = $request->length;
                $data['width'] = $request->width;
                $data['height'] = $request->height;
                $data['tax_rate'] = $request->tax_rate;
                $data['featured'] = $request->featured;
                $data['hsn_code'] = $request->hsn_code;

                $request->session()->put('product',  $data);
                // Log::info($sdata);
                break;

            default:
                $data = NULL;
        }

        print_r($sdata);
        // return $sdata;

    }

    public function store(Request $request, MeilisearchProductService $meilisearchProductService)
    {
        $sdata = $request->session()->get('product');

        if (!$sdata) {
            \Log::critical('PRODUCT STORE: session product empty', ['url' => $request->fullUrl()]);
            return redirect()->route('admin.products.index')->with('error', 'Session lost. Please re-enter the product.');
        }

        $required = ['product_type', 'name', 'sku', 'brand_id', 'prices', 'categories'];
        $missing = array_diff($required, array_keys($sdata));
        if ($missing) {
            \Log::critical('PRODUCT STORE: missing session keys', ['missing' => $missing, 'session' => $sdata]);
            return redirect()->route('admin.products.index')->with('error', 'Incomplete product data (' . implode(', ', $missing) . '). Please re-enter.');
        }

        $data = $sdata;
        $data['visibility'] = $request->visibility;
        $data['group_display_type'] = $request->group_display_type;
        $data['product_created_date'] = $request->product_created_date;
        $data['product_exp_date'] = $request->product_exp_date;
        $data['mfr_part_number'] = $request->mfr_part_number;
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

        $data['created_by'] = Auth::id();

        // manual, feature_image and image[] are all declared in
        // Product::$uploadFields and the form input names match those keys, so
        // HasS3Upload uploads them on save (and writes the `manual` column via
        // its 'column' config). The old local-disk + product_images write is
        // gone; readers fall back to those legacy rows only for products not
        // yet migrated to S3.


        if ($data['slug'] == null || $data['slug'] == '') {
            $data['slug'] = Str::slug($data['name']);
            $prd_slg = Product::where('slug', $data['slug'])->first();
            if ($prd_slg) {
                $data['slug'] = $data['sku'] . Str::slug($data['name']);
            }
        }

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
            'buy_with_point',
            'product_availability_id',
            'stock_avilability',
            'shipping_type',
            'flat_rate_value',
            'cost_price',
            'wholesale_price',
            'product_unit_id',
            'weight',
            'length',
            'width',
            'height',
            'tax_rate',
            'featured',
            'hsn_code',
            'visibility',
            'group_display_type',
            'product_created_date',
            'product_exp_date',
            'mfr_part_number',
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
            'status',
            'status_2',

        ]);
        $prices_data = [];
        $i = 1;
        //return $data['prices'];
        foreach (($data['prices'] ?? []) as $key => $value) {
            if ($i == 1) {
                $price = $value['price'] ?? 0;
                $price_2 = $value['price_2'] ?? 0;
                $offer_price = $value['offer_price'] ?? 0;
                $offer_price_2 = $value['offer_price_2'] ?? 0;
                $offer_start_date = $value['offer_start_date'] ?? 0;
                $offer_start_date_2 = $value['offer_start_date_2'] ?? 0;
                $offer_end_date = $value['offer_end_date'] ?? 0;
                $offer_end_date_2 = $value['offer_end_date_2'] ?? 0;
            }
            $price_data = [
                'warehouse_id' => $value['warehouse_id'] ?? null,
                'price' => $price,
                'price_2' => $price_2,
                'offer_price' => $offer_price,
                'offer_price_2' => $offer_price_2,
                'offer_start_date' => $offer_start_date,
                'offer_start_date_2' => $offer_start_date_2,
                'offer_end_date' => $offer_end_date,
                'offer_end_date_2' => $offer_end_date_2,
                'tier_price_one' => $value['tier_price_one'] ?? 0,
                'tier_quantity_one' => $value['tier_quantity_one'] ?? 0,
                'tier_price_two' => $value['tier_price_two'] ?? 0,
                'tier_quantity_two' => $value['tier_quantity_two'] ?? 0,
                'tier_price_three' => $value['tier_price_three'] ?? 0,
                'tier_quantity_three' => $value['tier_quantity_three'] ?? 0,
            ];
            array_push($prices_data, $price_data);
            $i++;
        }

        $categories = $data['categories'] ?? [];

        $brand = Brand::findOrFail($product['brand_id']);

        $saved_product = Product::create($product);

        $saved_product->categories()->attach($categories);
        $brand->categories()->attach($categories);

        $saved_product->productPrices()->createMany($prices_data);

        $meilisearchProductService->indexProduct($saved_product);
        $this->recordProductCreated($saved_product);

        // Log::info($data);
        $request->session()->forget('product');
        return redirect()->route('admin.products.index')->with('success', 'Product Created successfully!');

        // dd($data);
    }

    public function show(Request $request, $id)
    {
        $result = Product::with(['brand', 'unit', 'categories' => function ($query) {
            $query->with('parent');
        }, 'productImages' => function ($query) {
            $query->where('web_id', 1);
        }, 'productPrices' => function ($query) {
            $query->with(['warehouse' => function ($query) {
                $query->where('status', 1);
            }]);
        }, 'purchase_item'])->findOrFail($request->id);
        if ($result->purchase_item->sum('quantity') > 0) {
            $result->avg_cost = ceil($result->purchase_item->sum('total_cost') / $result->purchase_item->sum('quantity'));
        } else {
            $result->avg_cost = $result->cost_price;
        }
        $lastPurchase = PurchaseItem::where('product_id', $result->id)->latest('id')->first();
        $result->last_cost_price = $lastPurchase ? $lastPurchase->purchase_cost : $result->cost_price;


        $view = view('admin.pages.product.product_details_modal_body', compact('result'))->render();
        return response()->json(['html' => $view]);
    }


    public function edit(Request $request, $id)
    {
        if ($request->session()->has('product')) {
            $product = $request->session()->get('product');
        } else {
            $product = NULL;
        }

        $product = Product::with([
            'categories',
            'productPrices',
            'productImages' => function ($query) {
                $query->where('web_id', 1);
            },
            'brand'
        ])->findOrFail($id);

        $catgories = Category::with(['subcategories' => function ($query) {
            $query->with('subcategories');
        }, 'parent'])->orderBy('name', 'ASC')->whereNull('parent_id')->get();

        $brands = Brand::orderBy('brand_name', 'ASC')->get();
        $colors = ProductColor::orderBy('name', 'ASC')->get();
        $sizes = ProductSize::orderBy('name', 'ASC')->get();
        $m_countries = ManufactureCountry::all();
        $warehouses = Warehouse::where('status', 1)->orderBy('id', 'ASC')->get();
        $product_units = ProductUnit::orderBy('id', 'ASC')->get();
        $product_availability = ProductAvailability::orderBy('title', 'ASC')->get();

        return view('admin.pages.product.edit', compact(
            'product',
            'catgories',
            'brands',
            'colors',
            'sizes',
            'm_countries',
            'warehouses',
            'product_units',
            'product_availability'
        ));
    }


    public function update(Request $request, $id, MeilisearchProductService $meilisearchProductService)
    {
        $sdata = $request->session()->get('product');

        $product_model = Product::findOrFail($id);
        $beforeSnapshot = $this->productSnapshot($product_model);
        //print_r($product_model);exit;

        $data = $sdata;
        if(isset($sdata['nameeditcheck']) && $sdata['nameeditcheck']==1 && $sdata['nameeditcheck']!=''){
            $data['name'] = $sdata['name'];
        }else{
            $data['name'] = $product_model->name;
        }

        if(isset($sdata['skueditcheck']) && $sdata['skueditcheck']==1 && $sdata['skueditcheck']!=''){
            $data['sku'] = $sdata['sku'];
        }else{
            $data['sku'] = $product_model->sku;
        }
        $data['visibility'] = $request->visibility;
        $data['group_display_type'] = $request->group_display_type;
        $data['product_created_date'] = $request->product_created_date;
        $data['product_exp_date'] = $request->product_exp_date;
        $data['mfr_part_number'] = $request->mfr_part_number;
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

        // manual, feature_image and image[] are all declared in
        // Product::$uploadFields and the form input names match those keys, so
        // HasS3Upload uploads them on save (and writes the `manual` column via
        // its 'column' config). The old local-disk + product_images write is
        // gone; readers fall back to those legacy rows only for products not
        // yet migrated to S3.

        $product = Arr::only($data, [
            'product_type',
            'name',
            'sku',
            'brand_id',
            'product_size_id',
            'product_color_id',
            'manufacture_country_id',
            'top_selling',
            'stock_aleart',
            'buy_with_point',
            'product_availability_id',
            'stock_avilability',
            'shipping_type',
            'flat_rate_value',
            'wholesale_price',

            'product_unit_id',
            'weight',
            'length',
            'width',
            'height',
            'tax_rate',
            'featured',
            'hsn_code',

            'visibility',
            'group_display_type',
            'product_created_date',
            'product_exp_date',
            'mfr_part_number',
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

        $oldWholesalePrice = (int) $product_model->getOriginal('wholesale_price');
        $product_model->update($product);
        $newWholesalePrice = (int) ($product['wholesale_price'] ?? $oldWholesalePrice);

        if (isset($data['categories']) && $data['categories'] != []) {
            $brand = Brand::find($product['brand_id']);
            if (isset($brand) && $brand != []) {
                $brand->categories()->detach();
                $brand->categories()->attach($data['categories']);
            }
            if ($product_model) {
                $product_model->categories()->detach();
                $product_model->categories()->attach($data['categories']);
            }
        }
        $oldPriceWarehouse1 = $product_model->productPrices()
            ->where('warehouse_id', 1)
            ->value('price_2');

        if (isset($data['prices'])) {
            $existingPrices = $product_model->productPrices()
                ->withTrashed()
                ->orderBy('id')
                ->get()
                ->keyBy('warehouse_id');

            $pricesData = collect($data['prices'])->map(function ($price) use ($existingPrices) {
                $existing = $existingPrices[$price['warehouse_id']] ?? null;

                $price['quantity'] = $price['quantity'] ?? ($existing->quantity ?? 0);
                $price['price'] = $price['price'] ?? ($existing->price ?? 0);
                $price['price_2'] = $price['price_2'] ?? ($existing->price_2 ?? 0);
                $price['offer_price'] = $price['offer_price'] ?? ($existing->offer_price ?? 0);
                $price['offer_price_2'] = $price['offer_price_2'] ?? ($existing->offer_price_2 ?? 0);
                $price['tier_price_one'] = $price['tier_price_one'] ?? ($existing->tier_price_one ?? 0);
                $price['tier_quantity_one'] = $price['tier_quantity_one'] ?? ($existing->tier_quantity_one ?? 0);
                $price['tier_price_two'] = $price['tier_price_two'] ?? ($existing->tier_price_two ?? 0);
                $price['tier_quantity_two'] = $price['tier_quantity_two'] ?? ($existing->tier_quantity_two ?? 0);
                $price['tier_price_three'] = $price['tier_price_three'] ?? ($existing->tier_price_three ?? 0);
                $price['tier_quantity_three'] = $price['tier_quantity_three'] ?? ($existing->tier_quantity_three ?? 0);
                $price['offer_start_date'] = $price['offer_start_date'] ?? ($existing->offer_start_date ?? null);
                $price['offer_start_date_2'] = $price['offer_start_date_2'] ?? ($existing->offer_start_date_2 ?? null);
                $price['offer_end_date'] = $price['offer_end_date'] ?? ($existing->offer_end_date ?? null);
                $price['offer_end_date_2'] = $price['offer_end_date_2'] ?? ($existing->offer_end_date_2 ?? null);
                return $price;
            })->all();

            $newPriceWarehouse1 = collect($pricesData)
                ->firstWhere('warehouse_id', 1)['price_2'] ?? null;

            $product_model->productPrices()->forcedelete();
            $product_model->productPrices()->createMany($pricesData);
            if ($oldPriceWarehouse1 != $newPriceWarehouse1 || $oldWholesalePrice != $newWholesalePrice ) {
                Log::info('Reseller Notifications', [
                    'new Price'       => $newPriceWarehouse1
                ]);

                DB::table('product_update_notifications')->insert([
                    'product_id' => $product_model->id,
                    'sku' => $product_model->sku,
                    'name' => $product_model->name,
                    'mrp_price' => $newPriceWarehouse1,
                    'wholesale_price' => $newWholesalePrice,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        }

        if ($request->has('old_image_id') && is_array($request->old_image_id)) {
            foreach ($request->old_image_id as $key => $old_id) {
                $priority = isset($request->old_image_priority[$key]) ? $request->old_image_priority[$key] : 0;
                ProductImage::where('id', $old_id)->update(['priority' => $priority]);
            }
        }

        $meilisearchProductService->indexProduct($product_model);
        $this->recordProductUpdated($product_model, $beforeSnapshot);

        $request->session()->forget('product');
        return redirect()->route('admin.products.index')->with('info', 'Product Updated successfully!');
    }

    public function destroy($id, MeilisearchProductService $meilisearchProductService)
    {
        $product_on_purchase_item = PurchaseItem::where('product_id', $id)->first();
        $product_on_adjustment_item = QuantityAdjustmentItem::where('product_id', $id)->first();
        if ($product_on_purchase_item ||  $product_on_adjustment_item) {
            return redirect()->back()->with('error', 'Product can not be deleted as it has purchase attachment.');
        } else {
            $product_model = Product::findOrFail($id);
            $snapshot = $this->productSnapshot($product_model);
            $product_model->delete();
            $product_model->categories()->detach();
            $product_model->productPrices()->delete();
            $product_model->productImages()->delete();

            $meilisearchProductService->deleteProduct((int) $id);
            $this->recordProductDeleted($product_model, $snapshot);

            return redirect()->back()->with('error', 'Product Deleted successfully!');
        }
    }

    public function remove_product_image(Request $request)
    {
        if ($request->ajax()) {
            if ($request->has('file_id')) {
                $file = File::findOrFail($request->file_id);
                $product = $file->entity instanceof Product
                    ? $file->entity
                    : ($file->entity_type === Product::class ? Product::find($file->entity_id) : null);
                $oldImage = [
                    'file_id'      => $file->id,
                    'entity_field' => $file->entity_field,
                    's3_key'       => $file->s3_key,
                    'file_name'    => $file->file_name,
                ];
                $entityId = $file->entity_id ? (int) $file->entity_id : null;

                if ($file->entity) {
                    app(FileManagerServiceInterface::class)->deleteFileIds($file->entity, [$file->id]);
                } else {
                    Storage::disk($file->disk)->delete($file->s3_key);
                    $file->delete();
                }

                $this->recordProductImageDeleted($product, $oldImage, $entityId);

                return response()->json(['success' => true]);
            }

            $productImage = ProductImage::findOrFail($request->id);
            $product = Product::find($productImage->product_id);
            $oldImage = [
                'product_image_id' => $productImage->id,
                'image'            => $productImage->image,
                'is_default'       => $productImage->is_default,
            ];
            $productId = $productImage->product_id ? (int) $productImage->product_id : null;

            Storage::delete('public' . $productImage->image);
            Storage::delete('public' . $productImage->large_image);
            Storage::delete('public' . $productImage->image_thumb);
            Storage::delete('public' . $productImage->image_thumb2);

            $productImage->forcedelete();

            $this->recordProductImageDeleted($product, $oldImage, $productId);

            return response()->json($productImage);
        }
    }

    public function productPublish($id)
    {
        $product = Product::findOrFail($id);
        $oldStatus = (int) $product->status;
        $updateData = ['status' => 1, 'updated_by' => Auth::id()];
        if ($product->group_display_type === null) {
            $updateData['group_display_type'] = 0;
        }
        $product->update($updateData);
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
        $updateData = ['status_2' => 1, 'updated_by' => Auth::id()];
        if ($product->group_display_type === null) {
            $updateData['group_display_type'] = 0;
        }
        $product->update($updateData);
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

    /* product search result by product sku or name for sale or like that.. */
    public function search_product(Request $request)
    {
        $search_result = $request->term;
        $products = collect(); // Start with an empty collection
        $results = [];

        // First, check if there's a full match for the SKU
        $product = Product::select("id", "name", "sku")
            ->where('status', 1)
            ->whereIn('product_type', [1, 3])
            ->where('sku', $search_result)
            ->first();

        // If no full match, check for other conditions
        if (!$product && strlen($search_result) >= 5) {
            // Check if SKU contains the last 5 characters of the search result
            $products = Product::select("id", "name", "sku")
                ->where('status', 1)
                ->whereIn('product_type', [1, 3])
                ->where(function ($query) use ($search_result) {
                    $query->where('sku', 'like', '%' . substr($search_result, -5)) // Last 5 characters
                    ->orWhere('sku', 'like', '%' . $search_result . '-%'); // SKU with -1,-2, etc.
                })
                ->take(20)
                ->get();
        }

        // If no product yet, check if it's a name match
        if (!$product && $products->isEmpty()) {
            $products = Product::select("id", "name", "sku")
                ->where('status', 1)
                ->whereIn('product_type', [1, 3])
                ->where(function ($query) use ($search_result) {
                    $query->where('name', 'LIKE', "%$search_result%")
                        ->orWhere('sku', 'LIKE', "%$search_result%");
                })
                ->take(20)
                ->get();
        }

        // If we have a single product (from full match), return it
        if ($product) {
            $results[] = array('value' => $product->name, 'data' => $product->id, 'total_item' => 1);
        } elseif (!$products->isEmpty()) {
            // If multiple products, return the list
            $total_items = $products->count();
            foreach ($products as $product) {
                $results[] = array('value' => $product->sku . ' - ' . $product->name, 'data' => $product->id, 'total_item' => $total_items);
            }
        } else {
            // No products found
            $results[] = array('value' => "Product Not Found!", 'data' => 0, 'total_item' => 0);
        }

        return response()->json($results);
    }


    /* product search result by product sku or name for sale or like that.. */
    public function search_product_list(Request $request)
    {
        $products = [];
        $search_result = $request->term;

        $product = Product::select("id", "name")
            ->where('status', 1)
            ->where('product_type', 1)
            ->where('sku', $search_result)
            ->first();

        if ($product == '') {
            $product = Product::select("id", "name")
                ->where('status', 1)
                ->where('product_type', 3)
                ->where('sku', $search_result)
                ->first();
            if ($product == '') {
                $product = Product::select("id", "name")
                    ->where('status_2', 1)
                    ->where('product_type', 3)
                    ->where('sku', $search_result)
                    ->first();
            }
        }

        if ($product == '' || $product == null) {
            $products = Product::select("id", "name")
                ->where('status', 1)
                ->where('product_type', 1)
                ->where('name', 'LIKE', "%$search_result%")
                ->get();

            if ($products->isEmpty()) {
                $products = Product::select("id", "name")
                    ->where('status', 1)
                    ->where('product_type', 1)
                    ->where('sku', 'LIKE', "%$search_result%")
                    ->get();
            }
        }
        // return ($products);
        if ($product) {
            $results[] = array('value' => $product->name, 'data' => $product->id, 'total_item' => 1);
            return  response()->json($results);
        } elseif (!$products->isEmpty()) {
            $total_items = count($products);
            foreach ($products as $product) {
                $results[] = array('value' => $product->name, 'data' => $product->id, 'total_item' => $total_items);
            }
            return  response()->json($results);
        } else {
            $msg = "Product Not Found!";
            $results[] = array('value' =>  $msg, 'data' => 0, 'total_item' => 0);
            return response()->json($results);
        }
    }
    public function search_group_product(Request $request)
    {
        $products = [];
        $search_result = $request->term;

        $product = Product::select("id", "name")
            // ->where('status', 1)
            ->where('product_type', 2)
            ->where('sku', $search_result)
            ->first();

        if ($product == '' || $product == null) {
            $products = Product::select("id", "name")
                // ->where('status', 1)
                ->where('product_type', 2)
                ->where('name', 'LIKE', "%$search_result%")
                ->get();

            if ($products->isEmpty()) {
                $products = Product::select("id", "name")
                    // ->where('status', 1)
                    ->where('product_type', 2)
                    ->where('sku', 'LIKE', "%$search_result%")
                    ->get();
            }
        }
        // return ($products);
        if ($product) {
            $results[] = array('value' => $product->name, 'data' => $product->id, 'total_item' => 1);
            return  response()->json($results);
        } elseif (!$products->isEmpty()) {
            $total_items = count($products);
            foreach ($products as $product) {
                $results[] = array('value' => $product->name, 'data' => $product->id, 'total_item' => $total_items);
            }
            return  response()->json($results);
        } else {
            $msg = "Product Not Found!";
            $results[] = array('value' =>  $msg, 'data' => 0, 'total_item' => 0);
            return response()->json($results);
        }
    }

    public function search_combo_product(Request $request)
    {
        $products = [];
        $search_result = $request->term;

        $product = Product::select("id", "name")
            // ->where('status', 1)
            ->where('product_type', 3)
            ->where('sku', $search_result)
            ->first();

        if ($product == '' || $product == null) {
            $products = Product::select("id", "name")
                // ->where('status', 1)
                ->where('product_type', 3)
                ->where('name', 'LIKE', "%$search_result%")
                ->get();

            if ($products->isEmpty()) {
                $products = Product::select("id", "name")
                    // ->where('status', 1)
                    ->where('product_type', 3)
                    ->where('sku', 'LIKE', "%$search_result%")
                    ->get();
            }
        }
        // return ($products);
        if ($product) {
            $results[] = array('value' => $product->name, 'data' => $product->id, 'total_item' => 1);
            return  response()->json($results);
        } elseif (!$products->isEmpty()) {
            $total_items = count($products);
            foreach ($products as $product) {
                $results[] = array('value' => $product->name, 'data' => $product->id, 'total_item' => $total_items);
            }
            return  response()->json($results);
        } else {
            $msg = "Product Not Found!";
            $results[] = array('value' =>  $msg, 'data' => 0, 'total_item' => 0);
            return response()->json($results);
        }
    }

    /* product search result by product sku or name for purchase or like that.. */
    public function search_product_for_purchase(Request $request)
    {
        $products = [];
        $search_result = $request->term;

        $productTypes = [1, 3];
        if ($request->boolean('include_medicine')) {
            $productTypes[] = 4;
        }

        $product = Product::select("id", "name")
            // ->where('status', 1)
            ->whereIn('product_type', $productTypes)
            ->where('sku', $search_result)
            ->first();

        if ($product == '' || $product == null) {
            $products = Product::select("id", "name")
                // ->where('status', 1)
                ->whereIn('product_type', $productTypes)
                ->where('sku', 'LIKE', "%$search_result%")
                ->take(20)
                ->get();

            if ($products->isEmpty()) {
                $products = Product::select("id", "name")
                    // ->where('status', 1)
                    ->whereIn('product_type', $productTypes)
                    ->where('name', 'LIKE', "%$search_result%")
                    ->take(20)
                    ->get();
            }
        }

        // return ($products);
        if ($product) {
            $results[] = array('value' => $product->name, 'data' => $product->id, 'total_item' => 1);
            return  response()->json($results);
        } elseif (!$products->isEmpty()) {
            $total_items = count($products);
            foreach ($products as $product) {
                $results[] = array('value' => $product->name, 'data' => $product->id, 'total_item' => $total_items);
            }
            return  response()->json($results);
        } else {
            $msg = "Product Not Found!";
            $results[] = array('value' =>  $msg, 'data' => 0, 'total_item' => 0);
            return response()->json($results);
        }
    }


    public function search_product_details(Request $request)
    {
        $product_id = $request->id;
        $warehouse_id = $request->warehouse_id;
        $web_id = $request->web_id;
        $sale_quantity = $request->sale_quantity;
        $customer_id = $request->customer_id;
        $sale_price = $request->sale_price;
        $type = $request->type;

        $product_details = Product::join('product_prices', 'product_prices.product_id', '=', 'products.id')
            ->where('products.id', $product_id)
            ->where('product_prices.warehouse_id', $warehouse_id)
            ->where('product_prices.quantity', '>', 0)
            ->whereNull('product_prices.deleted_at')
            ->first();

        if ($product_details) {
            $cart_product_list = $request->session()->get('cart_product_list', []);

            $product_found = false;

            foreach ($cart_product_list as &$item) {
                if ($item['product_id'] == $product_id && $item['warehouse_id'] == $warehouse_id) {
                    $product_found = true;

                    // Update quantity or price
                    if ($type == 1) {
                        $item['sale_quantity'] += $sale_quantity;
                    } elseif ($type == 2) {
                        $item['sale_quantity'] = $sale_quantity;
                    } elseif ($type == 3) {
                        $item['sale_price'] = $sale_price;
                        $item['adminsaleing_price'] = $sale_price;
                        $item['offer_price'] = 0; // Disable offer price
                    }

                    // Update tier-based sale price
                    if ($type != 3) {
                        if ($web_id == 2) {
                            $item['sale_price'] = $this->getTierPrice($product_details, $item['sale_quantity'], true);
                        } else {
                            $item['sale_price'] = $this->getTierPrice($product_details, $item['sale_quantity'], false);
                        }
                    }
                    break;
                }
            }

            // Add product to cart if not found
            if (!$product_found) {
                $product_details['last_sl'] = $cart_product_list ? count($cart_product_list) : 0;
                //$new_product['last_sl'] = $cart_product_list ? count($cart_product_list) : 0;
                $order_warehouse_customer = $request->session()->get('order_warehouse_customer');
                if (!$order_warehouse_customer) {
                    $order_warehouse_customers = array(

                        "warehouse_id" => $warehouse_id,
                        "customer_id" => $customer_id,
                        "web_id" =>  $web_id ?? '',

                    );
                    $request->session()->put('order_warehouse_customer', $order_warehouse_customers);
                }
                $new_product = $this->prepareProductData($product_details, $sale_quantity, $sale_price, $web_id, $type, $customer_id, $warehouse_id);
                $cart_product_list[] = $new_product;

                $request->session()->put('cart_product_list', $cart_product_list);
                return response()->json($new_product);
            }else{
                $item['last_sl'] = $cart_product_list ? count($cart_product_list) : 0;
                $request->session()->put('cart_product_list', $cart_product_list);
                return response()->json($item);

            }

        } else {
            return response()->json(['msg' => "Quantity not found!", 'data' => 0]);
        }
    }

    private function prepareProductData($product_details, $sale_quantity, $sale_price, $web_id, $type, $customer_id, $warehouse_id)
    {
        //$is_web_2 = ($web_id == 2);
        $is_web_2 = ($web_id === 2 || $web_id === "2");
        if ($warehouse_id == 1) {

            $sales_price = $type == 3 ? $sale_price : ($is_web_2 ? $product_details->offer_price_2 : $product_details->offer_price);

            $offer_price = $type == 3 ? 0 : ($is_web_2 ? $product_details->offer_price_2 : $product_details->offer_price);
            $price=$is_web_2 ? $product_details->price_2 : $product_details->price;
            $last_cost_price = $product_details->last_cost_price;
        } else {

            $price = 0;//$product_details->price;
            $sales_price = 0;//$product_details->price;
            $offer_price = 0;//$product_details->offer_price;
            $last_cost_price = $product_details->last_cost_price;
        }


        return [
            "product_id" => $product_details->product_id,
            "warehouse_id" => $product_details->warehouse_id,
            "name" => $product_details->name,
            "brand_id" => $product_details->brand_id,
            "sku" => $product_details->sku,
            "product_type" => $product_details->product_type,
            "product_size_id" => $product_details->product_size_id,
            "product_color_id" => $product_details->product_color_id,
            "cost_price" => $product_details->cost_price,
            "last_cost_price" => $last_cost_price,
            "price" => $price,
            "unit_price" => $is_web_2 ? $product_details->price_2 : $product_details->price,
            "sale_price" => $sales_price,
            "adminsaleing_price" => $type == 3 ? $sale_price : 0,
            "offer_price" => $offer_price,
            "quantity" => $product_details->quantity,
            "sale_quantity" => $sale_quantity,
            "tax_rate" => $product_details->tax_rate,
            "offer_start_date" => $is_web_2 ? $product_details->offer_start_date_2 : $product_details->offer_start_date,
            "offer_end_date" => $is_web_2 ? $product_details->offer_end_date_2 : $product_details->offer_end_date,
            "customer_id" => $customer_id,
            "last_sl" => $product_details->last_sl,
        ];
    }







    /**
     * Get tier price based on the quantity.
     */
    private function getTierPrice($product_details, $quantity, $is_web_2)
    {
        if ($is_web_2) {
            if ($quantity >= $product_details->tier_quantity_three_2 && $product_details->tier_quantity_three_2 > 0) {
                return $product_details->tier_price_three_2;
            } elseif ($quantity >= $product_details->tier_quantity_two_2 && $product_details->tier_quantity_two_2 > 0) {
                return $product_details->tier_price_two_2;
            } elseif ($quantity >= $product_details->tier_quantity_one_2 && $product_details->tier_quantity_one_2 > 0) {
                return $product_details->tier_price_one_2;
            }
            return $product_details->price_2;
        } else {
            if ($quantity >= $product_details->tier_quantity_three && $product_details->tier_quantity_three > 0) {
                return $product_details->tier_price_three;
            } elseif ($quantity >= $product_details->tier_quantity_two && $product_details->tier_quantity_two > 0) {
                return $product_details->tier_price_two;
            } elseif ($quantity >= $product_details->tier_quantity_one && $product_details->tier_quantity_one > 0) {
                return $product_details->tier_price_one;
            }
            return $product_details->price;
        }
    }


    public function search_purchase_product_details(Request $request)
    {
        $product_id = $request->id;
        $warehouse_id = $request->warehouse_id;
        $sale_quantity = $request->sale_quantity;
        $customer_id = $request->customer_id;
        $product_details = Product::join('product_prices', 'product_prices.product_id', '=', 'products.id')
            ->where('products.id', $product_id)->where('product_prices.warehouse_id', $warehouse_id)
            ->where('product_prices.quantity', '>', 0)->first();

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
                if (strtotime($product_details->offer_start_date)  <= now() && strtotime($product_details->offer_end_date) >= now()) {
                    $offer_price = $product_details->offer_price;
                } else {
                    $offer_price = 0;
                }
                $cart_product_list[] = array(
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
                    "sale_price" => $request->sale_price,
                    "offer_price" =>  $offer_price,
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

                    if ($cart_product_list_pp[$key]['product_id'] == $product_id && $cart_product_list_pp[$key]['warehouse_id'] == $warehouse_id) {
                        if ($product_details->tier_quantity_three <= $sale_quantity && $product_details->tier_quantity_three != 0) {
                            $sale_price = $product_details->tier_price_three;
                        } elseif ($product_details->tier_quantity_two <= $sale_quantity && $product_details->tier_quantity_two != 0) {
                            $sale_price = $product_details->tier_price_two;
                        } elseif ($product_details->tier_quantity_one <= $sale_quantity && $product_details->tier_quantity_one != 0) {
                            $sale_price = $product_details->tier_price_one;
                        } elseif ($product_details->offer_price > 0) {
                            $sale_price = $product_details->offer_price;
                        } else {
                            $sale_price = $product_details->price;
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
                            "sale_price" => $request->sale_price,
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
                            "product_id" => $cart_product_list_pp[$key]['product_id'],
                            "warehouse_id" => $cart_product_list_pp[$key]['warehouse_id'],
                            "brand_id" => $cart_product_list_pp[$key]['brand_id'],
                            "sku" => $cart_product_list_pp[$key]['sku'],
                            "product_type" => $cart_product_list_pp[$key]['product_type'],
                            "product_size_id" => $cart_product_list_pp[$key]['product_size_id'],
                            "product_color_id" => $cart_product_list_pp[$key]['product_color_id'],
                            "cost_price" => $cart_product_list_pp[$key]['cost_price'],
                            "name" => $cart_product_list_pp[$key]['name'],
                            "price" => $cart_product_list_pp[$key]['price'],
                            "sale_price" => $request->sale_price,
                            "offer_price" => $cart_product_list_pp[$key]['offer_price'],
                            "quantity" => $cart_product_list_pp[$key]['quantity'],
                            "sale_quantity" => $cart_product_list_pp[$key]['sale_quantity'],
                            "tax_rate" => $cart_product_list_pp[$key]['tax_rate'],
                            "offer_start_date" => $cart_product_list_pp[$key]['offer_start_date'],
                            "offer_end_date" => $cart_product_list_pp[$key]['offer_end_date'],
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
                        "sale_price" => $request->sale_price,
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
            $request->session()->forget('order_warehouse_customer');
            $request->session()->forget('cart_product_list');

            $msg = ['msg' => "Quantity not found!", 'data' => 0];
            return response()->json($msg);
        }
    }

    /* for product all details with tabing */


    public function all_details(Request $request, $id)
    {
        $data['product'] = Product::with(['brand', 'unit', 'categories' => function ($query) {
            $query->with('parent');
        }, 'productPrices' => function ($query) {
            $query->with('warehouse');
        }])
        ->withSum('purchase_item as total_purchase_quantity', 'quantity')
        ->withSum('purchase_item as total_purchase_cost', 'total_cost')
        ->find($id);

        if ($data['product']->total_purchase_quantity > 0) {
            $data['product']->avg_cost = ceil($data['product']->total_purchase_cost / $data['product']->total_purchase_quantity);
        } else {
            $data['product']->avg_cost = $data['product']->cost_price;
        }
        $request->session()->put('sales', $data['product']);

        $data['last_purchase'] = PurchaseItem::where('product_id', $data['product']->id)->latest('id')->first();
        $data['last_purchase_cost'] = $data['last_purchase'] ? $data['last_purchase']->purchase_cost : $data['product']->last_purchase_cost;

        $data['sales'] = ProductOrderItem::orderBy('id', 'DESC')
            ->with(['order' => function ($query) {
                $query->with(['warehouse', 'customer', 'user']);
            }])
            ->where('product_id', $id)
            ->where('deleted_at', NULL)
            ->paginate(50, ['*'], 'sales');

        $data['purchase'] = PurchaseItem::orderBy('purchase_id', 'DESC')
            ->with('purchase', 'warehouse')
            ->where('product_id', $id)
            ->where('deleted_at', NULL)
            ->paginate(50, ['*'], 'purchase');

        $data['purchase_return'] = PurchaseReturnItem::orderBy('id', 'DESC')
            ->with('purchase_return', 'warehouse')
            ->where('product_id', $id)
            ->where('deleted_at', NULL)
            ->paginate(50, ['*'], 'purchase_return');

        $data['return'] = ProductReturnItem::orderBy('id', 'DESC')
            ->with('product_return', 'customer', 'biller')
            ->where('product_id', $id)
            ->where('deleted_at', NULL)
            ->paginate(50, ['*'], 'return');

        $data['transfer'] = TransferItem::orderBy('id', 'DESC')
            ->with(['transfer' => function ($q) {
                $q->with(['warehouse', 'toWarehouse']);
            }])
            ->where('product_id', $id)
            ->where('deleted_at', NULL)
            ->paginate(50, ['*'], 'transfer');

        $data['quotations'] = QuotationItem::orderBy('id', 'DESC')
            ->with(['quotation' => function ($query) {
                $query->with('biller', 'customer');
            }])
            ->where('product_id', $id)
            ->where('deleted_at', NULL)
            ->paginate(50, ['*'], 'quotations');

        $data['quantity_adjustment'] = QuantityAdjustmentItem::orderBy('id', 'DESC')
            ->with(['product', 'quantity_adjustment' => function ($query) {
                $query->with('user', 'warehouse');
            }])
            ->where('product_id', $id)
            ->where('deleted_at', NULL)
            ->paginate(50, ['*'], 'quantity_adjustment');

        $comboProductId = ComboProduct::where('product_id', $id)->get()->pluck('combo_product_id');

        $data['ComboSales'] = ProductOrderItem::orderBy('id', 'DESC')
            ->with(['order' => function ($query) {
                $query->with(['warehouse', 'customer', 'user']);
            }])
            ->whereIn('product_id', $comboProductId)
            ->paginate(50, ['*'], 'combosales');

        return view('admin.pages.product.all-details', compact('data'));
    }


    public function product_details_pdf($id)
    {
        $data['product'] = Product::with(['brand', 'unit', 'categories' => function ($query) {
            $query->with('parent');
        }, 'productPrices' => function ($query) {
            $query->with('warehouse');
        }, 'purchase_item'])->find($id);

        if ($data['product']->purchase_item->sum('quantity') > 0) {
            $data['product']->avg_cost = ceil($data['product']->purchase_item->sum('total_cost') / $data['product']->purchase_item->sum('quantity'));
        } else {
            $data['product']->avg_cost = $data['product']->cost_price;
        }
        view()->share('data', $data);
        $pdf = PDF::loadView('admin.pages.product.product-details-pdf', $data);
        return $pdf->download($data['product']->sku . '.pdf');
    }

    public function product_sales_pdf(Request $request)
    {
        $data = $request->session()->get('sales');
		//return $data;
        view()->share('data', $data);
        $pdf = PDF::loadView('admin.pages.product.product-sales-pdf', $data);
        return $pdf->download('Product-Sale-Report.pdf');
    }
    public function product_sales_excel(Request $request)
    {
       $product = $request->session()->get('sales');
	   //return $data->id;
	   $data = ProductOrderItem::orderBy('id', 'DESC')
            ->with(['order' => function ($query) {
                $query->with(['warehouse', 'customer', 'user']);
            }])
            ->where('product_id', $product->id)
            ->where('deleted_at', NULL)->get();
		return $data;
        $exl = Excel::download(new ProductSalesReportExport($data), 'Product-Sales-Report.xlsx');
        ob_end_clean();
        return $exl;
    }
    public function product_return_pdf(Request $request)
    {
        //$data = $request->session()->get('return');
		$sales = ProductOrderItem::orderBy('id', 'DESC')
            ->with(['order' => function ($query) {
                $query->with(['warehouse', 'customer', 'user']);
            }])
            ->where('product_id', $id)
            ->where('deleted_at', NULL)->get();
		return $sales;
        view()->share('data', $sales);
        $pdf = PDF::loadView('admin.pages.product.product-return-pdf', $sales);
        return $pdf->download('Product-Return-Report.pdf');
    }
    public function product_return_excel(Request $request)
    {
        $data = $request->session()->get('return');
        $exl = Excel::download(new ProductReturnReportExport($data), 'Product-Return-Report.xlsx');
        ob_end_clean();
        return $exl;
    }
    public function product_purchase_pdf(Request $request)
    {
        $data = $request->session()->get('purchase');
        view()->share('data', $data);
        $pdf = PDF::loadView('admin.pages.product.product-purchase-pdf', $data);
        return $pdf->download('Product-Purchase-Report.pdf');
    }
    public function product_purchase_excel(Request $request)
    {
        $data = $request->session()->get('purchase');
        $exl = Excel::download(new ProductPurchaseReportExport($data), 'Product-Purchase-Report.xlsx');
        ob_end_clean();
        return $exl;
    }
    public function product_purchase_return_pdf(Request $request)
    {
        $data = $request->session()->get('purchase_return');
        view()->share('data', $data);
        $pdf = PDF::loadView('admin.pages.product.product-purchase-return-pdf', $data);
        return $pdf->download('Product-Purchase-Return-Report.pdf');
    }
    public function product_purchase_return_excel(Request $request)
    {
        $data = $request->session()->get('purchase_return');
        $exl = Excel::download(new ProductPurchaseReturnReportExport($data), 'Product-Purchase-Return-Report.xlsx');
        ob_end_clean();
        return $exl;
    }
    public function product_tranfer_pdf(Request $request)
    {
        $data = $request->session()->get('transfer');
        view()->share('data', $data);
        $pdf = PDF::loadView('admin.pages.product.product-transfer-pdf', $data);
        return $pdf->download('Product-Transfer-Report.pdf');
    }
    public function product_tranfer_excel(Request $request)
    {
        $data = $request->session()->get('transfer');
        $exl = Excel::download(new ProductTransferReportExport($data), 'Product-Transfer-Report.xlsx');
        ob_end_clean();
        return $exl;
    }
    public function product_quatation_pdf(Request $request)
    {
        $data = $request->session()->get('quotations');
        view()->share('data', $data);
        $pdf = PDF::loadView('admin.pages.product.product-quotation-pdf', $data);
        return $pdf->download('Product-Quotation-Report.pdf');
    }
    public function product_quatation_excel(Request $request)
    {
        $data = $request->session()->get('quotations');
        $exl = Excel::download(new ProductQuatationReportExport($data), 'Product-Quotation-Report.xlsx');
        ob_end_clean();
        return $exl;
    }
    public function product_quantity_adjustment_pdf(Request $request)
    {
        $data = $request->session()->get('quantity_adjustment');
        view()->share('data', $data);
        $pdf = PDF::loadView('admin.pages.product.product-quantity-adjustment-pdf', $data);
        return $pdf->download('Product-Quantity-Adjustment-Report.pdf');
    }
    public function product_quantity_adjustment_excel(Request $request)
    {
        $data = $request->session()->get('quantity_adjustment');
        $exl = Excel::download(new ProductQuantityAdjustmentReportExport($data), 'Product-Quantity-Adjustment-Report.xlsx');
        ob_end_clean();
        return $exl;
    }

    /* following methods are import products by csv  */
    public function importView(Request $request)
    {
        return view('admin.pages.product.importFile');
    }

    public function importProduct(Request $request)
    {
        // return $request->file('product_file');
        Excel::import(new ImportProduct, $request->file('product_file')->store('files'));
        return redirect()->route('admin.products.index')
            ->with('success', 'Product Imported Successfully!');
    }

       public function newSearchProduct(Request $request)
    {
        $search_result = $request->term;
		$products = collect(); // Start with an empty collection
		$results = [];

		// First, check if there's a full match for the SKU
		$product = Product::select("id", "name", "sku")
			->withSum(['productPrices as total_stock' => function($query) {
				$query->where('warehouse_id', 1)->whereNull('deleted_at');
			}], 'quantity')
			->with(['productPrices' => function($query) {
                $query->where('warehouse_id', 1)->whereNull('deleted_at');
            }])
			->where('status', 1)
			->whereIn('product_type', [1,3])
			->where('sku', $search_result)
			->first();

		// If no full match, check for other conditions
		if (!$product && strlen($search_result) >= 5) {
			// Check if SKU contains the last 5 characters of the search result
			$products = Product::select("id", "name", "sku")
				->withSum(['productPrices as total_stock' => function($query) {
					$query->where('warehouse_id', 1)->whereNull('deleted_at');
				}], 'quantity')
				->with(['productPrices' => function($query) {
                    $query->where('warehouse_id', 1)->whereNull('deleted_at');
                }])
				->where('status', 1)
				->whereIn('product_type', [1,3])
				->where(function ($query) use ($search_result) {
					$query->where('sku', 'like', '%' . substr($search_result, -5)) // Last 5 characters
						  ->orWhere('sku', 'like', '%' . $search_result . '-%'); // SKU with -1,-2, etc.
				})
				->get();
		}

		// If no product yet, check if it's a name match
		if (!$product && $products->isEmpty()) {
			$products = Product::select("id", "name", "sku")
				->withSum(['productPrices as total_stock' => function($query) {
					$query->where('warehouse_id', 1)->whereNull('deleted_at');
				}], 'quantity')
				->with(['productPrices' => function($query) {
                    $query->where('warehouse_id', 1)->whereNull('deleted_at');
                }])
				->where('status', 1)
				->whereIn('product_type', [1,3])
				->where(function($query) use ($search_result) {
					$query->where('name', 'LIKE', "%$search_result%")
						  ->orWhere('sku', 'LIKE', "%$search_result%");
				})
				->get();
		}

		// If we have a single product (from full match), return it
		if ($product) {
			$results[] = array(
				'value' => $product->sku . ' - ' . $product->name . ' [Stock: ' . ($product->total_stock ?? 0) . ']',
				'data' => $product->id,
				'total_item' => 1,
				'id' => $product->id,
				'sku' => $product->sku,
				'name' => $product->name,
				'quantity' => $product->total_stock,
				'sale_price' => $product->productPrices->first()->price_2 ?? 0,
                'special_price_eu' => $product->productPrices->first()->special_price_eu ?? 0,
			);
		} elseif (!$products->isEmpty()) {
			// If multiple products, return the list
			$total_items = $products->count();
			foreach ($products as $product) {
				$results[] = array(
					'value' => $product->sku . ' - ' . $product->name . ' [Stock: ' . ($product->total_stock ?? 0) . ']',
					'data' => $product->id,
					'total_item' => $total_items,
					'id' => $product->id,
					'sku' => $product->sku,
					'name' => $product->name,
					'quantity' => $product->total_stock,
					'sale_price' => $product->productPrices->first()->price_2 ?? 0,
                    'special_price_eu' => $product->productPrices->first()->special_price_eu ?? 0,
				);
			}
		} else {
			// No products found
			$results[] = array('value' => "Product Not Found!", 'data' => 0, 'total_item' => 0);
		}

		return response()->json($results);
    }

    public function getProductsByDiscountPercentage(Request $request)
    {
        $percentage = $request->percentage;
        if (!$percentage || !is_numeric($percentage)) {
            return response()->json([]);
        }

        $discountMultiplier = (100 - $percentage) / 100;

        $products = Product::select("id", "name", "sku")
            ->where('status', 1)
            ->whereIn('product_type', [1, 3])
            ->whereHas('productPrices', function ($query) use ($discountMultiplier) {
                $query->where('warehouse_id', 1)
                    ->where('quantity', '>', 0)
                    ->whereNotNull('offer_price_2')
                    ->where('offer_price_2', '>', 0)
                    ->whereNotNull('price_2')
                    ->where('price_2', '>', 0)
                    ->whereRaw('offer_price_2 <= (price_2 * ?)', [$discountMultiplier]);
            })
            ->with(['productPrices' => function ($query) {
                $query->where('warehouse_id', 1)->whereNull('deleted_at');
            }])
            ->get();

        $results = [];
        foreach ($products as $product) {
            $price = $product->productPrices->first();
            if ($price && $price->quantity > 0) {
                $results[] = [
                    'id' => $product->id,
                    'name' => $product->name,
                    'sku' => $product->sku,
                    'quantity' => $price->quantity,
                    'sale_price' => $price->price_2,
                    'special_price_eu' => $price->offer_price_2,
                ];
            }
        }

        return response()->json($results);
    }
}
