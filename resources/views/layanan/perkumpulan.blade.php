<x-public-layout>
    {{-- Hero Section --}}
    <div class="bg-base-100 pt-40 pb-20">
        <div class="container mx-auto max-w-7xl px-4 text-center">
            <h1 class="text-4xl font-bold text-primary md:text-5xl">
                Paket Pendirian Perkumpulan
            </h1>
            <p class="mx-auto mt-4 max-w-3xl text-lg text-base-content/80">
                Resmikan komunitas atau organisasi Anda dengan badan hukum yang diakui. Pilih paket pendirian Perkumpulan untuk melegalkan tujuan bersama Anda.
            </p>
        </div>
    </div>

    {{-- Pricing Section --}}
    <div id="pricing" class="bg-base-200 py-20">
        <div class="container mx-auto max-w-7xl px-4">
            <div class="grid grid-cols-1 items-stretch gap-8 lg:grid-cols-3">

                <x-ui.pricing-card 
                    title="Dasar"
                    description="Paket fundamental untuk mendaftarkan Perkumpulan Anda secara resmi."
                    original-price="Rp 6.200.000"
                    final-price="Rp 4.499.000"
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
                        'Penerbitan BNRI'
                    ]"
                    :serviceName="'Perkumpulan'"
                    :packageName="'Dasar'"
                />
                
                <x-ui.pricing-card 
                    title="Komunitas"
                    description="Solusi ideal untuk komunitas yang membutuhkan legalitas dan perizinan dasar."
                    original-price="Rp 8.800.000"
                    final-price="Rp 6.999.000"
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
                        'Penerbitan BNRI'
                    ]"
                    highlighted
                    primary-highlight
                    highlight-badge-text="Pilihan Populer"
                    :serviceName="'Perkumpulan'"
                    :packageName="'Komunitas'"
                />
                
                <x-ui.pricing-card 
                    title="Organisasi"
                    description="Layanan premium untuk organisasi yang mapan dan berbadan hukum."
                    original-price="Rp 11.800.000"
                    final-price="Rp 9.999.000"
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
                        'Penerbitan BNRI'
                    ]"
                    :serviceName="'Perkumpulan'"
                    :packageName="'Organisasi'"
                />


            </div>
        </div>
    </div>
    
    <x-landing.terms 
        title="Syarat & Ketentuan Pendirian Perkumpulan"
        description="Persyaratan penting yang perlu disiapkan."
        :sections="[
            [
                'title' => 'Dokumen Pendiri',
                'points' => [
                    'Salinan atau foto KTP masing-masing pendiri',
                    'Salinan atau foto NPWP masing-masing pendiri',
                    'Anggaran Dasar dan Anggaran Rumah Tangga (AD/ART) Perkumpulan',
                    'Surat Keterangan Domisili Usaha (SKDU) jika diperlukan'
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
                        Jawaban atas pertanyaan umum seputar pendirian Perkumpulan.
                    </p>
                </div>
                <div class="mt-12 space-y-4">
                    <div tabindex="0" class="collapse collapse-plus border border-base-300 bg-base-100">
                        <div class="collapse-title text-xl font-medium">
                            Apa beda Perkumpulan dengan Yayasan?
                        </div>
                        <div class="collapse-content">
                            <p>Perbedaan utama terletak pada anggota. Perkumpulan memiliki anggota dan kekuasaan tertinggi ada pada Rapat Anggota. Yayasan tidak memiliki anggota, dan kekuasaan tertinggi ada pada Pembina. Keduanya sama-sama bertujuan nirlaba.</p>
                        </div>
                    </div>
                    <div tabindex="0" class="collapse collapse-plus border border-base-300 bg-base-100">
                        <div class="collapse-title text-xl font-medium">
                            Berapa jumlah minimal pendiri untuk Perkumpulan?
                        </div>
                        <div class="collapse-content">
                            <p>Perkumpulan didirikan oleh minimal 3 orang.</p>
                        </div>
                    </div>
                    <div tabindex="0" class="collapse collapse-plus border border-base-300 bg-base-100">
                        <div class="collapse-title text-xl font-medium">
                            Apakah Perkumpulan bisa mencari dana?
                        </div>
                        <div class="collapse-content">
                            <p>Ya, Perkumpulan dapat memperoleh dana dari iuran anggota, sumbangan, hibah, atau melakukan kegiatan usaha tertentu untuk mendanai kegiatannya, selama tidak bertentangan dengan AD/ART dan tujuannya yang bersifat nirlaba.</p>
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