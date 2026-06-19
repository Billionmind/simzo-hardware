@extends('layouts.app')

@section('title', 'Request a Quote - SIMZO HARDWARE')

@section('content')
<section class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8">
    <x-ui.back-link fallback="products.index" />

    <div class="rounded-3xl border border-slate-200 bg-slate-50 p-6 sm:p-8">
        <p class="text-sm font-bold uppercase tracking-[0.22em] text-amber-500">Quote Request</p>
        <h1 class="mt-2 font-display text-3xl font-bold text-slate-950 sm:text-4xl">Tell us what you need and we will follow up fast.</h1>
        <p class="mt-3 max-w-2xl text-sm leading-7 text-slate-600">Use the quote panel to add products, upload a reference file, choose your preferred contact method, and send requirements for plumbing, electrical, or granite work.</p>
        <div class="mt-6 flex flex-wrap gap-3">
            <a href="{{ route('products.index') }}" class="inline-flex rounded-full bg-[linear-gradient(135deg,#f8c33a_0%,#f5b301_100%)] px-5 py-3 text-sm font-bold text-slate-950 transition hover:brightness-105">Explore Products</a>
            <a href="{{ route('gallery') }}" class="inline-flex rounded-full border border-slate-300 px-5 py-3 text-sm font-bold text-slate-900 transition hover:border-slate-950">View Granite Gallery</a>
        </div>
    </div>

    <div id="quote-products" class="mt-8">
        <div class="flex items-end justify-between gap-4">
            <div>
                <p class="text-sm font-bold uppercase tracking-[0.22em] text-amber-500">Featured Products</p>
                <h2 class="mt-2 font-display text-3xl font-bold text-slate-950">Add more items before you submit</h2>
            </div>
            <a href="{{ route('products.index') }}" class="text-sm font-semibold text-slate-700 hover:text-slate-950">View all</a>
        </div>

        <div class="mt-6 grid gap-5 sm:grid-cols-2 xl:grid-cols-4">
            @foreach($featuredProducts as $product)
                <x-ui.product-card :product="$product" />
            @endforeach
        </div>
    </div>
</section>
@endsection
