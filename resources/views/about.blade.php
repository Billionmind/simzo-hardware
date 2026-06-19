@extends('layouts.app')

@section('title', 'About - SIMZO HARDWARE')

@section('content')
@php
    $stats = [
        ['label' => 'Years of Experience', 'value' => $siteSettings?->experience_years ?: '10+'],
        ['label' => 'Products Available', 'value' => $siteSettings?->products_available ?: '500+'],
        ['label' => 'Projects Completed', 'value' => $siteSettings?->projects_completed ?: '1,200+'],
        ['label' => 'Happy Customers', 'value' => $siteSettings?->happy_customers ?: '2,500+'],
    ];
@endphp

<section class="mx-auto max-w-7xl px-4 pb-16 pt-8 sm:px-6 lg:px-8">
    <x-ui.back-link fallback="home" />

    <div class="rounded-[2.5rem] bg-[linear-gradient(135deg,#0f172a_0%,#0f3f79_48%,#1d4ed8_100%)] px-8 py-12 text-white shadow-[0_30px_80px_rgba(15,23,42,0.18)]">
        <p class="text-sm font-bold uppercase tracking-[0.28em] text-sky-200">About SIMZO HARDWARE</p>
        <h1 class="mt-4 max-w-4xl font-display text-4xl font-bold sm:text-5xl">{{ $siteSettings?->about_heading ?: 'Zimbabwe\'s trusted partner for plumbing, electrical, and granite solutions.' }}</h1>
        <p class="mt-5 max-w-3xl text-base leading-8 text-slate-200">{{ $siteSettings?->about_intro ?: 'At SIMZO HARDWARE, we provide quality plumbing, electrical, and granite products with expert advice and dependable service.' }}</p>
    </div>

    <div class="mt-8 grid gap-6 lg:grid-cols-[1.1fr_0.9fr]">
        <div class="rounded-[2rem] border border-slate-200 bg-white p-8 shadow-[0_20px_50px_rgba(15,23,42,0.06)]">
            <p class="text-sm font-bold uppercase tracking-[0.22em] text-sky-600">Our Story</p>
            <p class="mt-4 text-sm leading-8 text-slate-600">{{ $siteSettings?->about_body ?: 'To be Zimbabwe\'s most trusted plumbing and electrical solutions provider, transforming homes, businesses, and communities through quality products, innovation, and exceptional service.' }}</p>

            <div class="mt-8 grid gap-4 sm:grid-cols-2">
                @foreach($stats as $stat)
                    <div class="rounded-2xl bg-slate-50 p-5">
                        <p class="text-xs font-bold uppercase tracking-[0.22em] text-slate-500">{{ $stat['label'] }}</p>
                        <p class="mt-3 font-display text-3xl font-bold text-slate-950">{{ $stat['value'] }}</p>
                    </div>
                @endforeach
            </div>
        </div>

        <div class="space-y-6">
            <div class="rounded-[2rem] border border-slate-200 bg-white p-8 shadow-[0_20px_50px_rgba(15,23,42,0.06)]">
                <p class="text-sm font-bold uppercase tracking-[0.22em] text-amber-600">Mission</p>
                <p class="mt-4 text-sm leading-8 text-slate-600">At Simzo Hardware, we provide quality plumbing and electrical products, expert advice, and outstanding customer service, helping our customers turn their plans into reality one connection, one project, and one success at a time.</p>
            </div>

            <div class="rounded-[2rem] border border-slate-200 bg-white p-8 shadow-[0_20px_50px_rgba(15,23,42,0.06)]">
                <p class="text-sm font-bold uppercase tracking-[0.22em] text-amber-600">Core Values</p>
                <div class="mt-5 space-y-3">
                    @foreach(collect($siteSettings?->about_values ?? ['Quality', 'Integrity', 'Reliability', 'Innovation', 'Customer Satisfaction', 'Community Development'])->flatten()->filter() as $value)
                        <div class="rounded-2xl bg-slate-50 px-4 py-3 text-sm font-semibold text-slate-800">{{ is_string($value) ? $value : data_get($value, 'value', '') }}</div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
