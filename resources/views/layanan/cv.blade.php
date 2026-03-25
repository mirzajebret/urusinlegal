<x-public-layout>
    {{-- Hero Section --}}
    <div class="bg-base-100 pt-40 pb-20">
        <div class="container mx-auto max-w-7xl px-4 text-center">
            <h1 class="text-4xl font-bold text-primary md:text-5xl">
                Paket Pendirian CV (Persekutuan Komanditer)
            </h1>
            <p class="mx-auto mt-4 max-w-3xl text-lg text-base-content/80">
                Mulai bisnis Anda dengan fleksibilitas dan kemudahan. Pilih paket pendirian CV yang paling sesuai untuk struktur bisnis kemitraan Anda.
            </p>
        </div>
    </div>

    {{-- Pricing Section --}}
    <div id="pricing" class="bg-base-200 py-20">
        <div class="container mx-auto max-w-7xl px-4">
            <div class="grid grid-cols-1 items-stretch gap-8 lg:grid-cols-3">

                <x-ui.pricing-card 
                    title="Ekonomis"
                    description="Paket esensial untuk memulai CV Anda dengan cepat."
                    original-price="Rp 2.500.000"
                    final-price="Rp 1.799.000"
                    discount="28%"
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
                    :serviceName="'CV'"
                    :packageName="'Ekonomis'"
                />

                <x-ui.pricing-card 
                    title="Bisnis"
                    description="Solusi lengkap yang paling banyak dipilih untuk bisnis yang sedang berkembang."
                    original-price="Rp 5.000.000"
                    final-price="Rp 3.899.000"
                    discount="22%"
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
                    :serviceName="'CV'"
                    :packageName="'Bisnis'"
                />

                <x-ui.pricing-card 
                    title="Profesional"
                    description="Layanan komprehensif untuk CV yang siap berekspansi."
                    original-price="Rp 6.500.000"
                    final-price="Rp 5.499.000"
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
                    :serviceName="'CV'"
                    :packageName="'Profesional'"
                />

            </div>
        </div>
    </div>
    
    <x-landing.terms 
        title="Syarat & Ketentuan Pendirian CV"
        description="Persyaratan penting yang perlu disiapkan untuk mendirikan CV."
        :sections="[
            [
                'title' => 'Dokumen Pendiri',
                'points' => [
                    'Salinan atau foto KTP masing-masing pendiri',
                    'Salinan atau foto NPWP masing-masing pendiri'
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
                    'Tidak ada ketentuan modal minimal untuk mendirikan CV.',
                    'Modal ditentukan berdasarkan kesepakatan para pendiri dan dicantumkan dalam akta pendirian.'
                ]
            ]
        ]"
        note-title="Catatan Penting"
        note-content="Pendirian CV yang beranggotakan suami istri harus disertai perjanjian pisah harta. Jika sekutu adalah suami dan istri tanpa Perjanjian Pisah Harta, mereka tetap dianggap satu pihak."
    />

    {{-- FAQ & CTA Section --}}
    <div id="faq" class="bg-base-200 py-20">
        <div class="container mx-auto px-4">
            <div class="mx-auto max-w-4xl">
                <div class="text-center">
                    <h2 class="text-4xl font-bold text-primary">Pertanyaan yang Sering Diajukan</h2>
                    <p class="mx-auto mt-4 max-w-2xl text-lg text-base-content/80">
                        Jawaban atas pertanyaan umum seputar pendirian CV.
                    </p>
                </div>
                <div class="mt-12 space-y-4">
                    <div tabindex="0" class="collapse collapse-plus border border-base-300 bg-base-100">
                        <div class="collapse-title text-xl font-medium">
                            Siapa saja yang bisa mendirikan CV?
                        </div>
                        <div class="collapse-content">
                            <p>CV didirikan oleh minimal dua orang, yang bertindak sebagai Sekutu Aktif (Direktur/Pengurus yang bertanggung jawab penuh) dan Sekutu Pasif (Komanditer/Penyetor Modal yang tanggung jawabnya terbatas pada modal yang disetor).</p>
                        </div>
                    </div>
                    <div tabindex="0" class="collapse collapse-plus border border-base-300 bg-base-100">
                        <div class="collapse-title text-xl font-medium">
                            Apakah CV bisa mengikuti tender pemerintah?
                        </div>
                        <div class="collapse-content">
                            <p>Bisa. Banyak tender pemerintah yang membuka kesempatan untuk CV, terutama untuk proyek skala kecil hingga menengah. Namun, beberapa tender besar mungkin mensyaratkan badan hukum seperti PT.</p>
                        </div>
                    </div>
                    <div tabindex="0" class="collapse collapse-plus border border-base-300 bg-base-100">
                        <div class="collapse-title text-xl font-medium">
                            Apa kelemahan utama dari CV?
                        </div>
                        <div class="collapse-content">
                            <p>Kelemahan utamanya terletak pada tanggung jawab Sekutu Aktif (Direktur) yang tidak terbatas sampai ke harta pribadi. Berbeda dengan PT di mana tanggung jawab pemegang saham terbatas pada modal yang dimiliki.</p>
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