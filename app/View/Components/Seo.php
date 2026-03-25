<?php

declare(strict_types=1);

namespace App\View\Components;

use App\Models\Post;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\URL;
use Illuminate\View\Component;

class Seo extends Component
{
    public string $url;

    public function __construct(
        public ?string $title = null,
        public ?string $description = null,
        public ?string $imageUrl = null,
    ) {
        $this->title = $this->title ? $this->title . ' | Urusin Legal' : config('app.name', 'Urusin Legal');
        $this->description = $this->description ?? 'Solusi legalitas lengkap untuk UMKM dan pebisnis di Indonesia. Urus pendirian PT, CV, HAKI, dan lainnya dengan mudah, cepat, dan terpercaya.';
        $this->imageUrl = $this->imageUrl ? asset($this->imageUrl) : asset('images/logo/urusin-legal-logo.svg');
        $this->url = URL::current();
    }

    public function render(): View
    {
        return view('components.seo');
    }
} 