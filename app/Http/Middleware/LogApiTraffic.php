<?php

declare(strict_types=1);

namespace App\Http\Middleware;

use App\Models\WholesalerRouting\ApiLog;
use App\Services\WholesalerRouting\ApiLogService;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class LogApiTraffic
{
    public function __construct(
        private readonly ApiLogService $apiLogs,
    ) {
    }

    public function handle(Request $request, Closure $next, string $channel = 'reseller_api'): Response
    {
        $start = microtime(true);
        /** @var Response $response */
        $response = $next($request);
        $latencyMs = (int) round((microtime(true) - $start) * 1000);

        $reseller = $request->attributes->get('authenticated_reseller');
        $decodedResponse = json_decode((string) $response->getContent(), true);

        $this->apiLogs->record(
            direction: ApiLog::DIRECTION_INBOUND,
            channel: $channel,
            method: $request->method(),
            endpoint: '/'.$request->path(),
            statusCode: $response->getStatusCode(),
            executionTimeMs: $latencyMs,
            actorId: $reseller ? (string) $reseller->id : $request->ip(),
            correlationId: is_array($decodedResponse) && isset($decodedResponse['order_id']) ? (string) $decodedResponse['order_id'] : null,
            requestHeaders: $request->headers->all(),
            requestPayload: $request->all(),
            responsePayload: is_array($decodedResponse) ? $decodedResponse : null,
        );

        return $response;
    }
}
