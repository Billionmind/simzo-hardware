@props([
    'product',
    'quoteMode' => 'post',
    'quantity' => 1,
])

@php
    $availability = $product->is_featured ? 'In Stock' : (($product->price ?? 0) > 0 ? 'Available' : 'Check Availability');
@endphp

<article {{ $attributes->class('group flex h-full flex-col overflow-hidden rounded-[2rem] border border-white/70 bg-white/90 shadow-[0_20px_45px_rgba(15,23,42,0.06)] backdrop-blur transition duration-300 hover:-translate-y-1.5 hover:border-sky-100 hover:shadow-[0_28px_65px_rgba(15,23,42,0.12)]') }}>
    <a href="{{ route('products.show', $product) }}" class="relative block overflow-hidden bg-[linear-gradient(180deg,#ffffff_0%,#f8fafc_62%,#eff6ff_100%)] px-5 pb-5 pt-14">
        <div class="absolute inset-0 bg-[radial-gradient(circle_at_top_right,rgba(251,191,36,0.18),transparent_36%)]"></div>
        @if($product->is_featured)
            <div class="absolute left-4 top-4 z-20 rounded-full bg-slate-950 px-3 py-1 text-[11px] font-bold uppercase tracking-[0.22em] text-white shadow-lg">Featured</div>
        @endif
        <img src="{{ $product->primary_image_url }}" alt="{{ $product->name }}" class="relative z-10 mx-auto h-48 max-h-48 w-full max-w-[82%] object-contain drop-shadow-[0_18px_26px_rgba(15,23,42,0.12)] transition duration-300 group-hover:scale-105">
    </a>

    <div class="flex flex-1 flex-col p-5">
        <p class="text-xs font-semibold uppercase tracking-[0.22em] text-slate-500">{{ $product->category?->name ?? 'Hardware' }}</p>
        <h3 class="mt-2 font-display text-xl font-bold leading-tight text-slate-950">{{ $product->name }}</h3>
        <p class="mt-2 min-h-[4.5rem] text-sm leading-6 text-slate-600">{{ \Illuminate\Support\Str::limit($product->short_description ?: $product->description ?: 'Product details available on request.', 88) }}</p>
        <div class="mt-3 flex items-end justify-between gap-3">
            <p class="text-2xl font-bold tracking-tight text-slate-950">{{ number_format((float) $product->price, 2) }}</p>
            <span class="rounded-full bg-sky-50 px-3 py-1 text-xs font-bold uppercase tracking-[0.18em] text-sky-700">{{ $availability }}</span>
        </div>

        @if($quoteMode === 'wire')
            <div class="mt-auto flex items-center gap-3 pt-4">
                <div class="inline-flex items-center overflow-hidden rounded-full border border-slate-200">
                    <button type="button" wire:click.prevent="decrementSelectedQuantity({{ $product->id }})" class="px-4 py-2.5 text-base font-bold text-slate-700 hover:bg-slate-100">-</button>
                    <input
                        type="number"
                        min="1"
                        value="{{ $quantity }}"
                        wire:change="updateSelectedQuantity({{ $product->id }}, $event.target.value)"
                        class="w-14 border-x border-slate-200 px-2 py-2.5 text-center text-sm font-semibold text-slate-900 outline-none"
                    >
                    <button type="button" wire:click.prevent="incrementSelectedQuantity({{ $product->id }})" class="px-4 py-2.5 text-base font-bold text-slate-700 hover:bg-slate-100">+</button>
                </div>

                <button type="button" wire:click.prevent="addToQuote({{ $product->id }})" class="inline-flex flex-1 items-center justify-center rounded-full bg-[linear-gradient(135deg,#f8c33a_0%,#f5b301_100%)] px-4 py-3 text-sm font-bold text-slate-950 transition hover:brightness-105">
                    Add to Quote
                </button>
            </div>
        @else
            <div class="mt-auto flex items-center gap-3 pt-4">
                <a href="{{ route('products.show', $product) }}" class="inline-flex items-center justify-center rounded-full border border-slate-200 px-4 py-3 text-sm font-bold text-slate-900 transition hover:border-slate-950">
                    View
                </a>

                <form action="{{ route('quote.items.add', $product) }}" method="POST" class="flex-1">
                    @csrf
                    <button type="submit" class="inline-flex w-full items-center justify-center rounded-full bg-[linear-gradient(135deg,#f8c33a_0%,#f5b301_100%)] px-4 py-3 text-sm font-bold text-slate-950 transition hover:brightness-105">
                        Add to Quote
                    </button>
                </form>
            </div>
        @endif
    </div>
</article>
