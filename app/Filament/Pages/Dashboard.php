<?php

namespace App\Filament\Pages;

use App\Filament\Resources\CategoryResource;
use App\Filament\Resources\ProductResource;
use App\Filament\Resources\SettingResource;
use App\Filament\Widgets\ContentManagementHub;
use Filament\Actions\Action;
use Filament\Pages\Dashboard as BaseDashboard;
use Filament\Support\Icons\Heroicon;

class Dashboard extends BaseDashboard
{
    protected static string|\BackedEnum|null $navigationIcon = Heroicon::OutlinedHome;

    protected static ?string $title = 'Website Admin';

    protected ?string $heading = 'Website Admin';

    protected ?string $subheading = 'Manage the website content, catalog, contact details, quotes, and key public-facing messaging from one workspace.';

    public function getColumns(): int | array
    {
        return 1;
    }

    public function getWidgets(): array
    {
        return [
            ContentManagementHub::class,
        ];
    }

    protected function getHeaderActions(): array
    {
        return [
            Action::make('addCategory')
                ->label('Add Category')
                ->icon(Heroicon::OutlinedSquares2x2)
                ->color('gray')
                ->url(CategoryResource::getUrl('create')),
            Action::make('siteSettings')
                ->label('Site Settings')
                ->icon(Heroicon::OutlinedCog6Tooth)
                ->color('gray')
                ->url(SettingResource::getUrl('index')),
            Action::make('addProduct')
                ->label('Add Product')
                ->icon(Heroicon::OutlinedPlusCircle)
                ->url(ProductResource::getUrl('create')),
        ];
    }
}
