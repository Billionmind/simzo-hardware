@props([
    'fallback' => 'home',
    'label' => 'Back',
])

@php
    $fallbackUrl = \Illuminate\Support\Facades\Route::has($fallback) ? route($fallback) : url('/');
    $backUrl = url()->previous() !== url()->current() ? url()->previous() : $fallbackUrl;
@endphp

<a
    href="{{ $backUrl }}"
    onclick="if (window.history.length > 1) { event.preventDefault(); window.history.back(); }"
    {{ $attributes->class('inline-flex items-center gap-2 rounded-full border border-slate-200 bg-white/90 px-4 py-2.5 text-sm font-semibold text-slate-700 shadow-sm transition hover:border-slate-950 hover:text-slate-950') }}
>
    <span aria-hidden="true">&larr;</span>
    <span>{{ $label }}</span>
</a>
