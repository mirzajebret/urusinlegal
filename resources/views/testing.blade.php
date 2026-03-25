<x-public-layout>
    <x-slot:seo>
        <x-seo />
    </x-slot:seo>

    {{-- Hero Section --}}
    <div class="bg-base-200 pt-40 pb-20">
        <div class="container mx-auto grid max-w-7xl grid-cols-1 items-center gap-16 px-4 lg:grid-cols-2">
            {{-- Left Column: Text Content --}}
            <div class="text-left">
                {{-- Breadcrumbs --}}
                <div class="breadcrumbs text-sm">
                    <ul>
                        <li><a href="/" wire:navigate>Home</a></li>
                        <li>Layanan</li>
                    </ul>
                </div>

                {{-- Headline --}}
                <h1 class="mt-4 text-4xl font-bold text-primary md:text-5xl">
                    Solusi Legalitas untuk Bisnis Anda
                </h1>

                {{-- Description --}}
                <p class="mt-4 text-lg text-base-content/80">
                    Kami menyediakan berbagai layanan legalitas dan pendampingan hukum dengan proses yang mudah, cepat, dan terpercaya untuk membantu Anda fokus mengembangkan bisnis.
                </p>

                {{-- Badges --}}
                <div class="mt-8 flex flex-wrap gap-3">
                    <div class="badge badge-lg badge-info gap-2 text-info-content">
                        Cepat
                    </div>
                    <div class="badge badge-lg badge-info gap-2 text-info-content">
                        Tepat
                    </div>
                    <div class="badge badge-lg badge-info gap-2 text-info-content">
                        Terpercaya
                    </div>
                    <div class="badge badge-lg badge-info gap-2 text-info-content">
                        Harga Terjangkau
                    </div>
                </div>
            </div>

            {{-- Right Column: Image --}}
            <div class="flex justify-center hidden md:block">
                <img src="https://picsum.photos/seed/servicehero/800/600" alt="Solusi Legalitas untuk Bisnis Anda"
                    class="w-full max-w-lg rounded-lg shadow-xl">
            </div>
        </div>
    </div>

    {{-- Services List Section --}}
    <div id="services" class="bg-base-100 py-12">
        <div class="container mx-auto max-w-7xl px-4">
            <div class="flex flex-col gap-12">
                
                <!--<div class="text-center">-->
                <!--    <h2 class="text-4xl font-bold text-primary">Layanan Kami</h2>-->
                <!--    <p class="mt-4 text-lg text-base-content/70">Bangun reputasi dan kepercayaan bisnis Anda dengan layanan legalitas yang mudah, cepat, dan terpercaya.</p>-->
                <!--</div>-->
                
            <!-- Layanan Legalitas -->
            <section class="py-12">
                <div class="container mx-auto px-4">
                    <h3 class="badge badge-secondary mx-auto block text-primary font-bold text-sm">Layanan Kami</h3>
                    <h2 class="text-3xl md:text-4xl font-bold text-center mt-4 text-primary">LAYANAN LEGALITAS</h2>
                    <p class="text-center text-gray-600 mt-2 max-w-2xl mx-auto">
                        Bangun reputasi dan kepercayaan bisnis Anda dengan layanan legalitas yang mudah, cepat, dan terpercaya.
                    </p>
            
                    <div class="mt-12 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">
                        <x-testing.test-service-card
                            title="Pendirian PT"
                            image="/images/icon-layanan/icon-pt.webp"
                            chatUrl="#"
                            detailUrl="{{ route('services.pt-persekutuan-modal') }}"
                        />
                        <x-testing.test-service-card
                            title="Pendirian CV"
                            image="/images/icon-layanan/icon-cv.webp"
                            chatUrl="#"
                            detailUrl="{{ route('services.cv') }}"
                        />
                        <x-testing.test-service-card
                            title="Pendirian PT Perorangan"
                            image="/images/icon-layanan/icon-ptp.webp"
                            chatUrl="#"
                            detailUrl="{{ route('services.pt-perorangan') }}"
                        />
                        <x-testing.test-service-card
                            title="Pendirian Yayasan"
                            image="/images/icon-layanan/icon-yayasan.webp"
                            chatUrl="#"
                            detailUrl="{{ route('services.yayasan') }}"
                        />
                        <x-testing.test-service-card
                            title="Pendirian Perkumpulan"
                            image="/images/icon-layanan/icon-perkumpulan.webp"
                            chatUrl="#"
                            detailUrl="{{ route('services.perkumpulan') }}"
                        />
                        <x-testing.test-service-card
                            title="Pendirian Firma"
                            image="/images/icon-layanan/icon-firma.webp"
                            chatUrl="#"
                            detailUrl="{{ route('services.firma') }}"
                        />
                    </div>
                    
                </div>
            </section>

            
            <!-- Layanan HaKI -->
            <!--<section class="py-12">-->
            <!--  <div class="container mx-auto px-4">-->
            <!--    <h3 class="badge badge-secondary mx-auto block text-primary font-bold text-sm">Layanan Kami</h3>-->
            <!--    <h2 class="text-3xl md:text-4xl font-bold text-center mt-4 text-primary">LAYANAN HaKI</h2>-->
            <!--    <p class="text-center text-gray-600 mt-2 max-w-2xl mx-auto">Layanan HaKI untuk mendukung kebutuhan bisnis Anda.</p>-->
            <!--    <div class="mt-12 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-2 gap-8">-->
            <!--            <x-testing.test-service-card-->
            <!--                title="Pendaftaran Merek"-->
            <!--                image="https://pluginrepublic.com/wp-content/themes/plugin_republic/assets/images/icons/checkmark.png"-->
            <!--                chatUrl="#"-->
            <!--                detailUrl="#"-->
            <!--            />-->
            <!--            <x-testing.test-service-card-->
            <!--                title="Pencatatan Hak Cipta"-->
            <!--                image="https://pluginrepublic.com/wp-content/themes/plugin_republic/assets/images/icons/checkmark.png"-->
            <!--                chatUrl="#"-->
            <!--                detailUrl="#"-->
            <!--            />-->
            <!--        </div>-->
            <!--  </div>-->
            <!--</section>-->
            
            
            <!-- Layanan Adds On -->
            <section class="py-12">
              <div class="container mx-auto px-4">
                <h3 class="badge badge-secondary mx-auto block text-primary font-bold text-sm">Add-ons</h3>
                <p class="text-center text-gray-600 mt-2 max-w-2xl mx-auto">Layanan tambahan untuk mendukung kebutuhan bisnis Anda.</p>
                <div id="addsOnSection" class="mt-12 grid grid-cols-2 sm:grid-cols-2 lg:grid-cols-4 gap-8">

                        <x-testing.test-addons-card
                            title="Pendaftaran NPWP Badan"
                            image="https://pluginrepublic.com/wp-content/themes/plugin_republic/assets/images/icons/checkmark.png"
                            chatUrl="#"
                            detailUrl="#"
                        />
                        <x-testing.test-addons-card
                            title="Pengurusan NIB/OSS"
                            image="https://pluginrepublic.com/wp-content/themes/plugin_republic/assets/images/icons/checkmark.png"
                            chatUrl="#"
                            detailUrl="#"
                        />
                        <x-testing.test-addons-card
                            title="Pengusaha Kena Pajak (PKP)"
                            image="https://pluginrepublic.com/wp-content/themes/plugin_republic/assets/images/icons/checkmark.png"
                            chatUrl="#"
                            detailUrl="#"
                        />
                        <x-testing.test-addons-card
                            title="Pembubaran Perusahaan"
                            image="https://pluginrepublic.com/wp-content/themes/plugin_republic/assets/images/icons/checkmark.png"
                            chatUrl="#"
                            detailUrl="#"
                        />
                </div>
              </div>
            </section>

        </div> 



    <!-- How It Works Section -->
    <div id="how-it-works" class=" py-20">
        <div class="container mx-auto max-w-7xl px-4">
            <div class="text-center">
                <h2 class="text-4xl font-bold text-primary">Proses Kami</h2>
                <p class="mx-auto mt-4 max-w-2xl text-lg text-base-content/80">
                    Kami membuat prosesnya sederhana dan transparan untuk Anda dalam 4 langkah mudah.
                </p>
            </div>
            <div class="mt-12 flex justify-center">
                <ul class="steps steps-vertical lg:steps-horizontal">
                    <li class="step step-primary">
                        <div class="p-4 text-left lg:text-center">
                            <h3 class="font-bold">Konsultasi</h3>
                            <p class="text-sm text-base-content/80">Diskusikan kebutuhan Anda dengan tim ahli kami.</p>
                        </div>
                    </li>
                    <li class="step">
                        <div class="p-4 text-left lg:text-center">
                            <h3 class="font-bold">Penyiapan Dokumen</h3>
                            <p class="text-sm text-base-content/80">Kami menangani semua dokumen yang diperlukan.</p>
                        </div>
                    </li>
                    <li class="step">
                        <div class="p-4 text-left lg:text-center">
                            <h3 class="font-bold">Proses & Pelaporan</h3>
                            <p class="text-sm text-base-content/80">Kami proses legalitas Anda dan beri laporan rutin.</p>
                        </div>
                    </li>
                    <li class="step">
                        <div class="p-4 text-left lg:text-center">
                            <h3 class="font-bold">Selesai</h3>
                            <p class="text-sm text-base-content/80">Dokumen resmi Anda siap dan diterima.</p>
                        </div>
                    </li>
                </ul>
            </div>
        </div>
    </div>

    <!-- Testimonials Section -->
    <div id="testimonials" class="bg-base-100 py-20">
        <div class="container mx-auto max-w-7xl px-4">
            <div class="mt-12">
                <x-landing.testimonials />
            </div>
        </div>
    </div>

    <!-- FAQ Section -->
    <div id="faq" class="bg-base-200 py-20">
        <div class="container mx-auto max-w-4xl px-4">
            <div class="text-center">
                <h2 class="text-4xl font-bold text-primary">Pertanyaan Umum Pendirian Usaha</h2>
                <p class="mx-auto mt-4 max-w-2xl text-lg text-base-content/80">Jawaban untuk pertanyaan yang paling sering diajukan seputar legalitas usaha.</p>
            </div>
            <div class="mt-12 space-y-4">
                <div tabindex="0" class="collapse collapse-arrow bg-white shadow-sm"><div class="collapse-title py-4 px-6 text-xl font-medium">Berapa lama proses pendirian PT dari awal hingga selesai?</div><div class="collapse-content px-6 pb-4"><p>Rata-rata, proses pendirian PT memakan waktu antara 2 hingga 4 minggu. Waktu ini bisa bervariasi tergantung kelengkapan dokumen awal dari klien dan kecepatan proses verifikasi di instansi pemerintah terkait.</p></div></div>
                <div tabindex="0" class="collapse collapse-arrow bg-white shadow-sm"><div class="collapse-title py-4 px-6 text-xl font-medium">Apa perbedaan mendasar antara PT dan CV?</div><div class="collapse-content px-6 pb-4"><p>Perbedaan utama adalah status hukum dan tanggung jawab. PT (Perseroan Terbatas) adalah badan hukum, artinya ada pemisahan jelas antara harta pribadi pemilik dan harta perusahaan. Sementara CV (Persekutuan Komanditer) bukan badan hukum, dan tanggung jawab sekutu aktif bisa sampai ke harta pribadi.</p></div></div>
                <div tabindex="0" class="collapse collapse-arrow bg-white shadow-sm"><div class="collapse-title py-4 px-6 text-xl font-medium">Apakah saya harus memiliki kantor fisik untuk mendirikan perusahaan?</div><div class="collapse-content px-6 pb-4"><p>Ya, peraturan di Indonesia mewajibkan setiap perusahaan memiliki alamat domisili yang jelas dan berada di zona komersial atau perkantoran. Jika Anda belum memilikinya, kami bisa membantu menyediakan layanan Virtual Office sebagai solusi.</p></div></div>
            </div>
        </div>
    </div>

    {{-- CTA Section --}}
    <div id="cta" class="bg-base-200">
        <div class="container mx-auto max-w-7xl px-4 py-20">
            <x-landing.cta />
        </div>
    </div>
</x-public-layout>
