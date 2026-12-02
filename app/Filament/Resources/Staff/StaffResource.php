<?php

namespace App\Filament\Resources\Staff;

use App\Filament\Resources\Staff\Pages\CreateStaff;
use App\Filament\Resources\Staff\Pages\EditStaff;
use App\Filament\Resources\Staff\Pages\ManageStaff;
use App\Filament\Resources\Staff\Pages\ViewStaff;
use App\Models\Staff;
use BackedEnum;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Infolists\Components\TextEntry;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use UnitEnum;

class StaffResource extends Resource
{
    protected static ?string $model = Staff::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $navigationLabel = 'Staff';

    protected static string|UnitEnum|null $navigationGroup = 'Konten';

    protected static ?int $navigationSort = 7;

    protected static ?string $modelLabel = 'anggota tim';

    protected static ?string $pluralModelLabel = 'tim';

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->label('Nama')
                    ->required()
                    ->maxLength(255),
                TextInput::make('role')
                    ->label('Posisi')
                    ->required()
                    ->maxLength(255),
                Textarea::make('bio')
                    ->label('Biografi')
                    ->required()
                    ->rows(5)
                    ->columnSpanFull(),
                TextInput::make('initials')
                    ->label('Inisial avatar')
                    ->maxLength(8),
                FileUpload::make('photo')
                    ->label('Foto')
                    ->image()
                    ->disk('public')
                    ->directory('staff')
                    ->visibility('public')
                    ->imageEditor()
                    ->imagePreviewHeight('160')
                    ->maxSize(5120)
                    ->columnSpanFull(),
                Toggle::make('is_founder')
                    ->label('Pendiri'),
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
                TextColumn::make('name')
                    ->label('Staff Name')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('role')
                    ->label('Staff Position')
                    ->searchable(),
            ])
            ->defaultSort('sort_order')
            ->recordActions([
                ViewAction::make()
                    ->url(fn (Staff $record): string => ViewStaff::getUrl(['record' => $record])),
                EditAction::make()
                    ->url(fn (Staff $record): string => EditStaff::getUrl(['record' => $record])),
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
                TextEntry::make('name')
                    ->label('Staff Name'),
                TextEntry::make('role')
                    ->label('Staff Position'),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ManageStaff::route('/'),
            'create' => CreateStaff::route('/create'),
            'view' => ViewStaff::route('/{record}'),
            'edit' => EditStaff::route('/{record}/edit'),
        ];
    }
}
