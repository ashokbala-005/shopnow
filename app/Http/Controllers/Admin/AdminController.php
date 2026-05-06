<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Slider;
use App\Models\User;

class AdminController extends Controller
{
    public function dashboard()
    {
        return view('admin.dashboard', [
            'totalProducts' => Product::count(),
            'totalSliders'  => Slider::where('is_active', true)->count(),
            'totalUsers'    => User::count(),
            'recentProducts'=> Product::latest()->take(5)->get(),
            'recentSliders' => Slider::where('is_active', true)->orderBy('sort_order')->take(5)->get(),
        ]);
    }
}
