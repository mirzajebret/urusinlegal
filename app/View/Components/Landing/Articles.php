<?php

declare(strict_types=1);

namespace App\View\Components\Landing;

use App\Models\Post;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class Articles extends Component
{
    public function render(): View
    {
        $articles = Post::published()
            ->latest()
            ->with(['category', 'author'])
            ->limit(3)
            ->get();

        return view('components.landing.articles', compact('articles'));
    }
} 