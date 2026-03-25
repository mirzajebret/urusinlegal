<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View;
use App\Models\Post;
use Illuminate\Contracts\View\View as ViewContract;

class PostController extends Controller
{
    public function index(): View
    {
        $posts = Post::with(['category', 'author'])
            ->whereNotNull('published_at')
            ->latest('published_at')
            ->paginate(9);

        return view('posts.index', [
            'posts' => $posts,
        ]);
    }

    public function show(Post $post): View
    {
        // Ensure only published posts are accessible publicly
        if (!$post->published_at) {
            abort(404);
        }
        
        $seoTitle = $post->seo_title ?? $post->title;
        $seoDescription = $post->seo_description ?? $post->excerpt;
        $seoImage = $post->thumbnail ? asset('storage/' . $post->thumbnail) : null;

        return view('posts.show', [
            'post' => $post,
            'seoTitle' => $seoTitle,
            'seoDescription' => $seoDescription,
            'seoImage' => $seoImage,
        ]);
    }
}
