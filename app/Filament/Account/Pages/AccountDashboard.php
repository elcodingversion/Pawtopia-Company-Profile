<?php

namespace App\Filament\Account\Pages;

use Filament\Pages\Dashboard;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Components\Attributes\Unexposed;
use Filament\Widgets\StatsOverviewWidget\Stat;

class AccountDashboard extends Dashboard
{
    protected static ?string $title = 'Akun PawTopia';

    #[Unexposed]
    public function content(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make()
                    ->heading('Akun PawTopia')
                    ->schema([
                        Stat::make('Status akun', 'Aktif')
                            ->description('Anda berhasil masuk ke akun PawTopia.'),
                    ])
                    ->columns(1)
                    ->contained(false)
                    ->gridContainer(),
            ]);
    }
}
