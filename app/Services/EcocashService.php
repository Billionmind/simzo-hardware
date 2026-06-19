<?php

namespace App\Services;

use App\Models\Quotation;
use Illuminate\Http\Client\Response;
use Illuminate\Support\Facades\Http;

class EcocashService
{
    public function initiate(Quotation $quotation): array
    {
        if (! $this->isConfigured()) {
            return [
                'payment_status' => 'manual_review',
                'payment_reference' => null,
                'payload' => [
                    'provider' => 'ecocash',
                    'mode' => 'manual_review',
                    'reason' => 'EcoCash merchant credentials are not configured.',
                ],
                'message' => 'Your order has been saved. EcoCash merchant credentials still need to be configured before customers can complete remote payment.',
            ];
        }

        $payload = [
            'merchant_code' => config('services.ecocash.merchant_code'),
            'merchant_reference' => $quotation->order_number,
            'amount' => (float) $quotation->total,
            'currency' => config('services.ecocash.currency', 'USD'),
            'customer_name' => $quotation->customer_name,
            'customer_email' => $quotation->email,
            'customer_phone' => $quotation->payment_phone ?: $quotation->phone,
            'description' => 'SIMZO HARDWARE order ' . $quotation->order_number,
            'callback_url' => route('payments.ecocash.webhook'),
            'return_url' => route('quote.index'),
        ];

        $response = Http::acceptJson()
            ->withToken(config('services.ecocash.api_key'))
            ->post(config('services.ecocash.payment_endpoint'), $payload);

        return $this->mapInitiationResponse($response, $payload);
    }

    public function isConfigured(): bool
    {
        return filled(config('services.ecocash.api_key'))
            && filled(config('services.ecocash.merchant_code'))
            && filled(config('services.ecocash.payment_endpoint'));
    }

    public function mapWebhookStatus(?string $status): string
    {
        return match (strtolower((string) $status)) {
            'paid', 'successful', 'completed', 'success' => 'paid',
            'failed', 'declined', 'cancelled', 'rejected' => 'failed',
            default => 'pending',
        };
    }

    public function verifyWebhook(string $rawBody, ?string $signature): bool
    {
        $secret = config('services.ecocash.webhook_secret');

        if (blank($secret)) {
            return ! app()->environment('production');
        }

        if (blank($signature)) {
            return false;
        }

        return hash_equals(hash_hmac('sha256', $rawBody, $secret), $signature);
    }

    private function mapInitiationResponse(Response $response, array $payload): array
    {
        if ($response->failed()) {
            return [
                'payment_status' => 'failed',
                'payment_reference' => null,
                'payload' => [
                    'request' => $payload,
                    'response' => $response->json(),
                    'http_status' => $response->status(),
                ],
                'message' => 'We could not start the EcoCash payment yet. The order was saved for manual follow-up.',
            ];
        }

        $responsePayload = $response->json() ?? [];
        $reference = $this->extractReference($responsePayload);
        $status = $this->mapWebhookStatus($responsePayload['status'] ?? 'pending');

        return [
            'payment_status' => $status === 'paid' ? 'paid' : 'pending',
            'payment_reference' => $reference,
            'payload' => [
                'request' => $payload,
                'response' => $responsePayload,
                'http_status' => $response->status(),
            ],
            'message' => $status === 'paid'
                ? 'EcoCash payment received successfully. Your order is now being prepared.'
                : 'Your EcoCash payment request has been started. Complete payment on your phone and we will prepare your order for collection or delivery.',
        ];
    }

    private function extractReference(array $payload): ?string
    {
        foreach (['payment_reference', 'reference', 'transaction_reference', 'transaction_id', 'id'] as $key) {
            if (! empty($payload[$key])) {
                return (string) $payload[$key];
            }
        }

        return null;
    }
}
