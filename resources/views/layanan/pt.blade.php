<x-public-layout>
    {{-- Hero Section --}}
    <div class="bg-base-100 pt-40 pb-20">
        <div class="container mx-auto grid max-w-7xl grid-cols-1 items-center gap-16 px-4 lg:grid-cols-2">
            {{-- Left Column: Text Content --}}
            <div class="text-left">
                {{-- Breadcrumbs --}}
                <div class="breadcrumbs text-sm">
                    <ul>
                        <li><a href="/" wire:navigate>Beranda</a></li>
                        <li><a href="{{ route('services.index') }}" wire:navigate>Layanan</a></li>
                        <li><a href="{{ route('services.pendirian-perusahaan') }}" wire:navigate>Pendirian Perusahaan</a></li>
                        <li>Pendirian PT</li>
                    </ul>
                </div>

                {{-- Headline --}}
                <h1 class="mt-4 text-4xl font-bold text-primary md:text-5xl">
                    Layanan Pendirian Perseroan Terbatas (PT)
                </h1>

                {{-- Description --}}
                <p class="mt-4 text-lg text-base-content/80">
                    Pilih jenis PT yang paling sesuai untuk memulai atau melegalkan bisnis Anda. Kami menyediakan layanan lengkap untuk PT Persekutuan Modal dan PT Perorangan.
                </p>
            </div>

            {{-- Right Column: Image --}}
            <div class="flex justify-center">
                <img src="https://picsum.photos/seed/pthero/800/600" alt="Pendirian PT"
                    class="w-full max-w-lg rounded-lg shadow-xl">
            </div>
        </div>
    </div>

    {{-- PT Options Section --}}
    <div id="pt-options" class="bg-base-200 py-20">
        <div class="container mx-auto max-w-7xl px-4">
            <div class="text-center">
                <h2 class="text-4xl font-bold text-primary">Pilih Jenis PT Anda</h2>
                <p class="mx-auto mt-4 max-w-2xl text-lg text-base-content/80">
                    Kami melayani dua jenis pendirian PT sesuai dengan kebutuhan dan skala bisnis Anda.
                </p>
            </div>

            {{-- Options Cards --}}
            <div class="mx-auto mt-12 grid max-w-5xl grid-cols-1 gap-8 md:grid-cols-2">
                {{-- PT Perorangan --}}
                <div
                    class="card card-compact flex h-full flex-col overflow-hidden bg-white shadow-lg transition-all duration-300 hover:-translate-y-1 hover:shadow-2xl">
                    <figure><img src="https://picsum.photos/seed/pt-perorangan/600/400" alt="Pendirian PT Perorangan">
                    </figure>
                    <div class="card-body flex flex-grow flex-col">
                        <div class="flex-grow">
                            <h3 class="card-title text-2xl">PT Perorangan</h3>
                            <div class="my-3">
                                <span class="text-lg font-semibold text-primary">Mulai dari Rp 999.000</span>
                            </div>
                            <div class="divider my-0"></div>
                            <p class="mt-4 text-base-content/70">Untuk pengusaha perorangan yang ingin memiliki
                                badan hukum
                                sesuai kriteria Usaha Mikro & Kecil (UMK).</p>

                            <p class="mt-4 font-bold">Termasuk Layanan:</p>
                            <ul class="mt-2 space-y-2 text-sm">
                                <li class="flex items-start"><svg xmlns="http://www.w3.org/2000/svg"
                                        class="mr-2 mt-1 h-4 w-4 flex-shrink-0 text-success" viewBox="0 0 20 20"
                                        fill="currentColor">
                                        <path fill-rule="evenodd"
                                            d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                                            clip-rule="evenodd" />
                                    </svg> <span>Pernyataan Pendirian PT Perorangan</span></li>
                                <li class="flex items-start"><svg xmlns="http://www.w3.org/2000/svg"
                                        class="mr-2 mt-1 h-4 w-4 flex-shrink-0 text-success" viewBox="0 0 20 20"
                                        fill="currentColor">
                                        <path fill-rule="evenodd"
                                            d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                                            clip-rule="evenodd" />
                                    </svg> <span>SK Pengesahan Kemenkumham</span></li>
                                <li class="flex items-start"><svg xmlns="http://www.w3.org/2000/svg"
                                        class="mr-2 mt-1 h-4 w-4 flex-shrink-0 text-success" viewBox="0 0 20 20"
                                        fill="currentColor">
                                        <path fill-rule="evenodd"
                                            d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                                            clip-rule="evenodd" />
                                    </svg> <span>NPWP Perusahaan</span></li>
                                <li class="flex items-start"><svg xmlns="http://www.w3.org/2000/svg"
                                        class="mr-2 mt-1 h-4 w-4 flex-shrink-0 text-success" viewBox="0 0 20 20"
                                        fill="currentColor">
                                        <path fill-rule="evenodd"
                                            d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                                            clip-rule="evenodd" />
                                    </svg> <span>Nomor Induk Berusaha (NIB)</span></li>
                            </ul>
                        </div>
                        <div class="card-actions mt-4 justify-end">
                            <a href="{{ route('services.pt-perorangan') }}" wire:navigate class="btn btn-primary">Pilih Layanan Ini</a>
                        </div>
                    </div>
                </div>

                {{-- PT Persekutuan Modal --}}
                <div
                    class="card card-compact flex h-full flex-col overflow-hidden bg-white shadow-lg transition-all duration-300 hover:-translate-y-1 hover:shadow-2xl">
                    <figure><img src="https://picsum.photos/seed/pt-modal/600/400"
                            alt="Pendirian PT Persekutuan Modal"></figure>
                    <div class="card-body flex flex-grow flex-col">
                        <div class="flex-grow">
                            <h3 class="card-title text-2xl">PT Persekutuan Modal</h3>
                            <div class="my-3">
                                <span class="text-lg font-semibold text-primary">Mulai dari Rp 2.999.000</span>
                            </div>
                            <div class="divider my-0"></div>
                            <p class="mt-4 text-base-content/70">Untuk bisnis skala menengah-besar yang didirikan
                                oleh dua
                                orang atau lebih dengan pemisahan harta.</p>

                            <p class="mt-4 font-bold">Termasuk Layanan:</p>
                            <ul class="mt-2 space-y-2 text-sm">
                                <li class="flex items-start"><svg xmlns="http://www.w3.org/2000/svg"
                                        class="mr-2 mt-1 h-4 w-4 flex-shrink-0 text-success" viewBox="0 0 20 20"
                                        fill="currentColor">
                                        <path fill-rule="evenodd"
                                            d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                                            clip-rule="evenodd" />
                                    </svg> <span>Pengecekan Nama PT</span></li>
                                <li class="flex items-start"><svg xmlns="http://www.w3.org/2000/svg"
                                        class="mr-2 mt-1 h-4 w-4 flex-shrink-0 text-success" viewBox="0 0 20 20"
                                        fill="currentColor">
                                        <path fill-rule="evenodd"
                                            d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                                            clip-rule="evenodd" />
                                    </svg> <span>Akta Pendirian dari Notaris</span></li>
                                <li class="flex items-start"><svg xmlns="http://www.w3.org/2000/svg"
                                        class="mr-2 mt-1 h-4 w-4 flex-shrink-0 text-success" viewBox="0 0 20 20"
                                        fill="currentColor">
                                        <path fill-rule="evenodd"
                                            d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                                            clip-rule="evenodd" />
                                    </svg> <span>SK Pengesahan Kemenkumham</span></li>
                                <li class="flex items-start"><svg xmlns="http://www.w3.org/2000/svg"
                                        class="mr-2 mt-1 h-4 w-4 flex-shrink-0 text-success" viewBox="0 0 20 20"
                                        fill="currentColor">
                                        <path fill-rule="evenodd"
                                            d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                                            clip-rule="evenodd" />
                                    </svg> <span>NPWP Perusahaan & NIB</span></li>
                                <li class="flex items-start"><svg xmlns="http://www.w3.org/2000/svg"
                                        class="mr-2 mt-1 h-4 w-4 flex-shrink-0 text-success" viewBox="0 0 20 20"
                                        fill="currentColor">
                                        <path fill-rule="evenodd"
                                            d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                                            clip-rule="evenodd" />
                                    </svg> <span>Izin Dasar (Lokasi & Lingkungan)</span></li>
                            </ul>
                        </div>
                        <div class="card-actions mt-4 justify-end">
                            <a href="{{ route('services.pt-persekutuan-modal') }}" wire:navigate class="btn btn-primary">Pilih Layanan Ini</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Benefits Section --}}
    <div id="benefits" class="bg-base-100 py-20">
        <div class="container mx-auto max-w-7xl px-4">
            <div class="text-center">
                <h2 class="text-4xl font-bold text-primary">Manfaat Utama Mendirikan PT</h2>
                <p class="mx-auto mt-4 max-w-3xl text-lg text-base-content/80">
                    Lebih dari sekadar legalitas, status PT memberikan fondasi kokoh untuk pertumbuhan dan keamanan
                    bisnis Anda di masa depan.
                </p>
            </div>
            <div class="mt-12 grid grid-cols-1 gap-x-8 gap-y-12 md:grid-cols-2 lg:grid-cols-4">
                {{-- Benefit 1 --}}
                <div class="text-center">
                    <div
                        class="mx-auto flex h-16 w-16 items-center justify-center rounded-full bg-primary/10 text-primary">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                        </svg>
                    </div>
                    <h4 class="mt-4 font-bold">Perlindungan Aset Pribadi</h4>
                    <p class="mt-2 text-sm text-base-content/70">Kekayaan pribadi Anda terlindungi secara hukum,
                        terpisah dari aset dan kewajiban perusahaan.</p>
                </div>
                {{-- Benefit 2 --}}
                <div class="text-center">
                    <div
                        class="mx-auto flex h-16 w-16 items-center justify-center rounded-full bg-primary/10 text-primary">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M9 3v2m6-2v2M9 19v2m6-2v2M5 9H3m2 6H3m18-6h-2m2 6h-2M12 6V3m0 18v-3M5.636 5.636l-1.414-1.414M19.778 5.636l-1.414 1.414M18.364 18.364l-1.414-1.414M4.222 18.364l1.414-1.414M12 12a6 6 0 100-12 6 6 0 000 12z" />
                        </svg>
                    </div>
                    <h4 class="mt-4 font-bold">Kredibilitas Profesional</h4>
                    <p class="mt-2 text-sm text-base-content/70">Meningkatkan kepercayaan di mata klien, investor, dan
                        lembaga keuangan. Terlihat lebih besar dan terpercaya.</p>
                </div>
                {{-- Benefit 3 --}}
                <div class="text-center">
                    <div
                        class="mx-auto flex h-16 w-16 items-center justify-center rounded-full bg-primary/10 text-primary">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6" />
                        </svg>
                    </div>
                    <h4 class="mt-4 font-bold">Potensi Pertumbuhan</h4>
                    <p class="mt-2 text-sm text-base-content/70">Memudahkan penggalangan dana dari investor dan akses
                        ke pinjaman modal kerja dari perbankan.</p>
                </div>
                {{-- Benefit 4 --}}
                <div class="text-center">
                    <div
                        class="mx-auto flex h-16 w-16 items-center justify-center rounded-full bg-primary/10 text-primary">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v.01" />
                        </svg>
                    </div>
                    <h4 class="mt-4 font-bold">Keberlangsungan Terjamin</h4>
                    <p class="mt-2 text-sm text-base-content/70">Eksistensi perusahaan tidak terikat pada usia atau
                        kondisi pemilik, sehingga lebih mudah diwariskan atau dijual.</p>
                </div>
            </div>
        </div>
    </div>

    {{-- Testimonials Section --}}
    <div class="bg-base-200 py-20">
        <div class="container mx-auto max-w-7xl px-4">
            <x-landing.testimonials />
        </div>
    </div>

    {{-- FAQ & CTA Section --}}
    <div id="faq" class="bg-base-100 py-20">
        <div class="container mx-auto px-4">
            {{-- FAQ --}}
            <div class="mx-auto max-w-4xl">
                <div class="text-center">
                    <h2 class="text-4xl font-bold text-primary">Pertanyaan yang Sering Diajukan</h2>
                    <p class="mx-auto mt-4 max-w-2xl text-lg text-base-content/80">
                        Masih ada pertanyaan? Temukan jawabannya di sini atau hubungi kami langsung.
                    </p>
                </div>
                <div class="mt-12 space-y-4">
                    <div tabindex="0" class="collapse collapse-plus border border-base-300 bg-base-200">
                        <div class="collapse-title text-xl font-medium">
                            Apa perbedaan utama PT Perorangan dan PT Persekutuan Modal?
                        </div>
                        <div class="collapse-content">
                            <p>PT Perorangan didirikan oleh 1 orang dan khusus untuk kriteria Usaha Mikro dan Kecil
                                (UMK), dengan proses lebih sederhana. PT Persekutuan Modal didirikan oleh minimal 2
                                orang, tidak ada batasan modal, dan cocok untuk segala skala bisnis.</p>
                        </div>
                    </div>
                    <div tabindex="0" class="collapse collapse-plus border border-base-300 bg-base-200">
                        <div class="collapse-title text-xl font-medium">
                            Berapa lama proses pendirian PT hingga selesai?
                        </div>
                        <div class="collapse-content">
                            <p>Estimasi waktu bervariasi. Umumnya, PT Perorangan bisa selesai dalam 5-7 hari kerja,
                                sedangkan PT Persekutuan Modal sekitar 10-14 hari kerja setelah semua dokumen lengkap.
                            </p>
                        </div>
                    </div>
                    <div tabindex="0" class="collapse collapse-plus border border-base-300 bg-base-200">
                        <div class="collapse-title text-xl font-medium">
                            Apakah saya perlu datang ke kantor untuk mengurusnya?
                        </div>
                        <div class="collapse-content">
                            <p>Tidak perlu. Sebagian besar proses dapat dilakukan online. Tanda tangan Akta Notaris
                                (untuk PT Persekutuan Modal) mungkin memerlukan kehadiran, namun kami punya solusi
                                fleksibel untuk ini.</p>
                        </div>
                    </div>
                    <div tabindex="0" class="collapse collapse-plus border border-base-300 bg-base-200">
                        <div class="collapse-title text-xl font-medium">
                            Apakah ada biaya tersembunyi selain harga paket?
                        </div>
                        <div class="collapse-content">
                            <p>Tidak. Harga paket kami sudah mencakup semua layanan yang tertera (all-in), termasuk
                                biaya notaris dan pengesahan pemerintah. Transparansi adalah prioritas kami.</p>
                        </div>
                    </div>
                </div>
            </div>

            {{-- CTA --}}
            <div class="mx-auto mt-20 max-w-7xl">
                <x-landing.cta />
            </div>
        </div>
    </div>
</x-public-layout> 