<?php

namespace App\Repositories\RepositoryInterfaces;

use App\Models\Purchase;
use App\Services\Purchase\PurchaseCartService;
use App\Services\PurchaseService;
use Illuminate\Http\Request;

interface PurchaseRepositoryInterface extends BaseRepositoryInterface
{
    public function create(PurchaseCartService $cartService): array;
    public function edit(int $id, PurchaseCartService $cartService): array;
    public function store(Request $request, PurchaseCartService $cartService, PurchaseService $purchaseService): void;
    public function update(Request $request, Purchase $purchase, PurchaseCartService $cartService, PurchaseService $purchaseService): void;
}
