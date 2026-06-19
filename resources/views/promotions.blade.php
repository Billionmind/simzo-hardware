@extends('layouts.app')

@section('title', 'Promotions - SIMZO HARDWARE')

@section('content')
<section class="mx-auto max-w-7xl px-4 pb-16 pt-8 sm:px-6 lg:px-8">
    <x-ui.back-link fallback="home" />

    <div class="section-shell industrial-panel rounded-[38px] px-6 py-10 text-white sm:px-10 lg:px-14">
        <x-ui.section-heading eyebrow="Special offers" title="Current SIMZO offers on plumbing, electrical, and granite solutions." description="Use these promotions to support customers looking for value across trusted products and custom service packages." class="[&_h2]:text-white [&_p]:text-slate-300" />
    </div>

    <div class="mt-10 grid gap-6 lg:grid-cols-2">
        @foreach($promotions as $promotion)
            <article class="promo-card overflow-hidden rounded-[32px] border border-slate-200 bg-white shadow-[0_18px_40px_rgba(15,23,42,0.08)] dark:border-slate-800 dark:bg-slate-900">
                <div class="bg-slate-950 px-6 py-8 text-white">
                    <p class="text-xs font-bold uppercase tracking-[0.34em] text-orange-300">Limited offer</p>
                    <h2 class="mt-4 font-display text-3xl font-bold">{{ $promotion->title }}</h2>
                    <p class="mt-3 text-sm leading-7 text-slate-300">{{ $promotion->subtitle ?? 'Helpful savings and service bundles for everyday SIMZO customers.' }}</p>
                </div>
                <div class="p-6">
                    <p class="text-sm leading-8 text-slate-600 dark:text-slate-400">{{ $promotion->details }}</p>
                    <div class="mt-6 flex flex-wrap items-center gap-3">
                        <span class="rounded-full bg-amber-100 px-3 py-1 text-xs font-bold uppercase tracking-[0.28em] text-amber-700 dark:bg-amber-500/10 dark:text-amber-300">
                            {{ $promotion->starts_at?->format('M d') ?? 'Now live' }}{{ $promotion->ends_at ? ' - ' . $promotion->ends_at->format('M d') : '' }}
                        </span>
                        <a href="{{ route('quote.index') }}" class="inline-flex items-center justify-center rounded-full bg-orange-500 px-4 py-3 text-sm font-bold text-slate-950 transition hover:bg-orange-400">Request a quote</a>
                    </div>
                </div>
            </article>
        @endforeach
    </div>
</section>
@endsection
