<x-public-layout>
    {{-- Hero Section --}}
    <div class="bg-base-100 pt-40 pb-20">
        <div class="container mx-auto max-w-7xl px-4 text-center">
            <h1 class="text-4xl font-bold text-primary md:text-5xl">
                Paket Pendirian PT Persekutuan Modal
            </h1>
            <p class="mx-auto mt-4 max-w-3xl text-lg text-base-content/80">
                Bangun fondasi bisnis yang kuat dengan struktur kepemilikan bersama. Pilih paket pendirian PT Persekutuan Modal yang paling sesuai untuk Anda dan mitra.
            </p>
        </div>
    </div>

    {{-- Pricing Section --}}
    <div id="pricing" class="bg-base-200 py-20">
        <div class="container mx-auto max-w-7xl px-4">

            {{-- Important Note --}}
            <div role="alert" class="alert alert-info mb-12 max-w-4xl mx-auto">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" class="stroke-current shrink-0 w-6 h-6"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                <div>
                    <h3 class="font-bold">Catatan Penting Mengenai Modal</h3>
                    <div class="text-xs">Harga paket berikut berlaku untuk pendirian PT dengan modal disetor di bawah Rp 1 Miliar. Untuk modal di atas nilai tersebut, dikenakan biaya tambahan sebesar Rp 1.000.000.</div>
                </div>
            </div>

            <div class="grid grid-cols-1 items-stretch gap-8 lg:grid-cols-3">

                <x-ui.pricing-card 
                    title="Launchpad"
                    description="Paket dasar untuk bisnis baru yang didirikan bersama."
                    original-price="Rp 4.000.000"
                    final-price="Rp 2.999.000"
                    discount="25%"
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
                    :serviceName="'PT Persekutuan Modal'"
                    :packageName="'Launchpad'"
                />


                <x-ui.pricing-card 
                    title="Premium"
                    description="Pilihan paling populer, solusi lengkap untuk pertumbuhan bisnis."
                    original-price="Rp 6.000.000"
                    final-price="Rp 4.899.000"
                    discount="18%"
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
                    :serviceName="'PT Persekutuan Modal'"
                    :packageName="'Premium'"
                />


                <x-ui.pricing-card 
                    title="Enterprise"
                    description="Layanan premium untuk perusahaan yang membutuhkan dukungan komprehensif."
                    original-price="Rp 8.200.000"
                    final-price="Rp 6.999.000"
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
                        'Penerbitan BNRI'
                    ]"
                    :feature_x="[]"
                    :serviceName="'PT Persekutuan Modal'"
                    :packageName="'Enterprise'"
                />


            </div>
        </div>
    </div>
    
    <x-landing.terms 
        title="Syarat & Ketentuan PT Persekutuan Modal"
        description="Persyaratan penting untuk pendirian PT Persekutuan Modal."
        :sections="[
            [
                'title' => 'Persyaratan Dokumen & Pemegang Saham',
                'points' => [
                    'Minimal dua pemegang saham.',
                    'KTP masing-masing pendiri.',
                    'NPWP para pendiri.'
                ]
            ],
            [
                'title' => 'Persyaratan Modal',
                'points' => [
                    'Modal dasar minimal Rp50.000.000.',
                    'Modal disetor minimal 25% dari modal dasar.'
                ]
            ]
        ]"
        note-title="Catatan Penting"
        note-content="Untuk UMKM, modal awal dapat lebih fleksibel sesuai kemampuan. Suami dan istri tanpa Perjanjian Pisah Harta dianggap satu pihak."
    />

    {{-- FAQ & CTA Section --}}
    <div id="faq" class="bg-base-200 py-20">
        <div class="container mx-auto px-4">
            <div class="mx-auto max-w-4xl">
                <div class="text-center">
                    <h2 class="text-4xl font-bold text-primary">Pertanyaan yang Sering Diajukan</h2>
                    <p class="mx-auto mt-4 max-w-2xl text-lg text-base-content/80">
                        Jawaban atas pertanyaan umum seputar pendirian PT Persekutuan Modal.
                    </p>
                </div>
                <div class="mt-12 space-y-4">
                    <div tabindex="0" class="collapse collapse-plus border border-base-300 bg-base-100">
                        <div class="collapse-title text-xl font-medium">
                            Apa bedanya dengan PT Perorangan?
                        </div>
                        <div class="collapse-content">
                            <p>PT Persekutuan Modal didirikan oleh minimal 2 orang (pemegang saham), sedangkan PT Perorangan hanya untuk 1 orang. PT Persekutuan Modal cocok untuk skala bisnis yang lebih besar dan memungkinkan kepemilikan bersama.</p>
                        </div>
                    </div>
                    <div tabindex="0" class="collapse collapse-plus border border-base-300 bg-base-100">
                        <div class="collapse-title text-xl font-medium">
                            Apakah semua pendiri harus datang ke Notaris?
                        </div>
                        <div class="collapse-content">
                            <p>Ya, umumnya semua pendiri (termasuk direktur dan komisaris) perlu hadir untuk menandatangani akta pendirian di hadapan notaris. Namun, kami bisa menyediakan solusi jika ada pihak yang berhalangan hadir.</p>
                        </div>
                    </div>
                    <div tabindex="0" class="collapse collapse-plus border border-base-300 bg-base-100">
                        <div class="collapse-title text-xl font-medium">
                            Berapa lama prosesnya sampai selesai?
                        </div>
                        <div class="collapse-content">
                            <p>Setelah semua dokumen persyaratan kami terima lengkap, estimasi proses pendirian PT Persekutuan Modal adalah sekitar 10-14 hari kerja. Waktu ini bisa bervariasi tergantung kelengkapan data dan proses di instansi terkait.</p>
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