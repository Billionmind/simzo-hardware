<?php

namespace App\Http\Controllers;

use App\Models\Banner;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use App\Models\Promotion;
use App\Models\Quotation;
use App\Models\Testimonial;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;

class ShowroomController extends Controller
{
    protected array $preferredCategoryNames = [
        'Plumbing Materials',
        'Electrical Supplies',
        'Granite Works',
    ];

    public function home()
    {
        $featuredCategories = $this->sortedCategories()->take(4);
        $featuredProducts = Product::active()->with(['brand', 'category'])->where('is_featured', true)->orderBy('sort_order')->limit(8)->get();
        $catalogProducts = Product::active()->with(['brand', 'category'])->orderByDesc('is_featured')->orderBy('sort_order')->limit(12)->get();
        $promotions = Promotion::active()->orderBy('sort_order')->limit(3)->get();
        $brands = Brand::active()->orderBy('sort_order')->limit(6)->get();
        $testimonials = Testimonial::active()->orderBy('sort_order')->limit(4)->get();
        $heroBanner = Banner::active()->orderBy('sort_order')->first();

        return view('home', compact('featuredCategories', 'featuredProducts', 'catalogProducts', 'promotions', 'brands', 'testimonials', 'heroBanner'));
    }

    public function products(Request $request)
    {
        $catalogCategories = $this->sortedCategories();

        $catalogStats = [
            'products' => Product::active()->count(),
            'categories' => $catalogCategories->count(),
        ];

        return view('products', compact('catalogCategories', 'catalogStats'));
    }

    public function product(Product $product)
    {
        $relatedProducts = Product::active()
            ->where('category_id', $product->category_id)
            ->where('id', '!=', $product->id)
            ->orderBy('sort_order')
            ->limit(4)
            ->get();

        return view('product', compact('product', 'relatedProducts'));
    }

    public function categories()
    {
        $categories = $this->sortedCategories();

        return view('categories', compact('categories'));
    }

    public function promotions()
    {
        $promotions = Promotion::active()->orderBy('sort_order')->get();

        return view('promotions', compact('promotions'));
    }

    public function about()
    {
        return view('about');
    }

    public function contact()
    {
        return view('contact');
    }

    public function gallery()
    {
        $graniteCategory = Category::query()->where('slug', 'granite')->first();
        $galleryProducts = Product::active()
            ->with(['brand', 'category'])
            ->when($graniteCategory, fn ($query) => $query->where('category_id', $graniteCategory->id))
            ->orderByDesc('is_featured')
            ->orderBy('sort_order')
            ->limit(8)
            ->get();

        return view('gallery', compact('galleryProducts'));
    }

    public function quote()
    {
        $featuredProducts = Product::active()
            ->with(['brand', 'category'])
            ->orderByDesc('is_featured')
            ->orderBy('sort_order')
            ->limit(4)
            ->get();

        return view('quote', compact('featuredProducts'));
    }

    public function orderConfirmation(string $orderNumber)
    {
        $quotation = Quotation::query()
            ->with('items.product')
            ->where('order_number', $orderNumber)
            ->firstOrFail();

        return view('order-confirmation', compact('quotation'));
    }

    protected function sortedCategories(): Collection
    {
        return Category::active()
            ->orderBy('sort_order')
            ->get()
            ->sortBy(function (Category $category) {
                $position = array_search($category->name, $this->preferredCategoryNames, true);

                return $position === false ? count($this->preferredCategoryNames) + $category->sort_order : $position;
            })
            ->values();
    }
}
