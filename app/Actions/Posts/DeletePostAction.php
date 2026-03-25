<?php

declare(strict_types=1);

namespace App\Actions\Posts;

use App\Models\Post;
use Illuminate\Support\Facades\Storage;

class DeletePostAction
{
    public function execute(Post $post): bool
    {
        // Delete associated thumbnail if exists
        if ($post->thumbnail) {
            Storage::disk('public')->delete($post->thumbnail);
        }
        
        // Also handle the legacy image_url field (seen in controller)
        if ($post->image_url) {
            Storage::disk('public')->delete($post->image_url);
        }

        return $post->delete();
    }
} 