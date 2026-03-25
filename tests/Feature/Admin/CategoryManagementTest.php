<?php

use App\Models\User;
use App\Models\Category;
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
});

// Authorization Tests
test('non-admin user cannot access admin categories index', function () {
    actingAs($this->user)->get(route('admin.categories.index'))->assertStatus(403);
});

test('guest cannot access admin categories index', function () {
    get(route('admin.categories.index'))->assertRedirect(route('login'));
});

// CRUD Tests
test('admin can see categories list page', function () {
    actingAs($this->admin)
        ->get(route('admin.categories.index'))
        ->assertStatus(200)
        ->assertSee($this->category->name);
});

test('admin can create a category', function () {
    $categoryData = [
        'name' => 'New Awesome Category',
        'slug' => 'new-awesome-category',
    ];

    actingAs($this->admin)
        ->withSession(['_token' => 'test-token'])
        ->post(route('admin.categories.store'), array_merge($categoryData, ['_token' => 'test-token']))
        ->assertRedirect(route('admin.categories.index'))
        ->assertSessionHas('success');

    $this->assertDatabaseHas('categories', $categoryData);
});

test('admin can update a category', function () {
    $updatedData = [
        'name' => 'Updated Category Name',
        'slug' => 'updated-category-name',
    ];

    actingAs($this->admin)
        ->withSession(['_token' => 'test-token'])
        ->put(route('admin.categories.update', $this->category), array_merge($updatedData, ['_token' => 'test-token']))
        ->assertRedirect(route('admin.categories.index'))
        ->assertSessionHas('success');

    $this->assertDatabaseHas('categories', [
        'id' => $this->category->id,
        'name' => 'Updated Category Name',
    ]);
});

test('admin can delete a category', function () {
    actingAs($this->admin)
        ->withSession(['_token' => 'test-token'])
        ->delete(route('admin.categories.destroy', $this->category), ['_token' => 'test-token'])
        ->assertRedirect(route('admin.categories.index'))
        ->assertSessionHas('success');

    $this->assertDatabaseMissing('categories', ['id' => $this->category->id]);
});
