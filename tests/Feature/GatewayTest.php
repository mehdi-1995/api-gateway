<?php

namespace Tests\Feature;

use App\Models\Service;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class GatewayTest extends TestCase
{
    use RefreshDatabase;

    public function test_service_creation()
    {
        $service = Service::create([
            'name' => 'Test Service',
            'base_url' => 'http://httpbin.org',
            'prefix' => 'test',
            'is_active' => true,
        ]);

        $this->assertDatabaseHas('services', [
            'prefix' => 'test',
        ]);
    }

    public function test_health_endpoint()
    {
        $response = $this->withGatewayHeaders()->get('/api/health');

        // ممکن است 200 یا 503 برگرداند
        $this->assertContains($response->status(), [200, 503]);

        if ($response->status() === 200) {
            $response->assertJson(['status' => 'healthy']);
        }
    }

    public function test_metrics_endpoint()
    {
        $response = $this->withGatewayHeaders()->get('/api/metrics');

        // ممکن است 200 یا 503 برگرداند
        $this->assertContains($response->status(), [200, 503]);
    }

    public function test_health_endpoint_without_api_key()
    {
        $response = $this->get('/api/health');
        $response->assertStatus(401);
    }

    public function test_health_endpoint_with_invalid_api_key()
    {
        $response = $this->withHeaders([
            'X-API-Key' => 'invalid-key',
        ])->get('/api/health');

        $response->assertStatus(401);
    }
}
