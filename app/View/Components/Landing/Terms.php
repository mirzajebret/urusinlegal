<?php

declare(strict_types=1);

namespace App\View\Components\Landing;

use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class Terms extends Component
{
    /**
     * Create a new component instance.
     */
    public function __construct(
        public string $title = 'Syarat & Ketentuan',
        public string $description = 'Beberapa persyaratan penting yang perlu Anda ketahui.',
        public array $sections = [],
        public ?string $noteTitle = null,
        public ?string $noteContent = null
    ) {
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View
    {
        return view('components.landing.terms');
    }
} 