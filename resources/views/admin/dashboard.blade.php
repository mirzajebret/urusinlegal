<x-layouts.admin-layout>
    <div class="px-4 sm:px-6 lg:px-8 py-8 w-full max-w-9xl mx-auto">

        <!-- Page header -->
        <div class="mb-8">
            <h1 class="text-2xl md:text-3xl text-slate-800 font-bold">Selamat Datang, {{ Auth::user()->name }}! 👋</h1>
        </div>

        <!-- Stats cards -->
        <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-6">

            <!-- Total Pengguna -->
            <div class="stat bg-white shadow">
                <div class="stat-figure text-primary">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                        class="inline-block w-8 h-8 stroke-current">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z">
                        </path>
                    </svg>
                </div>
                <div class="stat-title">Total Pengguna</div>
                <div class="stat-value text-primary">{{ $userCount }}</div>
                <div class="stat-desc">Pengguna terdaftar</div>
            </div>

            <!-- Total Postingan -->
            <div class="stat bg-white shadow">
                <div class="stat-figure text-secondary">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                        class="inline-block w-8 h-8 stroke-current">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z">
                        </path>
                    </svg>
                </div>
                <div class="stat-title">Total Postingan</div>
                <div class="stat-value text-secondary">{{ $postCount }}</div>
                <div class="stat-desc">Artikel yang dipublikasikan</div>
            </div>

            <!-- Total Kategori -->
            <div class="stat bg-white shadow">
                <div class="stat-figure text-accent">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                        class="inline-block w-8 h-8 stroke-current">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M5 8h14M5 8a2 2 0 110-4h14a2 2 0 110 4M5 8v10a2 2 0 002 2h10a2 2 0 002-2V8m-9 4h4"></path>
                    </svg>
                </div>
                <div class="stat-title">Total Kategori</div>
                <div class="stat-value text-accent">{{ $categoryCount }}</div>
                <div class="stat-desc">Kategori postingan</div>
            </div>

        </div>

        <!-- Recent Posts Table -->
        <div class="mt-8">
            <div class="card bg-base-100 shadow">
                <div class="card-body">
                    <h2 class="card-title">Postingan Terbaru</h2>
                    <div class="overflow-x-auto">
                        <table class="table">
                            <!-- head -->
                            <thead>
                                <tr>
                                    <th>Judul</th>
                                    <th>Kategori</th>
                                    <th>Tanggal Dibuat</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($recentPosts as $post)
                                    <tr>
                                        <td>
                                            <a href="#" class="link link-hover">{{ Str::limit($post->title, 50) }}</a>
                                        </td>
                                        <td>
                                            <div class="badge badge-ghost">{{ $post->category?->name ?? 'N/A' }}</div>
                                        </td>
                                        <td>{{ $post->created_at->format('d M Y') }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="3" class="text-center">Belum ada postingan.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

    </div>
</x-layouts.admin-layout> 