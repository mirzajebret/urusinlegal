@props([
    'title' => 'Judul Layanan',
    'image' => '',
    'chatUrl' => '#',
    'detailUrl' => '#'
])

<div class="card bg-white shadow-lg hover:shadow-xl transition-all duration-300">
    <figure class="px-10 pt-10">
        <img src="{{ $image }}" alt="{{ $title }}"
             class="rounded-full w-32 h-32 object-cover border border-gray-300" />
    </figure>


    <div class="card-body items-center text-center">
        <h2 class="card-title">{{ $title }}</h2>
        <div class="card-actions mt-4">
            <a href="{{ $chatUrl }}" class="btn btn-primary">Chat Sekarang</a>
        </div>
    </div>
</div>
