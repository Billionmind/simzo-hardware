@extends('layouts.app')

@section('title', 'Granite Gallery - SIMZO HARDWARE')

@section('content')
<section class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8">
    <x-ui.back-link fallback="home" />

    <div class="rounded-[2.5rem] border border-slate-200 bg-[linear-gradient(135deg,#0f172a_0%,#334155_52%,#111827_100%)] p-8 text-white">
        <p class="text-sm font-bold uppercase tracking-[0.22em] text-amber-300">Granite Gallery</p>
        <h1 class="mt-2 font-display text-4xl font-bold">Kitchen tops, countertops, window sills, tombstones, and commercial stonework.</h1>
        <p class="mt-4 max-w-3xl text-sm leading-8 text-slate-200">Use this gallery as a starting point for custom granite conversations. Every item can be managed from the product catalog in the admin panel.</p>
    </div>

    <div class="mt-8 grid gap-5 sm:grid-cols-2 xl:grid-cols-4">
        @forelse($galleryProducts as $product)
            <x-ui.product-card :product="$product" />
        @empty
            <div class="rounded-3xl border border-dashed border-slate-300 bg-white p-8 text-sm leading-7 text-slate-600 sm:col-span-2 xl:col-span-4">
                Granite showcase items will appear here once they are added to the Granite category in the admin panel.
            </div>
        @endforelse
    </div>
</section>
@endsection
