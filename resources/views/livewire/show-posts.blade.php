<div>
    {{-- Filters and Controls --}}
    <div class="mb-8 flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
        {{-- Search --}}
        <div class="w-full md:w-1/3">
            <input wire:model.live.debounce.300ms="search" type="text" placeholder="Cari artikel..." class="input input-bordered w-full" />
        </div>

        {{-- Filters --}}
        <div class="flex items-center gap-4">
             <select wire:model.live="category" class="select select-bordered">
                <option value="">Semua Kategori</option>
                @foreach($categories as $cat)
                    <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                @endforeach
            </select>

            {{-- Layout Toggle --}}
            <div class="join">
                <button wire:click="$set('layout', 'grid')" class="btn join-item {{ $layout === 'grid' ? 'btn-primary' : '' }}">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="h-6 w-6"><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6A2.25 2.25 0 0 1 6 3.75h2.25A2.25 2.25 0 0 1 10.5 6v2.25a2.25 2.25 0 0 1-2.25 2.25H6a2.25 2.25 0 0 1-2.25-2.25V6ZM3.75 15.75A2.25 2.25 0 0 1 6 13.5h2.25a2.25 2.25 0 0 1 2.25 2.25V18a2.25 2.25 0 0 1-2.25 2.25H6a2.25 2.25 0 0 1-2.25-2.25v-2.25ZM13.5 6a2.25 2.25 0 0 1 2.25-2.25H18A2.25 2.25 0 0 1 20.25 6v2.25A2.25 2.25 0 0 1 18 10.5h-2.25A2.25 2.25 0 0 1 13.5 8.25V6ZM13.5 15.75a2.25 2.25 0 0 1 2.25-2.25H18a2.25 2.25 0 0 1 2.25 2.25V18A2.25 2.25 0 0 1 18 20.25h-2.25A2.25 2.25 0 0 1 13.5 18v-2.25Z" /></svg>
                </button>
                 <button wire:click="$set('layout', 'list')" class="btn join-item {{ $layout === 'list' ? 'btn-primary' : '' }}">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="h-6 w-6"><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 12h16.5m-16.5 3.75h16.5M3.75 19.5h16.5M5.625 4.5h12.75a1.875 1.875 0 0 1 0 3.75H5.625a1.875 1.875 0 0 1 0-3.75Z" /></svg>
                </button>
            </div>
        </div>
    </div>

    {{-- Article List --}}
    <div wire:loading.remove>
        @if ($posts->isEmpty())
            <div class="flex w-full items-center justify-center py-12">
                <p class="text-lg text-gray-500">Tidak ada artikel yang ditemukan.</p>
            </div>
        @else
            @if($layout === 'grid')
                <div class="grid grid-cols-1 gap-8 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach ($posts as $post)
                        <x-posts.card-grid :post="$post" />
                    @endforeach
                </div>
            @else
                <div class="space-y-8">
                     @foreach ($posts as $post)
                        <x-posts.card-list :post="$post" />
                    @endforeach
                </div>
            @endif

            {{-- Pagination --}}
            <div class="mt-12">
                {{ $posts->links() }}
            </div>
        @endif
    </div>

    {{-- Skeleton Loader --}}
    <div wire:loading class="w-full">
         @if($layout === 'grid')
            <div class="grid grid-cols-1 gap-8 sm:grid-cols-2 lg:grid-cols-3">
                @for ($i = 0; $i < 9; $i++)
                    <x-posts.skeleton-grid />
                @endfor
            </div>
        @else
            <div class="space-y-8">
                @for ($i = 0; $i < 9; $i++)
                    <x-posts.skeleton-list />
                @endfor
            </div>
        @endif
    </div>
</div>
