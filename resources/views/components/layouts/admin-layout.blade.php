<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" data-theme="light">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Laravel') }} - Admin</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('styles')
</head>
<body class="font-sans antialiased">
    <div class="drawer lg:drawer-open">
        <input id="my-drawer-2" type="checkbox" class="drawer-toggle" />
        <div class="drawer-content flex flex-col bg-base-100">
            <!-- Page content here -->
            <div class="p-4 lg:hidden">
                <label for="my-drawer-2" class="btn btn-primary drawer-button">Buka Menu</label>
            </div>
            <main class="flex-1 p-6">
                {{ $slot }}
            </main>
        </div>
        <div class="drawer-side">
            <label for="my-drawer-2" aria-label="close sidebar" class="drawer-overlay"></label>

            <div class="p-4 w-64 min-h-full bg-base-200 text-base-content">
                <!-- Sidebar content here -->
                <a href="{{ route('admin.dashboard') }}" class="btn btn-ghost text-xl normal-case">
                    <x-application-logo class="h-8 w-auto" />
                    <span>Admin</span>
                </a>

                <div class="divider"></div>

                <ul class="menu">
                    <li><a href="{{ route('admin.dashboard') }}" @class(['active' => request()->routeIs('admin.dashboard')])>
                            <x-heroicon-o-home class="w-5 h-5" />
                            Dashboard
                        </a></li>

                    <li class="menu-title"><span>Manajemen Konten</span></li>
                    <li>
                        <details @if(request()->routeIs('admin.posts.*') || request()->routeIs('admin.categories.*')) open @endif>
                            <summary @class(['active' => request()->routeIs('admin.posts.*') || request()->routeIs('admin.categories.*')])>
                                <x-heroicon-o-pencil-square class="w-5 h-5" />
                                Blog
                            </summary>
                            <ul>
                                <li><a @class(['active' => request()->routeIs('admin.posts.*')]) href="{{ route('admin.posts.index') }}">Artikel</a></li>
                                <li><a @class(['active' => request()->routeIs('admin.categories.*')]) href="{{ route('admin.categories.index') }}">Kategori</a></li>
                            </ul>
                        </details>
                    </li>
                    {{--
                    <li>
                        <a href="{{ route('admin.services.index') }}" @class(['active' => request()->routeIs('admin.services.*')])>
                            <x-heroicon-o-archive-box class="w-5 h-5" />
                            Layanan
                        </a>
                    </li>
                    --}}
                    <li>
                        <details @if(request()->routeIs('admin.testimonials.*')) open @endif>
                            <summary @class(['active' => request()->routeIs('admin.testimonials.*')])>
                                <x-heroicon-o-cog-6-tooth class="w-5 h-5" />
                                Halaman
                            </summary>
                            <ul>
                                <li><a @class(['active' => request()->routeIs('admin.testimonials.*')]) href="#">Testimoni</a></li>
                            </ul>
                        </details>
                    </li>

                    <li class="menu-title"><span>Manajemen Situs</span></li>

                    <li><a href="{{ route('admin.users.index') }}" @class(['active' => request()->routeIs('admin.users.*')])>
                            <x-heroicon-o-users class="w-5 h-5" />
                            Pengguna
                        </a></li>

                    <li><a href="{{ route('admin.settings.index') }}" @class(['active' => request()->routeIs('admin.settings.*')])>
                            <x-heroicon-o-cog-6-tooth class="w-5 h-5" />
                            Pengaturan
                        </a></li>

                    <div class="divider"></div>

                    <li>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <a href="{{ route('logout') }}"
                                onclick="event.preventDefault(); this.closest('form').submit();">
                                <x-heroicon-o-arrow-left-on-rectangle class="w-5 h-5" />
                                Logout
                            </a>
                        </form>
                    </li>
                </ul>
            </div>
        </div>
    </div>
    @stack('scripts')
</body>
</html>