<x-public-layout>
    <x-slot:seo>
        <x-seo 
            :title="$seoTitle"
            :description="$seoDescription"
            :imageUrl="$seoImage"
        />
    </x-slot:seo>

    @push('head')
        <script type="application/ld+json">
        {
          "@context": "https://schema.org",
          "@type": "Article",
          "headline": "{{ $post->title }}",
          "image": "{{ $seoImage }}",  
          "author": {
            "@type": "Person",
            "name": "{{ $post->user->name }}"
          },  
          "publisher": {
            "@type": "Organization",
            "name": "Urusin Legal",
            "logo": {
              "@type": "ImageObject",
              "url": "{{ asset('images/logo/urusin-legal-logo.svg') }}"
            }
          },
          "datePublished": "{{ $post->published_at->toIso8601String() }}",
          "dateModified": "{{ $post->updated_at->toIso8601String() }}"
        }
        </script>
    @endpush

    <div class="py-12 bg-base-200/50">
        <div class="container mx-auto max-w-4xl px-4">
            
            {{-- Article Header --}}
            <div class="mb-12">
                {{-- Breadcrumbs and Category --}}
                <div class="mb-8">
                    <div class="text-sm breadcrumbs">
                        <ul>
                            <li><a href="{{ route('landing') }}">Beranda</a></li> 
                            <li><a href="{{ route('posts.index') }}">Artikel</a></li> 
                            <li>{{ $post->category->name }}</li>
                        </ul>
                    </div>
                    <a href="#" class="mt-4 inline-block rounded-full bg-primary/10 px-3 py-1 text-sm font-semibold text-primary">
                        {{ $post->category->name }}
                    </a>
                </div>

                {{-- Title --}}
                <h1 class="text-4xl md:text-5xl font-extrabold text-gray-900 leading-tight mb-4">{{ $post->title }}</h1>

                {{-- Author and Date --}}
                <div class="flex items-center space-x-4">
                     <div class="flex-shrink-0">
                        <a href="#">
                            <span class="sr-only">{{ $post->author->name }}</span>
                            <img class="h-12 w-12 rounded-full" src="https://ui-avatars.com/api/?name={{ urlencode($post->author->name) }}&background=random" alt="">
                        </a>
                    </div>
                    <div>
                        <p class="font-semibold text-gray-900">
                            <a href="#" class="hover:underline">{{ $post->author->name }}</a>
                        </p>
                        <p class="text-gray-500">
                            Dipublikasikan pada {{ $post->published_at->translatedFormat('j F Y') }}
                        </p>
                    </div>
                </div>
            </div>

            {{-- Featured Image --}}
            @if($post->thumbnail)
                <figure class="mb-12">
                    <img src="{{ asset('storage/' . $post->thumbnail) }}" alt="{{ $post->title }}" class="w-full rounded-2xl shadow-lg">
                </figure>
            @endif

            {{-- Article Content with White Background --}}
            <div class="card bg-white shadow-xl">
                <div class="card-body">
                    <article class="prose prose-lg max-w-none prose-headings:font-bold prose-a:text-primary hover:prose-a:text-primary/80">
                        {!! $post->body !!}
                    </article>
                </div>
            </div>

        </div>
    </div>
</x-public-layout> 