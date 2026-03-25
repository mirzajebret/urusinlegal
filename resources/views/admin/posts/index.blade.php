<x-layouts.admin-layout>
    <div class="w-full">
        <h1 class="text-2xl font-bold">Manajemen Artikel</h1>
        <p class="text-base-content/70">Kelola semua artikel yang akan ditampilkan di halaman blog.</p>
    </div>

    <div class="divider"></div>

    <div class="flex justify-end">
        <a href="{{ route('admin.posts.create') }}" class="btn btn-primary">
            <x-heroicon-o-plus class="h-5 w-5" />
            Tambah Artikel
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
                    <th>Judul</th>
                    <th>Kategori</th>
                    <th>Status</th>
                    <th>Tanggal Publikasi <span class="text-xs opacity-60">({{ $timezone }})</span></th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($posts as $post)
                    <tr>
                        <th>{{ $loop->iteration + $posts->firstItem() - 1 }}</th>
                        <td>{{ $post->title }}</td>
                        <td>{{ $post->category->name ?? 'Tidak ada' }}</td>
                        <td>
                            @if ($post->published_at && $post->published_at->isPast())
                                <span class="badge badge-success">Dipublikasikan</span>
                            @else
                                <span class="badge badge-warning">Draft</span>
                            @endif
                        </td>
                        <td>{{ $post->published_at?->setTimezone($timezone)->isoFormat('D MMMM YYYY, HH:mm') ?? 'Belum diatur' }}</td>
                        <td>
                            <div class="flex items-center gap-2">
                                <a href="{{ route('admin.posts.edit', $post) }}" class="btn btn-sm btn-outline btn-info">
                                    <x-heroicon-o-pencil-square class="h-4 w-4" />
                                </a>
                                <form action="{{ route('admin.posts.destroy', $post) }}" method="POST"
                                    onsubmit="return confirm('Apakah Anda yakin ingin menghapus artikel ini?')">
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
                        <td colspan="6" class="text-center">Belum ada artikel.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">
        {{ $posts->links() }}
    </div>

</x-layouts.admin-layout> 