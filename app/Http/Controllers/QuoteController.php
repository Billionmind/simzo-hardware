<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Quotation;
use App\Services\EcocashService;
use App\Support\QuoteCart as QuoteCartSession;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Str;

class QuoteController extends Controller
{
    public function addItem(Request $request, Product $product)
    {
        QuoteCartSession::add($product->id);

        return redirect($this->cartReturnUrl($request))
            ->with('success', "{$product->name} has been added to your quote list.");
    }

    public function submit(Request $request, EcocashService $ecocashService)
    {
        $data = $request->validate([
            'customer_name' => 'required|string|max:255',
            'company' => 'nullable|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'required|string|max:50',
            'payment_phone' => 'required|string|max:50',
            'message' => 'nullable|string|max:1200',
            'fulfillment_method' => 'required|in:pickup,delivery',
            'delivery_address' => 'nullable|string|max:1200|required_if:fulfillment_method,delivery',
        ]);

        $quoteItems = QuoteCartSession::contents();

        if (count($quoteItems) === 0) {
            return redirect()->route('quote.index')->with('error', 'Please add at least one product to your quote request.');
        }

        $products = Product::whereIn('id', array_keys($quoteItems))->get()->keyBy('id');

        $quotation = Quotation::create([
            'order_number' => 'SMZ-' . now()->format('Ymd') . '-' . Str::upper(Str::random(6)),
            'customer_name' => $data['customer_name'],
            'company' => $data['company'] ?? null,
            'email' => $data['email'],
            'phone' => $data['phone'],
            'message' => $data['message'] ?? null,
            'status' => 'pending',
            'total' => 0,
            'source' => 'web',
            'fulfillment_method' => $data['fulfillment_method'],
            'delivery_address' => $data['delivery_address'] ?? null,
            'payment_method' => 'ecocash',
            'payment_status' => 'pending',
            'payment_provider' => 'ecocash',
            'payment_phone' => $data['payment_phone'],
        ]);

        $total = 0;

        foreach ($quoteItems as $productId => $quantity) {
            $product = $products->get((int) $productId);

            if (! $product) {
                continue;
            }

            $itemTotal = $product->price * $quantity;
            $quotation->items()->create([
                'product_id' => $product->id,
                'quantity' => $quantity,
                'unit_price' => $product->price,
                'total_price' => $itemTotal,
            ]);
            $total += $itemTotal;
        }

        $quotation->update(['total' => $total]);
        $payment = $ecocashService->initiate($quotation);
        $quotation->update([
            'payment_status' => $payment['payment_status'],
            'payment_reference' => $payment['payment_reference'],
            'payment_payload' => $payment['payload'],
        ]);
        QuoteCartSession::clear();

        return redirect()->route('quote.index')->with('success', $payment['message']);
    }

    private function cartReturnUrl(Request $request): string
    {
        $fallback = route('products.index');
        $previousUrl = url()->previous();

        if (! filled($previousUrl)) {
            return $fallback;
        }

        $path = parse_url($previousUrl, PHP_URL_PATH) ?: '';
        $query = parse_url($previousUrl, PHP_URL_QUERY);
        $fragment = match (true) {
            str_ends_with($path, '/products') => 'catalog-products',
            str_ends_with($path, '/quote') => 'quote-products',
            $path === '/' || $path === '' => 'featured-products',
            default => null,
        };

        $rebuiltUrl = $path === '' ? $previousUrl : url($path) . ($query ? '?' . $query : '');

        return $fragment ? $rebuiltUrl . '#' . $fragment : $rebuiltUrl;
    }
}
