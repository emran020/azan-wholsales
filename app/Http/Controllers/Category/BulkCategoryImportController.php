<?php

declare(strict_types=1);

namespace App\Http\Controllers\Category;

use App\Http\Controllers\Controller;
use App\Http\Requests\Category\FilterBulkCategoryImportRequest;
use App\Repositories\Contracts\BulkCategoryImportRepositoryInterface;
use Illuminate\Contracts\View\View;

class BulkCategoryImportController extends Controller
{
    public function __construct(
        private readonly BulkCategoryImportRepositoryInterface $bulkCategoryImportRepository,
    ) {
        $this->middleware('permission:bulk-category-import');
    }

    public function __invoke(FilterBulkCategoryImportRequest $request): View
    {
        $filters = $request->filters();
        $perPage = $request->perPage(25);

        $products = $this->bulkCategoryImportRepository->filterProducts($filters, $perPage);
        $filterOptions = $this->bulkCategoryImportRepository->getFilterOptions();

        return view('admin.pages.settings.category.bulk-import', [
            'products'            => $products,
            'filterOptions'       => $filterOptions,
            'filters'             => $filters,
            'perPage'             => $perPage,
            'hasActiveFilters'    => $request->hasActiveFilters(),
            'advancedFilterCount' => $request->activeAdvancedFilterCount(),
        ]);
    }
}
