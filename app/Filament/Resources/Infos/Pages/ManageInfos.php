<?php

namespace App\Filament\Resources\Infos\Pages;

use App\Filament\Resources\Infos\InfoResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ManageRecords;

class ManageInfos extends ManageRecords
{
    protected static string $resource = InfoResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()
                ->label('Tambah Info')
                ->url(CreateInfo::getUrl()),
        ];
    }
}
