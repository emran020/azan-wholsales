<?php

declare(strict_types=1);

namespace App\Http\Controllers\WholesalerRouting;

use App\Http\Controllers\Controller;
use App\Models\WholesalerRouting\ApiLog;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ApiLogController extends Controller
{
    public function index(Request $request): View
    {
        $direction = (string) $request->query('direction', '');
        $channel = (string) $request->query('channel', '');
        $status = (string) $request->query('status', '');

        $logs = ApiLog::query()
            ->when($direction !== '', fn ($q) => $q->where('direction', $direction))
            ->when($channel !== '', fn ($q) => $q->where('channel', $channel))
            ->when($status === 'errors', fn ($q) => $q->where(fn ($s) => $s->where('status_code', '>=', 400)->orWhere('status_code', 0)))
            ->latest('created_at')
            ->paginate(30)
            ->withQueryString();

        return view('admin.pages.wholesaler-routing.api-logs.index', compact('logs', 'direction', 'channel', 'status'));
    }
}
