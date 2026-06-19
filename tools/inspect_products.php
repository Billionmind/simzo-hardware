<?php

require __DIR__ . '/../vendor/autoload.php';

$app = require __DIR__ . '/../bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

echo "CATEGORIES\n";
foreach (App\Models\Category::withCount('products')->orderBy('name')->get(['id', 'name', 'slug', 'active']) as $category) {
    echo implode('|', [
        $category->id,
        $category->name,
        $category->slug,
        'active=' . (int) $category->active,
        'products=' . $category->products_count,
    ]) . PHP_EOL;
}

echo PHP_EOL . "HAND TOOLS\n";
echo 'active products=' . App\Models\Product::active()->count() . PHP_EOL;
echo 'hand tools active=' . App\Models\Product::active()->whereHas('category', fn ($query) => $query->where('slug', 'hand-tools'))->count() . PHP_EOL;

foreach (App\Models\Product::active()->with('category')->whereHas('category', fn ($query) => $query->where('slug', 'hand-tools'))->orderByDesc('is_featured')->orderBy('sort_order')->get(['id', 'name', 'category_id', 'active', 'is_featured', 'sort_order']) as $product) {
    echo implode('|', [
        $product->id,
        $product->name,
        'cat=' . optional($product->category)->name,
        'featured=' . (int) $product->is_featured,
        'sort=' . $product->sort_order,
    ]) . PHP_EOL;
}

echo PHP_EOL . "FIRST 24 ACTIVE PRODUCTS\n";
foreach (App\Models\Product::active()->with('category')->orderByDesc('is_featured')->orderBy('sort_order')->limit(24)->get(['id', 'name', 'category_id', 'active', 'is_featured', 'sort_order']) as $product) {
    echo implode('|', [
        $product->id,
        $product->name,
        'cat=' . optional($product->category)->name,
        'featured=' . (int) $product->is_featured,
        'sort=' . $product->sort_order,
    ]) . PHP_EOL;
}
