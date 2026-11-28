<?php

namespace App\Http\Controllers\Purchase;

use App\Repositories\RepositoryInterfaces\PurchaseRepositoryInterface;
use App\Services\Purchase\PurchaseCartService;

class PurchaseCreateController extends BaseAction
{
    public function __construct(PurchaseRepositoryInterface $repository)
    {
        parent::__construct($repository);
        $this->middleware('permission:purchase-create', ['only' => ['__invoke']]);
    }

    public function __invoke(PurchaseCartService $cartService)
    {
        $data = $this->repository->create($cartService);
        return view('admin.pages.purchases.add', $data);
    }
}
