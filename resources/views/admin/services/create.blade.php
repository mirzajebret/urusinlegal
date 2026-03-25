<x-layouts.admin-layout>
    <x-slot name="title">Tambah Layanan Baru</x-slot>

    <div class="p-6">
        <h1 class="text-2xl font-bold mb-6">Tambah Layanan Baru</h1>

        <div class="bg-white shadow-md rounded-lg p-6">
            <form action="{{ route('admin.services.store') }}" method="POST">
                @csrf
                @include('admin.services._form', ['parentPages' => $servicePages])
            </form>
        </div>
    </div>
</x-layouts.admin-layout> 