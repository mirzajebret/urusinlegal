@props(['post'])

<article class="flex flex-col overflow-hidden rounded-lg shadow-lg transition-shadow duration-300 hover:shadow-xl md:flex-row">
    {{-- Thumbnail --}}
    <div class="md:w-1/3">
         <a href="{{ route('posts.show', $post) }}" class="block h-full">
            <img class="h-full w-full object-cover" src="{{ asset('storage/' . $post->thumbnail) }}" alt="{{ $post->title }}">
        </a>
    </div>
   
    {{-- Content --}}
    <div class="flex flex-1 flex-col justify-between bg-white p-6 md:w-2/3">
        <div class="flex-1">
            <p class="text-sm font-medium text-primary">
                <a href="#" class="hover:underline">{{ $post->category->name }}</a>
            </p>
            <a href="{{ route('posts.show', $post) }}" class="mt-2 block">
                <p class="text-xl font-semibold text-gray-900">{{ $post->title }}</p>
                <p class="mt-3 text-base text-gray-500">{{ Str::limit($post->excerpt, 150) }}</p>
            </a>
        </div>
        
        <div class="mt-6 flex items-center">
            <div class="flex-shrink-0">
                <a href="#">
                    <span class="sr-only">{{ $post->author->name }}</span>
                    <img class="h-10 w-10 rounded-full" src="https://ui-avatars.com/api/?name={{ urlencode($post->author->name) }}&background=random" alt="">
                </a>
            </div>
            <div class="ml-3">
                <p class="text-sm font-medium text-gray-900">
                    <a href="#" class="hover:underline">{{ $post->author->name }}</a>
                </p>
                <div class="flex space-x-1 text-sm text-gray-500">
                    <time datetime="{{ $post->published_at->toW3cString() }}">{{ $post->published_at->translatedFormat('j F Y') }}</time>
                </div>
            </div>
        </div>
    </div>
</article>
