<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\News;
use App\Models\Category;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        return view('admin.dashboard', [
            'totalNews' => News::count(),
            'totalCategories' => Category::count(),
            'totalUsers' => User::count(),
        ]);
    }
}