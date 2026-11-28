<?php

namespace App\Http\Controllers\Purchase;

use App\Models\Purchase;
use App\Repositories\RepositoryInterfaces\PurchaseRepositoryInterface;
use App\Services\Purchase\PurchaseCartService;

class PurchaseEditController extends BaseAction
{
    public function __construct(PurchaseRepositoryInterface $repository)
    {
        parent::__construct($repository);
        $this->middleware('permission:purchase-edit', ['only' => ['__invoke']]);
    }

    public function __invoke($id, PurchaseCartService $cartService)
    {
        $data = $this->repository->edit($id, $cartService);
        return view('admin.pages.purchases.edit_latest', $data);
    }
}
