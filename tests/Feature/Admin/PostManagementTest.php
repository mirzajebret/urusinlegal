<?php

declare(strict_types=1);

use App\Models\User;
use App\Models\Post;
use App\Models\Category;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

use function Pest\Laravel\actingAs;
use function Pest\Laravel\get;
use function Pest\Laravel\post;
use function Pest\Laravel\put;
use function Pest\Laravel\delete;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->admin = User::factory()->create(['is_admin' => true]);
    $this->user = User::factory()->create(['is_admin' => false]);
    $this->category = Category::factory()->create();
    $this->post = Post::factory()->create(['user_id' => $this->admin->id, 'category_id' => $this->category->id]);
});

// Authorization Tests
test('non-admin user cannot access admin posts index', function () {
    actingAs($this->user)->get(route('admin.posts.index'))->assertStatus(403);
});

test('guest cannot access admin posts index', function () {
    get(route('admin.posts.index'))->assertRedirect(route('login'));
});

// CRUD Tests
test('admin can see posts list page', function () {
    actingAs($this->admin)
        ->get(route('admin.posts.index'))
        ->assertStatus(200)
        ->assertSee($this->post->title);
});

test('admin can create a post', function () {
    Storage::fake('public');
    
    $postData = [
        'title' => 'New Awesome Post',
        'slug' => 'new-awesome-post',
        'excerpt' => 'This is an excerpt',
        'body' => 'This is the post body content',
        'category_id' => $this->category->id,
        'status' => 'draft',
        'meta_title' => 'Meta Title',
        'meta_description' => 'Meta Description',
    ];

    actingAs($this->admin)
        ->withSession(['_token' => 'test-token'])
        ->post(route('admin.posts.store'), array_merge($postData, ['_token' => 'test-token']))
        ->assertRedirect(route('admin.posts.index'))
        ->assertSessionHas('success');

    $this->assertDatabaseHas('posts', [
        'title' => 'New Awesome Post',
        'slug' => 'new-awesome-post',
        'user_id' => $this->admin->id,
    ]);
});

test('admin can update a post', function () {
    $updatedData = [
        'title' => 'Updated Post Title',
        'slug' => 'updated-post-title',
        'excerpt' => 'Updated excerpt',
        'body' => 'Updated body content',
        'category_id' => $this->category->id,
        'status' => 'publish',
        'meta_title' => 'Updated Meta Title',
        'meta_description' => 'Updated Meta Description',
    ];

    actingAs($this->admin)
        ->withSession(['_token' => 'test-token'])
        ->put(route('admin.posts.update', $this->post), array_merge($updatedData, ['_token' => 'test-token']))
        ->assertRedirect(route('admin.posts.index'))
        ->assertSessionHas('success');

    $this->assertDatabaseHas('posts', [
        'id' => $this->post->id,
        'title' => 'Updated Post Title',
    ]);
});

test('admin can delete a post', function () {
    actingAs($this->admin)
        ->withSession(['_token' => 'test-token'])
        ->delete(route('admin.posts.destroy', $this->post), ['_token' => 'test-token'])
        ->assertRedirect(route('admin.posts.index'))
        ->assertSessionHas('success');

    $this->assertDatabaseMissing('posts', ['id' => $this->post->id]);
}); 