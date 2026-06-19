@extends('layouts.app')

@php
    $supportPhone = $siteSettings?->support_phone ?: config('simzo.support_phone');
    $whatsAppPhone = $siteSettings?->whatsapp_phone ?: $supportPhone;
@endphp

@section('title', 'Quote Confirmation - SIMZO HARDWARE')

@section('content')
<section class="mx-auto max-w-5xl px-4 py-8 sm:px-6 lg:px-8">
    <x-ui.back-link fallback="products.index" />

    <div class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm sm:p-8">
        @if(session('order_success'))
            <div class="mb-5 rounded-2xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-semibold text-emerald-800">
                {{ session('order_success') }}
            </div>
        @endif

        <p class="text-sm font-bold uppercase tracking-[0.22em] text-amber-500">Quote Confirmed</p>
        <h1 class="mt-2 font-display text-3xl font-bold text-slate-950 sm:text-4xl">Your request has been received.</h1>
        <p class="mt-3 text-sm leading-7 text-slate-600">Keep your reference handy. Our team will follow up on your plumbing, electrical, or granite request using your preferred contact method.</p>

        <div class="mt-6 grid gap-4 sm:grid-cols-2">
            <div class="rounded-2xl bg-slate-50 p-5">
                <p class="text-xs font-semibold uppercase tracking-[0.2em] text-slate-500">Reference Number</p>
                <p class="mt-2 font-display text-2xl font-bold text-slate-950">{{ $quotation->order_number }}</p>
            </div>
            <div class="rounded-2xl bg-slate-50 p-5">
                <p class="text-xs font-semibold uppercase tracking-[0.2em] text-slate-500">Preferred Contact</p>
                <p class="mt-2 text-lg font-semibold text-slate-950">{{ str($quotation->preferred_contact_method)->replace('_', ' ')->title() }}</p>
            </div>
        </div>

        <div class="mt-6 rounded-2xl border border-slate-200 p-5">
            <div class="flex items-center justify-between gap-4">
                <span class="text-sm font-semibold text-slate-600">Estimated quote basket</span>
                <span class="font-display text-3xl font-bold text-slate-950">{{ number_format((float) $quotation->total, 2) }}</span>
            </div>
        </div>

        <div class="mt-6 flex flex-wrap gap-3">
            <a href="https://wa.me/{{ $whatsAppPhone }}?text={{ rawurlencode('Hello SIMZO HARDWARE, I need help with quote reference ' . $quotation->order_number) }}" target="_blank" class="inline-flex rounded-full bg-emerald-500 px-5 py-3 text-sm font-bold text-white transition hover:bg-emerald-600">
                WhatsApp Support
            </a>
            <a href="{{ route('products.index') }}" class="inline-flex rounded-full border border-slate-200 px-5 py-3 text-sm font-bold text-slate-900 transition hover:border-slate-950">
                Continue Browsing
            </a>
        </div>
    </div>
</section>
@endsection
