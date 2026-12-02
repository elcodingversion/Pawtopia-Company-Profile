<?php

namespace App\Filament\Resources\SocialMedia;

use App\Filament\Resources\SocialMedia\Pages\CreateSocialMedia;
use App\Filament\Resources\SocialMedia\Pages\EditSocialMedia;
use App\Filament\Resources\SocialMedia\Pages\ManageSocialMedia;
use App\Filament\Resources\SocialMedia\Pages\ViewSocialMedia;
use App\Models\SocialMedia;
use BackedEnum;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Infolists\Components\TextEntry;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Support\Str;
use UnitEnum;

class SocialMediaResource extends Resource
{
    protected static ?string $model = SocialMedia::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $navigationLabel = 'Sosial Media';

    protected static string|UnitEnum|null $navigationGroup = 'Konten';

    protected static ?int $navigationSort = 6;

    protected static ?string $modelLabel = 'media sosial';

    protected static ?string $pluralModelLabel = 'sosial media';

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('platform')
                    ->label('Platform')
                    ->required()
                    ->maxLength(255),
                TextInput::make('url')
                    ->label('URL profil')
                    ->url()
                    ->required()
                    ->maxLength(255),
                Toggle::make('is_active')
                    ->label('Tampilkan di website')
                    ->default(true),
                TextInput::make('sort_order')
                    ->label('Urutan tampil')
                    ->numeric()
                    ->minValue(0)
                    ->default(0)
                    ->required(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('icon')
                    ->label('Social Media Icon')
                    ->state(fn (SocialMedia $record): string => self::getIconFromPlatform($record))
                    ->badge(),
                TextColumn::make('platform')
                    ->label('Social Media Name')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('url')
                    ->label('Social Media Link')
                    ->limit(45),
            ])
            ->defaultSort('sort_order')
            ->recordActions([
                ViewAction::make()
                    ->url(fn (SocialMedia $record): string => ViewSocialMedia::getUrl(['record' => $record])),
                EditAction::make()
                    ->url(fn (SocialMedia $record): string => EditSocialMedia::getUrl(['record' => $record])),
                DeleteAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function infolist(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextEntry::make('icon')
                    ->label('Social Media Icon')
                    ->state(fn (SocialMedia $record): string => self::getIconFromPlatform($record))
                    ->badge(),
                TextEntry::make('platform')
                    ->label('Social Media Name'),
                TextEntry::make('url')
                    ->label('Social Media Link'),
            ]);
    }

    public static function getIconFromPlatform(SocialMedia $record): string
    {
        return Str::upper(Str::substr($record->platform, 0, 2));
    }

    public static function getPages(): array
    {
        return [
            'index' => ManageSocialMedia::route('/'),
            'create' => CreateSocialMedia::route('/create'),
            'view' => ViewSocialMedia::route('/{record}'),
            'edit' => EditSocialMedia::route('/{record}/edit'),
        ];
    }
}
