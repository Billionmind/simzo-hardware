<div class="space-y-5">
    <div class="rounded-3xl border border-slate-200 bg-white p-5 sm:p-6">
        <div class="grid gap-4 lg:grid-cols-[minmax(0,1fr)_220px]">
            <label class="block">
                <span class="text-xs font-semibold uppercase tracking-[0.2em] text-slate-500">Search</span>
                <input
                    type="search"
                    wire:model.live.debounce.350ms="search"
                    placeholder="Search products"
                    class="mt-2 w-full rounded-2xl border border-slate-200 bg-white px-4 py-3 text-base text-slate-900 outline-none transition focus:border-amber-400"
                >
            </label>

            <label class="block">
                <span class="text-xs font-semibold uppercase tracking-[0.2em] text-slate-500">Per Category</span>
                <select wire:model.live="perPage" class="mt-2 w-full rounded-2xl border border-slate-200 bg-white px-4 py-3 text-base text-slate-900 outline-none transition focus:border-amber-400">
                    <option value="8">8 products</option>
                    <option value="12">12 products</option>
                    <option value="16">16 products</option>
                </select>
            </label>
        </div>

        <div class="mt-5 flex flex-wrap items-center gap-3">
            <a
                href="{{ route('products.index') }}"
                class="{{ $filterCategory ? 'border-slate-200 bg-white text-slate-700' : 'border-amber-400 bg-amber-400 text-slate-950' }} rounded-full border px-4 py-2.5 text-sm font-bold transition"
            >
                All Products
            </a>

            @foreach($categories as $category)
                <a
                    href="{{ route('products.index', ['category' => $category->id]) }}"
                    class="{{ (string) $filterCategory === (string) $category->id ? 'border-amber-400 bg-amber-400 text-slate-950' : 'border-slate-200 bg-white text-slate-700' }} rounded-full border px-4 py-2.5 text-sm font-bold transition"
                >
                    {{ $category->name }}
                </a>
            @endforeach

            <button
                type="button"
                wire:click="clearFilters"
                class="ml-auto rounded-full border border-slate-200 px-4 py-2.5 text-sm font-semibold text-slate-700 transition hover:border-slate-950 hover:text-slate-950"
            >
                Clear
            </button>
        </div>
    </div>

    <div class="rounded-3xl border border-slate-200 bg-slate-50 px-5 py-4 text-sm font-semibold text-slate-700">
        Showing {{ $totalVisibleProducts }} product{{ $totalVisibleProducts === 1 ? '' : 's' }}
        @if ($filterCategory)
            in the selected category
        @else
            across the visible categories
        @endif
    </div>

    <div wire:loading class="grid gap-5 sm:grid-cols-2 xl:grid-cols-4">
        @foreach(range(1, 8) as $skeleton)
            <div class="overflow-hidden rounded-3xl border border-slate-200 bg-white">
                <div class="h-48 animate-pulse bg-slate-100"></div>
                <div class="space-y-3 p-5">
                    <div class="h-4 w-24 animate-pulse rounded bg-slate-100"></div>
                    <div class="h-6 w-2/3 animate-pulse rounded bg-slate-100"></div>
                    <div class="h-10 w-full animate-pulse rounded-full bg-slate-100"></div>
                </div>
            </div>
        @endforeach
    </div>

    <div wire:loading.remove class="space-y-6">
        @forelse($groupedProducts as $group)
            <section class="space-y-4">
                @if (! $filterCategory || filled($group['category']->description))
                    <div class="rounded-3xl border border-slate-200 bg-white p-5 sm:p-6">
                        <p class="text-xs font-semibold uppercase tracking-[0.2em] text-amber-500">Category</p>
                        <h2 class="mt-2 font-display text-2xl font-bold text-slate-950">{{ $group['category']->name }}</h2>
                        @if (filled($group['category']->description))
                            <p class="mt-2 text-sm leading-7 text-slate-600">{{ $group['category']->description }}</p>
                        @endif
                    </div>
                @endif

                <div class="grid gap-5 sm:grid-cols-2 xl:grid-cols-4">
                    @foreach($group['products'] as $product)
                        <x-ui.product-card
                            :product="$product"
                            :quantity="$this->selectedQuantityFor($product->id)"
                            quote-mode="wire"
                        />
                    @endforeach
                </div>
            </section>
        @empty
            <div class="rounded-3xl border border-slate-200 bg-white p-10 text-center">
                <p class="font-display text-2xl font-bold text-slate-950">No products found.</p>
                <p class="mt-2 text-sm text-slate-600">Try another search term or clear the filters to see the available catalog.</p>
            </div>
        @endforelse
    </div>
</div>
