<?php

declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';
$app = require __DIR__ . '/../bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Models\Category;
use App\Models\Product;

$allowed = ['building-materials', 'plumbing', 'electrical'];
$oldIds = Category::whereNotIn('slug', $allowed)->pluck('id');

Product::whereIn('category_id', $oldIds)->delete();
$deletedCategories = Category::whereNotIn('slug', $allowed)->delete();

echo "deleted " . count($oldIds) . " deprecated category product groups and {$deletedCategories} categories\n";
