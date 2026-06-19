<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" x-data="siteShell()" class="bg-white">
@php
    $supportPhone = $siteSettings?->support_phone ?: config('simzo.support_phone');
    $supportPhoneDisplay = $siteSettings?->support_phone_display ?: config('simzo.support_phone_display');
    $altPhone = $siteSettings?->alt_phone ?: config('simzo.alt_phone');
    $altPhoneDisplay = $siteSettings?->alt_phone_display ?: config('simzo.alt_phone_display');
    $supportEmail = $siteSettings?->support_email ?: config('simzo.support_email');
    $whatsAppPhone = $siteSettings?->whatsapp_phone ?: $supportPhone;
    $brandLogo = asset('simzo-mark.svg');
@endphp
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', $siteSettings?->site_name ?: 'SIMZO HARDWARE')</title>
    <meta name="description" content="{{ $siteSettings?->site_meta_description ?: 'SIMZO HARDWARE online shop for plumbing, electrical, and granite supplies.' }}">
    <meta name="theme-color" content="#17365d">
    <link rel="icon" type="image/svg+xml" href="{{ asset('images/favicon.svg') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700;800&family=Space+Grotesk:wght@500;700&display=swap" rel="stylesheet">
    <script>
        tailwind = window.tailwind || {};
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        brand: {
                            ink: '#17365d',
                            gold: '#e2b347',
                            slate: '#10233f',
                            mist: '#f3f6fa',
                        },
                    },
                    fontFamily: {
                        sans: ['Manrope', 'ui-sans-serif', 'system-ui'],
                        display: ['Space Grotesk', 'Manrope', 'ui-sans-serif', 'system-ui'],
                    },
                },
            },
        };
    </script>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        [x-cloak] { display: none !important; }
        html { scroll-behavior: smooth; }
        body::before {
            content: '';
            position: fixed;
            inset: 0;
            pointer-events: none;
            background:
                radial-gradient(circle at top left, rgba(23, 54, 93, 0.14), transparent 28rem),
                radial-gradient(circle at right top, rgba(226, 179, 71, 0.18), transparent 24rem),
                linear-gradient(180deg, rgba(255, 255, 255, 0.5), transparent 26rem);
            z-index: -1;
        }
    </style>
    @livewireStyles
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.14.0/dist/cdn.min.js"></script>
</head>
<body class="bg-[linear-gradient(180deg,#f6f8fb_0%,#ffffff_22%,#f8fafc_100%)] font-sans text-slate-900 antialiased">
    <div class="min-h-screen">
        <header class="sticky top-0 z-40 border-b border-slate-200/80 bg-white/90 backdrop-blur-xl">
            <div class="mx-auto flex max-w-7xl items-center justify-between gap-4 px-4 py-4 sm:px-6 lg:px-8">
                <a href="{{ route('home') }}" class="flex items-center gap-3">
                    <span class="flex h-12 w-12 items-center justify-center overflow-hidden rounded-2xl border border-amber-100 bg-white shadow-[0_12px_30px_rgba(23,54,93,0.12)]">
                        <img src="{{ $brandLogo }}" alt="SIMZO HARDWARE logo" class="h-full w-full object-contain">
                    </span>
                    <div>
                        <p class="font-display text-lg font-bold text-brand-ink">{{ $siteSettings?->site_name ?: 'SIMZO HARDWARE' }}</p>
                        <p class="text-xs uppercase tracking-[0.24em] text-amber-700">{{ $siteSettings?->site_tagline ?: 'Piping Dreams, Wiring Reality' }}</p>
                    </div>
                </a>

                <nav class="hidden items-center gap-6 md:flex">
                    <a href="{{ route('home') }}" class="text-sm font-semibold text-slate-700 transition hover:text-slate-950">Home</a>
                    <a href="{{ route('about') }}" class="text-sm font-semibold text-slate-700 transition hover:text-slate-950">About</a>
                    <a href="{{ route('categories.index') }}" class="text-sm font-semibold text-slate-700 transition hover:text-slate-950">Services</a>
                    <a href="{{ route('products.index') }}" class="text-sm font-semibold text-slate-700 transition hover:text-slate-950">Products</a>
                    <a href="{{ route('gallery') }}" class="text-sm font-semibold text-slate-700 transition hover:text-slate-950">Granite Gallery</a>
                    <a href="{{ route('contact') }}" class="text-sm font-semibold text-slate-700 transition hover:text-slate-950">Contact</a>
                </nav>

                <div class="flex items-center gap-3">
                    <a href="{{ route('quote.index') }}" class="hidden items-center gap-2 rounded-full bg-[linear-gradient(135deg,#efc765_0%,#d29d27_100%)] px-4 py-2.5 text-sm font-bold text-slate-950 shadow-[0_14px_30px_rgba(210,157,39,0.28)] transition hover:-translate-y-0.5 hover:brightness-105 sm:inline-flex">
                        Request a Quote
                        <span class="rounded-full bg-white px-2 py-0.5 text-xs">{{ $quoteCount }}</span>
                    </a>
                    <button type="button" @click="mobileMenu = true" class="inline-flex h-11 w-11 items-center justify-center rounded-2xl border border-slate-200 text-slate-700 md:hidden" aria-label="Open menu">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="currentColor"><path d="M4 6.75A.75.75 0 014.75 6h14.5a.75.75 0 010 1.5H4.75A.75.75 0 014 6.75zm0 5.25a.75.75 0 01.75-.75h14.5a.75.75 0 010 1.5H4.75A.75.75 0 014 12zm0 5.25a.75.75 0 01.75-.75h14.5a.75.75 0 010 1.5H4.75A.75.75 0 014 17.25z"/></svg>
                    </button>
                </div>
            </div>
        </header>

        <div x-cloak x-show="mobileMenu" class="fixed inset-0 z-50 bg-slate-950/40 md:hidden">
            <div class="absolute inset-y-0 right-0 w-full max-w-xs bg-white p-6 shadow-2xl">
                <div class="mb-8 flex items-center justify-between">
                    <p class="font-display text-xl font-bold text-slate-950">Menu</p>
                    <button type="button" @click="mobileMenu = false" class="rounded-full border border-slate-200 p-2 text-slate-700">
                        <svg class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M4.22 4.22a.75.75 0 011.06 0L10 8.94l4.72-4.72a.75.75 0 011.06 1.06L11.06 10l4.72 4.72a.75.75 0 11-1.06 1.06L10 11.06l-4.72 4.72a.75.75 0 11-1.06-1.06L8.94 10 4.22 5.28a.75.75 0 010-1.06z" clip-rule="evenodd"/></svg>
                    </button>
                </div>

                <div class="space-y-2">
                    <a href="{{ route('home') }}" class="block rounded-2xl px-4 py-3 text-base font-semibold text-slate-900 hover:bg-slate-100">Home</a>
                    <a href="{{ route('about') }}" class="block rounded-2xl px-4 py-3 text-base font-semibold text-slate-900 hover:bg-slate-100">About</a>
                    <a href="{{ route('categories.index') }}" class="block rounded-2xl px-4 py-3 text-base font-semibold text-slate-900 hover:bg-slate-100">Services</a>
                    <a href="{{ route('products.index') }}" class="block rounded-2xl px-4 py-3 text-base font-semibold text-slate-900 hover:bg-slate-100">Products</a>
                    <a href="{{ route('gallery') }}" class="block rounded-2xl px-4 py-3 text-base font-semibold text-slate-900 hover:bg-slate-100">Granite Gallery</a>
                    <a href="{{ route('quote.index') }}" class="block rounded-2xl px-4 py-3 text-base font-semibold text-slate-900 hover:bg-slate-100">Request a Quote</a>
                    <a href="{{ route('contact') }}" class="block rounded-2xl px-4 py-3 text-base font-semibold text-slate-900 hover:bg-slate-100">Contact</a>
                </div>
            </div>
        </div>

        <main>
            @yield('content')
        </main>

        <footer class="border-t border-slate-200 bg-[radial-gradient(circle_at_top_left,#1d456f_0%,#17365d_42%,#0f223b_100%)] pb-32 pt-12 text-white sm:pb-12">
            <div class="mx-auto grid max-w-7xl gap-8 px-4 sm:px-6 lg:grid-cols-4 lg:px-8">
                <div class="lg:col-span-2">
                    <div class="flex items-center gap-3">
                        <span class="flex h-14 w-14 items-center justify-center overflow-hidden rounded-2xl bg-white shadow-sm">
                            <img src="{{ $brandLogo }}" alt="SIMZO HARDWARE logo" class="h-full w-full object-contain">
                        </span>
                        <div>
                            <p class="font-display text-2xl font-bold text-white">{{ $siteSettings?->site_name ?: 'SIMZO HARDWARE' }}</p>
                            <p class="text-xs uppercase tracking-[0.24em] text-amber-200">{{ $siteSettings?->site_tagline ?: 'Piping Dreams, Wiring Reality' }}</p>
                        </div>
                    </div>
                    <p class="mt-4 max-w-xl text-sm leading-7 text-slate-300">{{ $siteSettings?->footer_description ?: 'SIMZO HARDWARE supplies plumbing, electrical, and granite materials for residential and commercial projects across Zimbabwe.' }}</p>
                </div>
                <div>
                    <p class="text-sm font-bold uppercase tracking-[0.22em] text-slate-400">Quick Links</p>
                    <div class="mt-4 space-y-3 text-sm text-slate-300">
                        <a href="{{ route('about') }}" class="block transition hover:text-white">About Us</a>
                        <a href="{{ route('products.index') }}" class="block transition hover:text-white">Products</a>
                        <a href="{{ route('gallery') }}" class="block transition hover:text-white">Granite Gallery</a>
                        <a href="{{ route('quote.index') }}" class="block transition hover:text-white">Request a Quote</a>
                    </div>
                </div>
                <div>
                    <p class="text-sm font-bold uppercase tracking-[0.22em] text-slate-400">Contact</p>
                    <div class="mt-4 space-y-3 text-sm text-slate-300">
                        <p>{{ $siteSettings?->contact_address ?: '99 Harare Street (99 Mall), Shop No. 14, Harare, Zimbabwe' }}</p>
                        <a href="tel:+{{ $supportPhone }}" class="block transition hover:text-white">{{ $supportPhoneDisplay }}</a>
                        @if($altPhoneDisplay)
                            <a href="tel:+{{ $altPhone }}" class="block transition hover:text-white">{{ $altPhoneDisplay }}</a>
                        @endif
                        <a href="mailto:{{ $supportEmail }}" class="block transition hover:text-white">{{ $supportEmail }}</a>
                    </div>
                </div>
            </div>
        </footer>
    </div>

    <a href="https://wa.me/{{ $whatsAppPhone }}?text=Hello%20SIMZO%20HARDWARE,%20I%20need%20help%20with%20plumbing,%20electrical,%20or%20granite%20supplies." target="_blank" class="fixed bottom-28 left-4 z-30 inline-flex items-center gap-3 rounded-full bg-emerald-500 px-4 py-3 text-sm font-bold text-white shadow-lg transition hover:bg-emerald-600 sm:bottom-6 sm:left-6">
        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="currentColor"><path d="M20.52 3.48A11.875 11.875 0 0012.23.25C5.72.25.75 5.24.75 11.75c0 2.08.56 4.12 1.62 5.91L.03 23.28l6.86-1.79a11.65 11.65 0 005.34 1.24h.01c6.51 0 11.5-4.99 11.5-11.5 0-3.08-1.21-5.98-3.41-8.01zM12 21.29c-1.74 0-3.45-.43-4.97-1.24l-.36-.2-4.06 1.06 1.08-4.04-.22-.37A9.89 9.89 0 012.1 11.75c0-5.44 4.41-9.85 9.85-9.85 2.63 0 5.1 1.03 6.96 2.91a9.756 9.756 0 012.89 6.95c0 5.44-4.41 9.85-9.85 9.85z"/></svg>
        WhatsApp
    </a>

    @livewire('quote-cart')
    @livewireScripts
    <script>
        function siteShell() {
            return {
                mobileMenu: false,
            };
        }
    </script>
</body>
</html>
