<?php

declare(strict_types=1);

namespace App\Actions\Settings;

use App\Models\Category;
use App\Models\Post;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;

class ImportContentAction
{
    public function execute(UploadedFile $file): array
    {
        if (!$file->isValid()) {
            throw new \Exception('File upload gagal atau file tidak valid.');
        }

        $content = file_get_contents($file->getPathname());
        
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

        // Validate data structure
        if (!isset($data['categories']) || !isset($data['posts'])) {
            throw new \Exception('Format file tidak valid. File harus berisi data categories dan posts.');
        }

        if (!is_array($data['categories']) || !is_array($data['posts'])) {
            throw new \Exception('Data categories dan posts harus berupa array.');
        }

        $importedCategories = 0;
        $importedPosts = 0;
        $errors = [];

        // Use database transaction to ensure atomicity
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
                    if (!isset($postData['title']) || !isset($postData['slug'])) {
                        $errors[] = "Post #" . ($index + 1) . ": Missing required fields (title or slug)";
                        continue;
                    }

                    $categorySlug = $postData['category_slug'] ?? null;
                    $category = null;
                    
                    if ($categorySlug) {
                        $category = Category::where('slug', $categorySlug)->first();
                        if (!$category) {
                            $errors[] = "Post #" . ($index + 1) . ": Category with slug '{$categorySlug}' not found";
                            continue;
                        }
                    }

                    Post::updateOrCreate(
                        ['slug' => $postData['slug']],
                        [
                            'title' => $postData['title'],
                            'body' => $postData['body'] ?? '',
                            'excerpt' => $postData['excerpt'] ?? null,
                            'category_id' => $category?->id,
                            'user_id' => auth()->id(),
                            'published_at' => isset($postData['published_at']) && $postData['published_at'] ? now() : null,
                        ]
                    );
                    $importedPosts++;
                } catch (\Exception $e) {
                    $errors[] = "Post #" . ($index + 1) . ": " . $e->getMessage();
                }
            }
        });

        return [
            'imported_categories' => $importedCategories,
            'imported_posts' => $importedPosts,
            'errors' => $errors,
        ];
    }
} 