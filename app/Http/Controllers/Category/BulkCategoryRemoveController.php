<?php

declare(strict_types=1);

namespace App\Http\Controllers\Category;

use App\Http\Controllers\Controller;
use App\Http\Requests\Category\RemoveBulkCategoryRequest;
use App\Repositories\Contracts\ActivityLogRepositoryInterface;
use App\Repositories\Contracts\BulkCategoryImportRepositoryInterface;
use App\Services\ActivityLog\RecordActivityLog;
use Illuminate\Container\Container;
use Illuminate\Http\RedirectResponse;

class BulkCategoryRemoveController extends Controller
{
    private readonly ?RecordActivityLog $recordActivity;

    public function __construct(
        private readonly BulkCategoryImportRepositoryInterface $bulkCategoryImportRepository,
        ?RecordActivityLog $recordActivity = null,
    ) {
        $this->recordActivity = $recordActivity ?? (
            Container::getInstance()?->bound(ActivityLogRepositoryInterface::class)
                ? app(RecordActivityLog::class)
                : null
        );
        $this->middleware('permission:bulk-category-import');
    }

    public function __invoke(RemoveBulkCategoryRequest $request): RedirectResponse
    {
        $categoryIds = $request->categoryIds();

        $productIds = $request->selectAll()
            ? $this->bulkCategoryImportRepository->resolveFilteredProductIds(
                $request->filters(),
                $request->excludedProductIds()
            )
            : $request->productIds();

        if ($productIds === []) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Please select at least one product to remove categories from.');
        }

        $result = $this->bulkCategoryImportRepository->removeCategoriesFromProducts(
            $productIds,
            $categoryIds
        );

        $productCount = $result['product_count'];
        $categoryCount = $result['category_count'];
        $deleted = $result['deleted'];

        if ($deleted > 0) {
            $this->recordActivity?->__invoke(
                event: 'updated',
                description: "Removed {$categoryCount} category(ies) from {$productCount} product(s) via Bulk Category Import ({$deleted} link(s) removed)",
                subject: null,
                logName: 'category',
                attributes: [
                    'action'               => 'detach',
                    'removed_category_ids' => $categoryIds,
                    'product_count'        => $productCount,
                    'deleted_count'        => $deleted,
                ],
            );

            return redirect()->back()
                ->with('success', "Removed {$deleted} category link(s) from {$productCount} product(s) successfully. Other categories remain unchanged.")
                ->with('bulk_assign_cleared', true);
        }

        return redirect()->back()
            ->with('info', "None of the selected category(ies) were assigned to the {$productCount} selected product(s).");
    }
}
