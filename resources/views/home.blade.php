@extends('layouts.app')

@section('title', 'SIMZO HARDWARE')

@section('content')
@php
    $stats = [
        ['label' => 'Years of Experience', 'value' => $siteSettings?->experience_years ?: '10+'],
        ['label' => 'Products Available', 'value' => $siteSettings?->products_available ?: '500+'],
        ['label' => 'Projects Completed', 'value' => $siteSettings?->projects_completed ?: '1,200+'],
        ['label' => 'Happy Customers', 'value' => $siteSettings?->happy_customers ?: '2,500+'],
    ];

    $services = [
        ['name' => 'Plumbing Materials', 'items' => ['Pipes', 'Fittings', 'Valves', 'Taps', 'Water Pumps', 'Drainage Systems', 'Water Storage Solutions']],
        ['name' => 'Electrical Supplies', 'items' => ['Electrical Cables', 'Switches', 'Sockets', 'Circuit Breakers', 'Lighting Solutions', 'Distribution Boards', 'Industrial Electrical Equipment']],
        ['name' => 'Granite Works', 'items' => ['Kitchen Countertops', 'Bathroom Vanities', 'Window Sills', 'Stair Finishes', 'Commercial Surfaces', 'Tombstones', 'Custom Granite Designs']],
    ];

    $reasons = [
        'Quality products from trusted suppliers',
        'Expert technical guidance',
        'Competitive pricing',
        'Reliable customer service',
        'Professional granite fabrication',
        'Trusted by homeowners and businesses',
        'Convenient CBD location',
    ];
@endphp

<section class="relative overflow-hidden border-b border-slate-300 bg-slate-950">
    <div class="pointer-events-none absolute inset-0 bg-[radial-gradient(circle_at_left,rgba(15,63,121,0.55),transparent_38%),radial-gradient(circle_at_right,rgba(245,179,1,0.24),transparent_28%)]"></div>
    <div class="relative mx-auto grid max-w-7xl gap-10 px-4 py-14 sm:px-6 lg:grid-cols-[1.15fr_0.85fr] lg:px-8 lg:py-20">
        <div class="flex flex-col justify-center">
            <p class="text-sm font-bold uppercase tracking-[0.3em] text-sky-300">SIMZO HARDWARE</p>
            <h1 class="mt-4 font-display text-5xl font-bold tracking-tight text-white sm:text-6xl">{{ $siteSettings?->hero_title ?: 'SIMZO HARDWARE' }}</h1>
            <p class="mt-4 text-xl font-semibold text-amber-300">{{ $siteSettings?->hero_subtitle ?: 'Piping Dreams, Wiring Reality' }}</p>
            <p class="mt-6 max-w-2xl text-base leading-8 text-slate-200">{{ $siteSettings?->hero_supporting_text ?: 'Your trusted partner for quality plumbing materials, electrical supplies, and premium granite solutions.' }}</p>
            <div class="mt-8 flex flex-wrap gap-3">
                <a href="{{ route('products.index') }}" class="inline-flex items-center justify-center rounded-full bg-[linear-gradient(135deg,#f8c33a_0%,#f5b301_100%)] px-6 py-3 text-sm font-bold text-slate-950 transition hover:brightness-105">Explore Products</a>
                <a href="{{ route('quote.index') }}" class="inline-flex items-center justify-center rounded-full border border-white/20 bg-white/10 px-6 py-3 text-sm font-bold text-white transition hover:border-white/40 hover:bg-white/15">Request a Quote</a>
            </div>
        </div>

        <div class="grid gap-4 sm:grid-cols-2">
            @foreach($stats as $stat)
                <div class="rounded-[2rem] border border-white/10 bg-white/10 p-6 backdrop-blur">
                    <p class="text-xs font-bold uppercase tracking-[0.24em] text-sky-200">{{ $stat['label'] }}</p>
                    <p class="mt-4 font-display text-4xl font-bold text-white">{{ $stat['value'] }}</p>
                </div>
            @endforeach
        </div>
    </div>
</section>

<section class="mx-auto max-w-7xl px-4 py-14 sm:px-6 lg:px-8">
    <div class="flex items-end justify-between gap-4">
        <div>
            <p class="text-sm font-bold uppercase tracking-[0.22em] text-sky-600">What We Offer</p>
            <h2 class="mt-2 font-display text-3xl font-bold text-slate-950">Plumbing materials, electrical supplies, and granite works tailored to real everyday projects.</h2>
        </div>
        <a href="{{ route('quote.index') }}" class="text-sm font-semibold text-slate-700 hover:text-slate-950">Start a quote</a>
    </div>

    <div class="mt-8 grid gap-5 lg:grid-cols-3">
        @foreach($services as $service)
            <article class="rounded-[2rem] border border-slate-200 bg-white p-6 shadow-[0_20px_50px_rgba(15,23,42,0.06)]">
                <p class="text-xs font-bold uppercase tracking-[0.24em] text-amber-600">{{ $service['name'] }}</p>
                <div class="mt-5 space-y-3">
                    @foreach($service['items'] as $item)
                        <div class="rounded-2xl bg-slate-50 px-4 py-3 text-sm font-semibold text-slate-800">{{ $item }}</div>
                    @endforeach
                </div>
            </article>
        @endforeach
    </div>
 </section>

<section class="mx-auto max-w-7xl px-4 pb-14 sm:px-6 lg:px-8">
    <div class="rounded-[2.25rem] border border-slate-200 bg-[linear-gradient(135deg,#f8fbff_0%,#ffffff_55%,#fff7e2_100%)] p-8 shadow-[0_24px_60px_rgba(15,23,42,0.06)]">
        <div class="grid gap-8 lg:grid-cols-[0.95fr_1.05fr]">
            <div>
                <p class="text-sm font-bold uppercase tracking-[0.22em] text-sky-600">Why Choose SIMZO Hardware</p>
                <h2 class="mt-3 font-display text-3xl font-bold text-slate-950">{{ $siteSettings?->home_intro_title ?: 'Why Choose SIMZO Hardware' }}</h2>
                <p class="mt-4 text-sm leading-8 text-slate-600">{{ $siteSettings?->home_intro_text ?: 'SIMZO HARDWARE is a trusted supplier of plumbing materials, electrical supplies, and granite products in Zimbabwe.' }}</p>
                <div class="mt-6 grid gap-3 sm:grid-cols-2">
                    @foreach($reasons as $reason)
                        <div class="rounded-2xl bg-white px-4 py-3 text-sm font-semibold text-slate-800 shadow-sm">{{ $reason }}</div>
                    @endforeach
                </div>
                <div class="mt-6 flex flex-wrap gap-3">
                    <a href="{{ route('about') }}" class="inline-flex rounded-full border border-slate-300 px-5 py-3 text-sm font-bold text-slate-900 transition hover:border-slate-950">About Us</a>
                    <a href="{{ route('gallery') }}" class="inline-flex rounded-full bg-slate-950 px-5 py-3 text-sm font-bold text-white transition hover:bg-slate-800">View Granite Gallery</a>
                </div>
            </div>
            <div class="grid gap-4 sm:grid-cols-2">
                @foreach($featuredCategories as $category)
                    <x-ui.category-card :category="$category" />
                @endforeach
            </div>
        </div>
    </div>
</section>

<section id="featured-products" class="mx-auto max-w-7xl px-4 pb-16 sm:px-6 lg:px-8">
    <div class="flex items-end justify-between gap-4">
        <div>
            <p class="text-sm font-bold uppercase tracking-[0.22em] text-sky-600">Featured Products</p>
            <h2 class="mt-2 font-display text-3xl font-bold text-slate-950">Popular picks across plumbing, electrical, and granite projects.</h2>
        </div>
        <a href="{{ route('products.index') }}" class="text-sm font-semibold text-slate-700 hover:text-slate-950">See products</a>
    </div>

    <div class="mt-6 grid gap-5 sm:grid-cols-2 xl:grid-cols-4">
        @foreach($featuredProducts as $product)
            <x-ui.product-card :product="$product" />
        @endforeach
    </div>
</section>
@endsection
