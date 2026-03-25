<section class="">
    <div class="container mx-auto px-4">
        <h3 class="badge badge-secondary mx-auto block text-primary font-bold text-sm">Layanan Kami</h3>
        <h2 class="text-3xl md:text-4xl font-bold text-center mt-4 text-primary">Layanan Hak Kekayaan Intelektual (HAKI)</h2>
        <p class="text-center text-gray-600 mt-2 max-w-2xl mx-auto">
            Lindungi aset tak berwujud Anda. Amankan merek, hak cipta, dan inovasi bisnis Anda dengan layanan pendaftaran HAKI yang komprehensif.
        </p>

        <div class="mt-12 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-2 gap-8">
            <x-testing.test-service-card
                title="Pendaftaran Merek"
                image="https://pluginrepublic.com/wp-content/themes/plugin_republic/assets/images/icons/checkmark.png"
                chatUrl="https://wa.me/6285117120611?text=Halo%21+Saya+ingin+berkonsultasi+mengenai+layanan+HaKI+Pendaftaran+Merek"
                detailUrl="{{ route('services.haki') }}"
            />
            <x-testing.test-service-card
                title="Pencatatan Hak Cipta"
                image="https://pluginrepublic.com/wp-content/themes/plugin_republic/assets/images/icons/checkmark.png"
                chatUrl="https://wa.me/6285117120611?text=Halo%21+Saya+ingin+berkonsultasi+mengenai+layanan+HaKI+Pencatatan+Hak+Cipta"
                detailUrl="{{ route('services.haki') }}"
            />
        </div>
        
    </div>
</section>