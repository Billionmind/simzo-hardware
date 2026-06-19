@extends('layouts.app')

@php
    $supportPhone = $siteSettings?->support_phone ?: config('simzo.support_phone');
@endphp

@section('title', $product->name . ' - SIMZO HARDWARE')

@section('content')
<section class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8">
    <x-ui.back-link fallback="products.index" />

    <div class="mt-6 grid gap-8 lg:grid-cols-[1fr_0.9fr]">
        <div class="rounded-3xl border border-slate-200 bg-slate-50 p-6">
            <div class="rounded-3xl bg-white p-6">
                <img src="{{ $product->primary_image_url }}" alt="{{ $product->name }}" class="h-72 w-full object-contain sm:h-[420px]">
            </div>

            <div class="mt-6">
                <p class="text-xs font-semibold uppercase tracking-[0.22em] text-slate-500">{{ $product->category?->name ?? 'Hardware' }}</p>
                <h1 class="mt-2 font-display text-3xl font-bold text-slate-950 sm:text-4xl">{{ $product->name }}</h1>
                <p class="mt-4 text-sm leading-7 text-slate-600">{{ $product->description ?: $product->short_description ?: 'Product details available on request.' }}</p>
            </div>

            <div class="mt-6 grid gap-4 sm:grid-cols-2">
                @forelse($product->specifications ?? [] as $label => $value)
                    <div class="rounded-2xl border border-slate-200 bg-white p-4">
                        <p class="text-xs font-semibold uppercase tracking-[0.2em] text-slate-500">{{ $label }}</p>
                        <p class="mt-2 text-sm font-semibold text-slate-950">{{ $value }}</p>
                    </div>
                @empty
                    <div class="rounded-2xl border border-slate-200 bg-white p-4 text-sm text-slate-600 sm:col-span-2">
                        Specifications and availability will be confirmed during quote follow-up.
                    </div>
                @endforelse
            </div>
        </div>

        <aside class="space-y-6">
            <div class="rounded-3xl border border-slate-200 bg-white p-6">
                <p class="text-sm font-bold uppercase tracking-[0.22em] text-amber-500">Indicative Price</p>
                <p class="mt-2 font-display text-4xl font-bold text-slate-950">{{ number_format((float) $product->price, 2) }}</p>

                <div class="mt-5 rounded-2xl bg-slate-50 p-4">
                    <p class="text-xs font-semibold uppercase tracking-[0.2em] text-slate-500">Availability</p>
                    <p class="mt-2 text-sm font-semibold text-slate-950">{{ $product->is_featured ? 'In Stock' : 'Available on Request' }}</p>
                </div>

                <div class="mt-5 space-y-3">
                    <form action="{{ route('quote.items.add', $product) }}" method="POST">
                        @csrf
                        <button type="submit" class="w-full rounded-full bg-[linear-gradient(135deg,#f8c33a_0%,#f5b301_100%)] px-5 py-3 text-sm font-bold text-slate-950 transition hover:brightness-105">Add to Quote</button>
                    </form>
                    <a href="https://wa.me/{{ $supportPhone }}?text=Hello%20SIMZO%20HARDWARE,%20I%20am%20interested%20in%20{{ rawurlencode($product->name) }}" target="_blank" class="inline-flex w-full items-center justify-center rounded-full border border-slate-200 px-5 py-3 text-sm font-bold text-slate-900 transition hover:border-slate-950">
                        Ask on WhatsApp
                    </a>
                </div>
            </div>

            @if($relatedProducts->isNotEmpty())
                <div class="rounded-3xl border border-slate-200 bg-white p-6">
                    <p class="text-sm font-bold uppercase tracking-[0.22em] text-amber-500">Related Products</p>
                    <div class="mt-4 space-y-3">
                        @foreach($relatedProducts as $related)
                            <a href="{{ route('products.show', $related) }}" class="flex items-center gap-4 rounded-2xl border border-slate-200 p-3 transition hover:border-slate-300">
                                <img src="{{ $related->primary_image_url }}" alt="{{ $related->name }}" class="h-16 w-16 rounded-2xl bg-slate-50 object-contain p-2">
                                <div>
                                    <p class="font-semibold text-slate-950">{{ $related->name }}</p>
                                    <p class="mt-1 text-sm text-slate-600">{{ number_format((float) $related->price, 2) }}</p>
                                </div>
                            </a>
                        @endforeach
                    </div>
                </div>
            @endif
        </aside>
    </div>
</section>
@endsection
