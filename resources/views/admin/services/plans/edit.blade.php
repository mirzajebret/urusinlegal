<x-layouts.admin-layout>
    <x-slot name="title">Edit Paket: {{ $plan->name }}</x-slot>

    <div class="p-6">
        <h1 class="text-2xl font-bold mb-6">Edit Paket</h1>

        <div class="bg-white shadow-md rounded-lg p-6">
            <form action="{{ route('admin.plans.update', $plan) }}" method="POST">
                @csrf
                @method('PUT')
                @include('admin.services.plans._plan-form', ['plan' => $plan])
            </form>
        </div>
    </div>
</x-layouts.admin-layout> 