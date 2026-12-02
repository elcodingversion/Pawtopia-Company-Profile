<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Staff;
use Illuminate\Contracts\View\View;

class AboutUsController extends Controller
{
    public function index(): View
    {
        return view('frontend.aboutus', [
            'title' => 'Tentang Kami - PawTopia',
            'founder' => Staff::query()
                ->where('is_active', true)
                ->where('is_founder', true)
                ->orderBy('sort_order')
                ->first(),
            'staff' => Staff::query()
                ->where('is_active', true)
                ->where('is_founder', false)
                ->orderBy('sort_order')
                ->get(),
        ]);
    }
}
