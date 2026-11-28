<?php

declare(strict_types=1);

namespace App\Services\WholesalerRouting;

use App\Models\WholesalerRouting\ApiLog;
use Illuminate\Support\Facades\Log;
use Throwable;

class ApiLogService
{
    private const REDACTED_KEYS = [
        'password',
        'secret',
        'api_secret',
        'x-api-secret',
        'authorization',
        'token',
        'access_token',
        'webhook_secret',
    ];

    /**
     * @param array<string, mixed>|null $requestHeaders
     * @param array<string, mixed>|null $requestPayload
     * @param array<string, mixed>|null $responsePayload
     */
    public function record(
        string $direction,
        string $channel,
        string $method,
        string $endpoint,
        int $statusCode,
        int $executionTimeMs,
        ?string $actorId = null,
        ?string $correlationId = null,
        ?array $requestHeaders = null,
        ?array $requestPayload = null,
        ?array $responsePayload = null,
    ): ?ApiLog {
        try {
            return ApiLog::create([
                'direction' => strtoupper($direction),
                'channel' => $channel,
                'actor_id' => $actorId,
                'correlation_id' => $correlationId,
                'method' => strtoupper($method),
                'endpoint' => mb_substr($endpoint, 0, 255),
                'request_headers' => $requestHeaders ? $this->redact($requestHeaders) : null,
                'request_payload' => $requestPayload ? $this->truncatePayload($this->redact($requestPayload)) : null,
                'response_payload' => $responsePayload ? $this->truncatePayload($this->redact($responsePayload)) : null,
                'status_code' => $statusCode,
                'execution_time_ms' => max(0, $executionTimeMs),
                'created_at' => now(),
            ]);
        } catch (Throwable $e) {
            Log::warning('Failed to write api_logs record', [
                'channel' => $channel,
                'endpoint' => $endpoint,
                'error' => $e->getMessage(),
            ]);

            return null;
        }
    }

    /**
     * @param array<string, mixed> $data
     * @return array<string, mixed>
     */
    private function redact(array $data): array
    {
        $out = [];
        foreach ($data as $key => $value) {
            $lower = strtolower((string) $key);
            $isSecret = false;
            foreach (self::REDACTED_KEYS as $needle) {
                if (str_contains($lower, $needle)) {
                    $isSecret = true;
                    break;
                }
            }

            if ($isSecret) {
                $out[$key] = '[REDACTED]';
            } elseif (is_array($value)) {
                $out[$key] = $this->redact($value);
            } else {
                $out[$key] = $value;
            }
        }

        return $out;
    }

    /**
     * @param array<string, mixed> $payload
     * @return array<string, mixed>
     */
    private function truncatePayload(array $payload): array
    {
        $maxBytes = (int) config('wholesaler-routing.api_logs.max_payload_bytes', 65536);
        $encoded = json_encode($payload);
        if ($encoded !== false && strlen($encoded) <= $maxBytes) {
            return $payload;
        }

        return [
            '_truncated' => true,
            'preview' => substr((string) $encoded, 0, min(4096, $maxBytes)),
        ];
    }
}
