<div class="flex flex-col gap-12">
    <div class="text-center">
        <h2 class="text-4xl font-bold text-primary">Layanan Kami</h2>
        <p class="mt-4 text-lg text-base-content/70">Bangun reputasi dan kepercayaan bisnis Anda dengan layanan legalitas yang mudah, cepat, dan terpercaya.</p>
    </div>
    <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
        {{-- Kartu Layanan 1: Pendirian Perusahaan --}}
        <div class="card card-compact bg-white shadow-xl transition-transform duration-300 hover:-translate-y-2">
            <figure>
                <img src="https://i.postimg.cc/Qd6QLXz0/pendirian-perusahaan.jpg" alt="Pendirian Perusahaan" class="aspect-[16/10] object-cover" />
            </figure>
            <div class="card-body">
                <h2 class="card-title">Pendirian Perusahaan</h2>
                <p>Mulai perjalanan bisnis Anda dengan legalitas resmi. Proses mudah, transparan, dan didampingi tim ahli.</p>
                <div class="card-actions justify-end">
                    <a href="{{ route('services.pendirian-perusahaan') }}" class="btn btn-primary btn-sm" wire:navigate>Selengkapnya</a>
                </div>
            </div>
        </div>
        {{-- Kartu Layanan 2: Pendaftaran HAKI --}}
        <div class="card card-compact bg-white shadow-xl transition-transform duration-300 hover:-translate-y-2">
            <figure>
                <img src="https://i.postimg.cc/Y2gz4B4C/haki.jpg" alt="HAKI" class="aspect-[16/10] object-cover" />
            </figure>
            <div class="card-body">
                <h2 class="card-title">Pendaftaran HAKI</h2>
                <p>Amankan merek dan karya Anda agar bisnis makin eksklusif dan terlindungi secara hukum.</p>
                <div class="card-actions justify-end">
                    <a href="{{ route('services.haki') }}" class="btn btn-primary btn-sm" wire:navigate>Selengkapnya</a>
                </div>
            </div>
        </div>
        {{-- Kartu layanan perpajakan dihapus sesuai permintaan user --}}
        <div class="card card-compact bg-white shadow-xl transition-transform duration-300 hover:-translate-y-2">
            <figure>
                <img src="https://i.postimg.cc/4xDTpw76/izin-sertifikasi.jpg" alt="HAKI" class="aspect-[16/10] object-cover" />
            </figure>
            <div class="card-body">
                <h2 class="card-title">Izin & Sertifikasi</h2>
                <p>Layanan pengurusan izin dan sertifikasi untuk mendukung kebutuhan bisnis Anda.</p>
                <div class="card-actions justify-end">
                    <a href="{{ route('services.layanan-kenotariatan') }}" class="btn btn-primary btn-sm" wire:navigate>Selengkapnya</a>
                </div>
            </div>
        </div>
        
    </div>
</div> 