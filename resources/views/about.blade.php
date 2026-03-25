<x-public-layout>
    <x-slot:seo>
        <x-seo />
    </x-slot:seo>
    
    {{-- Hero Section --}}
    <div class="bg-base-200 pt-40 pb-20">
        <div class="container mx-auto grid max-w-7xl grid-cols-1 items-center gap-16 px-4 lg:grid-cols-2">
            <div class="text-left">
                <h1 class="text-4xl font-bold text-primary md:text-5xl">
                    Tentang Urusin Legal
                </h1>
                <p class="mt-4 text-lg text-base-content/80">
                    Kami adalah partner terpercaya Anda dalam menavigasi kompleksitas hukum bisnis di Indonesia. Misi kami adalah membuat layanan legalitas menjadi mudah, transparan, dan terjangkau bagi semua pengusaha.
                </p>
            </div>
            <div class="flex justify-center">
                <img src="https://images.unsplash.com/photo-1556761175-5973dc0f32e7?q=80&w=2832&auto=format&fit=crop&ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D" alt="Tim Urusin Legal"
                    class="w-full max-w-lg rounded-lg shadow-xl">
            </div>
        </div>
    </div>

    {{-- Vision & Mission Section --}}
    <div id="vision-mission" class="bg-base-100 py-20">
        <div class="container mx-auto max-w-7xl px-4">
            <div class="grid grid-cols-1 gap-12 md:grid-cols-2">
                <div>
                    <h2 class="text-3xl font-bold text-primary">Visi Kami</h2>
                    <p class="mt-4 text-base-content/80">Menjadi platform layanan legalitas pilihan utama bagi UMKM dan startup di Indonesia, memberdayakan mereka untuk bertumbuh dengan fondasi hukum yang kokoh.</p>
                </div>
                <div>
                    <h2 class="text-3xl font-bold text-primary">Misi Kami</h2>
                    <ul class="mt-4 space-y-2 text-base-content/80">
                        <li class="flex items-start"><svg xmlns="http://www.w3.org/2000/svg" class="mr-2 mt-1 h-5 w-5 flex-shrink-0 text-success" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" /></svg><span>Menyederhanakan proses legalitas melalui teknologi.</span></li>
                        <li class="flex items-start"><svg xmlns="http://www.w3.org/2000/svg" class="mr-2 mt-1 h-5 w-5 flex-shrink-0 text-success" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" /></svg><span>Menyediakan layanan yang cepat, transparan, dan terjangkau.</span></li>
                        <li class="flex items-start"><svg xmlns="http://www.w3.org/2000/svg" class="mr-2 mt-1 h-5 w-5 flex-shrink-0 text-success" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" /></svg><span>Memberikan edukasi hukum yang mudah dipahami bagi pengusaha.</span></li>
                    </ul>
                </div>
            </div>
        </div>
    </div>

    {{-- Our Values Section --}}
    <div id="values" class="bg-base-200 py-20">
        <div class="container mx-auto max-w-7xl px-4">
            <div class="text-center">
                <h2 class="text-4xl font-bold text-primary">Nilai-Nilai Kami</h2>
                <p class="mx-auto mt-4 max-w-2xl text-lg text-base-content/80">Prinsip yang menjadi pedoman kami dalam melayani Anda.</p>
            </div>
            <div class="mt-12 grid grid-cols-1 gap-8 md:grid-cols-3">
                <div class="text-center">
                    <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-full bg-primary/10 text-primary"><svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M13 10V3L4 14h7v7l9-11h-7z" /></svg></div>
                    <h4 class="mt-4 text-xl font-bold">Cepat</h4>
                    <p class="mt-2 text-base-content/70">Kami menghargai waktu Anda. Proses kami dirancang untuk efisiensi maksimal tanpa mengorbankan kualitas.</p>
                </div>
                <div class="text-center">
                    <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-full bg-primary/10 text-primary"><svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6-4a9 9 0 11-18 0 9 9 0 0118 0z" /></svg></div>
                    <h4 class="mt-4 text-xl font-bold">Tepat</h4>
                    <p class="mt-2 text-base-content/70">Ketepatan dan kepatuhan hukum adalah prioritas kami. Kami memastikan setiap dokumen dan proses sesuai dengan peraturan terbaru.</p>
                </div>
                <div class="text-center">
                    <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-full bg-primary/10 text-primary"><svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" /></svg></div>
                    <h4 class="mt-4 text-xl font-bold">Terpercaya</h4>
                    <p class="mt-2 text-base-content/70">Kami membangun hubungan jangka panjang berdasarkan transparansi dan integritas. Anda dapat mempercayakan legalitas bisnis Anda kepada kami.</p>
                </div>
            </div>
        </div>
    </div>

    {{-- CTA Section --}}
    <div class="bg-base-100">
        <div class="container mx-auto max-w-7xl px-4 py-20">
            <x-landing.cta />
        </div>
    </div>
</x-public-layout> 