<?php

use App\Models\User;
use App\Models\Category;
use App\Models\Post;
use Illuminate\Foundation\Testing\RefreshDatabase;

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
    $this->post = Post::factory()->create(['category_id' => $this->category->id, 'user_id' => $this->admin->id]);
});

//--- CATEGORY TESTS ---//
describe('Category Management', function() {
    test('non-admin user cannot access admin categories index', function () {
        actingAs($this->user)->get(route('admin.categories.index'))->assertStatus(403);
    });

    test('guest cannot access admin categories index', function () {
        get(route('admin.categories.index'))->assertRedirect(route('login'));
    });

    test('admin can see categories list page', function () {
        actingAs($this->admin)
            ->get(route('admin.categories.index'))
            ->assertStatus(200)
            ->assertSee($this->category->name);
    });

    test('admin can create a category', function () {
        $categoryData = ['name' => 'New Awesome Category'];
        actingAs($this->admin)
            ->post(route('admin.categories.store'), $categoryData)
            ->assertRedirect(route('admin.categories.index'))
            ->assertSessionHas('success');
        $this->assertDatabaseHas('categories', ['name' => 'New Awesome Category', 'slug' => 'new-awesome-category']);
    });

    test('admin can update a category', function () {
        $updatedData = ['name' => 'Updated Category Name'];
        actingAs($this->admin)
            ->put(route('admin.categories.update', $this->category), $updatedData)
            ->assertRedirect(route('admin.categories.index'))
            ->assertSessionHas('success');
        $this->assertDatabaseHas('categories', ['id' => $this->category->id, 'name' => 'Updated Category Name']);
    });

    test('admin can delete a category', function () {
        actingAs($this->admin)
            ->delete(route('admin.categories.destroy', $this->category))
            ->assertRedirect(route('admin.categories.index'))
            ->assertSessionHas('success');
        $this->assertDatabaseMissing('categories', ['id' => $this->category->id]);
    });
});


//--- POST TESTS ---//
describe('Post Management', function() {
    test('non-admin user cannot access admin posts index', function () {
        actingAs($this->user)->get(route('admin.posts.index'))->assertStatus(403);
    });

    test('guest cannot access admin posts index', function () {
        get(route('admin.posts.index'))->assertRedirect(route('login'));
    });

    test('admin can see posts list page', function () {
        actingAs($this->admin)
            ->get(route('admin.posts.index'))
            ->assertStatus(200)
            ->assertSee($this->post->title);
    });

    test('admin can create a post', function () {
        $postData = [
            'title' => 'New Awesome Post',
            'slug' => 'new-awesome-post',
            'category_id' => $this->category->id,
            'body' => 'This is the body of the new awesome post.',
            'excerpt' => 'An excerpt for the post.',
            'status' => 'publish',
        ];
        actingAs($this->admin)
            ->withSession(['_token' => 'test-token'])
            ->post(route('admin.posts.store'), array_merge($postData, ['_token' => 'test-token']))
            ->assertRedirect(route('admin.posts.index'))
            ->assertSessionHas('success');
        $this->assertDatabaseHas('posts', ['title' => 'New Awesome Post', 'slug' => 'new-awesome-post']);
    });

    test('admin can update a post', function () {
        $updatedData = [
            'title' => 'Updated Post Title',
            'slug' => 'updated-post-title',
            'category_id' => $this->category->id,
            'body' => 'Updated post body.',
            'excerpt' => 'An updated excerpt.',
            'status' => 'draft',
        ];
        actingAs($this->admin)
            ->withSession(['_token' => 'test-token'])
            ->put(route('admin.posts.update', $this->post), array_merge($updatedData, ['_token' => 'test-token']))
            ->assertRedirect(route('admin.posts.index'))
            ->assertSessionHas('success');
        $this->assertDatabaseHas('posts', ['id' => $this->post->id, 'title' => 'Updated Post Title']);
    });

    test('admin can delete a post', function () {
        actingAs($this->admin)
            ->withSession(['_token' => 'test-token'])
            ->delete(route('admin.posts.destroy', $this->post), ['_token' => 'test-token'])
            ->assertRedirect(route('admin.posts.index'))
            ->assertSessionHas('success');
        $this->assertDatabaseMissing('posts', ['id' => $this->post->id]);
    });
});
