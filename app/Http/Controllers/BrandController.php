<?php

namespace App\Http\Controllers;

use App\Models\Brand;
use App\Repositories\Contracts\ActivityLogRepositoryInterface;
use App\Repositories\Contracts\BrandRepositoryInterface;
use App\Services\ActivityLog\RecordActivityLog;
use Illuminate\Container\Container;
use Illuminate\Http\Request;

class BrandController extends Controller
{
    private readonly ?RecordActivityLog $recordActivity;

    public function __construct(
        private readonly BrandRepositoryInterface $brands,
        ?RecordActivityLog $recordActivity = null,
    ) {
        $this->recordActivity = $recordActivity ?? (
            Container::getInstance()?->bound(ActivityLogRepositoryInterface::class)
                ? app(RecordActivityLog::class)
                : null
        );
        $this->middleware('permission:brands-list|brands-create|brands-edit|brands-delete', ['only' => ['index', 'show']]);
        $this->middleware('permission:brands-create', ['only' => ['create', 'store']]);
        $this->middleware('permission:brands-edit', ['only' => ['edit', 'update']]);
        $this->middleware('permission:brands-delete', ['only' => ['destroy']]);
    }
    public function index()
    {
        $brands = $this->brands->listing(request()->keyword, max(1, min((int) (request('per_page') ?: 25), 100)));
        return view('admin.pages.settings.brands.index', compact('brands'));
    }


    public function create()
    {
        // Brands are created using the modal on the index page.
    }


    public function store(Request $request)
    {

        $this->validate($request, [
            'brand_name' => 'required',
            'slug' => 'required',
            'feature_for' => ['nullable', 'array'],
            'feature_for.*' => ['required', 'integer', 'in:1,2,3', 'distinct'],
            'showing_order_sa' => ['nullable', 'integer', 'min:0'],
            'showing_order_eur' => ['nullable', 'integer', 'min:0'],
            'meta_title' => ['nullable', 'string'],
            'meta_keyword' => ['nullable', 'string'],
            'meta_description' => ['nullable', 'string'],
            'logo' => ['nullable', 'mimes:jpeg,png,jpg,webp,gif,jfif,svg', 'max:5120'],
            'banner' => ['nullable', 'mimes:jpeg,png,jpg,webp,gif,jfif,svg', 'max:5120'],
            'banner_app' => ['nullable', 'mimes:jpeg,png,jpg,webp,gif,jfif,svg', 'max:5120'],
            'eu_banner' => ['nullable', 'mimes:jpeg,png,jpg,webp,gif,jfif,svg', 'max:5120'],
            'eu_banner_app' => ['nullable', 'mimes:jpeg,png,jpg,webp,gif,jfif,svg', 'max:5120'],
        ]);

        $brandData = [
            'feature_for' => $request->filled('feature_for') ? array_map('intval', $request->input('feature_for')) : null,
            'showing_order_sa' => $request->filled('showing_order_sa') ? (int) $request->input('showing_order_sa') : null,
            'showing_order_eur' => $request->filled('showing_order_eur') ? (int) $request->input('showing_order_eur') : null,
            'code' => $request->code,
            'brand_name' => $request->brand_name,
            'slug' => $request->slug,
            'logo_description' => $request->logo_description,
            'meta_title' => $request->filled('meta_title') ? $request->meta_title : null,
            'meta_keyword' => $request->filled('meta_keyword') ? $request->meta_keyword : null,
            'meta_description' => $request->filled('meta_description') ? $request->meta_description : null,

            'status' => 1,
            'status_2' => 0,
        ];
        $brand = $this->brands->create($brandData);

        $this->recordActivity?->__invoke(
            event: 'created',
            description: "Brand [{$brand->brand_name}] was created",
            subject: $brand,
            logName: 'brand',
            attributes: $this->brandSnapshot($brand->fresh() ?? $brand),
        );

        return redirect()->route('admin.brands.index')->with('success', 'Brand Created successfully!');
    }


    public function show($id)
    {
        //
    }


    public function edit(Request $request)
    {

        if ($request->ajax()) {
            $id = $request->id;
            $brand = $this->brands->findOrFail($id);
            $view = view('admin.pages.settings.brands.updateform', compact('brand'))->render();
            return response()->json(['html' => $view]);
        }
    }


    public function update(Request $request, $id)
    {
        $this->validate($request, [
            'feature_for' => ['nullable', 'array'],
            'feature_for.*' => ['required', 'integer', 'in:1,2,3', 'distinct'],
            'showing_order_sa' => ['nullable', 'integer', 'min:0'],
            'showing_order_eur' => ['nullable', 'integer', 'min:0'],
            'meta_title' => ['nullable', 'string'],
            'meta_keyword' => ['nullable', 'string'],
            'meta_description' => ['nullable', 'string'],
            'brand_name' => 'required',
            'slug' => 'required',
            'logo' => ['nullable', 'mimes:jpeg,png,jpg,webp,gif,jfif,svg', 'max:5120'],
            'banner' => ['nullable', 'mimes:jpeg,png,jpg,webp,gif,jfif,svg', 'max:5120'],
            'banner_app' => ['nullable', 'mimes:jpeg,png,jpg,webp,gif,jfif,svg', 'max:5120'],
            'eu_banner' => ['nullable', 'mimes:jpeg,png,jpg,webp,gif,jfif,svg', 'max:5120'],
            'eu_banner_app' => ['nullable', 'mimes:jpeg,png,jpg,webp,gif,jfif,svg', 'max:5120'],
        ]);

        $brandData = [
            'feature_for' => $request->filled('feature_for') ? array_map('intval', $request->input('feature_for')) : null,
            'showing_order_sa' => $request->filled('showing_order_sa') ? (int) $request->input('showing_order_sa') : null,
            'showing_order_eur' => $request->filled('showing_order_eur') ? (int) $request->input('showing_order_eur') : null,
            'code' => $request->code,
            'brand_name' => $request->brand_name,
            'slug' => $request->slug,
            'logo_description' => $request->logo_description,
            'meta_title' => $request->filled('meta_title') ? $request->meta_title : null,
            'meta_keyword' => $request->filled('meta_keyword') ? $request->meta_keyword : null,
            'meta_description' => $request->filled('meta_description') ? $request->meta_description : null,
        ];

        $brand = $this->brands->findOrFail((int) $id);
        $before = $this->brandSnapshot($brand);

        // Model-instance update (not a query-builder mass update) so the
        // `saved` event fires and HasS3Upload picks up any uploaded logo/banner.
        $this->brands->update((int) $id, $brandData);

        $updatedBrand = $brand->fresh() ?? $brand;
        $diff = RecordActivityLog::diff($before, $this->brandSnapshot($updatedBrand));
        if ($diff['attributes'] !== []) {
            $this->recordActivity?->__invoke(
                event: 'updated',
                description: "Brand [{$updatedBrand->brand_name}] was updated",
                subject: $updatedBrand,
                logName: 'brand',
                old: $diff['old'],
                attributes: $diff['attributes'],
            );
        }

        return redirect()->route('admin.brands.index')->with('info', 'Brand Updated successfully!');
    }


    public function destroy($id)
    {
        if ($this->brands->hasProducts((int) $id)) {
            return redirect()->back()->with('error', 'Brand can not be deleted as it has products attachment, please assign products to different brand then try again.');
        } else {
            $brand = $this->brands->findOrFail((int) $id);
            $snapshot = $this->brandSnapshot($brand);
            $this->brands->delete((int) $id);

            $this->recordActivity?->__invoke(
                event: 'deleted',
                description: "Brand [{$brand->brand_name}] was deleted",
                subject: $brand,
                logName: 'brand',
                old: $snapshot,
            );

            return redirect()->back()->with('error', 'Brand Deleted successfully!');
        }
    }

    public function activeInactive(Request $request)
    {
        $this->validate($request, [
            'status' => 'required'
        ]);
        $brand = $this->brands->findOrFail((int) $request->brand_id);
        $oldStatus = (int) $brand->status;
        $newStatus = (int) $request->status;

        $this->brands->update((int) $brand->id, ['status' => $newStatus]);

        $statusLabel = $newStatus === 1 ? 'Published' : 'Unpublished';

        $this->recordActivity?->__invoke(
            event: 'status_changed',
            description: "Brand [{$brand->brand_name}] Savers Pharma status changed to {$statusLabel}",
            subject: $brand,
            logName: 'brand',
            old: ['status' => $oldStatus],
            attributes: ['status' => $newStatus],
        );

        return redirect()->back()
            ->with('info', 'Brand Status change successfully');
    }


    public function Publish($id)
    {
        $this->changePublishStatus((int) $id, 'status', 1, 'Brand [%s] Savers Pharma status changed to Published');
        return back();
    }

    public function UnPublish($id)
    {
        $this->changePublishStatus((int) $id, 'status', 0, 'Brand [%s] Savers Pharma status changed to Unpublished');
        return back();
    }

    public function PublishForEurasia($id)
    {
        $this->changePublishStatus((int) $id, 'status_2', 1, 'Brand [%s] Eurasia status changed to Published');
        return back();
    }

    public function UnPublishForEurasia($id)
    {
        $this->changePublishStatus((int) $id, 'status_2', 0, 'Brand [%s] Eurasia status changed to Unpublished');
        return back();
    }

    private function changePublishStatus(int $id, string $column, int $newStatus, string $descriptionTemplate): void
    {
        $brand = $this->brands->findOrFail($id);
        $oldStatus = (int) $brand->{$column};

        $this->brands->publish($id, $column, $newStatus);

        $this->recordActivity?->__invoke(
            event: 'status_changed',
            description: sprintf($descriptionTemplate, $brand->brand_name),
            subject: $brand,
            logName: 'brand',
            old: [$column => $oldStatus],
            attributes: [$column => $newStatus],
        );
    }

    /**
     * Capture raw Brand columns plus any S3 logo/banner keys stored in `files`.
     *
     * @return array<string, mixed>
     */
    private function brandSnapshot(Brand $brand): array
    {
        $attributes = $brand->getAttributes();
        $mediaFields = ['logo', 'banner', 'banner_app', 'eu_banner', 'eu_banner_app'];

        try {
            $files = $brand->files()
                ->whereIn('entity_field', $mediaFields)
                ->pluck('s3_key', 'entity_field')
                ->all();
        } catch (\Throwable) {
            $files = [];
        }

        foreach ($mediaFields as $field) {
            if (isset($files[$field])) {
                $attributes[$field] = $files[$field];
            }
        }

        return $attributes;
    }
}
