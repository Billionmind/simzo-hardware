@extends('layouts.app')

@php
    $supportPhone = $siteSettings?->support_phone ?: config('simzo.support_phone');
    $supportPhoneDisplay = $siteSettings?->support_phone_display ?: config('simzo.support_phone_display');
    $altPhone = $siteSettings?->alt_phone ?: config('simzo.alt_phone');
    $altPhoneDisplay = $siteSettings?->alt_phone_display ?: config('simzo.alt_phone_display');
    $supportEmail = $siteSettings?->support_email ?: config('simzo.support_email');
    $whatsAppPhone = $siteSettings?->whatsapp_phone ?: $supportPhone;
@endphp

@section('title', 'Contact - SIMZO HARDWARE')

@section('content')
<section class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8">
    <x-ui.back-link fallback="home" />

    <div class="rounded-[2.5rem] border border-slate-200 bg-[linear-gradient(135deg,#0f172a_0%,#0f3f79_52%,#1d4ed8_100%)] p-8 text-white">
        <p class="text-sm font-bold uppercase tracking-[0.22em] text-amber-300">Contact</p>
        <h1 class="mt-2 font-display text-4xl font-bold">Talk to SIMZO HARDWARE.</h1>
        <p class="mt-4 max-w-2xl text-sm leading-8 text-slate-200">{{ $siteSettings?->contact_intro ?: 'Call, email, or use WhatsApp for quick help with plumbing, electrical, or granite enquiries.' }}</p>
    </div>

    <div class="mt-6 grid gap-5 md:grid-cols-2 xl:grid-cols-4">
        <div class="rounded-3xl border border-slate-200 bg-white p-6">
            <p class="text-xs font-semibold uppercase tracking-[0.2em] text-slate-500">Phone</p>
            <a href="tel:+{{ $supportPhone }}" class="mt-2 block font-display text-2xl font-bold text-slate-950">{{ $supportPhoneDisplay }}</a>
        </div>
        <div class="rounded-3xl border border-slate-200 bg-white p-6">
            <p class="text-xs font-semibold uppercase tracking-[0.2em] text-slate-500">WhatsApp</p>
            <a href="https://wa.me/{{ $whatsAppPhone }}" target="_blank" class="mt-2 block font-display text-2xl font-bold text-slate-950">{{ $siteSettings?->whatsapp_phone_display ?: $supportPhoneDisplay }}</a>
        </div>
        <div class="rounded-3xl border border-slate-200 bg-white p-6">
            <p class="text-xs font-semibold uppercase tracking-[0.2em] text-slate-500">Email</p>
            <a href="mailto:{{ $supportEmail }}" class="mt-2 block break-all font-display text-2xl font-bold text-slate-950">{{ $supportEmail }}</a>
        </div>
        <div class="rounded-3xl border border-slate-200 bg-white p-6">
            <p class="text-xs font-semibold uppercase tracking-[0.2em] text-slate-500">Address</p>
            <p class="mt-2 text-sm leading-7 text-slate-700">{{ $siteSettings?->contact_address ?: '99 Harare Street (99 Mall), Shop No. 14, Harare, Zimbabwe' }}</p>
        </div>
    </div>

    <div class="mt-6 grid gap-6 lg:grid-cols-[1fr_0.95fr]">
        <div class="rounded-[2rem] border border-slate-200 bg-white p-8 shadow-[0_20px_50px_rgba(15,23,42,0.06)]">
            <p class="text-sm font-bold uppercase tracking-[0.22em] text-sky-600">Business Hours</p>
            <div class="mt-4 whitespace-pre-line text-sm leading-8 text-slate-600">{{ $siteSettings?->business_hours ?: "Mon - Fri: 8:00 AM - 5:00 PM\nSat: 8:00 AM - 1:00 PM\nSun: Closed" }}</div>
            @if($altPhoneDisplay)
                <p class="mt-6 text-sm leading-7 text-slate-600">Alternative contact: <a href="tel:+{{ $altPhone }}" class="font-semibold text-slate-950">{{ $altPhoneDisplay }}</a></p>
            @endif
            <a href="{{ route('quote.index') }}" class="mt-6 inline-flex rounded-full bg-[linear-gradient(135deg,#f8c33a_0%,#f5b301_100%)] px-5 py-3 text-sm font-bold text-slate-950 transition hover:brightness-105">Open Quote Form</a>
        </div>

        <div class="rounded-[2rem] border border-slate-200 bg-white p-8 shadow-[0_20px_50px_rgba(15,23,42,0.06)]">
            <p class="text-sm font-bold uppercase tracking-[0.22em] text-sky-600">Location</p>
            <p class="mt-4 text-sm leading-7 text-slate-600">Find us at 99 Harare Street (99 Mall), Shop No. 14 in Harare for plumbing supplies, electrical equipment, and custom granite consultations.</p>
            <a href="{{ $siteSettings?->google_map_url ?: 'https://maps.google.com/?q=99+Harare+Street+Harare+Zimbabwe' }}" target="_blank" class="mt-6 inline-flex rounded-full border border-slate-300 px-5 py-3 text-sm font-bold text-slate-900 transition hover:border-slate-950">Open Google Map</a>
        </div>
    </div>
</section>
@endsection
