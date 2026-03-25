<?php

declare(strict_types=1);

namespace App\Livewire;

use App\Models\Category;
use App\Models\Post;
use Livewire\Component;
use Livewire\WithPagination;

class ShowPosts extends Component
{
    use WithPagination;

    public string $search = '';
    public ?int $category = null;
    public string $layout = 'grid';

    public function render()
    {
        $posts = Post::query()
            ->where('published_at', '<=', now())
            ->when($this->search, function ($query) {
                $query->where('title', 'like', "%{$this->search}%");
            })
            ->when($this->category, function ($query) {
                $query->where('category_id', $this->category);
            })
            ->with('category', 'author')
            ->latest('published_at')
            ->paginate(9);

        return view('livewire.show-posts', [
            'posts' => $posts,
            'categories' => Category::all(),
        ]);
    }

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function updatingCategory(): void
    {
        $this->resetPage();
    }

    public function updatedLayout(): void
    {
        $this->resetPage();
    }
}
