<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use App\Models\Category;
use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\JsonResponse;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Carbon\Carbon;

class SettingController extends Controller
{
    /**
     * Display the settings page
     */
    public function index(): View
    {
        $this->authorize('viewAny', Setting::class);
        
        $settings = Setting::getGrouped();
        $timezones = $this->getTimezones();
        
        return view('admin.settings.index', compact('settings', 'timezones'));
    }

    /**
     * Update settings
     */
    public function update(Request $request): RedirectResponse
    {
        $this->authorize('update', Setting::class);

        $validated = $request->validate([
            'settings' => 'required|array',
            'settings.*' => 'nullable',
        ]);

        foreach ($validated['settings'] as $key => $value) {
            Setting::set($key, $value);
        }

        // Handle file uploads
        if ($request->hasFile('logo')) {
            $logoPath = $request->file('logo')->store('logos', 'public');
            Setting::set('site_logo', $logoPath);
        }

        if ($request->hasFile('favicon')) {
            $faviconPath = $request->file('favicon')->store('logos', 'public');
            Setting::set('site_favicon', $faviconPath);
        }

        Setting::clearCache();

        return redirect()->route('admin.settings.index')
            ->with('success', 'Pengaturan berhasil disimpan.');
    }

    /**
     * Export content (categories and posts)
     */
    public function exportContent(): StreamedResponse
    {
        $this->authorize('export', Setting::class);

        $categories = Category::all()->map(function ($category) {
            return [
                'name' => $category->name,
                'slug' => $category->slug,
                'description' => $category->description,
                'created_at' => $category->created_at?->toISOString(),
                'updated_at' => $category->updated_at?->toISOString(),
            ];
        });

        $posts = Post::with('category')->get()->map(function ($post) {
            return [
                'title' => $post->title,
                'slug' => $post->slug,
                'body' => $post->body,
                'excerpt' => $post->excerpt,
                'category_slug' => $post->category?->slug,
                'published_at' => $post->published_at?->toISOString(),
                'meta_title' => $post->seo_title,
                'meta_description' => $post->seo_description,
                'created_at' => $post->created_at?->toISOString(),
                'updated_at' => $post->updated_at?->toISOString(),
            ];
        });

        $data = [
            'exported_at' => now()->toISOString(),
            'version' => '1.0',
            'site_name' => Setting::get('site_name', 'Urusin Legal'),
            'categories_count' => $categories->count(),
            'posts_count' => $posts->count(),
            'categories' => $categories->toArray(),
            'posts' => $posts->toArray(),
        ];

        $filename = 'urusinlegal-export-' . now()->format('Y-m-d-H-i-s') . '.json';

        return response()->streamDownload(function () use ($data) {
            echo json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
        }, $filename, [
            'Content-Type' => 'application/json',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ]);
    }

    /**
     * Import content
     */
    public function importContent(Request $request): RedirectResponse
    {
        $this->authorize('import', Setting::class);

        $validated = $request->validate([
            'import_file' => 'required|file|max:10240', // 10MB max, remove mimes restriction for now
        ]);

        try {
            $uploadedFile = $request->file('import_file');
            
            if (!$uploadedFile || !$uploadedFile->isValid()) {
                throw new \Exception('File upload gagal atau file tidak valid.');
            }

            $content = file_get_contents($uploadedFile->getPathname());
            
            if ($content === false) {
                throw new \Exception('Tidak dapat membaca file yang diupload.');
            }

            $data = json_decode($content, true);

            if (json_last_error() !== JSON_ERROR_NONE) {
                throw new \Exception('Format JSON tidak valid: ' . json_last_error_msg());
            }

            if (!$data || !is_array($data)) {
                throw new \Exception('File tidak berisi data yang valid.');
            }

            // Validasi struktur data
            if (!isset($data['categories']) || !isset($data['posts'])) {
                throw new \Exception('Format file tidak valid. File harus berisi data categories dan posts.');
            }

            if (!is_array($data['categories']) || !is_array($data['posts'])) {
                throw new \Exception('Data categories dan posts harus berupa array.');
            }

            $importedCategories = 0;
            $importedPosts = 0;
            $errors = [];

            // Gunakan database transaction untuk memastikan atomicity
            DB::transaction(function () use ($data, &$importedCategories, &$importedPosts, &$errors) {
                // Import categories first
                foreach ($data['categories'] as $index => $categoryData) {
                    try {
                        if (!isset($categoryData['name']) || !isset($categoryData['slug'])) {
                            $errors[] = "Category #" . ($index + 1) . ": Missing required fields (name or slug)";
                            continue;
                        }

                        Category::updateOrCreate(
                            ['slug' => $categoryData['slug']],
                            [
                                'name' => $categoryData['name'],
                                'description' => $categoryData['description'] ?? null,
                            ]
                        );
                        $importedCategories++;
                    } catch (\Exception $e) {
                        $errors[] = "Category #" . ($index + 1) . ": " . $e->getMessage();
                    }
                }

                // Import posts
                foreach ($data['posts'] as $index => $postData) {
                    try {
                        if (!isset($postData['title']) || !isset($postData['slug']) || !isset($postData['body'])) {
                            $errors[] = "Post #" . ($index + 1) . ": Missing required fields (title, slug, or body)";
                            continue;
                        }

                        $category = null;
                        if (!empty($postData['category_slug'])) {
                            $category = Category::where('slug', $postData['category_slug'])->first();
                            if (!$category) {
                                $errors[] = "Post #" . ($index + 1) . ": Category '{$postData['category_slug']}' not found";
                                continue;
                            }
                        } else {
                            // If no category specified, skip this post since category_id is required
                            $errors[] = "Post #" . ($index + 1) . ": Category is required";
                            continue;
                        }

                        $publishedAt = null;
                        if (!empty($postData['published_at'])) {
                            try {
                                $publishedAt = Carbon::parse($postData['published_at']);
                            } catch (\Exception $e) {
                                // Ignore invalid date format
                            }
                        }

                        Post::updateOrCreate(
                            ['slug' => $postData['slug']],
                            [
                                'title' => $postData['title'],
                                'body' => $postData['body'],
                                'excerpt' => $postData['excerpt'] ?? null,
                                'category_id' => $category->id,
                                'user_id' => auth()->id(),
                                'published_at' => $publishedAt,
                                'seo_title' => $postData['meta_title'] ?? null,
                                'seo_description' => $postData['meta_description'] ?? null,
                            ]
                        );
                        $importedPosts++;
                    } catch (\Exception $e) {
                        $errors[] = "Post #" . ($index + 1) . ": " . $e->getMessage();
                    }
                }
            });

            // Prepare success message
            $successMessage = "Import berhasil! ";
            $successMessage .= "Kategori: {$importedCategories} diimpor. ";
            $successMessage .= "Artikel: {$importedPosts} diimpor.";

            if (!empty($errors)) {
                $successMessage .= " Beberapa item gagal diimpor: " . implode(', ', array_slice($errors, 0, 3));
                if (count($errors) > 3) {
                    $successMessage .= " dan " . (count($errors) - 3) . " error lainnya.";
                }
            }

            return redirect()->route('admin.settings.index')
                ->with('success', $successMessage);

        } catch (\Exception $e) {
            return redirect()->route('admin.settings.index')
                ->with('error', 'Gagal mengimpor konten: ' . $e->getMessage());
        }
    }

    /**
     * Reset settings to default
     */
    public function resetToDefault(): RedirectResponse
    {
        $this->authorize('reset', Setting::class);

        Setting::truncate();
        $this->seedDefaultSettings();
        Setting::clearCache();

        return redirect()->route('admin.settings.index')
            ->with('success', 'Pengaturan berhasil direset ke default.');
    }

    /**
     * Get available timezones
     */
    private function getTimezones(): array
    {
        return [
            'UTC' => 'UTC (Coordinated Universal Time)',
            'Asia/Jakarta' => 'WIB - Jakarta (GMT+7)',
            'Asia/Makassar' => 'WITA - Makassar (GMT+8)',
            'Asia/Jayapura' => 'WIT - Jayapura (GMT+9)',
            'America/New_York' => 'EST - New York (GMT-5)',
            'America/Los_Angeles' => 'PST - Los Angeles (GMT-8)',
            'Europe/London' => 'GMT - London (GMT+0)',
            'Europe/Berlin' => 'CET - Berlin (GMT+1)',
            'Asia/Tokyo' => 'JST - Tokyo (GMT+9)',
            'Asia/Singapore' => 'SGT - Singapore (GMT+8)',
            'Australia/Sydney' => 'AEDT - Sydney (GMT+11)',
        ];
    }

    /**
     * Seed default settings
     */
    private function seedDefaultSettings(): void
    {
        $timezones = $this->getTimezones();

        $defaultSettings = [
            // General Settings
            [
                'key' => 'site_name',
                'value' => 'Urusin Legal',
                'type' => 'text',
                'group' => 'general',
                'label' => 'Nama Situs',
                'description' => 'Nama website yang akan ditampilkan di title dan header',
                'is_public' => true,
                'sort_order' => 1,
            ],
            [
                'key' => 'site_description',
                'value' => 'Platform layanan hukum terpercaya',
                'type' => 'textarea',
                'group' => 'general',
                'label' => 'Deskripsi Situs',
                'description' => 'Deskripsi singkat tentang website',
                'is_public' => true,
                'sort_order' => 2,
            ],
            [
                'key' => 'site_timezone',
                'value' => 'Asia/Jakarta',
                'type' => 'select',
                'group' => 'general',
                'label' => 'Zona Waktu',
                'description' => 'Zona waktu yang digunakan website',
                'options' => $timezones,
                'is_public' => false,
                'sort_order' => 3,
            ],
            [
                'key' => 'contact_email',
                'value' => 'info@urusinlegal.com',
                'type' => 'email',
                'group' => 'general',
                'label' => 'Email Kontak',
                'description' => 'Email utama untuk kontak',
                'is_public' => true,
                'sort_order' => 4,
            ],
            [
                'key' => 'contact_phone',
                'value' => '+62 21 1234 5678',
                'type' => 'text',
                'group' => 'general',
                'label' => 'Nomor Telepon',
                'description' => 'Nomor telepon untuk kontak',
                'is_public' => true,
                'sort_order' => 5,
            ],

            // Appearance Settings
            [
                'key' => 'site_logo',
                'value' => 'images/logo/urusin-legal-logo.svg',
                'type' => 'file',
                'group' => 'appearance',
                'label' => 'Logo Situs',
                'description' => 'Logo utama website (SVG/PNG recommended)',
                'is_public' => true,
                'sort_order' => 1,
            ],
            [
                'key' => 'site_favicon',
                'value' => 'favicon.ico',
                'type' => 'file',
                'group' => 'appearance',
                'label' => 'Favicon',
                'description' => 'Icon kecil yang muncul di tab browser',
                'is_public' => true,
                'sort_order' => 2,
            ],
            [
                'key' => 'posts_per_page',
                'value' => '10',
                'type' => 'number',
                'group' => 'content',
                'label' => 'Artikel per Halaman',
                'description' => 'Jumlah artikel yang ditampilkan per halaman',
                'is_public' => false,
                'sort_order' => 1,
            ],
            [
                'key' => 'maintenance_mode',
                'value' => '0',
                'type' => 'boolean',
                'group' => 'system',
                'label' => 'Mode Maintenance',
                'description' => 'Aktifkan untuk menutup sementara website',
                'is_public' => false,
                'sort_order' => 1,
            ],
        ];

        foreach ($defaultSettings as $setting) {
            Setting::create($setting);
        }
    }
}
