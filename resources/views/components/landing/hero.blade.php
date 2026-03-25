 <!-- Hero Section -->
<div class="grid items-center gap-6 md:gap-8 lg:gap-12 lg:grid-cols-2">
    {{-- Text Content --}}
    <div class="order-2 lg:order-1 text-center lg:text-left space-y-4 md:space-y-6">
        <span class="inline-block bg-white text-primary text-xs font-semibold px-2 py-1 rounded">Layanan Legalitas Usaha</span>
        <h1 class="hero-text text-3xl sm:text-4xl md:text-5xl lg:text-6xl font-bold text-primary leading-tight">
            DIRIKAN PT DALAM 1 HARI KERJA!*
        </h1>
        <p class="text-sm sm:text-base md:text-lg text-base-content/80 leading-relaxed max-w-2xl mx-auto lg:mx-0">
            Urus legalitas usaha tanpa ribet! Percayakan proses perizinan, pendirian PT, dan perlindungan merek Anda kepada tim profesional kami. Layanan cepat, transparan, dan terjamin untuk kemajuan bisnis Anda.
        </p>
        <div class="hero-buttons flex flex-col sm:flex-row justify-center lg:justify-start gap-3 sm:gap-4 pt-2">
            <a href="{{ \App\Helpers\WhatsAppHelper::generateConsultationUrl() }}" 
               target="_blank" 
               rel="noopener noreferrer"
               class="btn btn-primary btn-lg w-full sm:w-auto min-h-12 gap-2">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.890-5.335 11.893-11.893A11.821 11.821 0 0020.885 3.487"/>
                </svg>
                <span class="text-sm sm:text-base">Konsultasi Gratis →</span>
            </a>
        </div>
    </div>
    
    {{-- Image --}}
    <div class="order-1 lg:order-2 flex justify-center">
        <div class="hero-image w-full max-w-xs sm:max-w-md md:max-w-lg lg:max-w-full">
            <img 
                src="{{ asset('images/hero-testi-image.webp') }}" 
                alt="Tim Legalitas Profesional UrusinLegal" 
                class="w-full h-auto rounded-lg object-cover"
                loading="eager"
            >
        </div>
    </div>
</div> 
</div> 