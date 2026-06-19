@extends('layouts.app')

@section('title', 'Products - SIMZO HARDWARE')

@section('content')
<section class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8">
    <x-ui.back-link fallback="home" />

    <div class="relative overflow-hidden rounded-[2rem] border border-white/70 bg-[linear-gradient(135deg,#0f172a_0%,#0f3f79_46%,#0284c7_100%)] p-6 text-white shadow-[0_28px_70px_rgba(15,23,42,0.18)]">
        <div class="absolute -right-10 top-6 h-32 w-32 rounded-full bg-amber-300/20 blur-3xl"></div>
        <div class="absolute left-0 top-0 h-32 w-32 rounded-full bg-sky-300/15 blur-3xl"></div>
        <div class="relative grid gap-6 lg:grid-cols-[minmax(0,1fr)_280px] lg:items-center">
            <div>
                <p class="text-sm font-bold uppercase tracking-[0.22em] text-amber-300">Products</p>
                <h1 class="mt-2 max-w-3xl font-display text-3xl font-bold sm:text-4xl">Browse plumbing materials, electrical supplies, and granite products in one organized catalog.</h1>
                <p class="mt-3 max-w-2xl text-sm leading-7 text-sky-100">Filter the catalog, compare options quickly, and add items to your quote request for home upgrades, business projects, plumbing installations, electrical work, and granite finishing.</p>
            </div>
            <div class="grid gap-3 sm:grid-cols-2 lg:grid-cols-1">
                <div class="rounded-2xl border border-white/15 bg-white/10 p-4 backdrop-blur">
                    <p class="text-sky-100">Catalog products</p>
                    <p class="mt-1 font-display text-xl font-bold text-white">{{ number_format($catalogStats['products']) }}</p>
                </div>
                <div class="rounded-2xl border border-white/15 bg-white/10 p-4 backdrop-blur">
                    <p class="text-sky-100">Core categories</p>
                    <p class="mt-1 font-display text-xl font-bold text-white">{{ number_format($catalogStats['categories']) }}</p>
                </div>
            </div>
        </div>
    </div>

    <div id="catalog-products" class="mt-8">
        <livewire:product-filters />
    </div>
</section>
@endsection
