<?php

namespace App\Http\Controllers;

use App\Models\ProductOrder;
use App\Services\RecordLockService;
use Illuminate\Http\Request;

class RecordLockController extends Controller
{
    public function heartbeat(Request $request, RecordLockService $lockService)
    {
        $request->validate([
            'lockable_type' => 'required|string',
            'lockable_id' => 'required|integer',
        ]);

        $model = $request->lockable_type::find($request->lockable_id);

        if (!$model) {
            return response()->json(['status' => 'error', 'message' => 'Record not found.'], 404);
        }

        $renewed = $lockService->heartbeat($model, auth()->id());

        if (!$renewed) {
            return response()->json(['status' => 'error', 'message' => 'Lock not found or expired.'], 403);
        }

        return response()->json(['status' => 'ok', 'expires_at' => now()->addMinutes(5)->toDateTimeString()]);
    }

    public function release(Request $request, RecordLockService $lockService)
    {
        $request->validate([
            'lockable_type' => 'required|string',
            'lockable_id' => 'required|integer',
        ]);

        $model = $request->lockable_type::find($request->lockable_id);

        if (!$model) {
            return response()->json(['status' => 'error', 'message' => 'Record not found.'], 404);
        }

        $lockService->release($model, auth()->id());

        return response()->json(['status' => 'ok']);
    }
}
