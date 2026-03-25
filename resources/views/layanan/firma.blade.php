<x-public-layout>
    {{-- Hero Section --}}
    <div class="bg-base-100 pt-40 pb-20">
        <div class="container mx-auto max-w-7xl px-4 text-center">
            <h1 class="text-4xl font-bold text-primary md:text-5xl">
                Paket Pendirian Firma
            </h1>
            <p class="mx-auto mt-4 max-w-3xl text-lg text-base-content/80">
                Dirikan usaha bersama atas nama yang sama dengan tanggung jawab penuh. Pilih paket pendirian Firma yang tepat untuk kemitraan Anda.
            </p>
        </div>
    </div>

    {{-- Pricing Section --}}
    <div id="pricing" class="bg-base-200 py-20">
        <div class="container mx-auto max-w-7xl px-4">
            <div class="grid grid-cols-1 items-stretch gap-8 lg:grid-cols-3">

                <x-ui.pricing-card 
                    title="Dasar"
                    description="Paket fundamental untuk mendaftarkan Firma Anda secara resmi."
                    original-price="Rp 4.800.000"
                    final-price="Rp 3.499.000"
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
                    :serviceName="'Firma'"
                    :packageName="'Dasar'"
                />
                
                <x-ui.pricing-card 
                    title="Profesional"
                    description="Solusi lengkap untuk Firma yang membutuhkan legalitas dan perizinan dasar."
                    original-price="Rp 6.200.000"
                    final-price="Rp 4.999.000"
                    discount="19%"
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
                    highlight-badge-text="Pilihan Populer"
                    :serviceName="'Firma'"
                    :packageName="'Profesional'"
                />
                
                <x-ui.pricing-card 
                    title="Established"
                    description="Layanan premium untuk Firma yang mapan dan siap berkembang."
                    original-price="Rp 7.500.000"
                    final-price="Rp 6.499.000"
                    discount="13%"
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
                    :serviceName="'Firma'"
                    :packageName="'Established'"
                />


            </div>
        </div>
    </div>
    
    <x-landing.terms 
        title="Syarat & Ketentuan Pendirian Firma"
        description="Persyaratan penting yang perlu disiapkan untuk mendirikan Firma."
        :sections="[
            [
                'title' => 'Dokumen Pendiri',
                'points' => [
                    'Salinan atau foto KTP masing-masing pendiri',
                    'Salinan atau foto NPWP masing-masing pendiri',
                    'Surat Keterangan Domisili Usaha (SKDU) jika diperlukan'
                ]
            ],
            [
                'title' => 'Dokumen Tambahan',
                'points' => [
                    'Alamat lengkap tempat usaha'
                ]
            ],
            [
                'title' => 'Modal Awal',
                'points' => [
                    'Tidak ada ketentuan modal minimal untuk mendirikan Firma.',
                    'Modal ditentukan berdasarkan kesepakatan para pendiri dan dicantumkan dalam akta pendirian.'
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
                        Jawaban atas pertanyaan umum seputar pendirian Firma.
                    </p>
                </div>
                <div class="mt-12 space-y-4">
                    <div tabindex="0" class="collapse collapse-plus border border-base-300 bg-base-100">
                        <div class="collapse-title text-xl font-medium">
                            Apa perbedaan utama Firma dengan CV?
                        </div>
                        <div class="collapse-content">
                            <p>Perbedaan mendasar ada pada tanggung jawab. Di Firma, semua sekutu (pendiri) memiliki tanggung jawab yang sama dan tidak terbatas sampai ke harta pribadi (tanggung renteng). Di CV, ada pemisahan antara sekutu aktif (tanggung jawab tak terbatas) dan sekutu pasif (tanggung jawab terbatas pada modal).</p>
                        </div>
                    </div>
                    <div tabindex="0" class="collapse collapse-plus border border-base-300 bg-base-100">
                        <div class="collapse-title text-xl font-medium">
                            Apakah Firma adalah badan hukum?
                        </div>
                        <div class="collapse-content">
                            <p>Bukan. Sama seperti CV, Firma bukanlah badan hukum. Ini berarti tidak ada pemisahan kekayaan antara Firma dan para pendirinya.</p>
                        </div>
                    </div>
                    <div tabindex="0" class="collapse collapse-plus border border-base-300 bg-base-100">
                        <div class="collapse-title text-xl font-medium">
                            Untuk bisnis seperti apa Firma cocok?
                        </div>
                        <div class="collapse-content">
                            <p>Firma sangat cocok untuk usaha jasa profesional yang didirikan oleh para ahli di bidangnya, seperti kantor hukum, kantor akuntan, atau konsultan. Ini karena semua pendiri biasanya terlibat aktif dalam operasional dan memiliki kepercayaan penuh satu sama lain.</p>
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