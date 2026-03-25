<x-layouts.admin-layout>
    <x-slot name="title">Edit Layanan</x-slot>

    <div class="p-6" x-data="{ activeTab: 'detail' }">
        <h1 class="text-2xl font-bold mb-6">Edit Layanan: {{ $servicePage->title }}</h1>

        <div role="tablist" class="tabs tabs-bordered">
            <a role="tab" class="tab" :class="{ 'tab-active': activeTab === 'detail' }" @click.prevent="activeTab = 'detail'">Detail</a>
            <a role="tab" class="tab" :class="{ 'tab-active': activeTab === 'plans' }" @click.prevent="activeTab = 'plans'">Paket Harga</a>
            <a role="tab" class="tab" :class="{ 'tab-active': activeTab === 'faq' }" @click.prevent="activeTab = 'faq'">FAQ</a>
            <a role="tab" class="tab" :class="{ 'tab-active': activeTab === 'requirements' }" @click.prevent="activeTab = 'requirements'">Syarat</a>
        </div>

        <div class="mt-6">
            {{-- Service Page Details Form --}}
            <div x-show="activeTab === 'detail'" class="bg-white shadow-md rounded-lg p-6">
                <form action="{{ route('admin.services.update', $servicePage) }}" method="POST">
                    @csrf
                    @method('PUT')
                    @include('admin.services._form', ['servicePage' => $servicePage, 'parentPages' => $parentPages])
                </form>
            </div>

            {{-- Service Plans Management --}}
            <div x-show="activeTab === 'plans'" class="bg-white shadow-md rounded-lg p-6">
                @include('admin.services.plans._plan-list', ['servicePage' => $servicePage])
            </div>

            {{-- FAQs Management --}}
            <div x-show="activeTab === 'faq'" class="bg-white shadow-md rounded-lg p-6">
                <p>Manajemen FAQ akan ditempatkan di sini.</p>
            </div>

            {{-- Requirements Management --}}
            <div x-show="activeTab === 'requirements'" class="bg-white shadow-md rounded-lg p-6">
                <p>Manajemen Syarat & Ketentuan akan ditempatkan di sini.</p>
            </div>
        </div>
    </div>
</x-layouts.admin-layout> 