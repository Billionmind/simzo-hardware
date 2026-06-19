@extends('layouts.app')

@section('title', 'Services - SIMZO HARDWARE')

@section('content')
<section class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8">
    <x-ui.back-link fallback="home" />

    <div class="relative overflow-hidden rounded-[2rem] border border-white/70 bg-[linear-gradient(135deg,#e0f2fe_0%,#ffffff_52%,#fff7ed_100%)] p-6 shadow-[0_24px_60px_rgba(15,23,42,0.08)] sm:p-8">
        <div class="absolute -right-14 top-0 h-40 w-40 rounded-full bg-amber-300/30 blur-3xl"></div>
        <div class="absolute left-0 top-0 h-48 w-48 rounded-full bg-sky-300/20 blur-3xl"></div>
        <div class="relative flex flex-col gap-6 lg:flex-row lg:items-end lg:justify-between">
            <div>
                <p class="text-sm font-bold uppercase tracking-[0.22em] text-amber-500">Services</p>
                <h1 class="mt-2 max-w-3xl font-display text-3xl font-bold text-slate-950 sm:text-4xl">Three focused divisions built around the products customers ask for most.</h1>
                <p class="mt-3 max-w-2xl text-sm leading-7 text-slate-600">Explore our plumbing, electrical, and granite departments to find the right materials, accessories, and finishing solutions for your next job.</p>
            </div>
            <div class="rounded-2xl border border-white/80 bg-white/80 p-5 shadow-sm">
                <p class="text-slate-500">Live categories</p>
                <p class="mt-1 font-display text-3xl font-bold text-slate-950">{{ $categories->count() }}</p>
            </div>
        </div>
    </div>

    <div class="mt-8 grid gap-5 sm:grid-cols-2 xl:grid-cols-3">
        @foreach($categories as $category)
            <x-ui.category-card :category="$category" />
        @endforeach
    </div>
</section>
@endsection
