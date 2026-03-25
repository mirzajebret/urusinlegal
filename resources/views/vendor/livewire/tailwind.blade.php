@php
if (! isset($scrollTo)) {
    $scrollTo = 'body';
}

$scrollIntoViewJsSnippet = ($scrollTo !== false)
    ? <<<JS
       (\$el.closest('{$scrollTo}') || document.querySelector('{$scrollTo}')).scrollIntoView()
    JS
    : '';
@endphp

<div>
    @if ($paginator->hasPages())
        <nav role="navigation" aria-label="Pagination Navigation" class="flex items-center justify-between">
            <div class="hidden sm:flex-1 sm:flex sm:items-center sm:justify-between">
                <div>
                    <p class="text-sm text-gray-700 leading-5">
                        Menampilkan
                        <span class="font-medium">{{ $paginator->firstItem() }}</span>
                        sampai
                        <span class="font-medium">{{ $paginator->lastItem() }}</span>
                        dari
                        <span class="font-medium">{{ $paginator->total() }}</span>
                        hasil
                    </p>
                </div>

                <div>
                    <div class="join">
                        {{-- Previous Page Link --}}
                        @if ($paginator->onFirstPage())
                            <button class="join-item btn btn-disabled" aria-disabled="true" aria-label="@lang('pagination.previous')">«</button>
                        @else
                            <button wire:click="previousPage" wire:loading.attr="disabled" rel="prev" class="join-item btn">«</button>
                        @endif

                        {{-- Pagination Elements --}}
                        @foreach ($elements as $element)
                            {{-- "Three Dots" Separator --}}
                            @if (is_string($element))
                                <button class="join-item btn btn-disabled">{{ $element }}</button>
                            @endif

                            {{-- Array Of Links --}}
                            @if (is_array($element))
                                @foreach ($element as $page => $url)
                                    @if ($page == $paginator->currentPage())
                                        <button class="join-item btn btn-primary">{{ $page }}</button>
                                    @else
                                        <button wire:click="gotoPage({{ $page }})" class="join-item btn">{{ $page }}</button>
                                    @endif
                                @endforeach
                            @endif
                        @endforeach

                        {{-- Next Page Link --}}
                        @if ($paginator->hasMorePages())
                            <button wire:click="nextPage" wire:loading.attr="disabled" rel="next" class="join-item btn">»</button>
                        @else
                           <button class="join-item btn btn-disabled" aria-disabled="true" aria-label="@lang('pagination.next')">»</button>
                        @endif
                    </div>
                </div>
            </div>
        </nav>
    @endif
</div>
