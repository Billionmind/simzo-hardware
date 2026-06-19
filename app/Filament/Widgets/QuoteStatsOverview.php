<?php

namespace App\Filament\Widgets;

use App\Models\Product;
use App\Models\Promotion;
use App\Models\Quotation;
use Filament\Support\Icons\Heroicon;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class QuoteStatsOverview extends StatsOverviewWidget
{
    protected ?string $heading = 'Quote performance';

    protected ?string $description = 'Monitor quote requests, follow-up workload, and live catalog activity.';

    protected function getStats(): array
    {
        $totalQuotes = Quotation::count();
        $pendingQuotes = Quotation::where('status', 'pending')->count();
        $catalogProducts = Product::count();
        $livePromotions = Promotion::active()->count();

        return [
            Stat::make('Total quotations', number_format($totalQuotes))
                ->description('All-time inbound quote requests')
                ->icon(Heroicon::OutlinedDocumentText)
                ->color('warning')
                ->chart([4, 6, 8, 7, 11, 15, 13]),
            Stat::make('Pending follow-up', number_format($pendingQuotes))
                ->description('Requests still needing customer follow-up')
                ->icon(Heroicon::OutlinedClipboardDocumentList)
                ->color('primary')
                ->chart([10, 9, 8, 8, 7, 6, 6]),
            Stat::make('Catalog products', number_format($catalogProducts))
                ->description('Products currently visible on the website')
                ->icon(Heroicon::OutlinedCube)
                ->color('gray')
                ->chart([3, 5, 6, 8, 9, 10, 12]),
            Stat::make('Live promotions', number_format($livePromotions))
                ->description('Current offers shown to website visitors')
                ->icon(Heroicon::OutlinedMegaphone)
                ->color('warning')
                ->chart([1, 1, 2, 2, 3, 2, 2]),
        ];
    }
}
