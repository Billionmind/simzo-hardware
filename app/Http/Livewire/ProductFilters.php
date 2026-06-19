<?php

namespace App\Http\Livewire;

use App\Models\Category;
use App\Models\Product;
use App\Support\QuoteCart as QuoteCartSession;
use Illuminate\Support\Collection;
use Livewire\Component;

class ProductFilters extends Component
{
    public $search = '';
    public $filterCategory = null;
    public $perPage = 12;
    public array $selectedQuantities = [];

    public array $preferredCategoryNames = [
        'Plumbing Materials',
        'Electrical Supplies',
        'Granite Works',
    ];

    protected $queryString = [
        'search' => ['except' => ''],
        'filterCategory' => ['except' => null],
    ];

    public function mount(): void
    {
        $this->search = request('search', $this->search);
        $this->filterCategory = request('category', $this->filterCategory);
    }

    public function updating($name, $value): void
    {
        //
    }

    public function setCategory(?int $categoryId = null): void
    {
        $this->filterCategory = $categoryId;
    }

    public function clearFilters(): void
    {
        $this->reset(['search', 'filterCategory']);
        $this->perPage = 12;
    }

    public function incrementSelectedQuantity(int $productId): void
    {
        $this->selectedQuantities[$productId] = $this->selectedQuantityFor($productId) + 1;
    }

    public function decrementSelectedQuantity(int $productId): void
    {
        $this->selectedQuantities[$productId] = max(1, $this->selectedQuantityFor($productId) - 1);
    }

    public function updateSelectedQuantity(int $productId, $quantity): void
    {
        $this->selectedQuantities[$productId] = max(1, (int) $quantity);
    }

    public function addToQuote(int $productId): void
    {
        QuoteCartSession::add($productId, $this->selectedQuantityFor($productId));
        $this->selectedQuantities[$productId] = 1;
        $this->dispatch('refreshQuote')->to('quote-cart');

        $this->dispatch('quote-updated');
    }

    public function selectedQuantityFor(int $productId): int
    {
        return max(1, (int) ($this->selectedQuantities[$productId] ?? 1));
    }

    public function render()
    {
        $categories = Category::active()
            ->whereHas('products', fn ($query) => $query->where('active', true))
            ->orderBy('sort_order')
            ->get()
            ->sortBy(function (Category $category) {
                $position = array_search($category->name, $this->preferredCategoryNames, true);

                return $position === false ? count($this->preferredCategoryNames) + $category->sort_order : $position;
            })
            ->values();

        if ($this->filterCategory && ! $categories->contains('id', (int) $this->filterCategory)) {
            $this->filterCategory = null;
        }

        $visibleCategories = $categories
            ->when($this->filterCategory, fn (Collection $collection) => $collection->where('id', (int) $this->filterCategory)->values());

        $groupedProducts = $visibleCategories
            ->map(function (Category $category) {
                $products = Product::active()
                    ->with(['brand', 'category'])
                    ->where('category_id', $category->id)
                    ->when($this->search, function ($query) {
                        $query->where(function ($query) {
                            $query->where('name', 'like', '%' . $this->search . '%')
                                ->orWhere('short_description', 'like', '%' . $this->search . '%')
                                ->orWhere('description', 'like', '%' . $this->search . '%');
                        });
                    })
                    ->orderByDesc('is_featured')
                    ->orderBy('sort_order')
                    ->limit($this->perPage)
                    ->get();

                return [
                    'category' => $category,
                    'products' => $products,
                ];
            })
            ->filter(fn (array $group) => $group['products']->isNotEmpty())
            ->values();

        $totalVisibleProducts = $groupedProducts->sum(fn (array $group) => $group['products']->count());

        return view('livewire.product-filters', [
            'categories' => $categories,
            'groupedProducts' => $groupedProducts,
            'totalVisibleProducts' => $totalVisibleProducts,
        ]);
    }
}
