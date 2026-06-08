<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class PayPalService
{
    protected string $clientId;
    protected string $clientSecret;
    protected string $baseUrl;

    public function __construct()
    {
        $this->clientId = config('paypal.client_id');
        $this->clientSecret = config('paypal.client_secret');
        $this->baseUrl = config('paypal.base_url');
        
        // Log configuration on init for debugging
        if (!$this->clientId || !$this->clientSecret) {
            Log::error('PayPal configuration missing', [
                'has_client_id' => !empty($this->clientId),
                'has_client_secret' => !empty($this->clientSecret),
            ]);
        }
    }

    protected function getAccessToken(): ?string
    {
        try {
            $response = Http::asForm()
                ->withBasicAuth($this->clientId, $this->clientSecret)
                ->timeout(10)
                ->post("{$this->baseUrl}/v1/oauth2/token", [
                    'grant_type' => 'client_credentials',
                ]);

            if ($response->successful()) {
                return $response->json('access_token');
            }

            Log::error('PayPal token error', [
                'status' => $response->status(),
                'body' => $response->json(),
            ]);

            return null;
        } catch (\Exception $e) {
            Log::error('PayPal token exception', ['error' => $e->getMessage()]);
            return null;
        }
    }

    public function createOrder(float $amount, string $currency = 'USD', string $description = ''): ?array
    {
        $token = $this->getAccessToken();
        if (!$token) {
            Log::error('PayPal: Could not obtain access token');
            return null;
        }

        try {
            $response = Http::withToken($token)
                ->timeout(15)
                ->post("{$this->baseUrl}/v2/checkout/orders", [
                    'intent' => 'CAPTURE',
                    'purchase_units' => [[
                        'amount' => [
                            'currency_code' => $currency,
                            'value' => number_format($amount, 2, '.', ''),
                        ],
                        'description' => $description,
                    ]],
                    'application_context' => [
                        'return_url'  => route('payment.success'),
                        'cancel_url'  => route('payment.cancel'),
                        'brand_name'  => 'Colmi CV',
                        'user_action' => 'PAY_NOW',
                    ],
                ]);

            if ($response->successful()) {
                $data = $response->json();
                Log::info('PayPal order created', ['order_id' => $data['id'] ?? null]);
                return $data;
            }

            Log::error('PayPal order creation error', [
                'status' => $response->status(),
                'body' => $response->json(),
            ]);

            return null;
        } catch (\Exception $e) {
            Log::error('PayPal order creation exception', ['error' => $e->getMessage()]);
            return null;
        }
    }

    public function captureOrder(string $orderId): ?array
    {
        $token = $this->getAccessToken();
        if (!$token) {
            Log::error('PayPal: Could not obtain access token for capture');
            return null;
        }

        try {
            $response = Http::withToken($token)
                ->withBody('{}', 'application/json')
                ->timeout(15)
                ->post("{$this->baseUrl}/v2/checkout/orders/{$orderId}/capture");

            if ($response->successful()) {
                $data = $response->json();
                Log::info('PayPal order captured', ['order_id' => $orderId, 'status' => $data['status'] ?? null]);
                return $data;
            }

            Log::error('PayPal order capture error', [
                'order_id' => $orderId,
                'status' => $response->status(),
                'body' => $response->json(),
            ]);

            return null;
        } catch (\Exception $e) {
            Log::error('PayPal order capture exception', ['error' => $e->getMessage()]);
            return null;
        }
    }
}
