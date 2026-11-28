<?php

namespace App\Http\Controllers\Sales;

use App\Http\Controllers\Controller;
use App\Services\Sales\OrderCreateService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SalesNewStoreController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:sales-create', ['only' => ['__invoke']]);
    }
    public function __invoke(Request $request, OrderCreateService $orderCreateService)
    {
        DB::beginTransaction();
        try {
            $orderCreateService->newCreate($request);

            DB::commit();
            return redirect()
                ->route('admin.sales.index')
                ->with('success', 'Sale completed successfully');
        } catch (\Throwable $e) {
            DB::rollBack();
            return redirect()
                ->back()
                ->with('error', 'Something went wrong: ' . $e->getMessage());
        }
    }
}
