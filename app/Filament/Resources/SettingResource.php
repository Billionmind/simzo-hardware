<?php

namespace App\Filament\Resources;

use App\Filament\Resources\SettingResource\Pages;
use App\Models\Setting;
use Filament\Forms\Components\KeyValue;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class SettingResource extends Resource
{
    protected static ?string $model = Setting::class;

    protected static string|\BackedEnum|null $navigationIcon = Heroicon::OutlinedCog6Tooth;

    protected static string|\UnitEnum|null $navigationGroup = 'Website Content';

    protected static ?int $navigationSort = 0;

    protected static ?string $modelLabel = 'Site Settings';

    protected static ?string $pluralModelLabel = 'Site Settings';

    protected static ?string $navigationLabel = 'Site Settings';

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Brand and meta')
                    ->columns(2)
                    ->components([
                        TextInput::make('site_name')->required(),
                        TextInput::make('site_tagline')->required(),
                        Textarea::make('site_meta_description')->rows(3)->columnSpanFull(),
                        Textarea::make('footer_description')->rows(3)->columnSpanFull(),
                    ]),
                Section::make('Homepage content')
                    ->columns(2)
                    ->components([
                        TextInput::make('hero_title')->required(),
                        TextInput::make('hero_subtitle')->required(),
                        TextInput::make('hero_highlight')->required(),
                        TextInput::make('quote_response_target')->required(),
                        Textarea::make('hero_supporting_text')->rows(4)->columnSpanFull(),
                        TextInput::make('home_intro_title')->required()->columnSpanFull(),
                        Textarea::make('home_intro_text')->rows(4)->columnSpanFull(),
                        TextInput::make('experience_years')->required(),
                        TextInput::make('products_available')->required(),
                        TextInput::make('projects_completed')->required(),
                        TextInput::make('happy_customers')->required(),
                    ]),
                Section::make('About page')
                    ->columns(2)
                    ->components([
                        TextInput::make('about_heading')->required()->columnSpanFull(),
                        Textarea::make('about_intro')->rows(3)->columnSpanFull(),
                        Textarea::make('about_body')->rows(5)->columnSpanFull(),
                        KeyValue::make('about_values')
                            ->keyLabel('Value key')
                            ->valueLabel('Value text')
                            ->columnSpanFull(),
                    ]),
                Section::make('Contact and support')
                    ->columns(2)
                    ->components([
                        TextInput::make('contact_heading')->required()->columnSpanFull(),
                        Textarea::make('contact_intro')->rows(3)->columnSpanFull(),
                        Textarea::make('contact_address')->rows(4)->columnSpanFull(),
                        TextInput::make('support_phone')->required(),
                        TextInput::make('support_phone_display')->required(),
                        TextInput::make('alt_phone'),
                        TextInput::make('alt_phone_display'),
                        TextInput::make('support_email')->email()->required(),
                        TextInput::make('whatsapp_phone')->required(),
                        TextInput::make('whatsapp_phone_display')->required(),
                        Textarea::make('business_hours')->rows(4)->columnSpanFull(),
                        TextInput::make('google_map_url')
                            ->label('Google Map link')
                            ->url()
                            ->columnSpanFull(),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('site_name')->label('Website'),
                TextColumn::make('support_phone_display')->label('Primary phone'),
                TextColumn::make('support_email')->label('Support email'),
                TextColumn::make('updated_at')->since()->label('Last updated'),
            ])
            ->recordActions([
                \Filament\Actions\EditAction::make(),
            ]);
    }

    public static function canCreate(): bool
    {
        return Setting::count() === 0;
    }

    public static function canDelete($record): bool
    {
        return false;
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListSettings::route('/'),
            'create' => Pages\CreateSetting::route('/create'),
            'edit' => Pages\EditSetting::route('/{record}/edit'),
        ];
    }
}
