<?php

namespace App\Filament\Resources\Infos\Pages;

use App\Filament\Resources\Infos\InfoResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewInfo extends ViewRecord
{
    protected static string $resource = InfoResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make()
                ->schema(InfoResource::getCompanyProfileFormSchema())
                ->fillForm(fn (): array => InfoResource::getCompanyProfileFormData())
                ->using(fn (array $data): Info => InfoResource::saveCompanyProfile($data)),
        ];
    }
}
