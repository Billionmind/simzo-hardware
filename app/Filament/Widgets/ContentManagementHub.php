<?php

namespace App\Filament\Widgets;

use App\Filament\Resources\BrandResource;
use App\Filament\Resources\CategoryResource;
use App\Filament\Resources\ProductResource;
use App\Filament\Resources\SettingResource;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use App\Models\Quotation;
use App\Models\Setting;
use Filament\Widgets\Widget;

class ContentManagementHub extends Widget
{
    protected string $view = 'filament.widgets.content-management-hub';

    protected int | string | array $columnSpan = 'full';

    protected function getViewData(): array
    {
        return [
            'categoriesCount' => Category::count(),
            'productsCount' => Product::count(),
            'brandsCount' => Brand::count(),
            'featuredCount' => Product::where('is_featured', true)->count(),
            'averagePrice' => number_format((float) Product::query()->avg('price'), 2),
            'quotationCount' => Quotation::count(),
            'settingsCount' => Setting::count(),
            'categoryIndexUrl' => CategoryResource::getUrl('index'),
            'categoryCreateUrl' => CategoryResource::getUrl('create'),
            'productIndexUrl' => ProductResource::getUrl('index'),
            'productCreateUrl' => ProductResource::getUrl('create'),
            'brandIndexUrl' => BrandResource::getUrl('index'),
            'settingsIndexUrl' => SettingResource::getUrl('index'),
        ];
    }
}
