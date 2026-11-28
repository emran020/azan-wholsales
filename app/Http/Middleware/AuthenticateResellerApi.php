<?php

declare(strict_types=1);

namespace App\Http\Middleware;

use App\Models\Reseller;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Symfony\Component\HttpFoundation\Response;

class AuthenticateResellerApi
{
    public function handle(Request $request, Closure $next): Response
    {
        $apiKey = trim((string) $request->header('X-API-KEY', ''));
        $apiSecret = trim((string) $request->header('X-API-SECRET', ''));

        if ($apiKey === '' || $apiSecret === '') {
            return response()->json([
                'success' => false,
                'message' => 'Missing X-API-KEY or X-API-SECRET headers.',
            ], 401);
        }

        $reseller = Reseller::query()->where('api_key', $apiKey)->first();

        if (! $reseller || $reseller->api_status !== 'ACTIVE' || ! $reseller->api_secret_hash || ! Hash::check($apiSecret, $reseller->api_secret_hash)) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid or suspended reseller API credentials.',
            ], 401);
        }

        $request->attributes->set('authenticated_reseller', $reseller);

        return $next($request);
    }
}
