<?php

namespace App\Http\Controllers\Purchase;

use App\Http\Controllers\Controller;
use App\Repositories\RepositoryInterfaces\PurchaseRepositoryInterface;

abstract class BaseAction extends Controller
{
    /**
     * @var PurchaseRepositoryInterface
     */
    protected PurchaseRepositoryInterface $repository;

    /**
     * @param PurchaseRepositoryInterface $repository
     */
    public function __construct(PurchaseRepositoryInterface $repository)
    {
        $this->repository = $repository;
    }
}
