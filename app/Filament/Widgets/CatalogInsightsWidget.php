<?php

namespace App\Filament\Widgets;

use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use Filament\Support\Icons\Heroicon;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class CatalogInsightsWidget extends StatsOverviewWidget
{
    protected ?string $heading = 'Catalog insights';

    protected ?string $description = 'Track category coverage, featured products, and supplier variety at a glance.';

    protected function getStats(): array
    {
        $featuredProducts = Product::where('is_featured', true)->count();
        $activeCategories = Category::active()->count();
        $activeBrands = Brand::active()->count();
        $averagePrice = (float) Product::query()->avg('price');

        return [
            Stat::make('Featured products', number_format($featuredProducts))
                ->description('Products highlighted on the SIMZO website')
                ->icon(Heroicon::OutlinedSparkles)
                ->color('primary')
                ->chart([2, 3, 4, 4, 5, 6, 8]),
            Stat::make('Active categories', number_format($activeCategories))
                ->description('Core plumbing, electrical, and granite groupings')
                ->icon(Heroicon::OutlinedSquares2x2)
                ->color('gray')
                ->chart([2, 3, 3, 4, 4, 5, 6]),
            Stat::make('Trusted brands', number_format($activeBrands))
                ->description('Supplier lines available across the catalog')
                ->icon(Heroicon::OutlinedBuildingStorefront)
                ->color('warning')
                ->chart([1, 2, 2, 3, 4, 5, 6]),
            Stat::make('Average price point', number_format($averagePrice, 2))
                ->description('Helpful reference for current catalog pricing')
                ->icon(Heroicon::OutlinedBanknotes)
                ->color('primary')
                ->chart([5, 6, 8, 9, 9, 11, 12]),
        ];
    }
}
