<?php

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

use function Pest\Laravel\actingAs;
use function Pest\Laravel\assertDatabaseHas;
use function Pest\Laravel\assertDatabaseMissing;
use function Pest\Laravel\delete;
use function Pest\Laravel\get;
use function Pest\Laravel\post;
use function Pest\Laravel\put;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->admin = User::factory()->create(['is_admin' => true]);
    $this->user = User::factory()->create(['is_admin' => false]);
});

test('only admin can access user management pages', function () {
    actingAs($this->user)
        ->get(route('admin.users.index'))
        ->assertForbidden();

    actingAs($this->admin)
        ->get(route('admin.users.index'))
        ->assertOk();
});

test('it shows the user list page', function () {
    actingAs($this->admin)
        ->get(route('admin.users.index'))
        ->assertOk()
        ->assertSee($this->admin->name)
        ->assertSee($this->user->name);
});

test('it shows the create user page', function () {
    actingAs($this->admin)
        ->get(route('admin.users.create'))
        ->assertOk()
        ->assertSee('Tambah Pengguna Baru');
});

test('it can create a new user', function () {
    $userData = [
        'name' => 'Test User',
        'email' => 'test@example.com',
        'password' => 'password',
        'password_confirmation' => 'password',
        'is_admin' => false,
    ];

    actingAs($this->admin)
        ->withSession(['_token' => 'test-token'])
        ->post(route('admin.users.store'), array_merge($userData, ['_token' => 'test-token']))
        ->assertRedirect(route('admin.users.index'))
        ->assertSessionHas('success', 'Pengguna berhasil dibuat.');

    assertDatabaseHas('users', [
        'name' => 'Test User',
        'email' => 'test@example.com',
    ]);
});

test('it shows the edit user page', function () {
    actingAs($this->admin)
        ->get(route('admin.users.edit', $this->user))
        ->assertOk()
        ->assertSee('Edit Pengguna')
        ->assertSee($this->user->name);
});

test('it can update a user', function () {
    $updatedData = [
        'name' => 'Updated Name',
        'email' => $this->user->email,
        'is_admin' => true,
    ];

    actingAs($this->admin)
        ->withSession(['_token' => 'test-token'])
        ->put(route('admin.users.update', $this->user), array_merge($updatedData, ['_token' => 'test-token']))
        ->assertRedirect(route('admin.users.index'))
        ->assertSessionHas('success', 'Pengguna berhasil diperbarui.');

    assertDatabaseHas('users', [
        'id' => $this->user->id,
        'name' => 'Updated Name',
        'is_admin' => true,
    ]);
});

test('it can delete a user', function () {
    actingAs($this->admin)
        ->withSession(['_token' => 'test-token'])
        ->delete(route('admin.users.destroy', $this->user), ['_token' => 'test-token'])
        ->assertRedirect(route('admin.users.index'))
        ->assertSessionHas('success', 'Pengguna berhasil dihapus.');

    assertDatabaseMissing('users', ['id' => $this->user->id]);
});

test('it cannot delete its own account', function () {
    actingAs($this->admin)
        ->withSession(['_token' => 'test-token'])
        ->delete(route('admin.users.destroy', $this->admin), ['_token' => 'test-token'])
        ->assertRedirect()
        ->assertSessionHas('error', 'Anda tidak dapat menghapus akun Anda sendiri.');

    assertDatabaseHas('users', ['id' => $this->admin->id]);
});
