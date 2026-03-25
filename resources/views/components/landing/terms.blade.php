@props([
    'title' => 'Syarat & Ketentuan',
    'description' => 'Beberapa persyaratan penting yang perlu Anda ketahui.',
    'sections' => [],
    'noteTitle' => null,
    'noteContent' => null,
])

<div id="terms" class="bg-base-100 py-20">
    <div class="container mx-auto max-w-4xl px-4">
        <div class="text-center">
            <h2 class="text-4xl font-bold text-primary">{{ $title }}</h2>
            <p class="mx-auto mt-4 max-w-2xl text-lg text-base-content/80">
                {{ $description }}
            </p>
        </div>

        <div class="mt-12 grid grid-cols-1 gap-8 md:grid-cols-2">
            @foreach($sections as $section)
            <div>
                <h3 class="mb-4 text-xl font-bold">{{ $section['title'] }}</h3>
                <ul class="space-y-3">
                    @foreach($section['points'] as $point)
                    <li class="flex items-start gap-3">
                        <svg xmlns="http://www.w3.org/2000/svg" class="mt-1 h-5 w-5 flex-shrink-0 text-primary" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" /></svg>
                        <span>{{ $point }}</span>
                    </li>
                    @endforeach
                </ul>
            </div>
            @endforeach
        </div>

        @if($noteTitle && $noteContent)
        <div class="mt-12">
            <div role="alert" class="alert alert-info">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" class="h-6 w-6 shrink-0 stroke-current"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                <div>
                    <h3 class="font-bold">{{ $noteTitle }}</h3>
                    <div class="text-xs">{{ $noteContent }}</div>
                </div>
            </div>
        </div>
        @endif
    </div>
</div> 