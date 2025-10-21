<?php

namespace App\Services;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;

class CircuitBreaker
{
    protected $serviceName;
    protected $failureThreshold;
    protected $timeout;
    protected $failureCount = 0;

    public function __construct($serviceName, $failureThreshold = 5, $timeout = 60)
    {
        $this->serviceName = $serviceName;
        $this->failureThreshold = $failureThreshold;
        $this->timeout = $timeout;
    }

    public function isAvailable(): bool
    {
        $state = Cache::get("circuit_breaker_{$this->serviceName}", 'closed');

        if ($state === 'open') {
            // چک کردن اینکه آیا باید به حالت نیمه‌باز برود
            $lastFailure = Cache::get("circuit_breaker_{$this->serviceName}_last_failure");
            if (time() - $lastFailure > $this->timeout) {
                $this->setState('half_open');
                return true;
            }
            return false;
        }

        return true;
    }

    public function recordSuccess(): void
    {
        Cache::forget("circuit_breaker_{$this->serviceName}_failures");
        Cache::forget("circuit_breaker_{$this->serviceName}_last_failure");
        $this->setState('closed');
    }

    public function recordFailure(): void
    {
        $failures = Cache::get("circuit_breaker_{$this->serviceName}_failures", 0) + 1;
        Cache::put("circuit_breaker_{$this->serviceName}_failures", $failures, $this->timeout);
        Cache::put("circuit_breaker_{$this->serviceName}_last_failure", time(), $this->timeout);

        if ($failures >= $this->failureThreshold) {
            $this->setState('open');
            Log::warning("Circuit breaker opened for service: {$this->serviceName}");
        }
    }

    protected function setState(string $state): void
    {
        Cache::put("circuit_breaker_{$this->serviceName}", $state, $this->timeout);
    }

    public function getState(): string
    {
        return Cache::get("circuit_breaker_{$this->serviceName}", 'closed');
    }
}
