<?php

namespace App\Providers;

use App\Models\Info;
use App\Models\SocialMedia;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use Illuminate\View\View as ViewInstance;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        View::composer([
            'frontend.landingpage',
            'frontend.article',
            'frontend.article-show',
            'frontend.aboutus',
            'frontend.service',
        ], function (ViewInstance $view): void {
            $view->with(
                'siteInfo',
                Info::query()->where('is_active', true)->orderBy('sort_order')->pluck('value', 'setting_key'),
            );
            $view->with(
                'socialMedia',
                SocialMedia::query()->where('is_active', true)->orderBy('sort_order')->get(),
            );
        });
    }
}
