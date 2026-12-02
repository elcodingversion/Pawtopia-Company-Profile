<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\Review;
use App\Models\Service;
use Illuminate\Contracts\View\View;

class LandingPageController extends Controller
{
    public function index(): View
    {
        return view('frontend.landingpage', [
            'title' => 'Beranda - PawTopia',
            'services' => Service::query()->where('is_active', true)->orderBy('sort_order')->get(),
            'articles' => Article::query()
                ->with('category')
                ->where('is_published', true)
                ->where(function ($query): void {
                    $query->whereNull('published_at')->orWhere('published_at', '<=', now());
                })
                ->orderByRaw('COALESCE(published_at, created_at) DESC')
                ->orderByDesc('id')
                ->limit(4)
                ->get(),
            'reviews' => Review::query()->where('is_active', true)->orderBy('sort_order')->get(),
        ]);
    }
}
