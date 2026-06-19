@props([
    'eyebrow' => null,
    'title' => '',
    'description' => null,
    'align' => 'left',
])

<div {{ $attributes->class(['max-w-3xl', 'text-center mx-auto' => $align === 'center']) }}>
    @if($eyebrow)
        <p class="text-xs font-bold uppercase tracking-[0.38em] text-orange-500">{{ $eyebrow }}</p>
    @endif
    <h2 class="mt-3 font-display text-3xl font-bold tracking-tight text-slate-950 dark:text-white sm:text-4xl">{{ $title }}</h2>
    @if($description)
        <p class="mt-4 text-base leading-7 text-slate-600 dark:text-slate-400">{{ $description }}</p>
    @endif
</div>
