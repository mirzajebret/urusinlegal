<?php

declare(strict_types=1);

use App\Actions\Posts\CreatePostAction;
use App\Models\Category;
use App\Models\Post;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->user = User::factory()->create(['is_admin' => true]);
    $this->category = Category::factory()->create();
    $this->actingAs($this->user);
});

test('it can create a draft post', function () {
    $action = new CreatePostAction();
    
    $data = [
        'title' => 'Test Post',
        'slug' => 'test-post',
        'body' => 'This is a test post body',
        'excerpt' => 'Test excerpt',
        'category_id' => $this->category->id,
        'status' => 'draft',
    ];

    $post = $action->execute($data);

    expect($post)->toBeInstanceOf(Post::class);
    expect($post->title)->toBe('Test Post');
    expect($post->slug)->toBe('test-post');
    expect($post->user_id)->toBe($this->user->id);
    expect($post->published_at)->toBeNull();
    
    $this->assertDatabaseHas('posts', [
        'title' => 'Test Post',
        'slug' => 'test-post',
        'user_id' => $this->user->id,
        'published_at' => null,
    ]);
});

test('it can create a published post', function () {
    Setting::set('site_timezone', 'Asia/Jakarta');
    
    $action = new CreatePostAction();
    
    $data = [
        'title' => 'Published Post',
        'slug' => 'published-post',
        'body' => 'This is a published post body',
        'excerpt' => 'Published excerpt',
        'category_id' => $this->category->id,
        'status' => 'publish',
    ];

    $post = $action->execute($data);

    expect($post)->toBeInstanceOf(Post::class);
    expect($post->title)->toBe('Published Post');
    expect($post->user_id)->toBe($this->user->id);
    expect($post->published_at)->not->toBeNull();
});

test('it can create post with thumbnail', function () {
    Storage::fake('public');
    
    $action = new CreatePostAction();
    $thumbnail = UploadedFile::fake()->create('thumbnail.jpg', 100, 'image/jpeg');
    
    $data = [
        'title' => 'Post with Thumbnail',
        'slug' => 'post-with-thumbnail',
        'body' => 'This post has a thumbnail',
        'category_id' => $this->category->id,
        'status' => 'draft',
    ];

    $post = $action->execute($data, $thumbnail);

    expect($post->thumbnail)->not->toBeNull();
    expect($post->thumbnail)->toContain('posts/thumbnails/');
    Storage::disk('public')->assertExists($post->thumbnail);
}); 