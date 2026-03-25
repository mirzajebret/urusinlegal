<div class="flex flex-col gap-12">
    <div class="text-center">
        <h2 class="text-4xl font-bold text-primary">Artikel & Wawasan</h2>
        <p class="mt-4 text-lg text-base-content/70">Dapatkan informasi terbaru seputar dunia hukum dan bisnis dari para ahli kami.</p>
        <div class="mt-6">
            <a href="{{ route('posts.index') }}" class="btn btn-primary" wire:navigate>Lihat Semua Artikel</a>
        </div>
    </div>
    
    @if($articles->count() > 0)
        <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
            @foreach($articles as $article)
            <div class="card card-compact overflow-hidden bg-white shadow-xl transition-transform duration-300 hover:-translate-y-2">
                <figure>
                    @if($article->thumbnail)
                        <img src="{{ Storage::url($article->thumbnail) }}" alt="{{ $article->title }}" class="aspect-[16/10] object-cover" />
                    @else
                        <div class="aspect-[16/10] bg-gradient-to-br from-primary/20 to-secondary/20 flex items-center justify-center">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-16 w-16 text-primary/40" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z" />
                            </svg>
                        </div>
                    @endif
                </figure>
                <div class="card-body">
                    <span class="text-xs text-base-content/60">
                        {{ $article->published_at->format('j M Y') }} 
                        @if($article->category)
                            • {{ $article->category->name }}
                        @endif
                    </span>
                    <h2 class="card-title text-base leading-tight">{{ Str::limit($article->title, 60) }}</h2>
                    <p class="text-sm text-base-content/70 leading-relaxed">{{ Str::limit($article->excerpt, 120) }}</p>
                    <div class="card-actions justify-end">
                        <a href="{{ route('posts.show', $article->slug) }}" class="link-primary hover:underline" wire:navigate>Baca Selengkapnya</a>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    @else
        <div class="text-center py-16">
            <div class="mx-auto max-w-md">
                <svg xmlns="http://www.w3.org/2000/svg" class="mx-auto h-16 w-16 text-base-content/30" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                </svg>
                <h3 class="mt-4 text-lg font-semibold text-base-content">Belum Ada Artikel</h3>
                <p class="mt-2 text-base-content/60">
                    Artikel pertama kami sedang dalam proses penulisan. 
                    Nantikan insight menarik seputar dunia hukum dan bisnis!
                </p>
                <div class="mt-6">
                    <a href="{{ route('posts.index') }}" class="btn btn-outline btn-primary" wire:navigate>
                        Cek Kembali Nanti
                    </a>
                </div>
            </div>
        </div>
    @endif
</div> 