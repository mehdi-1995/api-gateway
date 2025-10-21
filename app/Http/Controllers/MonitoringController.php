<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;

class MonitoringController extends Controller
{
    public function health(): JsonResponse
    {
        return response()->json([
            'status' => 'healthy',
            'timestamp' => now(),
            'service' => 'API Gateway'
        ]);
    }

    public function metrics(): JsonResponse
    {
        return response()->json([
            'total_requests' => 0,
            'error_rate' => 0,
            'average_response_time' => 0,
            'services_health' => []
        ]);
    }
}
