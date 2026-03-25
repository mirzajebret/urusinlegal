<x-public-layout>
    {{-- Hero Section --}}
    <div class="bg-base-100 pt-40 pb-20">
        <div class="container mx-auto max-w-7xl px-4 text-center">
            <h1 class="text-4xl font-bold text-primary md:text-5xl">
                Layanan Persekutuan Perdata
            </h1>
            <p class="mx-auto mt-4 max-w-3xl text-lg text-base-content/80">
                Bentuk kerjasama bisnis yang paling fleksibel berbasis perjanjian. Pilih paket yang sesuai untuk memulai Persekutuan Perdata Anda.
            </p>
        </div>
    </div>

    {{-- Pricing Section --}}
    <div id="pricing" class="bg-base-200 py-20">
        <div class="container mx-auto max-w-7xl px-4">
            <div class="grid grid-cols-1 items-stretch gap-8 lg:grid-cols-3">

                <x-ui.pricing-card 
                    title="Dasar"
                    description="Paket awal untuk melegalkan perjanjian kemitraan Anda."
                    original-price="Rp 4.800.000"
                    final-price="Rp 3.499.000"
                    discount="27%"
                    :features="[
                        'Cek & Pesan Nama',
                        'Akta Pendirian Perdata',
                        'SK Kemenkumham',
                        'Dokumen Fisik',
                        'NPWP & SKT Pajak',
                        'Layanan Konsultasi Advokat (3 bulan)'
                    ]"
                    :serviceName="'Persekutuan Perdata'"
                    :packageName="'Dasar'"
                />

                <x-ui.pricing-card 
                    title="Kemitraan"
                    description="Solusi ideal untuk kemitraan yang membutuhkan perizinan usaha."
                    original-price="Rp 6.200.000"
                    final-price="Rp 4.999.000"
                    discount="19%"
                    :features="[
                        'Semua dari Paket DASAR',
                        'K3L, SPPL, UMK Tata Ruang',
                        'Desain Logo',
                        'Pengurusan NIB (Max 5 KBLI)',
                        'Akun OSS/RBA',
                        'Layanan Konsultasi Advokat (3 bulan)'
                    ]"
                    highlighted
                    primary-highlight
                    highlight-badge-text="Paling Sesuai"
                    :serviceName="'Persekutuan Perdata'"
                    :packageName="'Kemitraan'"
                />

                <x-ui.pricing-card 
                    title="Profesional"
                    description="Layanan lengkap untuk persekutuan profesional dengan kebutuhan kompleks."
                    original-price="Rp 7.500.000"
                    final-price="Rp 6.499.000"
                    discount="13%"
                    :features="[
                        'Semua dari Paket KEMITRAAN',
                        'Company Profile + Stempel',
                        'Website Profesional (3 Halaman) + Domain Custom (1 Tahun)',
                        'Pengurusan NIB (Max 10 KBLI)',
                        'Layanan Konsultasi Advokat + Kenotariatan (1 tahun)'
                    ]"
                    :serviceName="'Persekutuan Perdata'"
                    :packageName="'Profesional'"
                />

            </div>
        </div>
    </div>
    
    <x-landing.terms 
        title="Syarat & Ketentuan Persekutuan Perdata"
        description="Persyaratan penting yang perlu disiapkan."
        :sections="[
            [
                'title' => 'Dokumen Pendiri',
                'points' => [
                    'Salinan atau foto KTP masing-masing sekutu/anggota',
                    'Salinan atau foto NPWP masing-masing sekutu/anggota',
                    'Perjanjian Persekutuan Perdata',
                    'Surat Keterangan Domisili Usaha (SKDU)'
                ]
            ],
            [
                'title' => 'Dokumen Tambahan',
                'points' => [
                    'Alamat lengkap tempat kegiatan',
                    'Daftar pengurus/sekutu persekutuan'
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
                        Jawaban atas pertanyaan umum seputar Persekutuan Perdata.
                    </p>
                </div>
                <div class="mt-12 space-y-4">
                    <div tabindex="0" class="collapse collapse-plus border border-base-300 bg-base-100">
                        <div class="collapse-title text-xl font-medium">
                            Apa itu Persekutuan Perdata?
                        </div>
                        <div class="collapse-content">
                            <p>Persekutuan Perdata adalah bentuk badan usaha yang paling dasar, lahir dari perjanjian antara dua orang atau lebih yang setuju untuk memberikan sesuatu (inbreng) ke dalam persekutuan dengan tujuan membagi keuntungan. Ini adalah dasar dari bentuk usaha seperti Firma dan CV.</p>
                        </div>
                    </div>
                    <div tabindex="0" class="collapse collapse-plus border border-base-300 bg-base-100">
                        <div class="collapse-title text-xl font-medium">
                            Apakah Persekutuan Perdata perlu didaftarkan?
                        </div>
                        <div class="collapse-content">
                            <p>Meskipun sah sejak perjanjian disepakati, sangat disarankan untuk membuat akta otentik di hadapan Notaris dan mendaftarkannya ke Kepaniteraan Pengadilan Negeri setempat. Ini memberikan kekuatan hukum dan pengakuan dari pihak ketiga.</p>
                        </div>
                    </div>
                    <div tabindex="0" class="collapse collapse-plus border border-base-300 bg-base-100">
                        <div class="collapse-title text-xl font-medium">
                            Bagaimana tanggung jawab para sekutu?
                        </div>
                        <div class="collapse-content">
                            <p>Pada dasarnya, tanggung jawab para sekutu adalah pribadi untuk keseluruhan utang persekutuan. Artinya, jika persekutuan memiliki utang, maka harta pribadi para sekutu dapat digunakan untuk melunasinya.</p>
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