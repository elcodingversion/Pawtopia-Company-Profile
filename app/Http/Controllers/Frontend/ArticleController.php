<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\ArticleCategory;
use Illuminate\Contracts\View\View;

class ArticleController extends Controller
{
    public function index(): View
    {
        return view('frontend.article', [
            'title' => 'Artikel - PawTopia',
            'categories' => ArticleCategory::query()->orderBy('sort_order')->orderBy('name')->get(),
            'articles' => Article::query()
                ->with('category')
                ->where('is_published', true)
                ->where(function ($query): void {
                    $query->whereNull('published_at')->orWhere('published_at', '<=', now());
                })
                ->orderByRaw('COALESCE(published_at, created_at) DESC')
                ->orderByDesc('id')
                ->get(),
        ]);
    }

    public function show(string $slug): View
    {
        $article = Article::query()
            ->with('category')
            ->where('slug', $slug)
            ->where('is_published', true)
            ->where(function ($query): void {
                $query->whereNull('published_at')->orWhere('published_at', '<=', now());
            })
            ->firstOrFail();

        return view('frontend.article-show', [
            'title' => $article->title.' - PawTopia',
            'article' => $article,
        ]);
    }
}
