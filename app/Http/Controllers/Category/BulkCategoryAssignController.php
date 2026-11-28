<?php

declare(strict_types=1);

namespace App\Http\Controllers\Category;

use App\Http\Controllers\Controller;
use App\Http\Requests\Category\AssignBulkCategoryRequest;
use App\Repositories\Contracts\ActivityLogRepositoryInterface;
use App\Repositories\Contracts\BulkCategoryImportRepositoryInterface;
use App\Services\ActivityLog\RecordActivityLog;
use Illuminate\Container\Container;
use Illuminate\Http\RedirectResponse;

class BulkCategoryAssignController extends Controller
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

    public function __invoke(AssignBulkCategoryRequest $request): RedirectResponse
    {
        $categoryIds = $request->categoryIds();
        $assignMode = $request->assignMode();

        $productIds = $request->selectAll()
            ? $this->bulkCategoryImportRepository->resolveFilteredProductIds(
                $request->filters(),
                $request->excludedProductIds()
            )
            : $request->productIds();

        if ($productIds === []) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Please select at least one product to assign categories.');
        }

        $result = $this->bulkCategoryImportRepository->assignCategoriesToProducts(
            $productIds,
            $categoryIds,
            $assignMode
        );

        $productCount = $result['product_count'];
        $categoryCount = $result['category_count'];
        $inserted = $result['inserted'];
        $deleted = $result['deleted'];
        $skipped = $result['skipped'];

        if ($inserted > 0 || $deleted > 0) {
            $modeLabel = $assignMode === 'sync' ? 'Replaced' : 'Assigned';
            $this->recordActivity?->__invoke(
                event: 'updated',
                description: "{$modeLabel} {$categoryCount} category(ies) across {$productCount} product(s) via Bulk Category Import ({$inserted} added, {$deleted} removed)",
                subject: null,
                logName: 'category',
                attributes: [
                    'assign_mode'           => $assignMode,
                    'assigned_category_ids' => $categoryIds,
                    'product_count'         => $productCount,
                    'inserted_count'        => $inserted,
                    'deleted_count'         => $deleted,
                    'skipped_count'         => $skipped,
                ],
            );
        }

        if ($inserted === 0 && $deleted === 0) {
            $message = "All selected category(ies) are already assigned to the {$productCount} selected product(s). No duplicates were created.";
        } elseif ($assignMode === 'sync' && $deleted > 0) {
            $message = "Replaced categories for {$productCount} product(s) successfully ({$inserted} link(s) added, {$deleted} old link(s) removed).";
        } elseif ($skipped > 0) {
            $message = "Assigned {$inserted} new category link(s) to {$productCount} product(s) ({$skipped} existing link(s) skipped).";
        } else {
            $message = "Assigned {$categoryCount} category(ies) to {$productCount} product(s) successfully ({$inserted} link(s) added).";
        }

        return redirect()->back()
            ->with('success', $message)
            ->with('bulk_assign_cleared', true);
    }
}
