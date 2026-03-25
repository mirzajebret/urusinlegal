<?php

declare(strict_types=1);

namespace App\Actions\Posts;

use App\Models\Post;
use App\Models\Setting;
use Carbon\Carbon;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

class UpdatePostAction
{
    public function execute(Post $post, array $validated, ?UploadedFile $thumbnail = null): Post
    {
        // Handle published_at based on status and timezone
        if (($validated['status'] ?? 'draft') === 'publish') {
            if (!$post->published_at) {
                // If not previously published, set to current time in configured timezone
                $timezone = Setting::get('site_timezone', 'UTC');
                $validated['published_at'] = Carbon::now($timezone)->utc();
            } else {
                // Keep existing published_at if already published
                $validated['published_at'] = $post->published_at;
            }
        } else {
            // Set to null for draft
            $validated['published_at'] = null;
        }

        // Handle thumbnail upload
        if ($thumbnail) {
            // Delete old thumbnail if exists
            if ($post->thumbnail) {
                Storage::disk('public')->delete($post->thumbnail);
            }
            $validated['thumbnail'] = $thumbnail->store('posts/thumbnails', 'public');
        }

        // Remove status field as it's not a database column
        unset($validated['status']);

        $post->update($validated);

        return $post->fresh();
    }
} 