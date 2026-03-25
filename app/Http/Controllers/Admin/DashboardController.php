<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Post;
use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        $userCount = User::count();
        $postCount = Post::count();
        $categoryCount = Category::count();
        $recentPosts = Post::with('category')->latest()->take(5)->get();

        return view('admin.dashboard', [
            'userCount' => $userCount,
            'postCount' => $postCount,
            'categoryCount' => $categoryCount,
            'recentPosts' => $recentPosts,
        ]);
    }
}
