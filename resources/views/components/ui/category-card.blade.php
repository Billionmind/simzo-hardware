@props(['category'])

<article {{ $attributes->class('group flex h-full flex-col overflow-hidden rounded-[2rem] border border-white/70 bg-white/90 shadow-[0_20px_45px_rgba(15,23,42,0.06)] backdrop-blur transition duration-300 hover:-translate-y-1.5 hover:border-sky-100 hover:shadow-[0_28px_65px_rgba(15,23,42,0.12)]') }}>
    <div class="relative isolate aspect-[4/3] overflow-hidden bg-[linear-gradient(180deg,#ffffff_0%,#f0f9ff_52%,#fff7ed_100%)] px-6 pb-5 pt-14">
        <div class="absolute inset-0 bg-[radial-gradient(circle_at_top_right,rgba(245,158,11,0.18),transparent_36%)]"></div>
        <div class="absolute left-4 top-4 z-20 rounded-full border border-white/80 bg-white/90 px-3 py-1 text-[11px] font-bold uppercase tracking-[0.22em] text-sky-700 shadow-sm">Collection</div>
        <img src="{{ $category->image_url }}" alt="{{ $category->name }}" class="relative z-10 mx-auto h-full max-h-44 w-full max-w-[78%] object-contain drop-shadow-[0_18px_26px_rgba(15,23,42,0.14)] transition duration-300 group-hover:scale-105">
        <img src="{{ $category->image_url }}" alt="" class="pointer-events-none absolute bottom-3 right-4 h-20 w-20 rotate-[-8deg] object-contain opacity-[0.08]">
    </div>
    <div class="flex flex-1 flex-col p-5">
        <p class="text-xs font-semibold uppercase tracking-[0.22em] text-slate-500">Service Category</p>
        <h3 class="mt-2 font-display text-xl font-bold leading-tight text-slate-950">{{ $category->name }}</h3>
        <p class="mt-2 min-h-[4.5rem] text-sm leading-6 text-slate-600">{{ \Illuminate\Support\Str::limit($category->description ?: 'Browse products in this category.', 96) }}</p>
        <div class="mt-auto flex items-center justify-between gap-3 pt-4">
            <span class="rounded-full bg-slate-100 px-3 py-1 text-xs font-bold uppercase tracking-[0.18em] text-slate-500">Explore</span>
            <a href="{{ route('products.index', ['category' => $category->id]) }}" class="inline-flex items-center rounded-full bg-[linear-gradient(135deg,#fbbf24_0%,#f59e0b_100%)] px-4 py-2.5 text-sm font-bold text-slate-950 shadow-[0_10px_24px_rgba(245,158,11,0.22)] transition hover:brightness-105">
                View Products
            </a>
        </div>
    </div>
</article>
