<x-public-layout>
    {{-- Hero Section --}}
    <div class="bg-base-100 pt-40 pb-20">
        <div class="container mx-auto max-w-7xl px-4 text-center">
            <h1 class="text-4xl font-bold text-primary md:text-5xl">
                Layanan Hak Kekayaan Intelektual (HAKI)
            </h1>
            <p class="mx-auto mt-4 max-w-3xl text-lg text-base-content/80">
                Lindungi aset tak berwujud Anda. Amankan merek, hak cipta, dan inovasi bisnis Anda dengan layanan pendaftaran HAKI yang komprehensif.
            </p>
        </div>
    </div>

    {{-- Trademark Registration Section --}}
    <div id="trademark-registration" class="bg-base-200 py-20">
        <div class="container mx-auto max-w-7xl px-4">
            <div class="text-center">
                <h2 class="text-4xl font-bold text-primary">Pendaftaran Merek</h2>
                <p class="mx-auto mt-4 max-w-2xl text-lg text-base-content/80">
                    Amankan identitas brand Anda. Merek adalah aset vital yang membedakan produk atau jasa Anda dari kompetitor.
                </p>
            </div>
            <div class="mt-12 flex justify-center">
                <div class="max-w-md w-full">
                    <x-ui.pricing-card 
                        title="Pendaftaran Merek"
                        description="Layanan komprehensif untuk mendaftarkan dan melindungi merek Anda."
                        final-price="Rp 4.999.000"
                        :features="[
                            'Pengecekan Merek Detail',
                            'Pendaftaran 1 Merek di 1 Kelas',
                            'Monitoring Status Pendaftaran',
                            'Sertifikat Digital'
                        ]"
                        highlighted 
                        primary-highlight
                    />
                </div>
            </div>
        </div>
    </div>

    {{-- Copyright Section --}}
    <div id="copyright" class="bg-base-100 py-20">
        <div class="container mx-auto max-w-7xl px-4">
            <div class="text-center">
                <h2 class="text-4xl font-bold text-primary">Pencatatan Hak Cipta</h2>
                <p class="mx-auto mt-4 max-w-2xl text-lg text-base-content/80">
                    Dapatkan bukti kepemilikan atas karya orisinal Anda, mulai dari karya tulis, seni, hingga program komputer.
                </p>
            </div>
            <div class="mt-12 mx-auto grid max-w-4xl grid-cols-1 items-stretch gap-8 md:grid-cols-2">
                <x-ui.pricing-card 
                    title="Hak Cipta Dasar"
                    description="Untuk karya tulis, lagu, seni, dan karya non-software lainnya."
                    final-price="Rp 3.499.000"
                    :features="['Konsultasi Pencatatan', 'Persiapan & Permohonan', 'Monitoring & Sertifikat']"
                />
                <x-ui.pricing-card 
                    title="Hak Cipta Software"
                    description="Perlindungan khusus untuk program komputer dan aplikasi."
                    final-price="Rp 4.499.000"
                    :features="['Semua dari Paket DASAR', 'Analisis Khusus Kode Sumber & Struktur Program']"
                />
            </div>
        </div>
    </div>

    {{-- Other IP Services --}}
    <div id="other-services" class="bg-base-200 py-20">
        <div class="container mx-auto max-w-7xl px-4">
            <div class="text-center">
                <h2 class="text-4xl font-bold text-primary">Layanan HAKI Lainnya</h2>
                <p class="mx-auto mt-4 max-w-2xl text-lg text-base-content/80">
                    Kami juga menyediakan berbagai layanan untuk mengelola dan melindungi aset kekayaan intelektual Anda.
                </p>
            </div>
            <div class="mt-12 grid grid-cols-1 gap-12 lg:grid-cols-2">
                {{-- Left Column: Brand Management --}}
                <div class="rounded-lg bg-base-100 p-8 shadow">
                    <h3 class="text-2xl font-bold text-primary">Manajemen Aset Merek Anda</h3>
                    <ul class="mt-6 space-y-4">
                        <li class="flex justify-between border-b border-base-200 pb-3"><span>Perpanjangan Merek (Sebelum Expired)</span> <span class="font-semibold">Mulai dari Rp 4.999.000</span></li>
                        <li class="flex justify-between border-b border-base-200 pb-3"><span>Perpanjangan Merek (Setelah Expired)</span> <span class="font-semibold">Mulai dari Rp 5.999.000</span></li>
                        <li class="flex justify-between border-b border-base-200 pb-3"><span>Pengalihan Hak Merek</span> <span class="font-semibold">Mulai dari Rp 3.999.000</span></li>
                        <li class="flex justify-between border-b border-base-200 pb-3"><span>Perubahan Data Merek</span> <span class="font-semibold">Mulai dari Rp 2.999.000</span></li>
                        <li class="flex justify-between"><span>Pengecekan Merek Detail</span> <span class="font-semibold">Rp 499.000</span></li>
                    </ul>
                </div>
                {{-- Right Column: Advanced IP --}}
                <div class="rounded-lg bg-base-100 p-8 shadow">
                    <h3 class="text-2xl font-bold text-primary">Proteksi Kekayaan Intelektual Lanjutan</h3>
                    <ul class="mt-6 space-y-4">
                        <li class="flex justify-between border-b border-base-200 pb-3"><span>Pendaftaran Hak Paten</span> <span class="font-semibold">Rp 5.999.000</span></li>
                        <li class="flex justify-between border-b border-base-200 pb-3"><span>Pendaftaran Desain Industri</span> <span class="font-semibold">Rp 4.999.000 / desain</span></li>
                        <li class="flex justify-between"><span>Pendaftaran Rahasia Dagang</span> <span class="font-semibold">Rp 4.999.000</span></li>
                    </ul>
                </div>
            </div>
        </div>
    </div>

    {{-- FAQ Section --}}
    <div id="faq" class="bg-base-100 py-20">
        <div class="container mx-auto px-4">
            <div class="mx-auto max-w-4xl">
                <div class="text-center">
                    <h2 class="text-4xl font-bold text-primary">Pertanyaan yang Sering Diajukan</h2>
                    <p class="mx-auto mt-4 max-w-2xl text-lg text-base-content/80">
                        Jawaban atas pertanyaan umum seputar Hak Kekayaan Intelektual.
                    </p>
                </div>
                <div class="mt-12 space-y-4">
                    <div tabindex="0" class="collapse collapse-plus border border-base-300 bg-base-100">
                        <div class="collapse-title text-xl font-medium">
                            Apa bedanya Merek, Hak Cipta, dan Paten?
                        </div>
                        <div class="collapse-content">
                            <p>Secara sederhana: <br>
                            - <strong>Merek</strong> melindungi nama, logo, atau simbol yang mengidentifikasi produk/jasa Anda. <br>
                            - <strong>Hak Cipta</strong> melindungi karya orisinal seperti tulisan, musik, seni, atau software. <br>
                            - <strong>Paten</strong> melindungi penemuan baru yang memiliki solusi teknis terhadap suatu masalah.</p>
                        </div>
                    </div>
                    <div tabindex="0" class="collapse collapse-plus border border-base-300 bg-base-100">
                        <div class="collapse-title text-xl font-medium">
                            Berapa lama proses pendaftaran merek sampai selesai?
                        </div>
                        <div class="collapse-content">
                            <p>Proses pendaftaran merek di Indonesia bisa memakan waktu yang cukup bervariasi, umumnya antara 12 hingga 24 bulan dari pengajuan hingga sertifikat terbit, dengan asumsi tidak ada keberatan dari pihak lain atau permintaan perbaikan dari pemeriksa.</p>
                        </div>
                    </div>
                    <div tabindex="0" class="collapse collapse-plus border border-base-300 bg-base-100">
                        <div class="collapse-title text-xl font-medium">
                            Apa yang dimaksud dengan "Garansi Uang Kembali Jika Ditolak*"?
                        </div>
                        <div class="collapse-content">
                            <p>Garansi ini berlaku jika permohonan pendaftaran merek Anda ditolak secara substantif oleh DJKI (misalnya karena dianggap mirip dengan merek lain yang sudah terdaftar), bukan karena kesalahan administratif atau kelalaian dari pihak Anda dalam memberikan data. Tim kami akan menjelaskan syarat dan ketentuan lengkapnya saat konsultasi.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

     {{-- CTA Section --}}
    <div class="bg-base-100">
        <div class="container mx-auto max-w-7xl px-4 py-20">
            <x-landing.cta />
        </div>
    </div>
</x-public-layout> 