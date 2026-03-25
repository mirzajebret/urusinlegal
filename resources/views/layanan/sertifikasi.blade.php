<x-public-layout>
    {{-- Hero Section --}}
    <div class="bg-base-200 pt-10 pb-20">
        <div class="container mx-auto grid max-w-7xl grid-cols-1 items-center gap-16 px-4 lg:grid-cols-2">
            {{-- Left Column: Text Content --}}
            <div class="text-left">
                {{-- Breadcrumbs --}}
                <div class="breadcrumbs text-sm">
                    <ul>
                        <li><a href="/" wire:navigate>Beranda</a></li>
                        <li><a href="/layanan" wire:navigate>Layanan</a></li>
                        <li>Izin & Sertifikasi</li>
                    </ul>
                </div>

                {{-- Headline --}}
                <h1 class="mt-4 text-4xl font-bold text-primary md:text-5xl">
                    Layanan Izin & Sertifikasi
                </h1>
                
                {{-- Description --}}
                <p class="mt-4 text-lg text-base-content/80">
                    Percayakan kebutuhan Izin & Sertifikasi Produk Usaha Anda kepada kami.
                </p>
                
                {{-- Badges --}}
                <div class="mt-8 flex flex-wrap gap-3">
                    <div class="badge badge-lg badge-info gap-2 text-info-content rounded-full">Proses Cepat</div>
                    <div class="badge badge-lg badge-info gap-2 text-info-content rounded-full">Aman & Terpercaya</div>
                    <div class="badge badge-lg badge-info gap-2 text-info-content rounded-full">Konsultasi Gratis</div>
                    <div class="badge badge-lg badge-info gap-2 text-info-content rounded-full">Sesuai Peraturan</div>
                </div>
            </div>

            {{-- Right Column: Image --}}
            <div class="flex justify-center">
                <img src="https://placehold.co/400x300/8d99ae/FFFFFF?text=Layanan+Izin+&+Sertifikasi" alt="Izin & Sertifikasi"
                    class="w-full max-w-lg rounded-lg shadow-xl hidden md:block">
            </div>
        </div>
    </div>
            
            <!-- Layanan Sertifikasi -->
            <section class="bg-base-200">
              <div class="container mx-auto px-4">
                <h3 class="badge badge-secondary mx-auto block text-primary font-bold text-sm">Layanan Kami</h3>
                <h2 class="text-3xl md:text-4xl font-bold text-center mt-4 text-primary">LAYANAN SERTIFIKASI</h2>
                <p class="text-center text-gray-600 mt-2 max-w-2xl mx-auto">Kami juga menyediakan layanan sertifikasi untuk mendukung kebutuhan usaha Anda.</p>
                <div class="mt-12 grid grid-cols-2 sm:grid-cols-2 lg:grid-cols-3 gap-8">
                        <x-testing.test-addons-card
                            title="Sertifikasi Halal BPJPH"
                            image="/images/icon-layanan/sertifikasi&izin/Logo-Halal-MUI-150x150.png"
                            chatUrl="https://wa.me/62811234934?text=Halo%21+Saya+ingin+berkonsultasi+mengenai+layanan+Izin+Sertifikasi+Halal+BPJPH"
                            detailUrl="#"
                        />
                        <x-testing.test-addons-card
                            title="Konsultasi Ijin Edar BPOM"
                            image="/images/icon-layanan/sertifikasi&izin/Badan-POM-RI2-150x150.png"
                            chatUrl="https://wa.me/62811234934?text=Halo%21+Saya+ingin+berkonsultasi+mengenai+layanan+Izin+Edar+BPOM"
                            detailUrl="#"
                        />
                        <x-testing.test-addons-card
                            title="Sertifikasi ISO"
                            image="/images/icon-layanan/sertifikasi&izin/Logo-ISO-300x258.png"
                            chatUrl="https://wa.me/62811234934?text=Halo%21+Saya+ingin+berkonsultasi+mengenai+layanan+sertifikasi+ISO"
                            detailUrl="#"
                        />
                        <x-testing.test-addons-card
                            title="Izin Edar KEMENKES"
                            image="/images/icon-layanan/sertifikasi&izin/images.png"
                            chatUrl="https://wa.me/62811234934?text=Halo%21+Saya+ingin+berkonsultasi+mengenai+layanan+Izin+Edar+KEMENKES"
                            detailUrl="#"
                        />
                        <x-testing.test-addons-card
                            title="Contractor Safety Management System"
                            image="/images/icon-layanan/sertifikasi&izin/CSMS-300x281.png"
                            chatUrl="https://wa.me/62811234934?text=Halo%21+Saya+ingin+berkonsultasi+mengenai+layanan+CSMS"
                            detailUrl="#"
                        />
    
                    </div>

        
                  <!-- How It Works Section -->
                <div id="how-it-works" class="bg-base-200 py-20">
                  <div class="container mx-auto max-w-7xl px-4 py-20">
                    <div class="text-center">
                      <h2 class="text-4xl font-bold text-primary">Proses Pengurusan Perizinan & Sertifikasi</h2>
                      <p class="mx-auto mt-4 max-w-2xl text-lg text-base-content/80">
                        Kami memandu Anda melalui setiap tahap pengurusan izin edar, sertifikasi, dan sistem manajemen keselamatan kerja dengan transparan dan efisien.
                      </p>
                    </div>
                    <div class="mt-12 flex justify-center">
                      <ul class="steps steps-vertical lg:steps-horizontal">
                        <li class="step step-primary">
                          <div class="p-4 text-left lg:text-center">
                            <h3 class="font-bold">Konsultasi Awal</h3>
                            <p class="text-sm text-base-content/80">
                              Diskusikan kebutuhan perizinan atau sertifikasi Anda, seperti BPOM, Halal, ISO, Kemenkes, atau CSMS.
                            </p>
                          </div>
                        </li>
                        <li class="step">
                          <div class="p-4 text-left lg:text-center">
                            <h3 class="font-bold">Pengumpulan Dokumen</h3>
                            <p class="text-sm text-base-content/80">
                              Kami membantu memeriksa dan menyiapkan dokumen yang dibutuhkan sesuai standar masing-masing instansi.
                            </p>
                          </div>
                        </li>
                        <li class="step">
                          <div class="p-4 text-left lg:text-center">
                            <h3 class="font-bold">Proses Registrasi</h3>
                            <p class="text-sm text-base-content/80">
                              Pengajuan dilakukan ke instansi terkait, seperti BPOM, LPPOM MUI, Kemenkes, atau lembaga sertifikasi ISO.
                            </p>
                          </div>
                        </li>
                        <li class="step">
                          <div class="p-4 text-left lg:text-center">
                            <h3 class="font-bold">Penerbitan Izin/Sertifikat</h3>
                            <p class="text-sm text-base-content/80">
                              Izin edar, sertifikat halal, sertifikat ISO, atau CSMS resmi diterbitkan dan diserahkan kepada Anda.
                            </p>
                          </div>
                        </li>
                      </ul>
                    </div>
                  </div>
                </div>
                
                <!-- FAQ Section -->
                <div id="faq" class="bg-base-200">
                  <div class="container mx-auto max-w-4xl px-4">
                    <div class="text-center">
                      <h2 class="text-4xl font-bold text-primary">Pertanyaan Umum Perizinan & Sertifikasi</h2>
                      <p class="mx-auto mt-4 max-w-2xl text-lg text-base-content/80">
                        Jawaban atas pertanyaan umum terkait proses izin edar BPOM, sertifikasi halal, ISO, izin edar Kemenkes, dan CSMS.
                      </p>
                    </div>
                    <div class="mt-12 space-y-4">
                      <div tabindex="0" class="collapse collapse-arrow bg-white shadow-sm">
                        <div class="collapse-title py-4 px-6 text-xl font-medium">
                          Berapa lama proses pengurusan izin edar BPOM?
                        </div>
                        <div class="collapse-content px-6 pb-4">
                          <p>
                            Waktu proses bervariasi tergantung kategori produk. Rata-rata memakan waktu 2–6 minggu setelah dokumen lengkap dan biaya administrasi dibayarkan.
                          </p>
                        </div>
                      </div>
                      <div tabindex="0" class="collapse collapse-arrow bg-white shadow-sm">
                        <div class="collapse-title py-4 px-6 text-xl font-medium">
                          Apakah sertifikasi halal berlaku selamanya?
                        </div>
                        <div class="collapse-content px-6 pb-4">
                          <p>
                            Sertifikat halal biasanya berlaku selama 4 tahun, dengan kewajiban perpanjangan atau pembaruan sesuai ketentuan LPPOM MUI.
                          </p>
                        </div>
                      </div>
                      <div tabindex="0" class="collapse collapse-arrow bg-white shadow-sm">
                        <div class="collapse-title py-4 px-6 text-xl font-medium">
                          Apa manfaat memiliki sertifikat ISO bagi perusahaan?
                        </div>
                        <div class="collapse-content px-6 pb-4">
                          <p>
                            Sertifikat ISO meningkatkan kredibilitas, kualitas, dan daya saing perusahaan di tingkat nasional maupun internasional.
                          </p>
                        </div>
                      </div>
                      <div tabindex="0" class="collapse collapse-arrow bg-white shadow-sm">
                        <div class="collapse-title py-4 px-6 text-xl font-medium">
                          Apa saja yang dibutuhkan untuk mendapatkan izin CSMS?
                        </div>
                        <div class="collapse-content px-6 pb-4">
                          <p>
                            CSMS memerlukan dokumen manajemen keselamatan, prosedur kerja, catatan pelatihan K3, dan bukti implementasi sistem keselamatan kerja di perusahaan.
                          </p>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>



    {{-- CTA Section --}}
    <div id="cta" class="bg-base-200 py-20">
        <div class="container mx-auto max-w-7xl px-4 py-10">
            <x-landing.cta />
        </div>
    </div>
</x-public-layout> 