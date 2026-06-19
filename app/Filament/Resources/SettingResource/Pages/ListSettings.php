<?php

namespace App\Filament\Resources\SettingResource\Pages;

use App\Filament\Resources\SettingResource;
use App\Models\Setting;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListSettings extends ListRecords
{
    protected static string $resource = SettingResource::class;

    protected ?string $heading = 'Site Settings';

    protected ?string $subheading = 'Manage the global website copy, support details, and key homepage messaging from one place.';

    protected function getHeaderActions(): array
    {
        if (Setting::count() > 0) {
            return [];
        }

        return [
            CreateAction::make()->label('Create settings'),
        ];
    }
}
