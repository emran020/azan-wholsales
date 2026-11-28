<?php

namespace App\Http\Controllers;

use App\Models\Brand;
use App\Repositories\Contracts\GenericRepositoryInterface;
use App\Repositories\Contracts\MedicineProductRepositoryInterface;
use App\Repositories\Contracts\ProductFormRepositoryInterface;
use App\Services\MeilisearchProductService;
use App\Traits\ManagesProductS3Uploads;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class MedicineProductController extends Controller
{
    use ManagesProductS3Uploads;

    public function __construct(
        private MedicineProductRepositoryInterface $medicineProductRepository,
        private GenericRepositoryInterface $genericRepository,
        private ProductFormRepositoryInterface $productFormRepository,
    ) {
        $this->middleware('permission:medicine-products-list|medicine-products-create|medicine-products-edit|medicine-products-delete', ['only' => ['index', 'show']]);
        $this->middleware('permission:medicine-products-create', ['only' => ['create', 'store']]);
        $this->middleware('permission:medicine-products-edit', ['only' => ['edit', 'update']]);
        $this->middleware('permission:medicine-products-delete', ['only' => ['destroy']]);
    }

    public function index(Request $request)
    {
        $per_page = \Request::get('per_page') ?: 10;
        $keyword = $request->keyword;

        $filters = [
            'generic_id' => $request->generic_id,
            'product_form_id' => $request->product_form_id,
            'brand_id' => $request->brand_id,
            'cold_chain' => $request->cold_chain,
            'status' => $request->status,
        ];

        $products = $this->medicineProductRepository->paginate($keyword ?? '', (int) $per_page, $filters);

        $generics = $this->genericRepository->allActive();
        $productForms = $this->productFormRepository->allActive();
        $brands = $this->medicineProductRepository->activeBrands();

        return view('admin.pages.product.medicine-products', compact(
            'products',
            'per_page',
            'keyword',
            'generics',
            'productForms',
            'brands',
            'filters'
        ));
    }

    public function create(Request $request)
    {
        if ($request->session()->has('product')) {
            $product = $request->session()->get('product');
        } else {
            $product = NULL;
        }

        $formOptions = $this->medicineProductRepository->formOptions();
        $generics = $this->genericRepository->allActive();
        $productForms = $this->productFormRepository->allActive();
        $autoSku = $this->medicineProductRepository->generateUniqueMedicineSku();

        return view('admin.pages.product.create-medicine-product', array_merge($formOptions, [
            'product' => $product,
            'generics' => $generics,
            'productForms' => $productForms,
            'autoSku' => $autoSku,
        ]));
    }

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

                $data['generic_id'] = $request->generic_id;
                $data['product_form_id'] = $request->product_form_id;
                $data['cold_chain'] = $request->has('cold_chain');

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

                $request->session()->put('product', $data);
                break;

            case ('step_2'):
                $data = $sdata;

                $pp = [];
                $warehouses = $this->medicineProductRepository->activeWarehouses();
                foreach ($warehouses as $key => $value) {
                    if ($value->id == 3) {
                        $price = [
                            'warehouse_id' => $value->id,
                            'price' => $request->price[$key],
                            'price_2' => $request->price_2[$key],
                            'offer_price' => $request->offer_price[$key],
                            'offer_price_2' => $request->offer_price_2[$key],
                            'quantity' => $request->quantity[$key],
                            'offer_start_date' => '2024-12-10',
                            'offer_start_date_2' => '2024-12-10',
                            'offer_end_date' => '2024-12-31',
                            'offer_end_date_2' => '2024-12-31',
                            'tier_price_one' => $request->tier_price_one[$key],
                            'tier_quantity_one' => $request->tier_quantity_one[$key],
                            'tier_price_two' => $request->tier_price_two[$key],
                            'tier_quantity_two' => $request->tier_quantity_two[$key],
                            'tier_price_three' => $request->tier_price_three[$key],
                            'tier_quantity_three' => $request->tier_quantity_three[$key],
                            'special_price_sh' => $request->special_price_sh[$key] ?? null,
                            'special_price_eu' => $request->special_price_eu[$key] ?? null,
                            'special_price_start_date_sh' => $request->special_price_start_date_sh[$key] ?? null,
                            'special_price_end_date_sh' => $request->special_price_end_date_sh[$key] ?? null,
                            'special_price_start_date_eu' => $request->special_price_start_date_eu[$key] ?? null,
                            'special_price_end_date_eu' => $request->special_price_end_date_eu[$key] ?? null,
                        ];
                    } else {
                        $price = [
                            'warehouse_id' => $value->id,
                            'price' => $request->price[$key],
                            'price_2' => $request->price_2[$key],
                            'offer_price' => $request->offer_price[$key],
                            'offer_price_2' => $request->offer_price_2[$key],
                            'quantity' => $request->quantity[$key],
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
                            'special_price_sh' => $request->special_price_sh[$key] ?? null,
                            'special_price_eu' => $request->special_price_eu[$key] ?? null,
                            'special_price_start_date_sh' => $request->special_price_start_date_sh[$key] ?? null,
                            'special_price_end_date_sh' => $request->special_price_end_date_sh[$key] ?? null,
                            'special_price_start_date_eu' => $request->special_price_start_date_eu[$key] ?? null,
                            'special_price_end_date_eu' => $request->special_price_end_date_eu[$key] ?? null,
                        ];
                    }

                    array_push($pp, $price);
                }
                $data['prices'] = $pp;

                $request->session()->put('product', $data);
                break;

            case ('step_3'):
                $data = $sdata;
                $data['product_unit_id'] = $request->product_unit_id;
                $data['pack_label'] = $request->pack_label;
                $data['pack_size'] = $request->pack_size;
                $data['box_size'] = $request->box_size;
                $data['strength'] = $request->strength;
                $data['preorder_enabled'] = $request->has('preorder_enabled');
                $data['age_restriction_enabled'] = $request->has('age_restriction_enabled');
                $data['length'] = $request->length;
                $data['width'] = $request->width;
                $data['height'] = $request->height;
                $data['tax_rate'] = $request->tax_rate;
                $data['featured'] = $request->featured;
                $data['hsn_code'] = $request->hsn_code;

                $request->session()->put('product', $data);
                break;

            default:
                $data = NULL;
        }

        print_r($sdata);
    }

    public function store(Request $request, MeilisearchProductService $meilisearchProductService)
    {
        $sdata = $request->session()->get('product');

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

        $data['created_by'] = Auth::user()->id;

        if (empty($data['sku']) || $this->medicineProductRepository->skuExists((string) $data['sku'])) {
            $data['sku'] = $this->medicineProductRepository->generateUniqueMedicineSku();
        }

        if ($data['slug'] == null || $data['slug'] == '') {
            $data['slug'] = Str::slug($data['name']);
            if ($this->medicineProductRepository->slugExists($data['slug'])) {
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
            'pack_label',
            'pack_size',
            'box_size',
            'strength',
            'preorder_enabled',
            'age_restriction_enabled',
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
            'hide_pos',
            'hide_shop',
            'created_by',
            'meta_title',
            'meta_keyword',
            'meta_description',
            'status',
            'status_2',

            'generic_id',
            'product_form_id',
            'cold_chain',
        ]);

        $prices_data = [];
        $i = 1;
        foreach ($data['prices'] as $key => $value) {
            if ($i == 1) {
                $price = $value['price'];
                $price_2 = $value['price_2'];
                $offer_price = $value['offer_price'];
                $offer_price_2 = $value['offer_price_2'];
                $offer_start_date = $value['offer_start_date'];
                $offer_start_date_2 = $value['offer_start_date_2'];
                $offer_end_date = $value['offer_end_date'];
                $offer_end_date_2 = $value['offer_end_date_2'];
            }
            $price_data = [
                'warehouse_id' => $value['warehouse_id'],
                'price' => $price,
                'price_2' => $price_2,
                'offer_price' => $offer_price,
                'offer_price_2' => $offer_price_2,
                'quantity' => 0,
                'offer_start_date' => $offer_start_date,
                'offer_start_date_2' => $offer_start_date_2,
                'offer_end_date' => $offer_end_date,
                'offer_end_date_2' => $offer_end_date_2,
                'tier_price_one' => $value['tier_price_one'],
                'tier_quantity_one' => $value['tier_quantity_one'],
                'tier_price_two' => $value['tier_price_two'],
                'tier_quantity_two' => $value['tier_quantity_two'],
                'tier_price_three' => $value['tier_price_three'],
                'tier_quantity_three' => $value['tier_quantity_three'],
            ];
            array_push($prices_data, $price_data);
            $i++;
        }

        $product = $this->medicineProductRepository->create($product, $data['categories'], $prices_data);

        $meilisearchProductService->indexProduct($product);

        $request->session()->forget('product');
        return redirect()->route('admin.medicine-products.index')->with('success', 'Medicine Product Created successfully!');
    }

    public function show(Request $request, $id)
    {
        $result = $this->medicineProductRepository->findOrFail($id, [
            'brand',
            'unit',
            'generic',
            'productForm',
            'categories' => function ($query) {
                $query->with('parent');
            },
            'productImages' => function ($query) {
                $query->where('web_id', 1);
            },
            'productPrices' => function ($query) {
                $query->with(['warehouse' => function ($query) {
                    $query->where('status', 1);
                }]);
            },
            'purchase_item',
        ]);

        if ($result->purchase_item->sum('quantity') > 0) {
            $result->avg_cost = ceil($result->purchase_item->sum('total_cost') / $result->purchase_item->sum('quantity'));
        } else {
            $result->avg_cost = $result->cost_price;
        }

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

        $product = $this->medicineProductRepository->findOrFail($id, [
            'categories',
            'productPrices',
            'productImages' => function ($query) {
                $query->where('web_id', 1);
            },
            'brand',
        ]);

        $formOptions = $this->medicineProductRepository->formOptions(onlyActiveWarehouses: true);
        $generics = $this->genericRepository->allActive();
        $productForms = $this->productFormRepository->allActive();

        return view('admin.pages.product.edit-medicine-product', array_merge($formOptions, [
            'product' => $product,
            'generics' => $generics,
            'productForms' => $productForms,
        ]));
    }

    public function update(Request $request, $id, MeilisearchProductService $meilisearchProductService)
    {
        $sdata = $request->session()->get('product');

        $product_model = $this->medicineProductRepository->findOrFail($id);

        $data = $sdata;
        if (isset($sdata['nameeditcheck']) && $sdata['nameeditcheck'] == 1 && $sdata['nameeditcheck'] != '') {
            $data['name'] = $sdata['name'];
        } else {
            $data['name'] = $product_model->name;
        }

        if (isset($sdata['skueditcheck']) && $sdata['skueditcheck'] == 1 && $sdata['skueditcheck'] != '') {
            $data['sku'] = $sdata['sku'];
        } else {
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

        $data['created_by'] = Auth::user()->id;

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
            'pack_label',
            'pack_size',
            'box_size',
            'strength',
            'preorder_enabled',
            'age_restriction_enabled',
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
            'hide_pos',
            'hide_shop',
            'created_by',
            'meta_title',
            'meta_keyword',
            'meta_description',

            'generic_id',
            'product_form_id',
            'cold_chain',
        ]);

        $updatedProduct = $this->medicineProductRepository->update(
            $id,
            $product,
            $data['categories'] ?? [],
            $data['prices'] ?? []
        );

        $meilisearchProductService->indexProduct($updatedProduct);

        $request->session()->forget('product');
        return redirect()->route('admin.medicine-products.index')->with('info', 'Medicine Product Updated successfully!');
    }

    public function destroy($id, MeilisearchProductService $meilisearchProductService)
    {
        $this->medicineProductRepository->delete($id);
        $meilisearchProductService->deleteProduct((int) $id);

        return redirect()->back()->with('error', 'Medicine Product Deleted successfully!');
    }
}
