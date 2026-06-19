<?php

namespace App\Filament\Resources;

use App\Filament\Resources\QuotationResource\Pages;
use App\Models\Quotation;
use Filament\Forms\Components\Placeholder;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\BadgeColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Support\Str;
use Illuminate\Support\HtmlString;
use Illuminate\Support\Facades\Storage;

class QuotationResource extends Resource
{
    protected static ?string $model = Quotation::class;

    protected static string|\BackedEnum|null $navigationIcon = Heroicon::OutlinedClipboardDocumentList;

    protected static string|\UnitEnum|null $navigationGroup = 'Sales & Inquiries';

    protected static ?int $navigationSort = 1;

    protected static ?string $recordTitleAttribute = 'order_number';

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Order overview')
                    ->columns(2)
                    ->components([
                        Placeholder::make('customer_order_snapshot')
                            ->label('')
                            ->content(function (?Quotation $record) {
                                if (! $record) {
                                    return '-';
                                }

                                $customerName = e($record->customer_name ?? '-');
                                $paymentMethod = e((string) Str::of($record->payment_method)->replace('_', ' ')->title());
                                $paymentStatus = e((string) Str::of($record->payment_status)->replace('_', ' ')->title());
                                $fulfilment = e((string) Str::of($record->fulfillment_method)->replace('_', ' ')->title());
                                $total = number_format((float) ($record->total ?? 0), 2);

                                return new HtmlString("
                                    <div style='display:grid;grid-template-columns:repeat(auto-fit,minmax(180px,1fr));gap:14px;'>
                                        <div style='border:1px solid #e5e7eb;border-radius:18px;padding:16px;background:#fff;'>
                                            <div style='font-size:11px;letter-spacing:.08em;text-transform:uppercase;color:#64748b;font-weight:700;'>Customer</div>
                                            <div style='margin-top:8px;font-size:18px;font-weight:700;color:#0f172a;'>{$customerName}</div>
                                        </div>
                                        <div style='border:1px solid #e5e7eb;border-radius:18px;padding:16px;background:#fff;'>
                                            <div style='font-size:11px;letter-spacing:.08em;text-transform:uppercase;color:#64748b;font-weight:700;'>Order Total</div>
                                            <div style='margin-top:8px;font-size:18px;font-weight:700;color:#0f172a;'>$ {$total}</div>
                                        </div>
                                        <div style='border:1px solid #e5e7eb;border-radius:18px;padding:16px;background:#fff;'>
                                            <div style='font-size:11px;letter-spacing:.08em;text-transform:uppercase;color:#64748b;font-weight:700;'>Payment</div>
                                            <div style='margin-top:8px;font-size:18px;font-weight:700;color:#0f172a;'>{$paymentMethod}</div>
                                            <div style='margin-top:4px;font-size:13px;color:#475569;'>{$paymentStatus}</div>
                                        </div>
                                        <div style='border:1px solid #e5e7eb;border-radius:18px;padding:16px;background:#fff;'>
                                            <div style='font-size:11px;letter-spacing:.08em;text-transform:uppercase;color:#64748b;font-weight:700;'>Fulfilment</div>
                                            <div style='margin-top:8px;font-size:18px;font-weight:700;color:#0f172a;'>{$fulfilment}</div>
                                        </div>
                                    </div>
                                ");
                            })
                            ->columnSpanFull(),
                        Placeholder::make('order_number_display')
                            ->label('Order number')
                            ->content(fn (?Quotation $record): string => $record?->order_number ?? '-'),
                        Placeholder::make('order_reference_display')
                            ->label('Reference')
                            ->content(fn (?Quotation $record): string => $record?->order_reference ?? '-'),
                        Placeholder::make('total_display')
                            ->label('Total')
                            ->content(fn (?Quotation $record): string => '$' . number_format((float) ($record?->total ?? 0), 2)),
                        Placeholder::make('source_display')
                            ->label('Source')
                            ->content(fn (?Quotation $record): string => $record?->source ?? '-'),
                        Select::make('status')
                            ->label('Order status')
                            ->options([
                                'pending' => 'Pending',
                                'quoted' => 'Quoted',
                                'closed' => 'Closed',
                            ])
                            ->required(),
                        Placeholder::make('submitted_at')
                            ->label('Submitted')
                            ->content(fn (?Quotation $record): string => $record?->created_at?->format('M d, Y H:i') ?? '-'),
                    ]),
                Section::make('Customer details')
                    ->columns(2)
                    ->components([
                        Placeholder::make('customer_name_display')
                            ->label('Customer name')
                            ->content(fn (?Quotation $record): string => $record?->customer_name ?? '-'),
                        Placeholder::make('company_display')
                            ->label('Company')
                            ->content(fn (?Quotation $record): string => filled($record?->company) ? $record->company : 'Direct customer'),
                        Placeholder::make('email_display')
                            ->label('Email address')
                            ->content(fn (?Quotation $record): string => $record?->email ?? '-'),
                        Placeholder::make('phone_display')
                            ->label('Phone number')
                            ->content(fn (?Quotation $record): string => $record?->phone ?? '-'),
                        Placeholder::make('request_category_display')
                            ->label('Request category')
                            ->content(fn (?Quotation $record): string => filled($record?->request_category) ? Str::of($record->request_category)->replace('_', ' ')->title() : '-'),
                        Placeholder::make('preferred_contact_method_display')
                            ->label('Preferred contact method')
                            ->content(fn (?Quotation $record): string => filled($record?->preferred_contact_method) ? Str::of($record->preferred_contact_method)->replace('_', ' ')->title() : '-'),
                        Placeholder::make('customer_contact_link')
                            ->label('Quick action')
                            ->content(function (?Quotation $record) {
                                if (! $record || blank($record->phone)) {
                                    return 'No contact action available';
                                }

                                $phone = preg_replace('/\D+/', '', (string) $record->phone);

                                if (blank($phone)) {
                                    return e($record->phone);
                                }

                                return new HtmlString('<a href="https://wa.me/' . e($phone) . '" target="_blank">Open customer on WhatsApp</a>');
                            }),
                    ]),
                Section::make('Payment and fulfilment')
                    ->columns(2)
                    ->components([
                        Placeholder::make('fulfillment_method_display')
                            ->label('Fulfilment method')
                            ->content(fn (?Quotation $record): string => filled($record?->fulfillment_method) ? Str::of($record->fulfillment_method)->replace('_', ' ')->title() : '-'),
                        Placeholder::make('payment_method_display')
                            ->label('Payment method')
                            ->content(fn (?Quotation $record): string => filled($record?->payment_method) ? Str::of($record->payment_method)->replace('_', ' ')->title() : '-'),
                        Placeholder::make('payment_status_display')
                            ->label('Payment status')
                            ->content(fn (?Quotation $record): string => filled($record?->payment_status) ? Str::of($record->payment_status)->replace('_', ' ')->title() : '-'),
                        Placeholder::make('payment_phone_display')
                            ->label('Payment phone')
                            ->content(fn (?Quotation $record): string => $record?->payment_phone ?: 'Not provided'),
                        Placeholder::make('payment_reference_display')
                            ->label('Payment reference')
                            ->content(fn (?Quotation $record): string => $record?->payment_reference ?: 'Not assigned'),
                        Placeholder::make('proof_of_payment_link')
                            ->label('Proof of payment')
                            ->content(fn (?Quotation $record) => $record && $record->proof_of_payment
                                ? new HtmlString('<a href="' . e(Storage::disk('public')->url($record->proof_of_payment)) . '" target="_blank">View uploaded proof</a>')
                                : 'No proof uploaded')
                            ->columnSpanFull(),
                        Placeholder::make('attachment_link')
                            ->label('Customer attachment')
                            ->content(fn (?Quotation $record) => $record && $record->attachment_path
                                ? new HtmlString('<a href="' . e(Storage::disk('public')->url($record->attachment_path)) . '" target="_blank">View attachment</a>')
                                : 'No attachment uploaded')
                            ->columnSpanFull(),
                        Placeholder::make('delivery_address_display')
                            ->label('Delivery address')
                            ->columnSpanFull()
                            ->content(fn (?Quotation $record): string => filled($record?->delivery_address) ? $record->delivery_address : 'No delivery address provided.'),
                        Placeholder::make('message_display')
                            ->label('Customer notes')
                            ->columnSpanFull()
                            ->content(fn (?Quotation $record): string => filled($record?->message) ? $record->message : 'No customer notes provided.'),
                    ]),
                Section::make('Ordered items')
                    ->components([
                        Placeholder::make('ordered_items')
                            ->label('Items in this order')
                            ->content(function (?Quotation $record) {
                                if (! $record) {
                                    return '-';
                                }

                                $items = $record->items()->with('product')->get();

                                if ($items->isEmpty()) {
                                    return 'No items found for this order.';
                                }

                                $rows = $items->map(function ($item) {
                                    $productName = e($item->product?->name ?? 'Deleted product');
                                    $quantity = number_format((int) $item->quantity);
                                    $unitPrice = number_format((float) $item->unit_price, 2);
                                    $lineTotal = number_format((float) $item->total_price, 2);

                                    return "<tr>
                                        <td style='padding:12px 14px;border-bottom:1px solid #e5e7eb;font-weight:600;color:#0f172a;'>{$productName}</td>
                                        <td style='padding:12px 14px;border-bottom:1px solid #e5e7eb;color:#334155;'>{$quantity}</td>
                                        <td style='padding:12px 14px;border-bottom:1px solid #e5e7eb;color:#334155;'>$ {$unitPrice}</td>
                                        <td style='padding:12px 14px;border-bottom:1px solid #e5e7eb;font-weight:700;color:#0f172a;'>$ {$lineTotal}</td>
                                    </tr>";
                                })->implode('');

                                $grandTotal = number_format((float) $items->sum('total_price'), 2);

                                return new HtmlString("
                                    <div style='overflow:hidden;border:1px solid #e5e7eb;border-radius:18px;background:#ffffff;'>
                                        <table style='width:100%;border-collapse:collapse;'>
                                            <thead style='background:#f8fafc;'>
                                                <tr>
                                                    <th style='padding:12px 14px;text-align:left;font-size:12px;letter-spacing:.08em;text-transform:uppercase;color:#64748b;'>Product</th>
                                                    <th style='padding:12px 14px;text-align:left;font-size:12px;letter-spacing:.08em;text-transform:uppercase;color:#64748b;'>Qty</th>
                                                    <th style='padding:12px 14px;text-align:left;font-size:12px;letter-spacing:.08em;text-transform:uppercase;color:#64748b;'>Unit Price</th>
                                                    <th style='padding:12px 14px;text-align:left;font-size:12px;letter-spacing:.08em;text-transform:uppercase;color:#64748b;'>Line Total</th>
                                                </tr>
                                            </thead>
                                            <tbody>{$rows}</tbody>
                                            <tfoot style='background:#f8fafc;'>
                                                <tr>
                                                    <td colspan='3' style='padding:12px 14px;text-align:right;font-size:12px;letter-spacing:.08em;text-transform:uppercase;color:#64748b;font-weight:700;'>Grand Total</td>
                                                    <td style='padding:12px 14px;font-weight:800;color:#0f172a;'>$ {$grandTotal}</td>
                                                </tr>
                                            </tfoot>
                                        </table>
                                    </div>
                                ");
                            }),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('customer_name')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('order_number')
                    ->searchable()
                    ->toggleable(),
                TextColumn::make('order_reference')
                    ->label('Reference')
                    ->searchable()
                    ->toggleable(),
                TextColumn::make('company')
                    ->searchable()
                    ->toggleable(),
                TextColumn::make('payment_method')
                    ->badge()
                    ->formatStateUsing(fn (?string $state) => str($state)->replace('_', ' ')->title()),
                TextColumn::make('email')
                    ->searchable()
                    ->copyable(),
                BadgeColumn::make('status')
                    ->colors([
                        'warning' => 'pending',
                        'primary' => 'quoted',
                        'gray' => 'closed',
                    ]),
                BadgeColumn::make('payment_status')
                    ->colors([
                        'success' => 'paid',
                        'warning' => 'pending',
                        'danger' => 'failed',
                        'gray' => ['manual_review', 'unpaid'],
                    ]),
                TextColumn::make('fulfillment_method')
                    ->badge()
                    ->formatStateUsing(fn (?string $state) => ucfirst((string) $state)),
                TextColumn::make('total')
                    ->money('USD')
                    ->sortable(),
                TextColumn::make('proof_of_payment')
                    ->label('Proof')
                    ->formatStateUsing(fn (?string $state) => $state ? 'View proof' : 'No proof')
                    ->url(fn (?Quotation $record) => $record && $record->proof_of_payment ? Storage::disk('public')->url($record->proof_of_payment) : null, shouldOpenInNewTab: true)
                    ->color(fn (?string $state) => $state ? 'primary' : 'gray')
                    ->toggleable(),
                TextColumn::make('created_at')
                    ->dateTime('M d, Y H:i')
                    ->sortable(),
            ])
            ->filters([
                SelectFilter::make('status')
                    ->options([
                        'pending' => 'Pending',
                        'quoted' => 'Quoted',
                        'closed' => 'Closed',
                    ]),
            ])
            ->recordActions([
                \Filament\Tables\Actions\Action::make('view_order')
                    ->label('View order')
                    ->icon(Heroicon::OutlinedEye)
                    ->url(fn (Quotation $record): string => route('admin.orders.show', $record)),
            ]);
    }

    public static function canCreate(): bool
    {
        return false;
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListQuotations::route('/'),
            'edit' => Pages\EditQuotation::route('/{record}/manage'),
        ];
    }
}
