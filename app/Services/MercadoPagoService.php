<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class MercadoPagoService
{
    protected string $accessToken;
    protected string $baseUrl = 'https://api.mercadopago.com';

    public function __construct()
    {
        $this->accessToken = env('MERCADOPAGO_ACCESS_TOKEN', '');
    }

    public function createPreference(float $amount, string $description, int $planId): ?array
    {
        // CLP no acepta decimales
        $unitPrice = (int) round($amount);

        try {
            $response = Http::withHeaders([
                'Authorization' => 'Bearer ' . $this->accessToken,
                'Content-Type'  => 'application/json',
            ])
            ->timeout(20)
            ->post("{$this->baseUrl}/checkout/preferences", [
                'items' => [[
                    'title'       => $description,
                    'quantity'    => 1,
                    'unit_price'  => $unitPrice,
                    'currency_id' => 'CLP',
                ]],
                'back_urls' => [
                    'success' => route('payment.mp.success'),
                    'failure' => route('payment.mp.cancel'),
                    'pending' => route('payment.mp.cancel'),
                ],
                'auto_return'        => 'approved',
                'external_reference' => (string) $planId,
            ]);

            if ($response->successful()) {
                return $response->json();
            }

            Log::error('MercadoPago preference error', [
                'status' => $response->status(),
                'body'   => $response->body(),
                'amount' => $unitPrice,
            ]);

            return null;
        } catch (\Exception $e) {
            Log::error('MercadoPago preference exception', ['error' => $e->getMessage()]);
            return null;
        }
    }

    public function getPayment(string $paymentId): ?array
    {
        try {
            $response = Http::withHeaders([
                'Authorization' => 'Bearer ' . $this->accessToken,
            ])
            ->timeout(10)
            ->get("{$this->baseUrl}/v1/payments/{$paymentId}");

            if ($response->successful()) {
                return $response->json();
            }

            return null;
        } catch (\Exception $e) {
            Log::error('MercadoPago get payment exception', ['error' => $e->getMessage()]);
            return null;
        }
    }
}
