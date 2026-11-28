<?php

declare(strict_types=1);

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Spatie\Activitylog\Facades\LogBatch;
use Symfony\Component\HttpFoundation\Response;

/**
 * Assigns an in-memory correlation batch UUID to each HTTP request so multiple
 * activity logs recorded within one request share a single batch_uuid.
 */
class ActivityLogBatchMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        if (LogBatch::isOpen()) {
            return $next($request);
        }

        LogBatch::startBatch();

        try {
            return $next($request);
        } finally {
            LogBatch::endBatch();
        }
    }
}
