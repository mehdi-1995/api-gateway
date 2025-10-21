<?php

namespace App\Http\Controllers;

use App\Models\Service;
use GuzzleHttp\Client;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class GatewayController extends Controller
{
    protected $client;

    public function __construct()
    {
        $this->client = new Client();
    }

    public function handleRequest(Request $request, $service, $path = '')
    {
        try {
            // پیدا کردن سرویس
            $serviceModel = Service::where('prefix', $service)
                ->where('is_active', true)
                ->firstOrFail();

            // ساخت URL کامل
            $targetUrl = rtrim($serviceModel->base_url, '/') . '/' . $path;

            // پارامترهای کوئری
            $queryParams = $request->query();

            // هدرها (می‌توانید فیلتر کنید)
            $headers = $this->filterHeaders($request->headers->all());

            // درخواست به سرویس مقصد
            $response = $this->client->request(
                $request->method(),
                $targetUrl,
                [
                    'query' => $queryParams,
                    'headers' => $headers,
                    'json' => $request->all(),
                    'timeout' => 30,
                ]
            );

            // بازگرداندن پاسخ
            return response(
                $response->getBody()->getContents(),
                $response->getStatusCode()
            )->withHeaders($response->getHeaders());
        } catch (\Exception $e) {
            Log::error('Gateway Error: ' . $e->getMessage());

            return response()->json([
                'error' => 'Service unavailable',
                'message' => $e->getMessage()
            ], 503);
        }
    }

    protected function filterHeaders($headers)
    {
        // حذف هدرهای غیر ضروری
        $unwantedHeaders = ['host', 'content-length'];

        return collect($headers)
            ->reject(fn($value, $key) => in_array(strtolower($key), $unwantedHeaders))
            ->map(fn($value) => $value[0])
            ->toArray();
    }
}
