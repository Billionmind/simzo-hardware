<?php

namespace App\Http\Controllers;

use App\Models\Quotation;
use App\Services\EcocashService;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EcocashWebhookController extends Controller
{
    public function __invoke(Request $request, EcocashService $ecocashService): Response
    {
        $signature = $request->header('X-Ecocash-Signature');

        if (! $ecocashService->verifyWebhook($request->getContent(), $signature)) {
            abort(403);
        }

        $payload = $request->all();
        $merchantReference = $payload['merchant_reference']
            ?? $payload['reference']
            ?? data_get($payload, 'data.merchant_reference')
            ?? data_get($payload, 'data.reference');

        if (! $merchantReference) {
            return response()->noContent();
        }

        $quotation = Quotation::query()
            ->where('order_number', $merchantReference)
            ->orWhere('payment_reference', $merchantReference)
            ->first();

        if (! $quotation) {
            return response()->noContent();
        }

        $quotation->update([
            'payment_status' => $ecocashService->mapWebhookStatus($payload['status'] ?? data_get($payload, 'data.status')),
            'payment_reference' => $quotation->payment_reference ?? ($payload['payment_reference'] ?? $payload['reference'] ?? null),
            'payment_payload' => $payload,
        ]);

        return response()->noContent();
    }
}
