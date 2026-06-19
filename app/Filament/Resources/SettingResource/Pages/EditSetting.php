<?php

namespace App\Filament\Resources\SettingResource\Pages;

use App\Filament\Resources\SettingResource;
use Filament\Resources\Pages\EditRecord;

class EditSetting extends EditRecord
{
    protected static string $resource = SettingResource::class;

    protected ?string $heading = 'Edit Site Settings';

    protected ?string $subheading = 'Update the homepage, about page, contact details, footer copy, and global support information shown across the website.';
}
