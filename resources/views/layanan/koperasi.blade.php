<x-public-layout>
    {{-- Hero Section --}}
    <div class="bg-base-100 pt-40 pb-20">
        <div class="container mx-auto max-w-7xl px-4 text-center">
            <h1 class="text-4xl font-bold text-primary md:text-5xl">
                Paket Pendirian Yayasan
            </h1>
            <p class="mx-auto mt-4 max-w-3xl text-lg text-base-content/80">
                Wujudkan misi sosial, keagamaan, atau kemanusiaan Anda dengan badan hukum yang tepat. Pilih paket pendirian Yayasan untuk memulai gerakan Anda.
            </p>
        </div>
    </div>

    {{-- Pricing Section --}}
    <div id="pricing" class="bg-base-200 py-20">
        <div class="container mx-auto max-w-7xl px-4">
            <div class="grid grid-cols-1 items-stretch gap-8 lg:grid-cols-3">

                <x-ui.pricing-card 
                    title="Inisiasi"
                    description="Paket dasar untuk melegalkan dan mendaftarkan yayasan Anda."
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
                    :serviceName="'Yayasan'"
                    :packageName="'Inisiasi'"
                />
                
                <x-ui.pricing-card 
                    title="Amanah"
                    description="Solusi lengkap untuk yayasan yang membutuhkan perizinan operasional."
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
                    highlight-badge-text="Paling Populer"
                    :serviceName="'Yayasan'"
                    :packageName="'Amanah'"
                />
                
                <x-ui.pricing-card 
                    title="Berdampak"
                    description="Layanan premium untuk yayasan yang ingin memaksimalkan jangkauan dan dampak."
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
                    :serviceName="'Yayasan'"
                    :packageName="'Berdampak'"
                />



            </div>
        </div>
    </div>
    
    <x-landing.terms 
        title="Syarat & Ketentuan Pendirian Yayasan"
        description="Persyaratan penting yang perlu disiapkan."
        :sections="[
            [
                'title' => 'Dokumen Pendiri',
                'points' => [
                    'Salinan atau foto KTP masing-masing pendiri',
                    'Salinan atau foto NPWP masing-masing pendiri',
                    'Anggaran Dasar Yayasan (AD Yayasan)',
                    'Surat Keterangan Domisili Yayasan'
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
                        Jawaban atas pertanyaan umum seputar pendirian Yayasan.
                    </p>
                </div>
                <div class="mt-12 space-y-4">
                    <div tabindex="0" class="collapse collapse-plus border border-base-300 bg-base-100">
                        <div class="collapse-title text-xl font-medium">
                            Apa tujuan utama didirikannya Yayasan?
                        </div>
                        <div class="collapse-content">
                            <p>Yayasan adalah badan hukum yang didirikan untuk mencapai tujuan nirlaba (non-profit) di bidang sosial, keagamaan, dan kemanusiaan. Yayasan tidak boleh digunakan untuk mencari keuntungan bagi pendiri atau pengurusnya.</p>
                        </div>
                    </div>
                    <div tabindex="0" class="collapse collapse-plus border border-base-300 bg-base-100">
                        <div class="collapse-title text-xl font-medium">
                            Berapa jumlah minimal pendiri Yayasan?
                        </div>
                        <div class="collapse-content">
                            <p>Yayasan didirikan oleh satu orang atau lebih dengan memisahkan sebagian harta kekayaan pendirinya sebagai kekayaan awal.</p>
                        </div>
                    </div>
                    <div tabindex="0" class="collapse collapse-plus border border-base-300 bg-base-100">
                        <div class="collapse-title text-xl font-medium">
                            Bisakah Yayasan memiliki unit usaha?
                        </div>
                        <div class="collapse-content">
                            <p>Ya, Yayasan dapat mendirikan badan usaha (seperti PT atau CV) yang kegiatannya sesuai dengan maksud dan tujuannya. Namun, seluruh keuntungan dari badan usaha tersebut harus digunakan untuk mendukung kegiatan sosial, keagamaan, atau kemanusiaan Yayasan, bukan untuk dibagikan kepada pendiri atau pengurus.</p>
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