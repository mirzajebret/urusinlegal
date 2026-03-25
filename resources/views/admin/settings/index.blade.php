<x-layouts.admin-layout>
    <x-slot name="title">Pengaturan Situs</x-slot>

    <div class="p-6" x-data="{ activeTab: 'general' }">
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-2xl font-bold">Pengaturan Situs</h1>
            <div class="flex gap-2">
                <a href="{{ route('admin.settings.export') }}" class="btn btn-outline btn-sm">
                    Export Konten
                </a>
                <form action="{{ route('admin.settings.reset') }}" method="POST" class="inline" 
                      onsubmit="return confirm('Apakah Anda yakin ingin mereset semua pengaturan ke default?')">
                    @csrf
                    <button type="submit" class="btn btn-error btn-outline btn-sm">
                        Reset Default
                    </button>
                </form>
            </div>
        </div>

        @if (session('success'))
            <div class="alert alert-success mb-6">
                {{ session('success') }}
            </div>
        @endif

        @if (session('error'))
            <div class="alert alert-error mb-6">
                {{ session('error') }}
            </div>
        @endif

        <div role="tablist" class="tabs tabs-bordered">
            <a role="tab" class="tab" :class="{ 'tab-active': activeTab === 'general' }" @click.prevent="activeTab = 'general'">
                Umum
            </a>
            <a role="tab" class="tab" :class="{ 'tab-active': activeTab === 'appearance' }" @click.prevent="activeTab = 'appearance'">
                Tampilan
            </a>
            <a role="tab" class="tab" :class="{ 'tab-active': activeTab === 'content' }" @click.prevent="activeTab = 'content'">
                Konten
            </a>
            <a role="tab" class="tab" :class="{ 'tab-active': activeTab === 'system' }" @click.prevent="activeTab = 'system'">
                Sistem
            </a>
            <a role="tab" class="tab" :class="{ 'tab-active': activeTab === 'import_export' }" @click.prevent="activeTab = 'import_export'">
                Import/Export
            </a>
        </div>

        <form action="{{ route('admin.settings.update') }}" method="POST" enctype="multipart/form-data" class="mt-6">
            @csrf
            @method('PUT')

            {{-- General Settings Tab --}}
            <div x-show="activeTab === 'general'" class="bg-white shadow-md rounded-lg p-6">
                <h2 class="text-lg font-semibold mb-4">Pengaturan Umum</h2>
                <div class="grid grid-cols-1 gap-6">
                    <div>
                        <label for="site_name" class="label">Nama Situs</label>
                        <input type="text" id="site_name" name="settings[site_name]" 
                               value="{{ old('settings.site_name', \App\Models\Setting::get('site_name', 'Urusin Legal')) }}"
                               class="input input-bordered w-full">
                    </div>

                    <div>
                        <label for="site_description" class="label">Deskripsi Situs</label>
                        <textarea id="site_description" name="settings[site_description]" rows="3"
                                  class="textarea textarea-bordered w-full">{{ old('settings.site_description', \App\Models\Setting::get('site_description', 'Platform layanan hukum terpercaya')) }}</textarea>
                    </div>

                    <div>
                        <label for="site_timezone" class="label">Zona Waktu</label>
                        <select id="site_timezone" name="settings[site_timezone]" class="select select-bordered w-full">
                            @foreach($timezones as $value => $label)
                                <option value="{{ $value }}" @selected(old('settings.site_timezone', \App\Models\Setting::get('site_timezone', 'Asia/Jakarta')) === $value)>
                                    {{ $label }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label for="contact_email" class="label">Email Kontak</label>
                        <input type="email" id="contact_email" name="settings[contact_email]" 
                               value="{{ old('settings.contact_email', \App\Models\Setting::get('contact_email', 'info@urusinlegal.com')) }}"
                               class="input input-bordered w-full">
                    </div>

                    <div>
                        <label for="contact_phone" class="label">Nomor Telepon</label>
                        <input type="text" id="contact_phone" name="settings[contact_phone]" 
                               value="{{ old('settings.contact_phone', \App\Models\Setting::get('contact_phone', '+62 21 1234 5678')) }}"
                               class="input input-bordered w-full">
                    </div>

                    <div>
                        <label for="whatsapp_number" class="label">Nomor WhatsApp</label>
                        <input type="text" id="whatsapp_number" name="settings[whatsapp_number]" 
                               value="{{ old('settings.whatsapp_number', \App\Models\Setting::get('whatsapp_number', '6281234567890')) }}"
                               class="input input-bordered w-full"
                               placeholder="6281234567890">
                        <div class="label">
                            <span class="label-text-alt">Format: 62xxxxxxxxxx (tanpa tanda +)</span>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Appearance Settings Tab --}}
            <div x-show="activeTab === 'appearance'" class="bg-white shadow-md rounded-lg p-6">
                <h2 class="text-lg font-semibold mb-4">Pengaturan Tampilan</h2>
                <div class="grid grid-cols-1 gap-6">
                    <div>
                        <label for="logo" class="label">Logo Situs</label>
                        <input type="file" id="logo" name="logo" accept="image/*" class="file-input file-input-bordered w-full">
                        <div class="label">
                            <span class="label-text-alt">Upload logo baru (SVG/PNG recommended, max 2MB)</span>
                        </div>
                    </div>

                    <div>
                        <label for="favicon" class="label">Favicon</label>
                        <input type="file" id="favicon" name="favicon" accept="image/*" class="file-input file-input-bordered w-full">
                        <div class="label">
                            <span class="label-text-alt">Upload favicon baru (ICO/PNG recommended, 32x32px)</span>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Content Settings Tab --}}
            <div x-show="activeTab === 'content'" class="bg-white shadow-md rounded-lg p-6">
                <h2 class="text-lg font-semibold mb-4">Pengaturan Konten</h2>
                <div class="grid grid-cols-1 gap-6">
                    <div>
                        <label for="posts_per_page" class="label">Artikel per Halaman</label>
                        <input type="number" id="posts_per_page" name="settings[posts_per_page]" min="1" max="50"
                               value="{{ old('settings.posts_per_page', \App\Models\Setting::get('posts_per_page', '10')) }}"
                               class="input input-bordered w-full">
                    </div>
                </div>
            </div>

            {{-- System Settings Tab --}}
            <div x-show="activeTab === 'system'" class="bg-white shadow-md rounded-lg p-6">
                <h2 class="text-lg font-semibold mb-4">Pengaturan Sistem</h2>
                <div class="grid grid-cols-1 gap-6">
                    <div class="form-control">
                        <label class="label cursor-pointer">
                            <span class="label-text">Mode Maintenance</span>
                            <input type="hidden" name="settings[maintenance_mode]" value="0">
                            <input type="checkbox" name="settings[maintenance_mode]" value="1" class="toggle toggle-warning"
                                   @checked(old('settings.maintenance_mode', \App\Models\Setting::get('maintenance_mode', false)))>
                        </label>
                    </div>
                </div>
            </div>

            {{-- Import/Export Tab --}}
            <div x-show="activeTab === 'import_export'" class="bg-white shadow-md rounded-lg p-6">
                <h2 class="text-lg font-semibold mb-4">Import & Export Konten</h2>
                
                <div class="mb-8">
                    <h3 class="text-md font-medium mb-3">Export Konten</h3>
                    <p class="text-sm text-gray-600 mb-4">Download semua kategori dan artikel dalam format JSON.</p>
                    <a href="{{ route('admin.settings.export') }}" class="btn btn-primary">
                        Download Export
                    </a>
                </div>

                <div class="divider"></div>

                <div>
                    <h3 class="text-md font-medium mb-3">Import Konten</h3>
                    <p class="text-sm text-gray-600 mb-4">Upload file JSON untuk mengimpor kategori dan artikel.</p>
                    <div class="alert alert-warning mb-4">
                        <div>
                            <h4 class="font-semibold">Peringatan!</h4>
                            <p class="text-sm">Import akan menimpa data yang sudah ada jika slug sama.</p>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Save Button (shown on all tabs except import/export) --}}
            <div x-show="activeTab !== 'import_export'" class="mt-8 flex justify-end gap-4">
                <button type="submit" class="btn btn-primary">
                    Simpan Pengaturan
                </button>
            </div>
        </form>

        {{-- Import Form (separate form for file upload) --}}
        <form x-show="activeTab === 'import_export'" action="{{ route('admin.settings.import') }}" method="POST" enctype="multipart/form-data" class="mt-4">
            @csrf
            <div class="bg-white shadow-md rounded-lg p-6">
                <div>
                    <label for="import_file" class="label">Pilih File JSON</label>
                    <input type="file" id="import_file" name="import_file" accept=".json" class="file-input file-input-bordered w-full" required>
                </div>
                <div class="mt-4">
                    <button type="submit" class="btn btn-warning">
                        Import Konten
                    </button>
                </div>
            </div>
        </form>
    </div>
</x-layouts.admin-layout> 