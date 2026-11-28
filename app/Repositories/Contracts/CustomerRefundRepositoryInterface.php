<?php

namespace App\Repositories\Contracts;

use App\Models\CustomerRefund;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

interface CustomerRefundRepositoryInterface
{
    /**
     * Get paginated customer refunds with filters.
     */
    public function all(array $filters = [], int $perPage = 25): LengthAwarePaginator;

    /**
     * Get aggregate statistics for filtered results.
     */
    public function getStatistics(array $filters = []): array;

    /**
     * Find a customer refund by ID or fail.
     */
    public function findOrFail(int $id): CustomerRefund;

    /**
     * Find a customer refund with specified relationships.
     */
    public function findWithRelations(int $id, array $relations = []): CustomerRefund;

    /**
     * Create a new customer refund.
     */
    public function create(array $data): CustomerRefund;

    /**
     * Delete a customer refund by ID.
     */
    public function delete(int $id): bool;

    /**
     * Generate the next unique invoice/voucher code.
     */
    public function generateNextInvoiceNo(): string;
}
