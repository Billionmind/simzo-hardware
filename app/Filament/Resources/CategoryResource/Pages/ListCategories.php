<?php

namespace App\Filament\Resources\CategoryResource\Pages;

use App\Filament\Resources\CategoryResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListCategories extends ListRecords
{
    protected static string $resource = CategoryResource::class;

    protected ?string $heading = 'Product Categories';

    protected ?string $subheading = 'Manage the product groups shown across the SIMZO storefront.';

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()
                ->label('Add category'),
        ];
    }
}
