<x-public-layout>
    <x-slot:seo>
        <x-seo />
    </x-slot:seo>

    <div class="container mx-auto max-w-7xl px-4 py-12">
        <h1 class="text-4xl font-bold tracking-tight text-gray-900 sm:text-5xl">
            Wawasan Terkini dari Tim Kami
        </h1>
        <p class="mt-4 text-xl text-gray-500">
            Wawasan, berita, dan pembaruan terkini dari tim kami.
        </p>

        <div class="mt-12">
            <livewire:show-posts />
        </div>
    </div>
</x-public-layout> 