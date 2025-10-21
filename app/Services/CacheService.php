<?php

// app/Services/CacheService.php
namespace App\Services;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;

class CacheService
{
    protected $defaultTtl = 300;

    public function getCacheKey(Request $request): string
    {
        $keyData = [
            'url' => $request->fullUrl(),
            'method' => $request->method(),
            'query' => $request->query()
        ];

        return 'gateway:' . md5(serialize($keyData));
    }

    public function remember(Request $request, callable $callback, $ttl = null)
    {
        // فقط GET requests و زمانی که کش فعال است
        if ($request->method() !== 'GET' || !$this->isCacheEnabled()) {
            return $callback();
        }

        //尊重 no-cache headers
        if ($request->header('Cache-Control') === 'no-cache' ||
            $request->header('X-No-Cache') === 'true') {
            return $callback();
        }

        $cacheKey = $this->getCacheKey($request);
        $ttl = $ttl ?? $this->defaultTtl;

        try {
            return Cache::remember($cacheKey, $ttl, $callback);
        } catch (\Exception $e) {
            Log::warning('Cache failed: ' . $e->getMessage());
            return $callback();
        }
    }

    public function forgetByService(string $service): void
    {
        // این متد pattern-based clearing رو ارائه نمی‌دهد
        // در عوض، version-based invalidation استفاده کنید
        $this->invalidateServiceVersion($service);
    }

    public function invalidateServiceVersion(string $service): void
    {
        $versionKey = "gateway:service_version:{$service}";
        Cache::put($versionKey, time(), 24 * 60 * 60); // 24 hours
    }

    public function getServiceVersion(string $service): int
    {
        $versionKey = "gateway:service_version:{$service}";
        return Cache::get($versionKey, 0);
    }

    public function isCacheEnabled(): bool
    {
        $driver = config('cache.default');
        return !in_array($driver, ['null', 'array']);
    }

    public function getCacheInfo(): array
    {
        return [
            'driver' => config('cache.default'),
            'enabled' => $this->isCacheEnabled(),
            'prefix' => config('cache.prefix'),
        ];
    }
}
