<?php

declare(strict_types=1);

namespace App\Actions\Posts;

use App\Models\Post;
use App\Models\Setting;
use Carbon\Carbon;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

class CreatePostAction
{
    public function execute(array $validated, ?UploadedFile $thumbnail = null): Post
    {
        // Handle thumbnail upload
        if ($thumbnail) {
            $validated['thumbnail'] = $thumbnail->store('posts/thumbnails', 'public');
        }
        
        // Set author
        $validated['user_id'] = auth()->id();
        
        // Handle published_at based on status and timezone
        if (($validated['status'] ?? 'draft') === 'publish') {
            $timezone = Setting::get('site_timezone', 'UTC');
            $validated['published_at'] = Carbon::now($timezone)->utc();
        } else {
            $validated['published_at'] = null;
        }

        // Remove status field as it's not a database column
        unset($validated['status']);

        return Post::create($validated);
    }
} 