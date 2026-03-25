@php
    // Prepare breadcrumbs
    $breadcrumbs = [];
    $current = $servicePage;
    while ($current) {
        array_unshift($breadcrumbs, $current);
        $current = $current->parent;
    }
@endphp

<x-public-layout>
    <x-slot:seo>
        <x-seo :title="$servicePage->name"
            :description="Str::limit(strip_tags($servicePage->description ?? ''), 155)" />
    </x-slot:seo>

    {{-- Hero Section --}}
    <div class="bg-base-100 pt-40 pb-20">
        <div class="container mx-auto grid max-w-7xl grid-cols-1 items-center gap-16 px-4 lg:grid-cols-2">
            {{-- Left Column: Text Content --}}
            <div class="text-left">
                {{-- Breadcrumbs --}}
                <div class="breadcrumbs text-sm">
                    <ul>
                        <li><a href="/" wire:navigate>Beranda</a></li>
                        <li><a href="{{ route('services.index') }}" wire:navigate>Layanan</a></li>
                        @foreach ($breadcrumbs as $breadcrumb)
                            <li>
                                <a href="{{ route('services.show', $breadcrumb->slug) }}"
                                    wire:navigate>{{ $breadcrumb->name }}</a>
                            </li>
                        @endforeach
                    </ul>
                </div>

                {{-- Headline --}}
                <h1 class="mt-4 text-4xl font-bold text-primary md:text-5xl">
                    {{ $servicePage->name }}
                </h1>

                {{-- Description --}}
                @if ($servicePage->tagline)
                    <p class="mt-4 text-lg text-base-content/80">
                        {{ $servicePage->tagline }}
                    </p>
                @endif
            </div>

            {{-- Right Column: Image --}}
            <div class="flex justify-center">
                <img src="https://picsum.photos/seed/{{ $servicePage->slug }}/800/600" alt="{{ $servicePage->name }}"
                    class="w-full max-w-lg rounded-lg shadow-xl">
            </div>
        </div>
    </div>

    {{-- Section: Child Services (if any) --}}
    @if ($servicePage->children->isNotEmpty())
        <div id="service-options" class="bg-base-200 py-20">
            <div class="container mx-auto max-w-7xl px-4">
                <div class="text-center">
                    <h2 class="text-4xl font-bold text-primary">Pilih Jenis Layanan {{ $servicePage->name }}</h2>
                    <p class="mx-auto mt-4 max-w-2xl text-lg text-base-content/80">
                        Kami menyediakan beberapa opsi turunan dari layanan ini untuk memenuhi kebutuhan spesifik Anda.
                    </p>
                </div>

                {{-- Options Cards --}}
                <div class="mx-auto mt-12 grid max-w-5xl grid-cols-1 gap-8 md:grid-cols-2">
                    @foreach ($servicePage->children as $child)
                        <div
                            class="card card-compact flex h-full flex-col overflow-hidden bg-white shadow-lg transition-all duration-300 hover:-translate-y-1 hover:shadow-2xl">
                            <figure><img src="https://picsum.photos/seed/{{ $child->slug }}/600/400"
                                    alt="{{ $child->name }}">
                            </figure>
                            <div class="card-body flex flex-grow flex-col">
                                <div class="flex-grow">
                                    <h3 class="card-title text-2xl">{{ $child->name }}</h3>
                                    @if ($child->plans->min('price'))
                                        <div class="my-3">
                                            <span class="text-lg font-semibold text-primary">
                                                Mulai dari Rp
                                                {{ number_format($child->plans->min('price'), 0, ',', '.') }}
                                            </span>
                                        </div>
                                    @endif
                                    <div class="divider my-0"></div>
                                    @if ($child->description)
                                        <div class="prose prose-sm mt-4 max-w-none text-base-content/70">
                                            {!! Str::limit($child->description, 120) !!}
                                        </div>
                                    @endif

                                    @if ($child->plans->isNotEmpty() && !empty($child->plans->first()->features))
                                        <p class="mt-4 font-bold">Termasuk Layanan:</p>
                                        <ul class="mt-2 space-y-2 text-sm">
                                            @foreach (array_slice($child->plans->first()->features, 0, 4) as $feature)
                                                <li class="flex items-start">
                                                    <svg xmlns="http://www.w3.org/2000/svg"
                                                        class="mr-2 mt-1 h-4 w-4 flex-shrink-0 text-success"
                                                        viewBox="0 0 20 20" fill="currentColor">
                                                        <path fill-rule="evenodd"
                                                            d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                                                            clip-rule="evenodd" />
                                                    </svg>
                                                    <span>{{ $feature }}</span>
                                                </li>
                                            @endforeach
                                        </ul>
                                    @endif
                                </div>
                                <div class="card-actions mt-4 justify-end">
                                    <a href="{{ route('services.show', $child->slug) }}" wire:navigate
                                        class="btn btn-primary">Pilih Layanan Ini</a>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

    {{-- Section: Pricing Plans (if no children) --}}
    @elseif ($servicePage->plans->isNotEmpty())
        <div id="pricing-plans" class="bg-base-200 py-20">
            <div class="container mx-auto max-w-7xl px-4">
                 <div class="text-center">
                    <h2 class="text-4xl font-bold text-primary">Pilih Paket yang Sesuai</h2>
                    <p class="mx-auto mt-4 max-w-2xl text-lg text-base-content/80">
                        Kami menawarkan beberapa paket fleksibel untuk layanan {{ $servicePage->name }}.
                    </p>
                </div>

                {{-- Plans Grid --}}
                <div class="mt-16 grid grid-cols-1 items-stretch justify-center gap-8 md:grid-cols-2 lg:grid-cols-3">
                    @foreach ($servicePage->plans as $plan)
                        <div @class([
                            'card w-full bg-base-100 shadow-xl transition-all duration-300 hover:-translate-y-2',
                            'border-2 border-primary' => $plan->is_popular,
                        ])>
                             @if ($plan->is_popular)
                                <div class="badge badge-primary absolute -right-4 -top-3 p-3 font-semibold">Paling Populer</div>
                            @endif
                            <div class="card-body">
                                <h3 class="card-title text-2xl">{{ $plan->name }}</h3>
                                <p class="text-4xl font-bold text-primary">
                                    Rp {{ number_format($plan->price, 0, ',', '.') }}
                                </p>
                                <p class="mt-2 min-h-12 text-base-content/70">{{ $plan->description }}</p>
                                <div class="divider"></div>
                                @if (!empty($plan->features))
                                    <ul class="menu">
                                        @foreach ($plan->features as $feature)
                                             <li>
                                                <span class="flex items-start">
                                                     <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="h-5 w-5 flex-shrink-0 text-success mr-2 mt-0.5">
                                                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                                                    </svg>
                                                    <span>{{ $feature }}</span>
                                                </span>
                                            </li>
                                        @endforeach
                                    </ul>
                                @endif
                                <div class="card-actions mt-4">
                                    <button class="btn btn-primary w-full">Pesan Sekarang</button>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    @endif
    
    {{-- Main Body Content --}}
    @if ($servicePage->body)
        <div class="bg-base-100 py-20">
            <div class="container mx-auto max-w-7xl px-4">
                <article class="prose max-w-none">
                    {!! $servicePage->body !!}
                </article>
            </div>
        </div>
    @endif

    {{-- Testimonials Section --}}
    <div class="bg-base-200 py-20">
        <div class="container mx-auto max-w-7xl px-4">
            <x-landing.testimonials />
        </div>
    </div>

    {{-- FAQ & CTA Section --}}
    <div id="faq" class="bg-base-100 py-20">
        <div class="container mx-auto px-4">
            {{-- FAQ --}}
            @if ($servicePage->faqs->isNotEmpty())
            <div class="mx-auto max-w-4xl">
                <div class="text-center">
                    <h2 class="text-4xl font-bold text-primary">Pertanyaan yang Sering Diajukan</h2>
                    <p class="mx-auto mt-4 max-w-2xl text-lg text-base-content/80">
                        Masih ada pertanyaan? Temukan jawabannya di sini atau hubungi kami langsung.
                    </p>
                </div>
                <div class="mt-12 space-y-4">
                    @foreach ($servicePage->faqs as $faq)
                        <div tabindex="{{ $loop->index }}" class="collapse collapse-plus border border-base-300 bg-base-200">
                            <div class="collapse-title text-xl font-medium">
                                {{ $faq->question }}
                            </div>
                            <div class="collapse-content prose max-w-none">
                                {!! $faq->answer !!}
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
            @endif

            {{-- CTA --}}
            <div class="mx-auto mt-20 max-w-7xl">
                <x-landing.cta />
            </div>
        </div>
    </div>
</x-public-layout> 