<?php

namespace App\Http\Controllers\Pos;

use App\Http\Controllers\Controller;
use App\Services\Pos\PosCacheService;
use App\Services\Pos\PosOrderCreateService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class StorePosController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:pos-create', ['only' => ['__invoke']]);
    }

    public function __invoke(
        Request $request,
        PosOrderCreateService $posOrderCreateService,
        PosCacheService $posCache
    ) {
        // If accessed via GET, behave as session clear (backward compatibility)
        if ($request->isMethod('get')) {
            $posCache->clearAll();

            if ($request->ajax() || $request->wantsJson()) {
                return response()->json(['status' => 'success', 'message' => 'Session Clear Successfully!']);
            }

            return back()->with('info', 'Session Clear Successfully!');
        }

        // Process POST store request with database transaction
        DB::beginTransaction();
        try {
            $order = $posOrderCreateService->create($request);

            DB::commit();

            if ($request->ajax() || $request->wantsJson()) {
                return response()->json([
                    'status'       => 'success',
                    'message'      => 'Sale completed successfully',
                    'order_id'     => $order->id,
                    'redirect_url' => route('admin.pos.printReciept', $order->id),
                ]);
            }

            return redirect()
                ->route('admin.pos.printReciept', $order->id)
                ->with('success', 'Sale completed successfully');
        } catch (\Throwable $e) {
            DB::rollBack();

            \Illuminate\Support\Facades\Log::error('POS Store Error: ' . $e->getMessage(), [
                'exception' => $e,
                'request'   => $request->except(['_token']),
            ]);

            if ($request->ajax() || $request->wantsJson()) {
                return response()->json([
                    'status'  => 'error',
                    'message' => 'Something went wrong: ' . $e->getMessage(),
                ], 422);
            }

            return redirect()
                ->back()
                ->withInput()
                ->with('error', 'Something went wrong: ' . $e->getMessage());
        }
    }
}
