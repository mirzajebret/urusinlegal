{{-- resources/views/components/banner-idul-fitri.blade.php --}}

<div class="w-full max-w-6xl mx-auto my-6 px-4 sm:px-6 lg:px-8">
    <div class="relative rounded-xl overflow-hidden shadow-md">
        {{-- Jika banner ingin bisa di-klik dan mengarah ke promo tertentu, buka komentar tag <a> di bawah --}}
        {{-- <a href="{{ route('promo.lebaran') }}"> --}}
            
            <img 
                src="{{ asset('images/seasonal/urusinlegal-lebaran-banner-2026.webp') }}" 
                alt="Selamat Hari Raya Idul Fitri 1447 Hijriah 2026 - Urusinlegal" 
                class="w-full h-auto object-cover transition-transform duration-300 hover:scale-[1.01]"
                loading="lazy"
            >

        {{-- </a> --}}
    </div>
</div>