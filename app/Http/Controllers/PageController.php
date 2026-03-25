<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\Services\ServicePage;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class PageController extends Controller
{
    public function landing(): View
    {
        return view('landing');
    }

    public function about(): View
    {
        return view('about', [
            'title' => 'Tentang Kami',
        ]);
    }

    public function services(): View
    {
        $servicePages = ServicePage::whereNull('parent_id')->latest()->get();
        return view('services', ['servicePages' => $servicePages]);
    }

    public function serviceDetail(ServicePage $servicePage): View
    {
        $servicePage->load('plans', 'children');
        return view('services.show', ['servicePage' => $servicePage]);
    }
}
