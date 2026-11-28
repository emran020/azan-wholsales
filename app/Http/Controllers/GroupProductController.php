<?php

namespace App\Http\Controllers;

use App\Models\Brand;
use App\Services\MeilisearchProductService;
use App\Models\Category;
use App\Models\GroupProduct;
use App\Models\ManufactureCountry;
use App\Models\Product;
use App\Models\ProductAvailability;
use App\Models\ProductColor;
use App\Models\ProductPrice;
use App\Models\ProductSize;
use App\Models\ProductUnit;
use App\Models\Warehouse;
use App\Services\ActivityLog\RecordActivityLog;
use App\Traits\RecordsProductActivity;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\Request;

class GroupProductController extends Controller
{
    use RecordsProductActivity;

    private readonly ?RecordActivityLog $recordActivity;

    function __construct(?RecordActivityLog $recordActivity = null)
    {
        $this->recordActivity = $this->resolveRecordActivity($recordActivity);
        $this->middleware('permission:group-products-list|group-products-create|group-products-edit|group-products-delete', ['only' => ['index', 'show']]);
        $this->middleware('permission:group-products-create', ['only' => ['create', 'store']]);
        $this->middleware('permission:group-products-edit', ['only' => ['edit', 'update']]);
        $this->middleware('permission:group-products-delete', ['only' => ['destroy']]);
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
            ->where('product_type', 2)
            ->withFilters($keyword)
            ->paginate($per_page)
            ->withQueryString();
        return view('admin.pages.product.group-products', compact('products', 'per_page', 'keyword'));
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

        $singleProducts = Product::select(['id', 'sku', 'name', 'brand_id', 'product_color_id', 'product_size_id'])
            ->with('brand', 'productColor', 'productSize')
            ->orderBy('id', 'DESC')
            ->whereIn('product_type', [1, 4])
            ->limit(25)
            ->get();
        $brands = Brand::orderBy('brand_name', 'ASC')->get();
        $colors = ProductColor::orderBy('name', 'ASC')->get();
        $sizes = ProductSize::orderBy('name', 'ASC')->get();
        $m_countries = ManufactureCountry::all();
        $warehouses = Warehouse::orderBy('id', 'ASC')->get();
        $product_units = ProductUnit::orderBy('name', 'ASC')->get();
        $product_availability = ProductAvailability::orderBy('title', 'ASC')->get();

        return view('admin.pages.product.create-group-product', compact(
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
                // $warehouses = Warehouse::all();
                foreach ($request->warehouse_id as $key => $value) {
                    $price = [
                        'warehouse_id' => $request->warehouse_id[$key],
                        'price' => 0,
                        'offer_price' => 0,
                        'quantity' => 0,
                        'offer_start_date' => NULL,
                        'offer_end_date' => NULL,
                        'tier_price_one' => $request->tier_price_one[$key],
                        'tier_quantity_one' => $request->tier_quantity_one[$key],
                        'tier_price_two' => $request->tier_price_two[$key],
                        'tier_quantity_two' => $request->tier_quantity_two[$key],
                        'tier_price_three' => $request->tier_price_three[$key],
                        'tier_quantity_three' => $request->tier_quantity_three[$key],
                    ];
                    array_push($g_pp, $price);
                }
                $data['prices'] = $g_pp;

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

        $saved_product->groupProducts()->createMany($data['product_id']);
        $saved_product->productPrices()->createMany($data['prices']);

        $meilisearchProductService->indexProduct($saved_product);
        $this->recordProductCreated($saved_product);

        // Log::info($data);
        $request->session()->forget('product');
        return redirect()->route('admin.group-products.index')->with('success', 'Group Product Insert successfully!');
    }


    public function show($id)
    {
        $data['product_details'] = Product::with([
            'productImages',
            'categories' => function ($q) {
                $q->with('parent');
            },
            'brand',
            'productColor',
            'productSize',
            'unit',
            'groupProducts' => function ($q) {
                $q->with(['product' => function ($q) {
                    $q->with('brand', 'productPrices');
                }]);
            }
        ])->findOrFail($id);

        $group_product_id = GroupProduct::where('group_product_id', $id)->pluck('product_id')->toArray();
        $data['min_price'] = ProductPrice::whereIn('product_id', $group_product_id)
            ->min('price');
        $data['max_price'] = ProductPrice::whereIn('product_id', $group_product_id)
            ->max('price');


        return view('admin.pages.product.group-product-details', compact('data'));
    }


    public function edit(Request $request, $id)
    {
        if ($request->session()->has('product')) {
            $product = $request->session()->get('product');
        } else {
            $product = NULL;
        }

        $product = Product::with(['categories', 'productPrices', 'groupProducts'])->findOrFail($id);

        $catgories = Category::with(['subcategories' => function ($query) {
            $query->with('subcategories');
        }, 'parent'])->orderBy('name', 'ASC')->whereNull('parent_id')->get();

        $selectedSingleProductIds = $product->groupProducts
            ->pluck('product_id')
            ->filter()
            ->unique()
            ->values()
            ->all();

        $singleProducts = !empty($selectedSingleProductIds)
            ? Product::select(['id', 'sku', 'name'])
                ->whereIn('id', $selectedSingleProductIds)
                ->get()
            : collect();
        $brands = Brand::orderBy('brand_name', 'ASC')->get();
        $colors = ProductColor::orderBy('name', 'ASC')->get();
        $sizes = ProductSize::orderBy('name', 'ASC')->get();
        $m_countries = ManufactureCountry::all();
        $warehouses = Warehouse::orderBy('id', 'ASC')->get();
        $product_units = ProductUnit::orderBy('name', 'ASC')->get();
        $product_availability = ProductAvailability::orderBy('title', 'ASC')->get();

        return view('admin.pages.product.edit-group-product', compact(
            'product',
            'catgories',
            'brands',
            'singleProducts',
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
        $brand = Brand::findOrFail($product['brand_id']);
        $product_model->update($product);

        if ($data['categories'] != []) {

            $brand->categories()->detach();
            $brand->categories()->attach($data['categories']);

            $product_model->categories()->detach();
            $product_model->categories()->attach($data['categories']);
        }

        $product_model->groupProducts()->delete();
        $product_model->groupProducts()->createMany($data['product_id']);

        $product_model->productPrices()->delete();
        $product_model->productPrices()->createMany($data['prices']);

        $meilisearchProductService->indexProduct($product_model);
        $this->recordProductUpdated($product_model, $beforeSnapshot);

        // Log::info($data);
        $request->session()->forget('product');
        return redirect()->route('admin.group-products.index')->with('info', 'Product Updated successfully!');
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
        $product_model->groupProducts()->delete();

        $meilisearchProductService->deleteProduct((int) $id);
        $this->recordProductDeleted($product_model, $snapshot);

        return redirect()->back()->with('error', 'Product Deleted successfully!');
    }


    public function getSingleProducts(Request $request)
    {
        $query = Product::select(['id', 'sku', 'name', 'brand_id', 'product_color_id', 'product_size_id'])
            ->with('brand', 'productColor', 'productSize')
            ->whereIn('product_type', [1, 4]);

        $isLegacy = $request->has('sEcho');

        $search = $isLegacy ? $request->input('sSearch') : $request->input('search.value');
        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('sku', 'LIKE', "%{$search}%")
                    ->orWhere('name', 'LIKE', "%{$search}%");
            });
        }

        $recordsTotal = (clone $query)->count();
        $recordsFiltered = $recordsTotal;

        if ($isLegacy) {
            $orderDir = $request->input('sSortDir_0', 'desc') === 'asc' ? 'asc' : 'desc';
            $orderColumn = (int) $request->input('iSortCol_0', 2);
            $length = (int) $request->input('iDisplayLength', 25);
            $start = (int) $request->input('iDisplayStart', 0);
        } else {
            $orderDir = $request->input('order.0.dir', 'desc') === 'asc' ? 'asc' : 'desc';
            $orderColumn = (int) $request->input('order.0.column', 2);
            $length = (int) $request->input('length', 25);
            $start = (int) $request->input('start', 0);
        }

        if ($orderColumn === 1) {
            $query->orderBy('sku', $orderDir);
        } else {
            $query->orderBy('name', $orderDir);
        }

        if ($length > 0) {
            $query->offset($start)->limit($length);
        }

        $products = $query->get();

        $rows = $products->map(function ($product) {
            return [
                '<input type="checkbox" class="product-check skip" value="' . $product->id . '" data-sku="' . htmlspecialchars($product->sku, ENT_QUOTES) . '" data-name="' . htmlspecialchars($product->name, ENT_QUOTES) . '">',
                $product->sku,
                $product->name,
                $product->productColor ? $product->productColor->name : '',
                $product->productSize ? $product->productSize->name : '',
                $product->brand ? $product->brand->brand_name : '',
            ];
        });

        if ($isLegacy) {
            return response()->json([
                'sEcho'                => (int) $request->input('sEcho'),
                'iTotalRecords'        => $recordsTotal,
                'iTotalDisplayRecords' => $recordsFiltered,
                'aaData'               => $rows,
            ]);
        }

        return response()->json([
            'draw'            => (int) $request->input('draw'),
            'recordsTotal'    => $recordsTotal,
            'recordsFiltered' => $recordsFiltered,
            'data'            => $products->map(function ($product) {
                return [
                    'checkbox' => '<input type="checkbox" class="product-check skip" value="' . $product->id . '" data-sku="' . htmlspecialchars($product->sku, ENT_QUOTES) . '" data-name="' . htmlspecialchars($product->name, ENT_QUOTES) . '">',
                    'sku'      => $product->sku,
                    'name'     => $product->name,
                    'color'    => $product->productColor ? $product->productColor->name : '',
                    'size'     => $product->productSize ? $product->productSize->name : '',
                    'brand'    => $product->brand ? $product->brand->brand_name : '',
                ];
            }),
        ]);
    }
    public function group_products_modal(Request $request, $id){

        $data['product_details'] = Product::with([
            'productImages',
            'categories' => function ($q) {
                $q->with('parent');
            },
            'brand',
            'productColor',
            'productSize',
            'unit',
            'groupProducts' => function ($q) {
                $q->with(['product' => function ($q) {
                    $q->with('brand', 'productPrices');
                }]);
            }
        ])->findOrFail($request->id);
        $group_product_id = GroupProduct::where('group_product_id', $id)->pluck('product_id')->toArray();
        $data['min_price'] = ProductPrice::whereIn('product_id', $group_product_id)
            ->min('price');
        $data['max_price'] = ProductPrice::whereIn('product_id', $group_product_id)
            ->max('price');
        $view = view('admin.pages.product.group-product-modal', compact('data'))->render();
        return response()->json(['html' => $view]);
    }
}
