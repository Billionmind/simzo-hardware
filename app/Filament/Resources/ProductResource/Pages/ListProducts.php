<?php

namespace App\Filament\Resources\ProductResource\Pages;

use App\Filament\Resources\ProductResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListProducts extends ListRecords
{
    protected static string $resource = ProductResource::class;

    protected ?string $heading = 'Products and Pricing';

    protected ?string $subheading = 'Add, update, or remove products and keep selling prices current.';

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()
                ->label('Add product'),
        ];
    }
}
