<x-layouts.admin-layout>
    <div class="w-full">
        <h1 class="text-2xl font-bold">Manajemen Kategori</h1>
        <p class="text-base-content/70">Kelola semua kategori artikel.</p>
    </div>

    <div class="divider"></div>

    <div class="flex justify-end">
        <a href="{{ route('admin.categories.create') }}" class="btn btn-primary">
            <x-heroicon-o-plus class="h-5 w-5" />
            Tambah Kategori
        </a>
    </div>

    @if (session('success'))
        <div role="alert" class="alert alert-success mt-4">
            <x-heroicon-o-check-circle class="h-6 w-6" />
            <span>{{ session('success') }}</span>
        </div>
    @endif

    <div class="mt-4 overflow-x-auto">
        <table class="table table-zebra">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama</th>
                    <th>Slug</th>
                    <th>Jumlah Artikel</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($categories as $category)
                    <tr>
                        <th>{{ $loop->iteration + $categories->firstItem() - 1 }}</th>
                        <td>{{ $category->name }}</td>
                        <td>{{ $category->slug }}</td>
                        <td>{{ $category->posts_count }}</td>
                        <td>
                            <div class="flex items-center gap-2">
                                <a href="{{ route('admin.categories.edit', $category) }}" class="btn btn-sm btn-outline btn-info">
                                    <x-heroicon-o-pencil-square class="h-4 w-4" />
                                </a>
                                <form action="{{ route('admin.categories.destroy', $category) }}" method="POST"
                                    onsubmit="return confirm('Apakah Anda yakin ingin menghapus kategori ini? Menghapus kategori tidak akan menghapus artikel di dalamnya.')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline btn-error">
                                        <x-heroicon-o-trash class="h-4 w-4" />
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center">Belum ada kategori.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">
        {{ $categories->links() }}
    </div>

</x-layouts.admin-layout> 