<?php

namespace App\Filament\Resources\Infos\Pages;

use App\Filament\Resources\Infos\InfoResource;
use App\Models\Info;
use Filament\Resources\Pages\CreateRecord;
use Filament\Schemas\Schema;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Validation\ValidationException;

class CreateInfo extends CreateRecord
{
    protected static string $resource = InfoResource::class;

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components(InfoResource::getCompanyProfileFormSchema());
    }

    protected function fillForm(): void
    {
        $this->callHook('beforeFill');
        $this->form->fill();
        $this->callHook('afterFill');
    }

    protected function handleRecordCreation(array $data): Model
    {
        if (Info::query()->where('setting_key', 'company_name')->exists()) {
            throw ValidationException::withMessages([
                'company_name' => 'Profil Info sudah ada. Gunakan Edit untuk mengubah data.',
            ]);
        }

        return InfoResource::saveCompanyProfile($data);
    }
}
