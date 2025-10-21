<?php

namespace Tests;

use Illuminate\Foundation\Testing\TestCase as BaseTestCase;

abstract class TestCase extends BaseTestCase
{
    // در لاراول ۱۲ معمولاً از CreatesApplication استفاده نمی‌شود
    // protected $enablesPackageDiscoveries = true;

    protected function setUp(): void
    {
        parent::setUp();

        // غیرفعال کردن احراز هویت در محیط تست
        config(['gateway.api_key' => null]);
    }

    protected function withGatewayHeaders(array $headers = [])
    {
        $defaultHeaders = [
            'Accept' => 'application/json',
        ];

        // فقط اگر API Key تنظیم شده باشد، اضافه کنید
        if (config('gateway.api_key')) {
            $defaultHeaders['X-API-Key'] = config('gateway.api_key');
        }

        return $this->withHeaders(array_merge($defaultHeaders, $headers));
    }
}
