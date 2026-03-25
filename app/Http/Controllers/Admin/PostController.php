<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Actions\Posts\CreatePostAction;
use App\Actions\Posts\DeletePostAction;
use App\Actions\Posts\UpdatePostAction;
use App\Http\Controllers\Controller;
use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Contracts\View\View;
use App\Models\Category;
use App\Models\Setting;
use App\Http\Requests\Admin\StorePostRequest;
use App\Http\Requests\Admin\UpdatePostRequest;
use Illuminate\Http\RedirectResponse;

class PostController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(): View
    {
        $this->authorize('viewAny', Post::class);
        $posts = Post::with(['category', 'user'])->latest()->paginate(15);
        
        // Get timezone for display
        $timezone = Setting::get('site_timezone', 'UTC');
        
        return view('admin.posts.index', compact('posts', 'timezone'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        $this->authorize('create', Post::class);
        $categories = Category::pluck('name', 'id');
        $timezone = Setting::get('site_timezone', 'UTC');
        
        return view('admin.posts.create', compact('categories', 'timezone'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StorePostRequest $request, CreatePostAction $createPostAction): RedirectResponse
    {
        $this->authorize('create', Post::class);
        
        $validated = $request->validated();
        $post = $createPostAction->execute($validated, $request->file('thumbnail'));
        
        $message = $post->published_at ? 'Artikel berhasil dipublikasikan.' : 'Artikel berhasil disimpan sebagai draft.';

        return redirect()->route('admin.posts.index')->with('success', $message);
    }

    /**
     * Display the specified resource.
     */
    public function show(Post $post)
    {
        // Not used for admin panel, redirects to public view
        return redirect()->route('posts.show', $post);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Post $post): View
    {
        $this->authorize('update', $post);
        $categories = Category::pluck('name', 'id');
        $timezone = Setting::get('site_timezone', 'UTC');
        
        return view('admin.posts.edit', compact('post', 'categories', 'timezone'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdatePostRequest $request, Post $post, UpdatePostAction $updatePostAction): RedirectResponse
    {
        $this->authorize('update', $post);
        
        $validated = $request->validated();
        $updatedPost = $updatePostAction->execute($post, $validated, $request->file('thumbnail'));

        $message = $request->input('status') === 'publish' ? 'Artikel berhasil dipublikasikan.' : 'Artikel berhasil disimpan sebagai draft.';

        return redirect()->route('admin.posts.index')->with('success', $message);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Post $post, DeletePostAction $deletePostAction): RedirectResponse
    {
        $this->authorize('delete', $post);
        
        $deletePostAction->execute($post);

        return redirect()->route('admin.posts.index')->with('success', 'Artikel berhasil dihapus.');
    }
}
