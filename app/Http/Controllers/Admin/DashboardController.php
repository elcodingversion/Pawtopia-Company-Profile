<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\ArticleCategory;
use App\Models\Info;
use App\Models\Review;
use App\Models\Service;
use App\Models\SocialMedia;
use App\Models\Staff;
use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        return view('admin.dashboard', [
            'title' => 'Dashboard Admin - PawTopia',
            'admin' => $request->user(),
            'users' => User::query()->latest()->limit(6)->get(['name', 'email', 'role', 'created_at']),
            'totalUsers' => User::query()->count(),
            'totalAdmins' => User::query()->where('role', 'admin')->count(),
            'totalMembers' => User::query()->where('role', 'user')->count(),
            'totalArticles' => Article::query()->count(),
            'totalArticleCategories' => ArticleCategory::query()->count(),
            'totalReviews' => Review::query()->count(),
            'totalServices' => Service::query()->count(),
            'totalInfos' => Info::query()->count(),
            'totalStaff' => Staff::query()->count(),
            'totalSocialMedia' => SocialMedia::query()->count(),
        ]);
    }
}
