<?php

namespace App\Filament\Resources\SocialMedia\Pages;

use App\Filament\Resources\SocialMedia\SocialMediaResource;
use App\Models\SocialMedia;
use Filament\Actions\DeleteAction;
use Filament\Forms\Components\Placeholder;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Pages\EditRecord;
use Filament\Schemas\Schema;

class EditSocialMedia extends EditRecord
{
    protected static string $resource = SocialMediaResource::class;

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Placeholder::make('icon')
                    ->label('Social Media Icon')
                    ->content(fn (?SocialMedia $record): string => $record ? SocialMediaResource::getIconFromPlatform($record) : ''),
                TextInput::make('platform')
                    ->label('Social Media Name')
                    ->required()
                    ->maxLength(255),
                TextInput::make('url')
                    ->label('Social Media Link')
                    ->url()
                    ->required()
                    ->maxLength(255),
            ]);
    }

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
