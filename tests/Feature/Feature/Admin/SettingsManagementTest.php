<?php

declare(strict_types=1);

use App\Models\User;
use App\Models\Setting;
use App\Models\Category;
use App\Models\Post;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

use function Pest\Laravel\actingAs;
use function Pest\Laravel\get;
use function Pest\Laravel\put;
use function Pest\Laravel\post;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->admin = User::factory()->create(['is_admin' => true]);
    $this->user = User::factory()->create(['is_admin' => false]);
    
    // Create some default settings
    Setting::create([
        'key' => 'site_name',
        'value' => 'Test Site',
        'type' => 'text',
        'group' => 'general',
        'label' => 'Site Name',
        'description' => 'The name of the website',
        'is_public' => true,
        'sort_order' => 1,
    ]);
});

// Authorization Tests
test('non-admin user cannot access settings', function () {
    actingAs($this->user)->get(route('admin.settings.index'))->assertStatus(403);
});

test('guest cannot access settings', function () {
    get(route('admin.settings.index'))->assertRedirect(route('login'));
});

test('admin can access settings page', function () {
    actingAs($this->admin)
        ->get(route('admin.settings.index'))
        ->assertStatus(200)
        ->assertSee('Pengaturan Situs');
});

// Settings Management Tests
test('admin can update settings', function () {
    $settingsData = [
        'settings' => [
            'site_name' => 'Updated Site Name',
            'site_description' => 'Updated description',
            'site_timezone' => 'Asia/Jakarta',
        ],
    ];

    actingAs($this->admin)
        ->withSession(['_token' => 'test-token'])
        ->put(route('admin.settings.update'), array_merge($settingsData, ['_token' => 'test-token']))
        ->assertRedirect(route('admin.settings.index'))
        ->assertSessionHas('success');

    expect(Setting::get('site_name'))->toBe('Updated Site Name');
});

test('admin can upload logo', function () {
    if (!function_exists('imagecreatetruecolor')) {
        expect(true)->toBeTrue(); // Skip test if GD not available
        return;
    }
    
    Storage::fake('public');
    $logo = UploadedFile::fake()->image('logo.png');

    actingAs($this->admin)
        ->withSession(['_token' => 'test-token'])
        ->put(route('admin.settings.update'), [
            'settings' => ['site_name' => 'Test'],
            'logo' => $logo,
            '_token' => 'test-token'
        ])
        ->assertRedirect(route('admin.settings.index'))
        ->assertSessionHas('success');

    Storage::disk('public')->assertExists('logos/' . $logo->hashName());
});

// Export/Import Tests
test('admin can export content', function () {
    $category = Category::factory()->create(['name' => 'Test Category', 'slug' => 'test-category']);
    $post = Post::factory()->create([
        'title' => 'Test Post',
        'slug' => 'test-post',
        'category_id' => $category->id
    ]);

    $response = actingAs($this->admin)
        ->get(route('admin.settings.export'));

    $response->assertStatus(200);
    
    // For streamed responses, we need to handle differently
    $content = $response->streamedContent();
    expect($content)->toBeString();
    
    $data = json_decode($content, true);
    expect($data)->toBeArray();
    expect($data)->toHaveKeys(['exported_at', 'categories', 'posts', 'version']);
    expect($data['categories'])->toBeArray();
    expect($data['posts'])->toBeArray();
    expect($data['version'])->toBe('1.0');
});

test('admin can access import route', function () {
    $jsonContent = json_encode([
        'categories' => [],
        'posts' => []
    ]);
    
    $tempFile = tmpfile();
    fwrite($tempFile, $jsonContent);
    $tempPath = stream_get_meta_data($tempFile)['uri'];
    
    $file = new \Illuminate\Http\UploadedFile(
        $tempPath,
        'test.json',
        'application/json',
        null,
        true
    );

    $response = actingAs($this->admin)
        ->withSession(['_token' => 'test-token'])
        ->post(route('admin.settings.import'), [
            'import_file' => $file,
            '_token' => 'test-token'
        ]);

    // Should redirect back to settings (either success or error)
    expect($response->getStatusCode())->toBeIn([302]);
    
    fclose($tempFile);
});

test('admin can import content', function () {
    // Create test data for import
    $importData = [
        'exported_at' => now()->toISOString(),
        'version' => '1.0',
        'categories' => [
            [
                'name' => 'Imported Category',
                'slug' => 'imported-category',
                'description' => 'This is an imported category',
            ],
        ],
        'posts' => [
            [
                'title' => 'Imported Post',
                'slug' => 'imported-post',
                'body' => 'This is the content of the imported post.',
                'excerpt' => 'This is an excerpt',
                'category_slug' => 'imported-category',
                'meta_title' => 'Imported Post Meta Title',
                'meta_description' => 'Imported Post Meta Description',
            ],
        ],
    ];

    $jsonContent = json_encode($importData);
    $tempFile = tmpfile();
    fwrite($tempFile, $jsonContent);
    $tempPath = stream_get_meta_data($tempFile)['uri'];
    
    $file = new \Illuminate\Http\UploadedFile(
        $tempPath,
        'import.json',
        'application/json',
        null,
        true
    );

    $response = actingAs($this->admin)
        ->withSession(['_token' => 'test-token'])
        ->post(route('admin.settings.import'), [
            'import_file' => $file,
            '_token' => 'test-token'
        ]);

    $response->assertRedirect(route('admin.settings.index'));
    $response->assertSessionHas('success');

    // Verify the data was imported
    $this->assertDatabaseHas('categories', [
        'name' => 'Imported Category',
        'slug' => 'imported-category',
    ]);

    $this->assertDatabaseHas('posts', [
        'title' => 'Imported Post',
        'slug' => 'imported-post',
    ]);
    
    fclose($tempFile);
});

test('admin import handles invalid json file', function () {
    $invalidContent = '{ invalid json content }';
    $tempFile = tmpfile();
    fwrite($tempFile, $invalidContent);
    $tempPath = stream_get_meta_data($tempFile)['uri'];
    
    $file = new \Illuminate\Http\UploadedFile(
        $tempPath,
        'invalid.json',
        'application/json',
        null,
        true
    );

    $response = actingAs($this->admin)
        ->withSession(['_token' => 'test-token'])
        ->post(route('admin.settings.import'), [
            'import_file' => $file,
            '_token' => 'test-token'
        ]);

    $response->assertRedirect(route('admin.settings.index'));
    $response->assertSessionHas('error');
    
    fclose($tempFile);
});

test('admin import handles missing required fields', function () {
    $importData = [
        'exported_at' => now()->toISOString(),
        'categories' => [
            [
                'name' => 'Valid Category',
                'slug' => 'valid-category',
            ],
            [
                // Missing required 'name' field
                'slug' => 'invalid-category',
            ],
        ],
        'posts' => [
            [
                'title' => 'Valid Post',
                'slug' => 'valid-post',
                'body' => 'Valid content',
                'category_slug' => 'valid-category',
            ],
            [
                // Missing required 'body' field
                'title' => 'Invalid Post',
                'slug' => 'invalid-post',
            ],
        ],
    ];

    $jsonContent = json_encode($importData);
    $tempFile = tmpfile();
    fwrite($tempFile, $jsonContent);
    $tempPath = stream_get_meta_data($tempFile)['uri'];
    
    $file = new \Illuminate\Http\UploadedFile(
        $tempPath,
        'partial.json',
        'application/json',
        null,
        true
    );

    $response = actingAs($this->admin)
        ->withSession(['_token' => 'test-token'])
        ->post(route('admin.settings.import'), [
            'import_file' => $file,
            '_token' => 'test-token'
        ]);

    $response->assertRedirect(route('admin.settings.index'));
    $response->assertSessionHas('success'); // Should succeed with partial import

    // Valid items should be imported
    $this->assertDatabaseHas('categories', [
        'name' => 'Valid Category',
        'slug' => 'valid-category',
    ]);

    $this->assertDatabaseHas('posts', [
        'title' => 'Valid Post',
        'slug' => 'valid-post',
    ]);

    // Invalid items should not be imported
    $this->assertDatabaseMissing('categories', [
        'slug' => 'invalid-category',
    ]);

    $this->assertDatabaseMissing('posts', [
        'title' => 'Invalid Post',
    ]);
    
    fclose($tempFile);
});

test('admin can reset settings to default', function () {
    // Modify existing setting
    Setting::set('site_name', 'Modified Name');
    expect(Setting::get('site_name'))->toBe('Modified Name');

    actingAs($this->admin)
        ->withSession(['_token' => 'test-token'])
        ->post(route('admin.settings.reset'), ['_token' => 'test-token'])
        ->assertRedirect(route('admin.settings.index'))
        ->assertSessionHas('success');

    // Check if settings were reset
    expect(Setting::get('site_name'))->toBe('Urusin Legal');
});

// Settings Model Tests
test('setting model can get and set values', function () {
    Setting::set('test_key', 'test_value');
    expect(Setting::get('test_key'))->toBe('test_value');
});

test('setting model handles boolean values', function () {
    Setting::set('test_boolean', true);
    expect(Setting::get('test_boolean'))->toBe(true);
    
    Setting::set('test_boolean', false);
    expect(Setting::get('test_boolean'))->toBe(false);
});

test('setting model handles array values', function () {
    $testArray = ['key1' => 'value1', 'key2' => 'value2'];
    Setting::set('test_array', $testArray);
    expect(Setting::get('test_array'))->toBe($testArray);
});

test('setting model returns default when key not found', function () {
    expect(Setting::get('non_existent_key', 'default_value'))->toBe('default_value');
});
