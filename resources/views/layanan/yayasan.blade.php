<x-public-layout>
    {{-- Hero Section --}}
    <div class="bg-base-100 pt-40 pb-20">
        <div class="container mx-auto max-w-7xl px-4 text-center">
            <h1 class="text-4xl font-bold text-primary md:text-5xl">
                Paket Pendirian Koperasi
            </h1>
            <p class="mx-auto mt-4 max-w-3xl text-lg text-base-content/80">
                Bangun kekuatan ekonomi bersama dari, oleh, dan untuk anggota. Pilih paket pendirian Koperasi yang tepat untuk komunitas Anda.
            </p>
        </div>
    </div>

    {{-- Pricing Section --}}
    <div id="pricing" class="bg-base-200 py-20">
        <div class="container mx-auto max-w-7xl px-4">
            <div class="grid grid-cols-1 items-stretch gap-8 lg:grid-cols-3">

                <x-ui.pricing-card 
                    title="Pemula"
                    description="Paket esensial untuk membentuk dan mendaftarkan koperasi Anda."
                    original-price="Rp 5.500.000"
                    final-price="Rp 2.499.000"
                    discount="27%"
                    :features="[
                        'Cek & Pesan Nama',
                        'Akta Pendirian',
                        'SK Kemenkum',
                        'Dokumen Fisik',
                    ]"
                    :feature_x="[
                        'Desain Logo',
                        'NPWP & SKT Pajak',
                        'Pengurusan NIB (RDTR)',
                        'Sertifikat K3L/ SPPL/ UMK Tata Ruang',
                        'Akun OSS/RBA',
                        'Company Profile + Stempel',
                        'Website (3 Halaman) + Domain Custom (1 Tahun)',
                    ]"
                    :serviceName="'Koperasi'"
                    :packageName="'Pemula'"
                />

                <x-ui.pricing-card 
                    title="Berdaya"
                    description="Solusi lengkap untuk koperasi yang siap menjalankan operasional."
                    original-price="Rp 6.000.000"
                    final-price="Rp 3.999.000"
                    discount="20%"
                    :features="[
                        'Cek & Pesan Nama',
                        'Akta Pendirian',
                        'SK Kemenkum',
                        'Dokumen Fisik',
                        'NPWP & SKT Pajak',
                        'Desain Logo',
                        'Akun OSS/RBA',
                        'Pengurusan NIB (RDTR & Max 3 KBLI)',
                        'Sertifikat K3L/ SPPL/ UMK Tata Ruang',
                    ]"
                    :feature_x="[
                        'Company Profile + Stempel',
                        'Website (3 Halaman) + Domain Custom (1 Tahun)',
                    ]"
                    highlighted
                    primary-highlight
                    highlight-badge-text="Pilihan Terbaik"
                    :serviceName="'Koperasi'"
                    :packageName="'Berdaya'"
                />

                <x-ui.pricing-card 
                    title="Mandiri"
                    description="Layanan premium untuk koperasi yang berfokus pada pertumbuhan dan kepatuhan."
                    original-price="Rp 8.500.000"
                    final-price="Rp 6.499.000"
                    discount="15%"
                    :features="[
                        'Cek & Pesan Nama',
                        'Akta Pendirian',
                        'SK Kemenkum',
                        'Dokumen Fisik',
                        'NPWP & SKT Pajak',
                        'Desain Logo',
                        'Pengurusan NIB (RDTR & Max 5 KBLI)',
                        'K3L, SPPL, UMK Tata Ruang',
                        'Akun OSS/RBA',
                        'Sertifikat K3L/ SPPL/ UMK Tata Ruang',
                        'Website (3 Halaman) + Domain Custom (1 Tahun)',
                    ]"
                    :serviceName="'Koperasi'"
                    :packageName="'Mandiri'"
                />

            </div>
        </div>
    </div>
    
    <x-landing.terms 
        title="Syarat & Ketentuan Pendirian Koperasi"
        description="Persyaratan penting yang perlu disiapkan."
        :sections="[
            [
                'title' => 'Dokumen Pendiri',
                'points' => [
                    'Salinan atau foto KTP masing-masing pendiri',
                    'Salinan atau foto NPWP masing-masing pendiri',
                    'Anggaran Dasar Koperasi (AD Koperasi)',
                    'Surat Keterangan Domisili Koperasi'
                ]
            ],
            [
                'title' => 'Dokumen Tambahan',
                'points' => [
                    'Alamat lengkap tempat kegiatan'
                ]
            ]
        ]"
    />

    {{-- FAQ & CTA Section --}}
    <div id="faq" class="bg-base-200 py-20">
        <div class="container mx-auto px-4">
            <div class="mx-auto max-w-4xl">
                <div class="text-center">
                    <h2 class="text-4xl font-bold text-primary">Pertanyaan yang Sering Diajukan</h2>
                    <p class="mx-auto mt-4 max-w-2xl text-lg text-base-content/80">
                        Jawaban atas pertanyaan umum seputar pendirian Koperasi.
                    </p>
                </div>
                <div class="mt-12 space-y-4">
                    <div tabindex="0" class="collapse collapse-plus border border-base-300 bg-base-100">
                        <div class="collapse-title text-xl font-medium">
                            Berapa jumlah minimal anggota untuk mendirikan Koperasi?
                        </div>
                        <div class="collapse-content">
                            <p>Untuk Koperasi Primer, dibutuhkan minimal 9 orang anggota. Untuk Koperasi Sekunder, dibutuhkan minimal 3 Koperasi yang telah berbadan hukum.</p>
                        </div>
                    </div>
                    <div tabindex="0" class="collapse collapse-plus border border-base-300 bg-base-100">
                        <div class="collapse-title text-xl font-medium">
                            Apa itu Simpanan Pokok dan Simpanan Wajib?
                        </div>
                        <div class="collapse-content">
                            <p>Simpanan Pokok adalah sejumlah uang yang sama banyaknya yang wajib dibayarkan oleh anggota kepada koperasi pada saat masuk menjadi anggota. Simpanan Wajib adalah sejumlah simpanan tertentu yang tidak harus sama yang wajib dibayar oleh anggota kepada koperasi dalam waktu dan kesempatan tertentu.</p>
                        </div>
                    </div>
                    <div tabindex="0" class="collapse collapse-plus border border-base-300 bg-base-100">
                        <div class="collapse-title text-xl font-medium">
                            Siapa yang berwenang dalam Koperasi?
                        </div>
                        <div class="collapse-content">
                            <p>Kekuasaan tertinggi dalam Koperasi berada di tangan Rapat Anggota. Rapat Anggota akan memilih Pengurus dan Pengawas dari dan oleh anggota untuk menjalankan operasional dan pengawasan sehari-hari.</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="mx-auto mt-20 max-w-7xl">
                <x-landing.cta />
            </div>
        </div>
    </div>
</x-public-layout> 