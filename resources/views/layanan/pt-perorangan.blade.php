<x-public-layout>
    {{-- Hero Section --}}
    <div class="bg-base-100 pt-40 pb-20">
        <div class="container mx-auto max-w-7xl px-4 text-center">
            <h1 class="text-4xl font-bold text-primary md:text-5xl">
                Paket Pendirian PT Perorangan
            </h1>
            <p class="mx-auto mt-4 max-w-3xl text-lg text-base-content/80">
                Resmikan bisnis Anda sebagai entitas legal yang diakui negara. Pilih paket yang paling sesuai dengan kebutuhan dan skala usaha mikro & kecil Anda.
            </p>
        </div>
    </div>

    {{-- Pricing Section --}}
    <div id="pricing" class="bg-base-200 py-20">
        <div class="container mx-auto max-w-7xl px-4">
            <div class="grid grid-cols-1 items-stretch gap-8 lg:grid-cols-3">

                <x-ui.pricing-card 
                    title="UMKM Mandiri"
                    description="Cocok untuk freelancer atau bisnis yang baru dirintis."
                    original-price="Rp 1.400.000"
                    final-price="Rp 999.000"
                    discount="29%"
                    :features="[
                        'Cek & Pesan Nama',
                        'Akta Penegasan Notaris',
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
                    :serviceName="'PT Perorangan'"
                    :packageName="'UMKM Mandiri'"
                />


                <x-ui.pricing-card 
                    title="UMKM Berkembang"
                    description="Solusi lengkap untuk bisnis yang siap tumbuh dan butuh legalitas ekstra."
                    original-price="Rp 3.200.000"
                    final-price="Rp 2.499.000"
                    discount="22%"
                    :features="[
                        'Cek & Pesan Nama',
                        'Akta Penegasan Notaris',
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
                    :serviceName="'PT Perorangan'"
                    :packageName="'UMKM Berkembang'"
                />


                <x-ui.pricing-card 
                    title="UMKM Pro"
                    description="Dukungan prioritas untuk bisnis yang berekspansi cepat."
                    original-price="Rp 4.800.000"
                    final-price="Rp 3.999.000"
                    discount="17%"
                    :features="[
                        'Cek & Pesan Nama',
                        'Akta Penegasan Notaris',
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
                    :feature_x="[]"
                    :serviceName="'PT Perorangan'"
                    :packageName="'UMKM Pro'"
                />


            </div>
        </div>
    </div>
    
    <x-landing.terms 
        description="Beberapa persyaratan penting yang perlu Anda ketahui sebelum memulai proses pendirian PT Perorangan."
        :sections="[
            [
                'title' => 'Persyaratan Dokumen & Pendiri',
                'points' => [
                    'Pendiri adalah WNI berusia minimal 17 tahun.',
                    'Fotokopi KTP & NPWP pemilik usaha.',
                    'Hanya boleh didirikan oleh satu orang (tanpa mitra).',
                    'Alamat domisili usaha yang jelas.'
                ]
            ],
            [
                'title' => 'Persyaratan Modal & Administrasi',
                'points' => [
                    'Tidak ada batas minimal modal dasar.',
                    'Pernyataan pendirian dibuat secara elektronik melalui AHU.',
                    'Wajib menyusun laporan keuangan tahunan secara mandiri.'
                ]
            ]
        ]"
        note-title="Catatan Penting!"
        note-content="PT Perorangan hanya boleh didirikan oleh 1 orang (WNI) dan modal awal tidak perlu dimasukkan ke rekening perusahaan saat pendirian."
    />

    {{-- FAQ & CTA Section --}}
    <div id="faq" class="bg-base-200 py-20">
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
                            Siapa saja yang bisa mendirikan PT Perorangan?
                        </div>
                        <div class="collapse-content">
                            <p>PT Perorangan dapat didirikan oleh Warga Negara Indonesia (WNI) yang berusia minimal 17 tahun dan memiliki KTP. Sesuai namanya, pendirinya hanya satu orang.</p>
                        </div>
                    </div>
                    <div tabindex="0" class="collapse collapse-plus border border-base-300 bg-base-200">
                        <div class="collapse-title text-xl font-medium">
                            Apa bedanya dengan CV atau Usaha Dagang biasa?
                        </div>
                        <div class="collapse-content">
                            <p>Perbedaan utamanya adalah status badan hukum. PT Perorangan adalah badan hukum, artinya ada pemisahan jelas antara harta pribadi pemilik dan harta perusahaan. Ini memberikan perlindungan hukum yang tidak dimiliki CV atau UD.</p>
                        </div>
                    </div>
                    <div tabindex="0" class="collapse collapse-plus border border-base-300 bg-base-200">
                        <div class="collapse-title text-xl font-medium">
                            Apakah saya bisa merekrut karyawan?
                        </div>
                        <div class="collapse-content">
                            <p>Tentu saja. Meskipun didirikan oleh satu orang, PT Perorangan dapat mempekerjakan karyawan dan menjalankan operasional bisnis layaknya perusahaan pada umumnya.</p>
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