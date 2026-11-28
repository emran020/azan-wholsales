<?php

namespace App\Repositories;

use App\Models\CustomerRefund;
use App\Repositories\Contracts\CustomerRefundRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class CustomerRefundRepository implements CustomerRefundRepositoryInterface
{
    public function __construct(protected CustomerRefund $model) {}

    /**
     * Get paginated customer refunds with filters.
     */
    public function all(array $filters = [], int $perPage = 25): LengthAwarePaginator
    {
        return $this->model
            ->with(['order.product_returns', 'customer', 'reseller', 'warehouse', 'creator', 'return'])
            ->withFilters($filters)
            ->orderBy('id', 'desc')
            ->paginate($perPage);
    }

    /**
     * Get aggregate statistics for filtered results.
     */
    public function getStatistics(array $filters = []): array
    {
        $query = $this->model->withFilters($filters);

        return [
            'total_refund_amount'  => (float) (clone $query)->sum('customer_refund_amount'),
            'total_refund_count'   => (int) (clone $query)->count(),
            'total_dropship_count' => (int) (clone $query)->whereNotNull('reseller_id')->count(),
            'total_reseller_count' => (int) (clone $query)->whereNotNull('reseller_id')->count(),
            'total_retail_count'   => (int) (clone $query)->whereNull('reseller_id')->count(),
        ];
    }

    /**
     * Find a customer refund by ID or fail.
     */
    public function findOrFail(int $id): CustomerRefund
    {
        return $this->model->findOrFail($id);
    }

    /**
     * Find a customer refund with specified relationships.
     */
    public function findWithRelations(int $id, array $relations = []): CustomerRefund
    {
        return $this->model->with($relations)->findOrFail($id);
    }

    /**
     * Create a new customer refund.
     */
    public function create(array $data): CustomerRefund
    {
        return $this->model->create($data);
    }

    /**
     * Delete a customer refund by ID.
     */
    public function delete(int $id): bool
    {
        $refund = $this->findOrFail($id);
        return (bool) $refund->delete();
    }

    /**
     * Generate the next unique invoice/voucher code.
     */
    public function generateNextInvoiceNo(): string
    {
        return CustomerRefund::generateInvoiceNo();
    }
}
