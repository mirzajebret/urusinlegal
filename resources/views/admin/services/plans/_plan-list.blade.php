<div class="flex justify-between items-center mb-6">
    <h2 class="text-xl font-bold">Daftar Paket Harga</h2>
    <a href="{{ route('admin.services.plans.create', $servicePage) }}" class="btn btn-primary">
        <x-heroicon-o-plus class="w-5 h-5" />
        Tambah Paket
    </a>
</div>

<div class="overflow-x-auto">
    <table class="table w-full">
        <thead>
            <tr>
                <th>Nama Paket</th>
                <th>Harga</th>
                <th>Populer</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($servicePage->plans as $plan)
                <tr>
                    <td>{{ $plan->name }}</td>
                    <td>Rp {{ number_format($plan->price, 0, ',', '.') }}</td>
                    <td>
                        @if ($plan->is_popular)
                            <span class="badge badge-success">Ya</span>
                        @else
                            <span class="badge badge-ghost">Tidak</span>
                        @endif
                    </td>
                    <td class="flex gap-2">
                        <a href="{{ route('admin.plans.edit', $plan) }}" class="btn btn-sm btn-warning">
                            <x-heroicon-o-pencil class="w-4 h-4" />
                        </a>
                        <form action="{{ route('admin.plans.destroy', $plan) }}" method="POST" onsubmit="return confirm('Yakin ingin hapus paket ini?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-error">
                                <x-heroicon-o-trash class="w-4 h-4" />
                            </button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="4" class="text-center py-4">Belum ada paket harga untuk layanan ini.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div> 