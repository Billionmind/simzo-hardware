<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use App\Models\Quotation;
use Illuminate\Contracts\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        return view('admin.dashboard', [
            'categoryCount' => Category::count(),
            'productCount' => Product::count(),
            'featuredCount' => Product::where('is_featured', true)->count(),
            'averagePrice' => (float) Product::avg('price'),
            'recentProducts' => Product::with('category')->latest()->take(5)->get(),
            'recentQuotations' => Quotation::latest()->take(6)->get(),
        ]);
    }
}
