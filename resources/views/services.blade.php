<x-public-layout>
    <x-slot:seo>
        <x-seo />
    </x-slot:seo>

    {{-- Hero Section --}}
    <div class="bg-base-200 pt-40 pb-20">
        <div class="container mx-auto grid max-w-7xl grid-cols-1 items-center gap-16 px-4 lg:grid-cols-2">
            {{-- Left Column: Text Content --}}
            <div class="text-left">
                {{-- Breadcrumbs --}}
                <div class="breadcrumbs text-sm">
                    <ul>
                        <li><a href="/" wire:navigate>Home</a></li>
                        <li>Layanan</li>
                    </ul>
                </div>

                {{-- Headline --}}
                <h1 class="mt-4 text-4xl font-bold text-primary md:text-5xl">
                    Solusi Legalitas untuk Bisnis Anda
                </h1>

                {{-- Description --}}
                <p class="mt-4 text-lg text-base-content/80">
                    Kami menyediakan berbagai layanan legalitas dan pendampingan hukum dengan proses yang mudah, cepat, dan terpercaya untuk membantu Anda fokus mengembangkan bisnis.
                </p>

                {{-- Badges --}}
                <div class="mt-8 flex flex-wrap gap-3">
                    <div class="badge badge-lg badge-info gap-2 text-info-content">
                        Cepat
                    </div>
                    <div class="badge badge-lg badge-info gap-2 text-info-content">
                        Tepat
                    </div>
                    <div class="badge badge-lg badge-info gap-2 text-info-content">
                        Terpercaya
                    </div>
                    <div class="badge badge-lg badge-info gap-2 text-info-content">
                        Harga Terjangkau
                    </div>
                </div>
            </div>

            {{-- Right Column: Image --}}
            <div class="flex justify-center">
                <img src="https://picsum.photos/seed/servicehero/800/600" alt="Solusi Legalitas untuk Bisnis Anda"
                    class="w-full max-w-lg rounded-lg shadow-xl">
            </div>
        </div>
    </div>

    {{-- Services List Section --}}
    <div id="services" class="bg-base-100 py-20">
        <div class="container mx-auto max-w-7xl px-4">
            <div class="text-center">
                <h2 class="text-4xl font-bold">Layanan Kami</h2>
                <p class="mx-auto mt-4 max-w-2xl text-lg text-base-content/80">
                Pilih layanan sesuai dengan kebutuhan bisnis Anda.
                </p>
            </div>

            {{-- Service Cards --}}
            <div class="mt-12 grid gap-8 md:grid-cols-2 lg:grid-cols-3">
                {{-- Card 1: Pendirian Perusahaan --}}
                <div class="card card-compact overflow-hidden bg-white shadow-lg transition-all duration-300 hover:-translate-y-1 hover:shadow-2xl">
                    <figure>
                        <img src="https://i.postimg.cc/Qd6QLXz0/pendirian-perusahaan.jpg" alt="Pendirian Perusahaan">
                    </figure>
                    <div class="card-body">
                        <h3 class="card-title">LAYANAN LEGALITAS</h3>
                        <p>Bangun reputasi dan kepercayaan bisnis Anda dengan layanan legalitas yang mudah, cepat, dan terpercaya.</p>
                        <div class="card-actions justify-end">
                            <a href="{{ route('services.pendirian-perusahaan') }}" class="btn btn-primary">Selengkapnya</a>
                        </div>
                    </div>
                </div>

                {{-- Card 2: Sertifikasi --}}
                <div class="card card-compact overflow-hidden bg-white shadow-lg transition-all duration-300 hover:-translate-y-1 hover:shadow-2xl">
                    <figure>
                        <img src="https://i.postimg.cc/Y2gz4B4C/haki.jpg" alt="HAKI">
                    </figure>
                    <div class="card-body">
                        <h3 class="card-title">LAYANAN SERTIFIKASI</h3>
                        <p>Kami juga menyediakan layanan sertifikasi untuk mendukung kebutuhan usaha Anda.</p>
                        <div class="card-actions justify-end">
                            <a href="{{ route('services.sertifikasi') }}" class="btn btn-primary">Selengkapnya</a>
                        </div>
                    </div>
                </div>

                {{-- Card 3: Haki --}}
                <div class="card card-compact overflow-hidden bg-white shadow-lg transition-all duration-300 hover:-translate-y-1 hover:shadow-2xl">
                    <figure>
                        <img src="https://i.postimg.cc/Y2gz4B4C/haki.jpg" alt="Perpajakan">
                    </figure>
                    <div class="card-body">
                        <h3 class="card-title">LAYANAN HaKI</h3>
                        <p>Lindungi aset intelektual dan merek dagang bisnis Anda.</p>
                        <div class="card-actions justify-end">
                            <a href="{{ route('services.haki') }}" class="btn btn-primary">Selengkapnya</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- How It Works Section -->
    <div id="how-it-works" class="bg-base-200 py-20">
        <div class="container mx-auto max-w-7xl px-4">
            <div class="text-center">
                <h2 class="text-4xl font-bold text-primary">Proses Kami</h2>
                <p class="mx-auto mt-4 max-w-2xl text-lg text-base-content/80">
                    Kami membuat prosesnya sederhana dan transparan untuk Anda dalam 4 langkah mudah.
                </p>
            </div>
            <div class="mt-12 flex justify-center">
                <ul class="steps steps-vertical lg:steps-horizontal">
                    <li class="step step-primary">
                        <div class="p-4 text-left lg:text-center">
                            <h3 class="font-bold">Konsultasi</h3>
                            <p class="text-sm text-base-content/80">Diskusikan kebutuhan Anda dengan tim ahli kami.</p>
                        </div>
                    </li>
                    <li class="step">
                        <div class="p-4 text-left lg:text-center">
                            <h3 class="font-bold">Penyiapan Dokumen</h3>
                            <p class="text-sm text-base-content/80">Kami menangani semua dokumen yang diperlukan.</p>
                        </div>
                    </li>
                    <li class="step">
                        <div class="p-4 text-left lg:text-center">
                            <h3 class="font-bold">Proses & Pelaporan</h3>
                            <p class="text-sm text-base-content/80">Kami proses legalitas Anda dan beri laporan rutin.</p>
                        </div>
                    </li>
                    <li class="step">
                        <div class="p-4 text-left lg:text-center">
                            <h3 class="font-bold">Selesai</h3>
                            <p class="text-sm text-base-content/80">Dokumen resmi Anda siap dan diterima.</p>
                        </div>
                    </li>
                </ul>
            </div>
        </div>
    </div>

    <!-- Testimonials Section -->
    <div id="testimonials" class="bg-base-100 py-20">
        <div class="container mx-auto max-w-7xl px-4">
            <div class="mt-12">
                <x-landing.testimonials />
            </div>
        </div>
    </div>

    <!-- FAQ Section -->
    <div id="faq" class="bg-base-200 py-20">
        <div class="container mx-auto max-w-4xl px-4">
            <div class="text-center">
                <h2 class="text-4xl font-bold text-primary">Frequently Asked Questions (FAQ)</h2>
                <p class="mx-auto mt-4 max-w-2xl text-lg text-base-content/80">
                    Menemukan jawaban cepat untuk pertanyaan umum Anda.
                </p>
            </div>
            <div class="mt-12 space-y-4">
                <div tabindex="0" class="collapse collapse-arrow bg-white shadow-sm">
                    <div class="collapse-title py-4 px-6 text-xl font-medium">
                        Berapa lama proses pendirian PT?
                    </div>
                    <div class="collapse-content px-6 pb-4">
                        <p>Proses pendirian PT biasanya memakan waktu antara 2 hingga 4 minggu, tergantung pada kelengkapan dokumen dan proses verifikasi di instansi terkait. Kami akan terus memberikan update selama proses berlangsung.</p>
                    </div>
                </div>
                <div tabindex="0" class="collapse collapse-arrow bg-white shadow-sm">
                    <div class="collapse-title py-4 px-6 text-xl font-medium">
                        Dokumen apa saja yang saya perlukan untuk mendaftarkan merek?
                    </div>
                    <div class="collapse-content px-6 pb-4">
                        <p>Anda akan memerlukan KTP penanggung jawab, logo merek dalam format digital, dan surat pernyataan kepemilikan merek. Tim kami akan memandu Anda untuk melengkapi semua persyaratan dengan benar.</p>
                    </div>
                </div>
                <div tabindex="0" class="collapse collapse-arrow bg-white shadow-sm">
                    <div class="collapse-title py-4 px-6 text-xl font-medium">
                        Apakah ada biaya konsultasi awal?
                    </div>
                    <div class="collapse-content px-6 pb-4">
                        <p>Kami menyediakan sesi konsultasi awal gratis selama 30 menit untuk memahami kebutuhan bisnis Anda dan memberikan gambaran solusi yang bisa kami tawarkan. Tidak ada kewajiban setelah sesi konsultasi ini.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- CTA Section --}}
    <div id="cta" class="bg-base-200">
        <div class="container mx-auto max-w-7xl px-4 py-20">
            <x-landing.cta />
        </div>
    </div>
</x-public-layout>
