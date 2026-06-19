<?php

namespace App\Http\Livewire;

use App\Models\Product;
use App\Models\Quotation;
use App\Support\QuoteCart as QuoteCartSession;
use Illuminate\Support\Str;
use Livewire\Component;
use Livewire\WithFileUploads;

class QuoteCart extends Component
{
    use WithFileUploads;

    public $items = [];
    public $quantities = [];
    public $customer_name = '';
    public $company = '';
    public $email = '';
    public $phone = '';
    public $message = '';
    public $request_category = 'plumbing';
    public $preferred_contact_method = 'whatsapp';
    public $attachment;
    public $fulfillment_method = 'pickup';
    public $delivery_address = '';

    protected $listeners = ['refreshQuote' => 'loadQuote'];

    public function mount(): void
    {
        $this->loadQuote();
    }

    public function loadQuote(): void
    {
        $cart = QuoteCartSession::contents();
        $products = Product::whereIn('id', array_keys($cart))->orderBy('sort_order')->get();

        $this->items = $products->toArray();
        $this->quantities = [];

        foreach ($products as $product) {
            $this->quantities[$product->id] = $cart[$product->id] ?? 1;
        }
    }

    public function removeItem(int $productId): void
    {
        QuoteCartSession::remove($productId);
        $this->loadQuote();
    }

    public function incrementQuantity(int $productId): void
    {
        $quantity = (int) ($this->quantities[$productId] ?? 1);
        QuoteCartSession::update($productId, $quantity + 1);
        $this->loadQuote();
    }

    public function decrementQuantity(int $productId): void
    {
        $quantity = max(1, (int) ($this->quantities[$productId] ?? 1) - 1);
        QuoteCartSession::update($productId, $quantity);
        $this->loadQuote();
    }

    public function updateQuantity(int $productId, $quantity): void
    {
        QuoteCartSession::update($productId, max(1, (int) $quantity));
        $this->loadQuote();
    }

    public function submitQuote(): void
    {
        $this->validate([
            'customer_name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'required|string|max:50',
            'company' => 'nullable|string|max:255',
            'message' => 'nullable|string|max:1200',
            'request_category' => 'required|in:plumbing,electrical,granite',
            'preferred_contact_method' => 'required|in:phone,whatsapp,email',
            'attachment' => 'nullable|file|max:5120',
            'fulfillment_method' => 'required|in:pickup,delivery',
            'delivery_address' => 'nullable|string|max:1200|required_if:fulfillment_method,delivery',
        ]);

        $cart = QuoteCartSession::contents();
        $productIds = array_keys($cart);

        if (count($productIds) === 0) {
            $this->addError('items', 'Add at least one product to your quote request.');

            return;
        }

        $products = Product::whereIn('id', $productIds)->get()->keyBy('id');
        $orderNumber = 'SMZ-' . now()->format('Ymd') . '-' . Str::upper(Str::random(6));
        $attachmentPath = $this->attachment ? $this->attachment->store('quote-attachments', 'public') : null;

        $quotation = Quotation::create([
            'order_number' => $orderNumber,
            'order_reference' => $orderNumber,
            'customer_name' => $this->customer_name,
            'company' => $this->company,
            'email' => $this->email,
            'phone' => $this->phone,
            'payment_phone' => null,
            'message' => $this->message,
            'request_category' => $this->request_category,
            'preferred_contact_method' => $this->preferred_contact_method,
            'attachment_path' => $attachmentPath,
            'fulfillment_method' => $this->fulfillment_method,
            'delivery_address' => $this->fulfillment_method === 'delivery' ? $this->delivery_address : null,
            'payment_method' => 'manual_follow_up',
            'payment_status' => 'pending',
            'payment_provider' => 'manual',
            'proof_of_payment' => null,
            'status' => 'pending',
            'total' => 0,
            'source' => 'web_quote_request',
        ]);

        $total = 0;

        foreach ($cart as $productId => $quantity) {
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

        $quotation->update([
            'total' => $total,
            'payment_reference' => $quotation->order_reference,
            'payment_payload' => [
                'selected_method' => 'manual_follow_up',
                'follow_up_channel' => $this->preferred_contact_method,
            ],
        ]);

        QuoteCartSession::clear();
        $this->loadQuote();
        $this->reset([
            'customer_name',
            'company',
            'email',
            'phone',
            'message',
            'delivery_address',
            'attachment',
        ]);
        $this->request_category = 'plumbing';
        $this->preferred_contact_method = 'whatsapp';
        $this->fulfillment_method = 'pickup';

        session()->flash('order_success', 'Quote request submitted successfully.');

        $this->redirectRoute('orders.confirmation', ['orderNumber' => $quotation->order_number], navigate: true);
    }

    public function render()
    {
        $cart = QuoteCartSession::contents();
        $products = Product::whereIn('id', array_keys($cart))->orderBy('sort_order')->get();
        $subtotal = $products->sum(fn (Product $product) => $product->price * ($cart[$product->id] ?? 1));

        return view('livewire.quote-cart', [
            'products' => $products,
            'subtotal' => $subtotal,
            'cart' => $cart,
        ]);
    }
}
