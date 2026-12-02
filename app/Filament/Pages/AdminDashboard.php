<?php

namespace App\Filament\Pages;

use App\Models\Article;
use App\Models\ArticleCategory;
use App\Models\Info;
use App\Models\Review;
use App\Models\Service;
use App\Models\SocialMedia;
use App\Models\Staff;
use App\Models\User;
use Filament\Pages\Dashboard;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Components\Attributes\Unexposed;
use Filament\Widgets\StatsOverviewWidget\Stat;

class AdminDashboard extends Dashboard
{
    protected static ?string $title = 'Ringkasan Situs';

    protected static ?string $navigationLabel = 'Dashboard';

    protected static ?int $navigationSort = -2;

    #[Unexposed]
    public function content(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make()
                    ->heading('Ringkasan Situs')
                    ->schema([
                        Stat::make('Pengguna', User::query()->count())
                            ->description(
                                User::query()->where('role', 'admin')->count().' admin · '.
                                User::query()->where('role', 'user')->count().' pengguna',
                            ),
                        Stat::make('Artikel', Article::query()->count())
                            ->description(ArticleCategory::query()->count().' kategori'),
                        Stat::make(
                            'Layanan & ulasan',
                            Service::query()->count().' / '.Review::query()->count(),
                        )->description('Layanan / ulasan'),
                        Stat::make('Informasi situs', Info::query()->count()),
                        Stat::make('Tim', Staff::query()->count()),
                        Stat::make('Sosial media', SocialMedia::query()->count()),
                    ])
                    ->columns(3)
                    ->contained(false)
                    ->gridContainer(),
            ]);
    }
}
