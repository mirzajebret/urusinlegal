<x-layouts.admin-layout>
    <x-slot name="title">Manajemen Layanan</x-slot>

    <div class="p-6">
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-2xl font-bold">Daftar Layanan</h1>
            <a href="{{ route('admin.services.create') }}" class="btn btn-primary">
                <x-heroicon-o-plus class="w-5 h-5" />
                Tambah Layanan
            </a>
        </div>

        <div class="bg-white shadow-md rounded-lg overflow-x-auto">
            <table class="table w-full">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Judul</th>
                        <th>Slug</th>
                        <th>Parent</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($servicePages as $servicePage)
                        <tr>
                            <td>{{ $loop->iteration + $servicePages->firstItem() - 1 }}</td>
                            <td>{{ $servicePage->title }}</td>
                            <td>{{ $servicePage->slug }}</td>
                            <td>{{ $servicePage->parent->title ?? '-' }}</td>
                            <td>
                                @if ($servicePage->is_published)
                                    <span class="badge badge-success">Published</span>
                                @else
                                    <span class="badge badge-ghost">Draft</span>
                                @endif
                            </td>
                            <td class="flex gap-2">
                                <a href="{{ route('admin.services.edit', $servicePage) }}" class="btn btn-sm btn-warning">
                                    <x-heroicon-o-pencil class="w-4 h-4" />
                                </a>
                                <form action="{{ route('admin.services.destroy', $servicePage) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus layanan ini?');">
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
                            <td colspan="6" class="text-center py-8">Tidak ada data layanan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="mt-6">
            {{ $servicePages->links() }}
        </div>
    </div>
</x-layouts.admin-layout> 