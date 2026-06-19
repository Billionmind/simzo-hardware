<?php

namespace App\Filament\Resources\QuotationResource\Pages;

use App\Filament\Resources\QuotationResource;
use Filament\Resources\Pages\EditRecord;

class EditQuotation extends EditRecord
{
    protected static string $resource = QuotationResource::class;

    protected string $view = 'filament.resources.quotation-resource.pages.edit-quotation';

    protected static ?string $breadcrumb = null;

    public function getTitle(): string
    {
        return 'View Order';
    }

    public function getHeading(): string
    {
        return 'Order ' . ($this->record->order_number ?? $this->record->getKey());
    }

    public function getSubheading(): ?string
    {
        return 'Customer: ' . ($this->record->customer_name ?? '-') . ' | Total: $' . number_format((float) ($this->record->total ?? 0), 2);
    }

    public function getBreadcrumbs(): array
    {
        return [];
    }

    protected function getSaveFormAction(): \Filament\Actions\Action
    {
        return parent::getSaveFormAction()->hidden();
    }

    protected function getCancelFormAction(): \Filament\Actions\Action
    {
        return parent::getCancelFormAction()->hidden();
    }

    protected function getHeaderActions(): array
    {
        return [];
    }
}
