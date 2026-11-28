<?php

namespace App\Http\Controllers;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use App\Models\Category;
use App\Models\Product;
use App\Helper\File;
use App\Models\PromoCategory;
use App\Models\SliderCategory;
use App\Models\User;
use App\Repositories\Contracts\ActivityLogRepositoryInterface;
use App\Services\ActivityLog\RecordActivityLog;
use Illuminate\Container\Container;

class CategoryController extends Controller
{
    use File;

    private readonly ?RecordActivityLog $recordActivity;

    public function __construct(
        ?RecordActivityLog $recordActivity = null,
    ) {
        $this->recordActivity = $recordActivity ?? (
            Container::getInstance()?->bound(ActivityLogRepositoryInterface::class)
                ? app(RecordActivityLog::class)
                : null
        );
        $this->middleware('permission:categories-list|categories-create|categories-edit|categories-delete', ['only' => ['index', 'show']]);
        $this->middleware('permission:categories-create', ['only' => ['create', 'store']]);
        $this->middleware('permission:categories-edit', ['only' => ['edit', 'update']]);
        $this->middleware('permission:categories-delete', ['only' => ['destroy']]);
    }
    public function index(Request $request)
    {
        $per_page = (int) $request->input('per_page', 50);
        if (! in_array($per_page, [25, 50, 100], true)) {
            $per_page = 50;
        }

        $search = trim((string) $request->input('search', ''));
        $parentId = $request->input('parent_id');
        $status = $request->input('status');
        $status2 = $request->input('status_2');
        $hasProducts = $request->input('has_products');
        $sort = (string) $request->input('sort', 'id_desc');

        $nonType4ProductScope = static function ($q): void {
            $q->where(function ($sub) {
                $sub->whereNull('products.product_type')
                    ->orWhere('products.product_type', '!=', 4);
            });
        };

        $query = Category::with('parent')
            ->withCount([
                'products' => function ($q) use ($nonType4ProductScope) {
                    $nonType4ProductScope($q);
                    $q->select(DB::raw('count(distinct products.id)'));
                },
            ]);

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'LIKE', '%' . $search . '%')
                  ->orWhere('code', 'LIKE', '%' . $search . '%')
                  ->orWhere('slug', 'LIKE', '%' . $search . '%');
            });
        }

        if ($parentId === 'root') {
            $query->where(function ($q) {
                $q->whereNull('parent_id')->orWhere('parent_id', 0);
            });
        } elseif ($parentId !== null && $parentId !== '' && is_numeric($parentId)) {
            $query->where('parent_id', (int) $parentId);
        }

        if ($status !== null && $status !== '' && in_array((string) $status, ['0', '1'], true)) {
            $query->where('status', (int) $status);
        }

        if ($status2 !== null && $status2 !== '' && in_array((string) $status2, ['0', '1'], true)) {
            $query->where('status_2', (int) $status2);
        }

        if ($hasProducts === 'with_products') {
            $query->whereHas('products', $nonType4ProductScope);
        } elseif ($hasProducts === 'without_products') {
            $query->whereDoesntHave('products', $nonType4ProductScope);
        }

        match ($sort) {
            'name_asc'      => $query->orderBy('name', 'ASC')->orderBy('id', 'DESC'),
            'name_desc'     => $query->orderBy('name', 'DESC')->orderBy('id', 'DESC'),
            'products_desc' => $query->orderBy('products_count', 'DESC')->orderBy('id', 'DESC'),
            'products_asc'  => $query->orderBy('products_count', 'ASC')->orderBy('id', 'DESC'),
            default         => $query->orderBy('id', 'DESC'),
        };

        $categories = $query->paginate($per_page)
                            ->withQueryString();

        $parent_categories = Category::with('subcategories')->whereNull('parent_id')->orderBy('name', 'ASC')->get();

        return view('admin.pages.settings.category.index', compact('categories', 'parent_categories', 'per_page'));
    }


    public function create() {}


    public function store(Request $request)
    {
        $this->validate($request, [
            'web_id' => 'required|in:1,2',
            'name' => 'required',
            'slug' => 'required',
            'cover_photo' => 'image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'banner_photo' => 'image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'special_category_image' => 'image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'showing_order' => 'nullable|integer|min:0|max:2147483647',
            'showing_order_2' => 'nullable|integer|min:0|max:2147483647',
        ]);

        if ($request->meta_title != '') {
            $meta_title = $request->meta_title;
        } else {
            $meta_title = $request->name;
        }

        if ($request->meta_keyword != '') {
            $meta_keyword = $request->meta_keyword;
        } else {
            $meta_keyword = $request->slug;
        }

        $showing_order=0;
        $showing_order_2=0;

        if ($request->home_view_category == "1" ) {
            $count_showing_order = Category::where('home_view', 1)->count();
            $showing_order = $count_showing_order+1;
        }
        if ($request->home_view_category_2 == "1" ) {
            $count_showing_order_2 = Category::where('home_view_2', 1)->count();
            $showing_order_2 = $count_showing_order_2+1;
        }
        $web_id = (int) $request->input('web_id', 1);
        $catData = [
            'web_id' => $web_id,
            'code' => $request->code,
            'name' => $request->name,
            'slug' => $request->slug,

            'cover_photo_description' => $request->cover_photo_description,
            'banner_photo_description' => $request->banner_photo_description,
            'top_menu' => $request->top_menu,
            'top_menu_2' => $request->top_menu_2,
            'parent_id' => $request->parent_id,

            'special' => $request->special_category,
            'home_view' => $request->home_view_category,
            'home_view_2' => $request->home_view_category_2,

            'showing_order' => $request->filled('showing_order') ? (int) $request->showing_order : $showing_order,
            'showing_order_2' => $request->filled('showing_order_2') ? (int) $request->showing_order_2 : $showing_order_2,

            'meta_title' => $meta_title,
            'meta_keyword' => $meta_keyword,
            'meta_description' => $request->meta_description,
            'status' => $web_id === 2 ? 0 : 1,
            'status_2' => $web_id === 2 ? 1 : 0,
        ];

        $category = Category::create($catData);

        $this->recordActivity?->__invoke(
            event: 'created',
            description: "Category [{$category->name}] was created",
            subject: $category,
            logName: 'category',
            attributes: $this->categorySnapshot($category->fresh() ?? $category),
        );

        return redirect(route('admin.categories.index'))->with('success', 'Category Insert Successfully');

        //    return $catData;
        // return $request->all();
    }


    public function show(Request $request, $id)
    {
        $category = Category::findOrFail((int) $id);
        $keyword = trim((string) $request->input('keyword', ''));
        $perPage = $this->resolveModalPerPage($request);
        $products = $this->productsForCategory((int) $category->id, $keyword, $perPage);

        if ($request->ajax() || $request->wantsJson()) {
            $html = view(
                'admin.pages.settings.category.partials.products_modal_body',
                compact('category', 'products', 'keyword', 'perPage')
            )->render();

            return response()->json([
                'category_id'   => $category->id,
                'category_name' => $category->name,
                'total'         => $products->total(),
                'per_page'      => $perPage,
                'html'          => $html,
            ]);
        }

        return redirect()->route('admin.categories.index');
    }

    public function edit(Request $request)
    {

        if ($request->ajax()) {
            $id = $request->id;
            $cat = Category::findOrFail($id);
            $categories = Category::with('subcategories')->whereNull('parent_id')->get();
            $view = view('admin.pages.settings.category.updateform', compact('cat', 'categories'))->render();
            return response()->json(['html' => $view]);
        }
    }

    public function update(Request $request, $id)
    {
        $this->validate($request, [
            'web_id' => 'required|in:1,2',
            'name' => 'required',
            'slug' => 'required',
            'cover_photo' => 'image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'banner_photo' => 'image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'special_category_image' => 'image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'showing_order' => 'nullable|integer|min:0|max:2147483647',
            'showing_order_2' => 'nullable|integer|min:0|max:2147483647',
        ]);

        $oldData = Category::findOrFail($id);
        $before = $this->categorySnapshot($oldData);

        $showing_order=$oldData->showing_order;
        $showing_order_2=$oldData->showing_order_2;

        if ($request->home_view_category == "1" && $oldData->showing_order == '0') {
            $count_showing_order = Category::where('home_view', 1)->count();
            $showing_order = $count_showing_order+1;
        }
        if ($request->home_view_category_2 == "1" && $oldData->showing_order_2 == '0') {
            $count_showing_order_2 = Category::where('home_view_2', 1)->count();
            $showing_order_2 = $count_showing_order_2+1;
        }

        $web_id = (int) $request->input('web_id', 1);
        $catData = [
            'web_id' => $web_id,
            'code' => $request->code,
            'name' => $request->name,
            'slug' => $request->slug,

            'cover_photo_description' => $request->cover_photo_description,
            'banner_photo_description' => $request->banner_photo_description,
            'top_menu' => $request->top_menu,
            'top_menu_2' => $request->top_menu_2,
            'parent_id' => $request->parent_id,

            'special' => $request->special_category,
            'home_view' => $request->home_view_category,
            'home_view_2' => $request->home_view_category_2,

            'showing_order' => $request->filled('showing_order') ? (int) $request->showing_order : $showing_order,
            'showing_order_2' => $request->filled('showing_order_2') ? (int) $request->showing_order_2 : $showing_order_2,

            'meta_title' => $request->meta_title,
            'meta_keyword' => $request->meta_keyword,
            'meta_description' => $request->meta_description,
            'status' => $oldData->status,
            'status_2' => $oldData->status_2,
        ];

        //return $catData;
        // Model-instance update (not a query-builder mass update) so the
        // `saved` event fires and HasS3Upload picks up any uploaded photos.
        $oldData->update($catData);

        $updatedCategory = $oldData->fresh() ?? $oldData;
        $diff = RecordActivityLog::diff($before, $this->categorySnapshot($updatedCategory));
        if ($diff['attributes'] !== []) {
            $this->recordActivity?->__invoke(
                event: 'updated',
                description: "Category [{$updatedCategory->name}] was updated",
                subject: $updatedCategory,
                logName: 'category',
                old: $diff['old'],
                attributes: $diff['attributes'],
            );
        }

        return redirect(route('admin.categories.index'))->with('info', 'Update Successfully');
    }

    public function destroy($id)
    {
        // $cat = Category::find($id);
        // if ($cat->cover_photo) {
        // 	Storage::delete('public' . $cat->cover_photo);
        // }
        $sub_category = Category::where('parent_id', $id)->first();
        if ($sub_category) {
            return redirect()->back()->with('error', 'category has subcategory');
        } else {
            $category = Category::findOrFail($id);
            $snapshot = $this->categorySnapshot($category);
            $category->delete();

            $this->recordActivity?->__invoke(
                event: 'deleted',
                description: "Category [{$category->name}] was deleted",
                subject: $category,
                logName: 'category',
                old: $snapshot,
            );

            return redirect()->back()->with('error', 'Delete Successfully');
        }
    }
    public function status($id)
    {
        $category = Category::findOrFail($id);
        $oldStatus = (int) $category->status;
        $newStatus = $oldStatus === 0 ? 1 : 0;

        Category::where('id', $id)->update(['status' => $newStatus]);

        $statusLabel = $newStatus === 1 ? 'Published' : 'Unpublished';

        $this->recordActivity?->__invoke(
            event: 'status_changed',
            description: "Category [{$category->name}] Savers Pharma status changed to {$statusLabel}",
            subject: $category,
            logName: 'category',
            old: ['status' => $oldStatus],
            attributes: ['status' => $newStatus],
        );

        return redirect()->route('admin.categories.index')->with('success', 'Category Update successfully!');
    }
    public function special(Request $request)
    {
        $per_page = $request->input('per_page', 50);
        $search = $request->input('search');

        $query = Category::with('files')->where('special', 1);

        if ($request->filled('web_id')) {
            $query->where('web_id', $request->input('web_id'));
        }

        if ($request->filled('status')) {
            $query->where('status', $request->input('status'));
        }

        if ($search) {
            $query->where('name', 'LIKE', '%' . $search . '%');
        }

        $specials = $query->orderBy('id', 'DESC')
            ->paginate($per_page)
            ->withQueryString();

        $parent_categories = Category::whereNull('parent_id')
            ->with(['subcategories' => function($q) {
                $q->select('id', 'web_id', 'name', 'parent_id', 'status', 'status_2');
            }])
            ->select('id', 'web_id', 'name', 'status', 'status_2')
            ->orderBy('name', 'ASC')
            ->get();

        return view('admin.pages.settings.category.special', compact('specials', 'parent_categories'));
    }

    public function special_edit(Request $request)
    {
        if ($request->ajax()) {
            $id = $request->id;
            $special = Category::with('files')->findOrFail($id);
            $view = view('admin.pages.settings.category.updatespecial', compact('special'))->render();
            return response()->json(['html' => $view]);
        }
    }

    public function special_update(Request $request, $id)
    {
        $this->validate($request, [
            'web_id' => 'required|in:1,2',
            'name' => 'required',
            'special_category_image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg,webp|max:2048',
        ]);

        $category = Category::findOrFail($id);
        $before = $this->categorySnapshot($category);

        $catData = [
            'web_id' => (int) $request->input('web_id', $category->web_id ?: 1),
            'name' => $request->name,
            'special' => 1,
            'status' => $request->input('special_status', $category->status),
        ];

        // Model-instance update (not a query-builder mass update) so the
        // `saved` event fires and HasS3Upload picks up an uploaded image.
        $category->update($catData);

        $updatedCategory = $category->fresh() ?? $category;
        $diff = RecordActivityLog::diff($before, $this->categorySnapshot($updatedCategory));
        if ($diff['attributes'] !== []) {
            $webLabel = $this->websiteLabel($updatedCategory->web_id);

            $this->recordActivity?->__invoke(
                event: 'updated',
                description: "Special Category [{$updatedCategory->name}] ({$webLabel}) was updated",
                subject: $updatedCategory,
                logName: 'category',
                old: $diff['old'],
                attributes: $diff['attributes'],
            );
        }

        return redirect(route('admin.category.special'))->with('info', 'Special Category Update Successfully');
    }
    public function activeInactive(Request $request)
    {
        $this->validate($request, [
            'status' => 'required'
        ]);
        $category = Category::findOrFail($request->special_id);
        $oldStatus = (int) $category->status;
        $newStatus = (int) $request->status;
        $webLabel = $this->websiteLabel($category->web_id);

        $category->update(['status' => $newStatus]);

        $statusLabel = $newStatus === 1 ? 'Active' : 'Inactive';

        $this->recordActivity?->__invoke(
            event: 'status_changed',
            description: "Special Category [{$category->name}] ({$webLabel}) status changed to {$statusLabel}",
            subject: $category,
            logName: 'category',
            old: ['status' => $oldStatus],
            attributes: ['status' => $newStatus],
        );

        return redirect()->back()
            ->with('info', 'Special Category Status change successfully');
    }
    public function home(Request $request)
    {
        $per_page = $request->input('per_page', 50);
        $search = $request->input('search');
        $search_home = $request->input('search_home', $search);
        $search_home2 = $request->input('search_home2', $search);

        $queryHome = Category::where('home_view', 1);
        if ($search_home) {
            $queryHome->where('name', 'LIKE', '%' . $search_home . '%');
        }
        $home = $queryHome->orderBy('showing_order', 'ASC')
            ->paginate($per_page, ['id', 'name', 'status', 'showing_order'], 'page_home')
            ->withQueryString();

        $queryHome2 = Category::where('home_view_2', 1);
        if ($search_home2) {
            $queryHome2->where('name', 'LIKE', '%' . $search_home2 . '%');
        }
        $home2 = $queryHome2->orderBy('showing_order_2', 'ASC')
            ->paginate($per_page, ['id', 'name', 'status_2', 'showing_order_2'], 'page_home2')
            ->withQueryString();

        $parent_categories = Category::whereNull('parent_id')
            ->with(['subcategories' => function($q) {
                $q->select('id', 'web_id', 'name', 'parent_id', 'status', 'status_2');
            }])
            ->select('id', 'web_id', 'name', 'status', 'status_2')
            ->orderBy('name', 'ASC')
            ->get();

        return view('admin.pages.settings.category.home', compact('home', 'home2', 'parent_categories'));
    }

    public function home_edit(Request $request)
    {
        if ($request->ajax()) {
            $id = $request->id;
            $home = Category::findOrFail($id);
            $view = view('admin.pages.settings.category.updatehome', compact('home'))->render();
            return response()->json(['html' => $view]);
        }
    }

    public function home_update(Request $request, $id)
    {
        // $fileName = '';
        // $oldData = Category::find($id);

        // if ($file = $request->file('special_category_image')) {

        //     if ($oldData->special_category_image) {
        //         Storage::delete('public' . $oldData->special_category_image);
        //     }

        //     $path = 'category/sc';
        //     $fileName = $this->file($file, $path, 152, 150);
        // } else {
        //     $fileName = $oldData->special_category_image;
        // }

        $catData = [
            'name' => $request->name,
            // 'special_category_image' => $fileName,
            // 'special' => 1,
            'home_view' => $request->home_status,
        ];
        $category = Category::findOrFail($id);
        $before = $this->categorySnapshot($category);

        Category::where('id', $id)->update($catData);

        $updatedCategory = $category->fresh() ?? $category;
        $diff = RecordActivityLog::diff($before, $this->categorySnapshot($updatedCategory));
        if ($diff['attributes'] !== []) {
            $this->recordActivity?->__invoke(
                event: 'updated',
                description: "Home Category [{$updatedCategory->name}] was updated",
                subject: $updatedCategory,
                logName: 'category',
                old: $diff['old'],
                attributes: $diff['attributes'],
            );
        }

        return redirect(route('admin.category.home'))->with('info', 'Home Category Update Successfully');
    }
    public function homeActiveInactive(Request $request)
    {
        $this->validate($request, [
            'status' => 'required'
        ]);
        $category = Category::findOrFail($request->home_id);
        $oldStatus = (int) $category->home_view;
        $newStatus = (int) $request->status;

        $category->update(['home_view' => $newStatus]);

        $statusLabel = $newStatus === 1 ? 'Active' : 'Inactive';

        $this->recordActivity?->__invoke(
            event: 'status_changed',
            description: "Home Category [{$category->name}] home view status changed to {$statusLabel}",
            subject: $category,
            logName: 'category',
            old: ['home_view' => $oldStatus],
            attributes: ['home_view' => $newStatus],
        );

        return redirect()->back()
            ->with('info', 'Home Category Status change successfully');
    }

    // category publish & unpublish for two sites
    public function Publish($id)
    {
        $this->changeCategoryPublishStatus((int) $id, 'status', 1, 'Category [%s] Savers Pharma status changed to Published');
        return back();
    }
    public function UnPublish($id)
    {
        $this->changeCategoryPublishStatus((int) $id, 'status', 0, 'Category [%s] Savers Pharma status changed to Unpublished');
        return back();
    }
    public function PublishForEurasia($id)
    {
        $this->changeCategoryPublishStatus((int) $id, 'status_2', 1, 'Category [%s] Eurasia status changed to Published');
        return back();
    }
    public function UnPublishForEurasia($id)
    {
        $this->changeCategoryPublishStatus((int) $id, 'status_2', 0, 'Category [%s] Eurasia status changed to Unpublished');
        return back();
    }

    public function topMenuOrderUpdate(Request $request)
    {
        $category = Category::find($request->id);
        if (! $category) {
            return response()->json(['success' => false]);
        }

        if ($request->from == 'home') {
            if ($request->type == 'up') {
                $prevCategory = Category::where('home_view', 1)->where('showing_order', '<', $category->showing_order)->orderBy('showing_order', 'desc')->first();

                if ($prevCategory) {
                    $currentOrder = (int) $category->showing_order;
                    $newOrder = (int) $prevCategory->showing_order;
                    $category->showing_order = $newOrder;
                    $prevCategory->showing_order = $currentOrder;

                    $category->save();
                    $prevCategory->save();

                    $this->recordOrderSwap($category, $prevCategory, 'showing_order', $currentOrder, $newOrder, 'Savers Pharma', 'up');
                }
                return response()->json(['success' => true]);
            }
            if ($request->type == 'down') {
                $nextCategory = Category::where('home_view', 1)->where('showing_order', '>', $category->showing_order)->orderBy('showing_order', 'asc')->first();

                if ($nextCategory) {
                    $currentOrder = (int) $category->showing_order;
                    $newOrder = (int) $nextCategory->showing_order;
                    $category->showing_order = $newOrder;
                    $nextCategory->showing_order = $currentOrder;

                    $category->save();
                    $nextCategory->save();

                    $this->recordOrderSwap($category, $nextCategory, 'showing_order', $currentOrder, $newOrder, 'Savers Pharma', 'down');
                }
                return response()->json(['success' => true]);
            }
            return response()->json(['success' => false]);
        }

        // for home view 2
        if ($request->from == 'home2') {
            if ($request->type == 'up') {
                $prevCategory = Category::where('home_view_2', 1)->where('showing_order_2', '<', $category->showing_order_2)->orderBy('showing_order_2', 'desc')->first();

                if ($prevCategory) {
                    $currentOrder = (int) $category->showing_order_2;
                    $newOrder = (int) $prevCategory->showing_order_2;
                    $category->showing_order_2 = $newOrder;
                    $prevCategory->showing_order_2 = $currentOrder;

                    $category->save();
                    $prevCategory->save();

                    $this->recordOrderSwap($category, $prevCategory, 'showing_order_2', $currentOrder, $newOrder, 'Eurasia', 'up');
                }
                return response()->json(['success' => true]);
            }
            if ($request->type == 'down') {
                $nextCategory = Category::where('home_view_2', 1)->where('showing_order_2', '>', $category->showing_order_2)->orderBy('showing_order_2', 'asc')->first();

                if ($nextCategory) {
                    $currentOrder = (int) $category->showing_order_2;
                    $newOrder = (int) $nextCategory->showing_order_2;
                    $category->showing_order_2 = $newOrder;
                    $nextCategory->showing_order_2 = $currentOrder;

                    $category->save();
                    $nextCategory->save();

                    $this->recordOrderSwap($category, $nextCategory, 'showing_order_2', $currentOrder, $newOrder, 'Eurasia', 'down');
                }
                return response()->json(['success' => true]);
            }
            return response()->json(['success' => false]);
        }
    }


    // category slider
    public function sliderList(Request $request)
    {
        $per_page = $request->input('per_page', 50);
        $search = $request->input('search');

        $query = SliderCategory::with(['files', 'category:id,name', 'creator:id,name', 'updater:id,name']);

        if ($request->filled('web_id')) {
            $query->where('web_id', $request->input('web_id'));
        }

        if ($request->filled('category_id')) {
            $query->where('category_id', $request->input('category_id'));
        }

        if ($request->filled('status')) {
            $query->where('status', $request->input('status'));
        }

        if ($search) {
            $query->where(function($q) use ($search) {
                $q->where('url', 'LIKE', '%' . $search . '%')
                  ->orWhereHas('category', function($q2) use ($search) {
                      $q2->where('name', 'LIKE', '%' . $search . '%');
                  });
            });
        }

        $sliderCategories = $query->orderBy('id', 'DESC')
                                  ->paginate($per_page)
                                  ->withQueryString();

        $categories = Category::select('id', 'name', 'status', 'status_2')->orderBy('id', 'DESC')->get();

        return view('admin.pages.settings.category.sliderlist', compact('categories', 'sliderCategories'));
    }
    

    public function sliderStore(Request $request)
    {
        // Validate the request data
        $validatedData = $request->validate([
            'web_id' => 'required|in:1,2',
            'category_id' => 'required|exists:categories,id',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'app_image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'url' => ['nullable', 'string', 'max:255', 'regex:/^(?!https?:\/\/)(?!www\.)[a-zA-Z0-9\/_-]+$/'],
        ], [
            'url.regex' => 'The url format is invalid. Use a relative path without domain name (e.g. category/sun-protect-11).',
        ]);

        if (!empty($validatedData['url'])) {
            $validatedData['url'] = ltrim($validatedData['url'], '/');
        }
    
        // Set default value for 'status'
        $validatedData['status'] = $request->input('status', 1);
        $validatedData['created_by'] = auth()->id();

        // Image uploads (if any) are handled automatically by HasS3Upload.
        unset($validatedData['image'], $validatedData['app_image']);

        // Create the slider category record
        $slider = SliderCategory::create($validatedData);
        $categoryName = $slider->category?->name ?? ('#' . $slider->category_id);

        $this->recordActivity?->__invoke(
            event: 'created',
            description: "Slider Category #{$slider->id} ({$categoryName}) was created",
            subject: $slider,
            logName: 'category',
            attributes: $this->sliderSnapshot($slider->fresh() ?? $slider),
        );
    
        // Redirect back with a success message
        return redirect()->back()->with('success', 'Slider Category created successfully!');
    }
      
    

    public function sliderEdit(Request $request)
    {
        if ($request->ajax()) {
            $id = $request->id;
            $slider = SliderCategory::with('files')->findOrFail($id);
            $categories = Category::select('id', 'name', 'status', 'status_2')->orderBy('id', 'DESC')->get();
            $view = view('admin.pages.settings.category.slideredit', compact('slider', 'categories'))->render();
            return response()->json(['html' => $view]);
        }
    }
    
    
    public function sliderUpdate(Request $request, $id)
    {
        // Validate the request data
        $validatedData = $request->validate([
            'web_id' => 'required|in:1,2',
            'category_id' => 'required|exists:categories,id',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'app_image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'url' => ['nullable', 'string', 'max:255', 'regex:/^(?!https?:\/\/)(?!www\.)[a-zA-Z0-9\/_-]+$/'],
        ], [
            'url.regex' => 'The url format is invalid. Use a relative path without domain name (e.g. category/sun-protect-11).',
        ]);

        if (!empty($validatedData['url'])) {
            $validatedData['url'] = ltrim($validatedData['url'], '/');
        }
    
        // Default 'status' to 1 if not provided
        $validatedData['status'] = $request->input('status', 1);
        $validatedData['updated_by'] = auth()->id();

        // Retrieve the existing record
        $sliderCategory = SliderCategory::find($id);
    
        // If the record does not exist, return an error response
        if (!$sliderCategory) {
            return redirect()->back()->withErrors(['error' => 'Slider Category not found.']);
        }
    
        // Image uploads (if any) are handled automatically by HasS3Upload.
        unset($validatedData['image'], $validatedData['app_image']);

        $before = $this->sliderSnapshot($sliderCategory);

        // Update the existing record
        $sliderCategory->update($validatedData);

        $updatedSlider = $sliderCategory->fresh() ?? $sliderCategory;
        $diff = RecordActivityLog::diff($before, $this->sliderSnapshot($updatedSlider), ['updated_by']);
        if ($diff['attributes'] !== []) {
            $categoryName = $updatedSlider->category?->name ?? ('#' . $updatedSlider->category_id);

            $this->recordActivity?->__invoke(
                event: 'updated',
                description: "Slider Category #{$updatedSlider->id} ({$categoryName}) was updated",
                subject: $updatedSlider,
                logName: 'category',
                old: $diff['old'],
                attributes: $diff['attributes'],
            );
        }
    
        // Redirect back with a success message
        return redirect()->back()->with('success', 'Slider Category updated successfully!');
    }

    public function sliderDelete($id)
    {
        // Find the slider category record
        $slider = SliderCategory::findOrFail($id);
        $categoryName = $slider->category?->name ?? ('#' . $slider->category_id);
        $snapshot = $this->sliderSnapshot($slider);
    
        // Delete the image file
        if ($slider->image) {
            Storage::delete('public/' . $slider->image);
        }
    
        // Delete the slider category record
        $slider->delete();

        $this->recordActivity?->__invoke(
            event: 'deleted',
            description: "Slider Category #{$slider->id} ({$categoryName}) was deleted",
            subject: $slider,
            logName: 'category',
            old: $snapshot,
        );
    
        // Redirect back with a success message
        return redirect()->back()->with('success', 'Slider Category deleted successfully!');
    }


    //slider category publish & unpublish for two sites
    public function sliderPublish($id)
    {
        $slider = SliderCategory::findOrFail($id);
        $oldStatus = (int) $slider->status;
        $categoryName = $slider->category?->name ?? ('#' . $slider->category_id);

        SliderCategory::where('id', $id)->update([
            'status' => 1,
            'updated_by' => auth()->id(),
        ]);

        $this->recordActivity?->__invoke(
            event: 'status_changed',
            description: "Slider Category #{$slider->id} ({$categoryName}) status changed to Published",
            subject: $slider,
            logName: 'category',
            old: ['status' => $oldStatus],
            attributes: ['status' => 1],
        );

        return back();
    }
    public function sliderUnPublish($id)
    {
        $slider = SliderCategory::findOrFail($id);
        $oldStatus = (int) $slider->status;
        $categoryName = $slider->category?->name ?? ('#' . $slider->category_id);

        SliderCategory::where('id', $id)->update([
            'status' => 0,
            'updated_by' => auth()->id(),
        ]);

        $this->recordActivity?->__invoke(
            event: 'status_changed',
            description: "Slider Category #{$slider->id} ({$categoryName}) status changed to Unpublished",
            subject: $slider,
            logName: 'category',
            old: ['status' => $oldStatus],
            attributes: ['status' => 0],
        );

        return back();
    }
    

    // category promo
    public function promrList(Request $request)
    {
        $per_page = $request->input('per_page', 50);
        $search = $request->input('search');

        $query = PromoCategory::with(['category:id,name', 'files']);

        if ($request->filled('web_id')) {
            $query->where('web_id', $request->input('web_id'));
        }

        if ($request->filled('category_id')) {
            $query->where('category_id', $request->input('category_id'));
        }

        if ($request->filled('status')) {
            $query->where('status', $request->input('status'));
        }

        if ($search) {
            $query->where(function($q) use ($search) {
                $q->where('url', 'LIKE', '%' . $search . '%')
                  ->orWhere('position_in_row', 'LIKE', '%' . $search . '%')
                  ->orWhereHas('category', function($q2) use ($search) {
                      $q2->where('name', 'LIKE', '%' . $search . '%');
                  });
            });
        }

        $promoCategories = $query->orderBy('category_id', 'asc')
            ->orderBy('position_in_row', 'asc')
            ->paginate($per_page)
            ->withQueryString();

        $categories = Category::select('id', 'name', 'status', 'status_2')->orderBy('name', 'asc')->get();
        return view('admin.pages.settings.category.promolist', compact('categories', 'promoCategories'));
    }
    
    // public function promoStore(Request $request)
    // {
    //     // return $request->all(); 
     
    //     $validatedData = $request->validate([
    //         'category_id' => 'required|exists:categories,id',
    //         'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
    //         'url' => 'nullable|url',    
    //     ]);
    
    //     // Set default value for 'status'
    //     $validatedData['status'] = $request->input('status', 1);
    
    //     // return $validatedData;
    //     // Handle the image upload
    //     if ($file = $request->file('image')) {
    //         $path = 'promos/';
    //         $imagePath = $this->file($file, $path, 960, 400); 
    //         $validatedData['image'] = $imagePath;
    //     }
    
    //     // Create the slider category record
    //     PromoCategory::create($validatedData);
    
    //     // Redirect back with a success message
    //     return redirect()->back()->with('success', 'Promo Category created successfully!');
    // }

    public function promoStore(Request $request)
    {
        // Validate the request data
        $validatedData = $request->validate([
            'web_id' => 'required|in:1,2',
            'category_id' => 'required|exists:categories,id',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'url' => 'nullable|url',
        ]);

        $validatedData['web_id'] = (int) $validatedData['web_id'];

        // Set default value for 'status'
        $validatedData['status'] = $request->input('status', 1);

        // Image upload (if any) is handled automatically by HasS3Upload.
        unset($validatedData['image']);

        // Fetch existing promos for the category & website and increment their positions
        PromoCategory::where('category_id', $validatedData['category_id'])
            ->where('web_id', $validatedData['web_id'])
            ->increment('position_in_row');

        // Set positions for the new promo
        $validatedData['position_in_row'] = 1;
        $validatedData['position_in_column'] = 1; 

        // Create the promo category record
        $promo = PromoCategory::create($validatedData);
        $categoryName = $promo->category?->name ?? ('#' . $promo->category_id);
        $webLabel = $this->websiteLabel($promo->web_id);

        $this->recordActivity?->__invoke(
            event: 'created',
            description: "Promo Category #{$promo->id} ({$categoryName} - {$webLabel}) was created",
            subject: $promo,
            logName: 'category',
            attributes: $this->promoSnapshot($promo->fresh() ?? $promo),
        );

        // Redirect back with a success message
        return redirect()->back()->with('success', 'Promo Category created successfully!');
    }



    public function promoEdit(Request $request)
    {
        if ($request->ajax()) {
            $id = $request->id;
            $promo = PromoCategory::with('files')->findOrFail($id);
            $categories = Category::select('id', 'name', 'status', 'status_2')->orderBy('name', 'asc')->get();
            $view = view('admin.pages.settings.category.promo_category_edit', compact('promo', 'categories'))->render();
            return response()->json(['html' => $view]);
        }
    }
    

    public function promoUpdate(Request $request, $id)
    {
        // Validate the request data
        $validatedData = $request->validate([
            'web_id' => 'required|in:1,2',
            'category_id' => 'required|exists:categories,id',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'url' => 'nullable|url',
        ]);

        $validatedData['web_id'] = (int) $validatedData['web_id'];
    
        // Default 'status' to 1 if not provided
        $validatedData['status'] = $request->input('status', 1);
    
        // Retrieve the existing record
        $promoCategories = PromoCategory::find($id);
    
        // If the record does not exist, return an error response
        if (!$promoCategories) {
            return redirect()->back()->withErrors(['error' => 'Promo Category not found.']);
        }
    
        // Image upload (if any) is handled automatically by HasS3Upload.
        unset($validatedData['image']);

        $before = $this->promoSnapshot($promoCategories);

        // Update the existing record
        $promoCategories->update($validatedData);

        $updatedPromo = $promoCategories->fresh() ?? $promoCategories;
        $diff = RecordActivityLog::diff($before, $this->promoSnapshot($updatedPromo));
        if ($diff['attributes'] !== []) {
            $categoryName = $updatedPromo->category?->name ?? ('#' . $updatedPromo->category_id);
            $webLabel = $this->websiteLabel($updatedPromo->web_id);

            $this->recordActivity?->__invoke(
                event: 'updated',
                description: "Promo Category #{$updatedPromo->id} ({$categoryName} - {$webLabel}) was updated",
                subject: $updatedPromo,
                logName: 'category',
                old: $diff['old'],
                attributes: $diff['attributes'],
            );
        }
    
        // Redirect back with a success message
        return redirect()->back()->with('success', 'Promo Category updated successfully!');
    }

    public function promoDelete($id)
    {
        // Find the promo category record
        $promo = PromoCategory::findOrFail($id);
        $categoryName = $promo->category?->name ?? ('#' . $promo->category_id);
        $webLabel = $this->websiteLabel($promo->web_id);
        $snapshot = $this->promoSnapshot($promo);
    
        // Delete the image file
        if ($promo->image) {
            Storage::delete('public/' . $promo->image);
        }
    
        // Delete the promo category record
        $promo->delete();

        $this->recordActivity?->__invoke(
            event: 'deleted',
            description: "Promo Category #{$promo->id} ({$categoryName} - {$webLabel}) was deleted",
            subject: $promo,
            logName: 'category',
            old: $snapshot,
        );
    
        // Redirect back with a success message
        return redirect()->back()->with('success', 'Promo Category deleted successfully!');
    }
    
    //category promo publish & unpublish for two sites
    public function promoPublish($id)
    {
        $promo = PromoCategory::findOrFail($id);
        $oldStatus = (int) $promo->status;
        $categoryName = $promo->category?->name ?? ('#' . $promo->category_id);
        $webLabel = $this->websiteLabel($promo->web_id);

        PromoCategory::where('id', $id)->update(['status' => 1]);

        $this->recordActivity?->__invoke(
            event: 'status_changed',
            description: "Promo Category #{$promo->id} ({$categoryName} - {$webLabel}) status changed to Published",
            subject: $promo,
            logName: 'category',
            old: ['status' => $oldStatus],
            attributes: ['status' => 1],
        );

        return back();
    }
    public function promoUnPublish($id)
    {
        $promo = PromoCategory::findOrFail($id);
        $oldStatus = (int) $promo->status;
        $categoryName = $promo->category?->name ?? ('#' . $promo->category_id);
        $webLabel = $this->websiteLabel($promo->web_id);

        PromoCategory::where('id', $id)->update(['status' => 0]);

        $this->recordActivity?->__invoke(
            event: 'status_changed',
            description: "Promo Category #{$promo->id} ({$categoryName} - {$webLabel}) status changed to Unpublished",
            subject: $promo,
            logName: 'category',
            old: ['status' => $oldStatus],
            attributes: ['status' => 0],
        );

        return back();
    }

    private function resolveModalPerPage(Request $request): int
    {
        $perPage = (int) $request->input('per_page', 15);

        return in_array($perPage, [15, 25, 50, 100], true) ? $perPage : 15;
    }

    private function productsForCategory(int $categoryId, string $keyword = '', int $perPage = 15, ?int $page = null)
    {
        $trimmedKeyword = trim($keyword);
        $safePerPage = max(1, min($perPage, 100));

        $appends = [];
        if ($trimmedKeyword !== '') {
            $appends['keyword'] = $trimmedKeyword;
        }
        if ($safePerPage !== 15) {
            $appends['per_page'] = $safePerPage;
        }

        return Product::query()
            ->with([
                'brand:id,brand_name',
                'categories' => fn ($query) => $query
                    ->distinct()
                    ->orderBy('categories.name', 'ASC'),
                'productForm:id,name',
                'unit:id,name',
                'prices',
                'files',
                'productImages',
            ])
            ->whereHas('categories', fn ($query) => $query->where('categories.id', $categoryId))
            ->where(function ($query) {
                $query->whereNull('products.product_type')
                    ->orWhere('products.product_type', '!=', 4);
            })
            ->withFilters($trimmedKeyword)
            ->orderByDesc('id')
            ->paginate($safePerPage, ['*'], 'page', $page)
            ->withPath(route('admin.categories.show', $categoryId))
            ->appends($appends);
    }

    private function websiteLabel(int|string|null $webId): string
    {
        return (int) $webId === 2 ? 'Eurasia' : 'Savers Pharma';
    }

    private function changeCategoryPublishStatus(int $id, string $column, int $newStatus, string $descriptionTemplate): void
    {
        $category = Category::findOrFail($id);
        $oldStatus = (int) $category->{$column};

        Category::where('id', $id)->update([$column => $newStatus]);

        $this->recordActivity?->__invoke(
            event: 'status_changed',
            description: sprintf($descriptionTemplate, $category->name),
            subject: $category,
            logName: 'category',
            old: [$column => $oldStatus],
            attributes: [$column => $newStatus],
        );
    }

    private function recordOrderSwap(
        Category $category,
        Category $swappedWith,
        string $column,
        int $oldOrder,
        int $newOrder,
        string $siteLabel,
        string $direction,
    ): void {
        $this->recordActivity?->__invoke(
            event: 'order_updated',
            description: "Home Category [{$category->name}] {$siteLabel} showing order changed from {$oldOrder} to {$newOrder}",
            subject: $category,
            logName: 'category',
            old: [$column => $oldOrder],
            attributes: [$column => $newOrder],
            extra: [
                'direction'         => $direction,
                'swapped_with_id'   => $swappedWith->id,
                'swapped_with_name' => $swappedWith->name,
            ],
        );
    }

    /**
     * @return array<string, mixed>
     */
    private function categorySnapshot(Category $category): array
    {
        return $this->modelSnapshot($category, ['cover_photo', 'banner_photo', 'special_category_image']);
    }

    /**
     * @return array<string, mixed>
     */
    private function sliderSnapshot(SliderCategory $slider): array
    {
        return $this->modelSnapshot($slider, ['image', 'app_image']);
    }

    /**
     * @return array<string, mixed>
     */
    private function promoSnapshot(PromoCategory $promo): array
    {
        return $this->modelSnapshot($promo, ['image']);
    }

    /**
     * Capture raw model attributes plus any S3 keys stored in `files` for given upload fields.
     *
     * @param  array<int, string>  $uploadFields
     * @return array<string, mixed>
     */
    private function modelSnapshot(Model $model, array $uploadFields = []): array
    {
        $attributes = $model->getAttributes();

        if ($uploadFields !== [] && method_exists($model, 'files')) {
            try {
                $files = $model->files()
                    ->whereIn('entity_field', $uploadFields)
                    ->pluck('s3_key', 'entity_field')
                    ->all();
            } catch (\Throwable) {
                $files = [];
            }

            foreach ($uploadFields as $field) {
                if (isset($files[$field])) {
                    $attributes[$field] = $files[$field];
                }
            }
        }

        return $attributes;
    }
}