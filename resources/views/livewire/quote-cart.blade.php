@php
    $supportPhone = $siteSettings?->support_phone ?: config('simzo.support_phone');
    $supportPhoneDisplay = $siteSettings?->support_phone_display ?: config('simzo.support_phone_display');
    $whatsAppPhone = $siteSettings?->whatsapp_phone ?: $supportPhone;
    $cartMessage = rawurlencode("Hello SIMZO HARDWARE, I want help with my quote request. Items: " . $products->map(fn ($product) => $product->name . ' x' . ($cart[$product->id] ?? 1))->implode(', '));
@endphp

<div
    x-data="{
        open: false,
        added: false,
        notifyAdded() {
            this.added = true;
            setTimeout(() => this.added = false, 1800);
        }
    }"
    x-on:quote-updated.window="notifyAdded()"
    x-cloak
    class="fixed inset-x-0 bottom-0 z-50 flex justify-end p-3 sm:inset-auto sm:bottom-6 sm:right-6 sm:p-0"
>
    <div class="w-full max-w-md lg:max-w-6xl">
        <div x-show="added && !open" x-transition class="mb-3 rounded-2xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-semibold text-emerald-900 shadow-lg">
            Item added to your quote request.
        </div>

        <div id="cart-panel" x-show="open" x-transition class="mb-3 overflow-hidden rounded-3xl border border-slate-200 bg-white shadow-2xl">
            <div class="flex items-center justify-between border-b border-slate-200 px-5 py-4">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-[0.2em] text-slate-500">Quote Request</p>
                    <h2 class="font-display text-2xl font-bold text-slate-950">Request Details</h2>
                </div>
                <div class="flex items-center gap-3">
                    <a href="{{ route('quote.index') }}" class="rounded-full border border-slate-200 px-3 py-1.5 text-sm font-semibold text-slate-700">Open page</a>
                    <button type="button" @click="open = false" class="rounded-full border border-slate-200 px-3 py-1.5 text-sm font-semibold text-slate-700">Close</button>
                </div>
            </div>

            <div class="max-h-[80vh] overflow-y-auto p-5">
                @if($products->isEmpty())
                    <div class="rounded-2xl bg-slate-50 p-5">
                        <p class="font-display text-xl font-bold text-slate-950">Your quote list is empty.</p>
                        <p class="mt-2 text-sm leading-6 text-slate-600">Add products from the catalog to start your request.</p>
                        <a href="{{ route('products.index') }}" class="mt-4 inline-flex rounded-full bg-[linear-gradient(135deg,#f8c33a_0%,#f5b301_100%)] px-4 py-2.5 text-sm font-bold text-slate-950">
                            Browse Products
                        </a>
                    </div>
                @else
                    <div class="grid gap-6 lg:grid-cols-[minmax(0,1fr)_340px]">
                        <div class="space-y-4">
                            <div class="space-y-3">
                                @foreach($products as $product)
                                    <div class="rounded-2xl border border-slate-200 p-4">
                                        <div class="flex items-start gap-3">
                                            <img src="{{ $product->primary_image_url }}" alt="{{ $product->name }}" class="h-16 w-16 rounded-2xl border border-slate-200 bg-slate-50 object-contain p-2">
                                            <div class="min-w-0 flex-1">
                                                <h3 class="truncate font-semibold text-slate-950">{{ $product->name }}</h3>
                                                <p class="mt-1 text-sm font-semibold text-slate-700">{{ number_format((float) $product->price, 2) }} each</p>

                                                <div class="mt-3 flex flex-wrap items-center gap-3">
                                                    <div class="inline-flex items-center overflow-hidden rounded-full border border-slate-200">
                                                        <button type="button" wire:click="decrementQuantity({{ $product->id }})" class="px-3 py-2 text-sm font-bold text-slate-700 hover:bg-slate-100">-</button>
                                                        <input
                                                            type="number"
                                                            min="1"
                                                            wire:change="updateQuantity({{ $product->id }}, $event.target.value)"
                                                            value="{{ $cart[$product->id] ?? 1 }}"
                                                            class="w-14 border-x border-slate-200 px-2 py-2 text-center text-sm font-semibold text-slate-900 outline-none"
                                                        >
                                                        <button type="button" wire:click="incrementQuantity({{ $product->id }})" class="px-3 py-2 text-sm font-bold text-slate-700 hover:bg-slate-100">+</button>
                                                    </div>
                                                    <p class="text-sm text-slate-600">Total: <span class="font-semibold text-slate-950">{{ number_format((float) ($product->price * ($cart[$product->id] ?? 1)), 2) }}</span></p>
                                                </div>
                                            </div>
                                            <button type="button" wire:click.prevent="removeItem({{ $product->id }})" class="text-xs font-semibold text-slate-500 hover:text-slate-950">Remove</button>
                                        </div>
                                    </div>
                                @endforeach
                            </div>

                            <form wire:submit.prevent="submitQuote" class="space-y-4 rounded-2xl border border-slate-200 p-4">
                                <div class="grid gap-4 sm:grid-cols-2">
                                    <input wire:model.defer="customer_name" type="text" placeholder="Customer name" class="w-full rounded-2xl border border-slate-200 px-4 py-3 text-sm text-slate-900 outline-none focus:border-amber-400">
                                    <input wire:model.defer="phone" type="text" placeholder="Phone number" class="w-full rounded-2xl border border-slate-200 px-4 py-3 text-sm text-slate-900 outline-none focus:border-amber-400">
                                </div>

                                <div class="grid gap-4 sm:grid-cols-2">
                                    <input wire:model.defer="email" type="email" placeholder="Email address" class="w-full rounded-2xl border border-slate-200 px-4 py-3 text-sm text-slate-900 outline-none focus:border-amber-400">
                                    <input wire:model.defer="company" type="text" placeholder="Company (optional)" class="w-full rounded-2xl border border-slate-200 px-4 py-3 text-sm text-slate-900 outline-none focus:border-amber-400">
                                </div>

                                <div class="grid gap-4 sm:grid-cols-2">
                                    <select wire:model.defer="request_category" class="w-full rounded-2xl border border-slate-200 px-4 py-3 text-sm text-slate-900 outline-none focus:border-amber-400">
                                        <option value="plumbing">Plumbing</option>
                                        <option value="electrical">Electrical</option>
                                        <option value="granite">Granite</option>
                                    </select>
                                    <select wire:model.defer="preferred_contact_method" class="w-full rounded-2xl border border-slate-200 px-4 py-3 text-sm text-slate-900 outline-none focus:border-amber-400">
                                        <option value="whatsapp">Preferred contact: WhatsApp</option>
                                        <option value="phone">Preferred contact: Phone</option>
                                        <option value="email">Preferred contact: Email</option>
                                    </select>
                                </div>

                                <div>
                                    <input wire:model="attachment" type="file" class="w-full rounded-2xl border border-slate-200 px-4 py-3 text-sm text-slate-900">
                                    <p class="mt-2 text-xs text-slate-500">Upload a drawing, measurements sheet, or reference image if needed.</p>
                                </div>

                                <div class="grid gap-3 sm:grid-cols-2">
                                    <label class="rounded-2xl border border-slate-200 px-4 py-3 text-sm text-slate-900">
                                        <input wire:model.live="fulfillment_method" type="radio" value="pickup" class="mr-2">
                                        Store pickup
                                    </label>
                                    <label class="rounded-2xl border border-slate-200 px-4 py-3 text-sm text-slate-900">
                                        <input wire:model.live="fulfillment_method" type="radio" value="delivery" class="mr-2">
                                        Delivery
                                    </label>
                                </div>

                                @if($fulfillment_method === 'delivery')
                                    <textarea wire:model.defer="delivery_address" rows="3" placeholder="Delivery address" class="w-full rounded-2xl border border-slate-200 px-4 py-3 text-sm text-slate-900 outline-none focus:border-amber-400"></textarea>
                                @endif

                                <textarea wire:model.defer="message" rows="4" placeholder="Describe your requirements" class="w-full rounded-2xl border border-slate-200 px-4 py-3 text-sm text-slate-900 outline-none focus:border-amber-400"></textarea>

                                <div class="rounded-2xl border border-slate-200 bg-slate-50 p-4">
                                    <p class="text-sm font-bold uppercase tracking-[0.22em] text-slate-500">Need urgent help?</p>
                                    <p class="mt-2 text-sm leading-6 text-slate-700">Chat with our team on WhatsApp while your quote request is being prepared.</p>
                                    <a href="https://wa.me/{{ $whatsAppPhone }}?text={{ $cartMessage }}" target="_blank" class="mt-4 inline-flex w-full items-center justify-center rounded-full bg-emerald-500 px-5 py-3 text-sm font-bold text-white transition hover:bg-emerald-600">
                                        Chat on WhatsApp
                                    </a>
                                </div>

                                @if($errors->any())
                                    <div class="rounded-2xl border border-red-200 bg-red-50 p-4 text-sm text-red-700">
                                        <ul class="space-y-1">
                                            @foreach($errors->all() as $error)
                                                <li>{{ $error }}</li>
                                            @endforeach
                                        </ul>
                                    </div>
                                @endif

                                <button type="submit" wire:loading.attr="disabled" wire:target="submitQuote,attachment" class="w-full rounded-full bg-[linear-gradient(135deg,#f8c33a_0%,#f5b301_100%)] px-5 py-3 text-sm font-bold text-slate-950 transition hover:brightness-105 disabled:cursor-not-allowed disabled:opacity-70">
                                    <span wire:loading.remove wire:target="submitQuote,attachment">Submit Quote Request</span>
                                    <span wire:loading wire:target="submitQuote,attachment">Submitting...</span>
                                </button>
                            </form>
                        </div>

                        <aside class="lg:sticky lg:top-4">
                            <div class="rounded-2xl border border-slate-200 bg-slate-50 p-5">
                                <p class="text-sm font-bold uppercase tracking-[0.22em] text-slate-500">Request Summary</p>
                                <div class="mt-4 space-y-3">
                                    @foreach($products as $product)
                                        <div class="flex items-start justify-between gap-3 text-sm">
                                            <div>
                                                <p class="font-semibold text-slate-950">{{ $product->name }}</p>
                                                <p class="text-slate-500">Qty {{ $cart[$product->id] ?? 1 }}</p>
                                            </div>
                                            <span class="font-semibold text-slate-950">{{ number_format((float) ($product->price * ($cart[$product->id] ?? 1)), 2) }}</span>
                                        </div>
                                    @endforeach
                                </div>
                                <div class="mt-5 border-t border-slate-200 pt-4">
                                    <div class="flex items-center justify-between">
                                        <span class="text-sm font-semibold text-slate-600">Estimated total</span>
                                        <span class="font-display text-2xl font-bold text-slate-950">{{ number_format((float) $subtotal, 2) }}</span>
                                    </div>
                                    <p class="mt-3 text-xs leading-6 text-slate-500">For fast help call {{ $supportPhoneDisplay }} or submit your request here and our team will follow up.</p>
                                </div>
                            </div>
                        </aside>
                    </div>
                @endif
            </div>
        </div>

        <div class="flex justify-end">
            <button type="button" @click="open = !open" class="inline-flex items-center gap-3 rounded-full bg-slate-950 px-5 py-4 text-sm font-bold text-white shadow-2xl transition hover:bg-slate-800">
                <span class="inline-flex h-10 w-10 items-center justify-center rounded-full bg-amber-400 text-slate-950">{{ array_sum($cart) }}</span>
                {{ $products->isEmpty() ? 'Quote List' : 'Open Quote List' }}
            </button>
        </div>
    </div>
</div>
