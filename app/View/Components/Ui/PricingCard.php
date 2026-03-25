<?php

declare(strict_types=1);

namespace App\View\Components\Ui;

use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class PricingCard extends Component
{
    /**
     * Create a new component instance.
     */
    public function __construct(
        public string $title,
        public string $description,
        public string $finalPrice,
        public ?string $originalPrice = null,
        public ?string $discount = null,
        public array $features = [],
        public string $buttonText = 'Pilih Paket',
        public string $buttonLink = '#',
        public bool $highlighted = false,
        public bool $primaryHighlight = false,
        public ?string $highlightBadgeText = 'Pilihan Terbaik'
    ) {
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View
    {
        return view('components.ui.pricing-card');
    }
} 