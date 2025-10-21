<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpFoundation\Response;

class GatewayAuth
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // بررسی API Key
        $apiKey = $request->header('X-API-Key');

        if (!$this->isValidApiKey($apiKey)) {
            Log::warning('Unauthorized API access attempt', [
                'ip' => $request->ip(),
                'url' => $request->fullUrl()
            ]);

            return response()->json([
                'error' => 'Unauthorized',
                'message' => 'Invalid API Key'
            ], 401);
        }

        // لاگ درخواست
        $this->logRequest($request);

        return $next($request);
    }

    protected function isValidApiKey(?string $apiKey): bool
    {
        if (!$apiKey) {
            return false;
        }

        // منطق بررسی API Key
        return $apiKey === config('gateway.api_key');
    }

    protected function logRequest(Request $request): void
    {
        // لاگ کردن درخواست‌ها
        Log::info('Gateway Request', [
            'method' => $request->method(),
            'url' => $request->fullUrl(),
            'ip' => $request->ip(),
            'user_agent' => $request->userAgent(),
            'timestamp' => now()->toISOString()
        ]);
    }
}
