@props([
    'title',
    'description',
    'finalPrice',
    'originalPrice' => null,
    'discount' => null,
    'features' => [],
    'feature_x' => [],
    'buttonText' => 'Konsultasi via WhatsApp',
    'buttonLink' => '#',
    'highlighted' => false,
    'primaryHighlight' => false,
    'highlightBadgeText' => 'Pilihan Terbaik',
    'serviceName' => null,
    'packageName' => null,
    'useWhatsapp' => true
])

@php
$highlightClasses = $highlighted ? ($primaryHighlight ? 'ring-primary' : 'ring-secondary') : '';
$badgeClasses = $primaryHighlight ? 'badge-primary' : 'badge-secondary text-primary-content';
$priceClasses = $highlighted ? ($primaryHighlight ? 'text-primary' : 'text-secondary') : '';
$buttonClasses = $highlighted ? ($primaryHighlight ? 'btn-primary' : 'btn-secondary') : 'btn-outline btn-primary';

// Debug values
// dd(['useWhatsapp' => $useWhatsapp, 'serviceName' => $serviceName, 'title' => $title, 'finalPrice' => $finalPrice]);

// Generate WhatsApp URL if service and package are provided
if ($useWhatsapp && $serviceName && $title) {
    try {
        $whatsappUrl = \App\Helpers\WhatsAppHelper::generateUrl($serviceName, $title, $finalPrice);
    } catch (Exception $e) {
        $whatsappUrl = $buttonLink;
    }
} else {
    $whatsappUrl = $buttonLink;
}
@endphp

<div {{ $attributes->class(['card relative bg-white shadow-lg transition-transform duration-300 hover:-translate-y-1 hover:shadow-xl', $highlightClasses ? "ring-2 $highlightClasses ring-offset-2 ring-offset-base-200" : '' ]) }}>
    @if($highlighted && $highlightBadgeText)
    <div class="absolute top-0 right-4 -mt-3 z-10">
        <div class="badge {{ $badgeClasses }} font-bold px-3 py-2">{{ $highlightBadgeText }}</div>
    </div>
    @endif

    <div class="card-body flex flex-col h-full p-6">
        {{-- Header Section --}}
        <div class="flex-none">
            <h3 class="card-title text-2xl font-bold mb-3">{{ $title }}</h3>
            <p class="text-base-content/70 leading-relaxed min-h-[3rem] flex items-center">{{ $description }}</p>
        </div>
        
        {{-- Pricing Section --}}
        <div class="flex-none my-6">
            @if($originalPrice)
            <div class="mb-3 flex items-center gap-3">
                <span class="text-lg text-base-content/50 line-through">{{ $originalPrice }}</span>
                @if($discount)
                <div class="badge badge-error font-bold text-xs">-{{ $discount }}</div>
                @endif
            </div>
            @endif
            <div class="text-4xl font-bold {{ $priceClasses }} leading-none">{{ $finalPrice }}</div>
        </div>
        
        {{-- Divider --}}
        <div class="divider flex-none my-0"></div>
        
        {{-- Features Section - Takes remaining space --}}
            <div class="flex-1">
                <p class="font-bold mb-4 text-base">Yang Anda Dapatkan:</p>
                <ul class="space-y-3 mb-3">
                    @foreach($features as $feature)
                    <li class="flex items-start gap-3">
                        {{-- Icon Checklist --}}
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-success flex-shrink-0 mt-0.5" viewBox="0 0 20 20" fill="currentColor">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                        </svg>
                        <span class="text-sm leading-relaxed">{{ $feature }}</span>
                    </li>
                    @endforeach
                </ul>
            
                @if(!empty($feature_x))
                <ul class="space-y-3 mb-6">
                    @foreach($feature_x as $fx)
                    <li class="flex items-start gap-3 text-gray-500">
                        {{-- Icon X --}}
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-error flex-shrink-0 mt-0.5" viewBox="0 0 20 20" fill="currentColor">
                            <path d="M16 8A8 8 0 1 1 0 8a8 8 0 0 1 16 0M5.354 4.646a.5.5 0 1 0-.708.708L7.293 8l-2.647 2.646a.5.5 0 0 0 .708.708L8 8.707l2.646 2.647a.5.5 0 0 0 .708-.708L8.707 8l2.647-2.646a.5.5 0 0 0-.708-.708L8 7.293z"/>
                        </svg>
                        <span class="text-sm leading-relaxed">{{ $fx }}</span>
                    </li>
                    @endforeach
                </ul>
                @endif
            </div>


        {{-- Button Section --}}
        <div class="mt-auto">

            
            <a href="{{ $whatsappUrl }}" 
               class="btn w-full {{ $buttonClasses }} min-h-12 gap-2" 
               target="_blank" 
               rel="noopener noreferrer">
                @if($useWhatsapp && $serviceName && $title)
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.890-5.335 11.893-11.893A11.821 11.821 0 0020.885 3.487"/>
                    </svg>
                @endif
                {{ $buttonText }}
            </a>
        </div>
    </div>
</div> 