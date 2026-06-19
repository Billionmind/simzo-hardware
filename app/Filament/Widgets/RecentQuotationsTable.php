<?php

namespace App\Filament\Widgets;

use App\Models\Quotation;
use Filament\Support\Icons\Heroicon;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget;
use Illuminate\Database\Eloquent\Builder;

class RecentQuotationsTable extends TableWidget
{
    protected static ?string $heading = 'Recent quote requests';

    protected int | string | array $columnSpan = 'full';

    public function table(Table $table): Table
    {
        return $table
            ->query(fn (): Builder => Quotation::query()->latest())
            ->columns([
                Tables\Columns\TextColumn::make('customer_name')
                    ->label('Client')
                    ->searchable()
                    ->sortable()
                    ->icon(Heroicon::OutlinedUser),
                Tables\Columns\TextColumn::make('company')
                    ->placeholder('Independent / direct buyer')
                    ->toggleable(),
                Tables\Columns\TextColumn::make('email')
                    ->copyable()
                    ->icon(Heroicon::OutlinedEnvelope),
                Tables\Columns\BadgeColumn::make('status')
                    ->colors([
                        'warning' => 'pending',
                        'primary' => 'quoted',
                        'gray' => 'closed',
                    ]),
                Tables\Columns\TextColumn::make('total')
                    ->money('USD')
                    ->sortable(),
                Tables\Columns\TextColumn::make('created_at')
                    ->label('Requested')
                    ->dateTime('M d, Y H:i')
                    ->sortable(),
            ])
            ->defaultSort('created_at', 'desc')
            ->paginated([5, 10, 25]);
    }
}
