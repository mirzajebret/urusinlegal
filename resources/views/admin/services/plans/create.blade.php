<x-layouts.admin-layout>
    <x-slot name="title">Tambah Paket Baru untuk {{ $servicePage->title }}</x-slot>

    <div class="p-6">
        <h1 class="text-2xl font-bold mb-6">Tambah Paket Baru</h1>

        <div class="bg-white shadow-md rounded-lg p-6">
            <form action="{{ route('admin.services.plans.store', $servicePage) }}" method="POST">
                @csrf
                @include('admin.services.plans._plan-form')
            </form>
        </div>
    </div>
</x-layouts.admin-layout> 