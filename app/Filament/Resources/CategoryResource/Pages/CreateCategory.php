<?php

namespace App\Filament\Resources\CategoryResource\Pages;

use App\Filament\Resources\CategoryResource;
use Filament\Resources\Pages\CreateRecord;

class CreateCategory extends CreateRecord
{
    protected static string $resource = CategoryResource::class;

    protected ?string $heading = 'Add Category';

    protected ?string $subheading = 'Create a new category for organizing products across the website and admin portal.';
}
