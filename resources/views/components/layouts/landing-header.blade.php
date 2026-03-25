<?php

declare(strict_types=1);

?>
<header
    x-data="{ atTop: true, open: false }"
    @scroll.window="atTop = (window.scrollY < 50)"
    :class="{ 'bg-white shadow-md': !atTop, 'bg-transparent': atTop }"
    class="fixed top-0 left-0 right-0 z-50 transition-all duration-300"
>
    <div class="container mx-auto max-w-7xl px-4">
        <div class="flex h-20 items-center justify-between">
            {{-- Logo --}}
            <a href="{{ route('landing') }}" class="flex items-center space-x-2" :class="!atTop ? 'text-primary' : 'text-white'">
                <x-application-logo
                    class="h-8 w-auto"
                />
            </a>

            {{-- Desktop Navigation --}}
            <nav class="hidden items-center space-x-8 md:flex">
                <a href="#why-us" :class="!atTop ? 'text-gray-700 hover:text-primary' : 'text-primary hover:text-gray-200'" class="font-medium transition-colors">Keunggulan</a>
                <a href="{{ route('services.index') }}" :class="!atTop ? 'text-gray-700 hover:text-primary' : 'text-primary hover:text-gray-200'" class="font-medium transition-colors">Layanan</a>
                <a href="{{ route('posts.index') }}" :class="!atTop ? 'text-gray-700 hover:text-primary' : 'text-primary hover:text-gray-200'" class="font-medium transition-colors" wire:navigate>Artikel</a>
                <a href="#testimonials" :class="!atTop ? 'text-gray-700 hover:text-primary' : 'text-primary hover:text-gray-200'" class="font-medium transition-colors">Testimoni</a>
                <a href="{{ route('about') }}" :class="!atTop ? 'text-gray-700 hover:text-primary' : 'text-primary hover:text-gray-200'" class="font-medium transition-colors">Tentang Kami</a>
            </nav>

            {{-- Action Button --}}
            <div class="hidden items-center space-x-4 md:flex">
                <a href="{{ \App\Helpers\WhatsAppHelper::generateConsultationUrl() }}" 
                   target="_blank" 
                   rel="noopener noreferrer"
                   class="btn btn-primary gap-2">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.890-5.335 11.893-11.893A11.821 11.821 0 0020.885 3.487"/>
                    </svg>
                    Konsultasi Sekarang
                </a>
            </div>

            {{-- Mobile Menu Button --}}
            <div class="flex items-center md:hidden">
                <button @click="open = !open" :class="!atTop ? 'text-gray-700 hover:text-primary' : 'text-white hover:text-gray-200'" class="p-2 focus:outline-none transition-colors">
                    <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                        <path :class="{'hidden': open, 'inline-flex': !open }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16m-7 6h7" />
                        <path :class="{'hidden': !open, 'inline-flex': open }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    {{-- Mobile Menu --}}
    <div x-show="open" class="absolute top-full left-0 right-0 md:hidden bg-white shadow-lg border-t border-gray-200" x-cloak>
        <div class="px-2 pt-2 pb-3 sm:px-3">
            <a href="#why-us" @click="open = false" class="block rounded-md px-3 py-2 text-base font-medium text-gray-700 hover:bg-gray-50 hover:text-primary">Keunggulan</a>
            <a href="{{ route('services.index') }}" @click="open = false" class="block rounded-md px-3 py-2 text-base font-medium text-gray-700 hover:bg-gray-50 hover:text-primary" wire:navigate>Layanan</a>
            <a href="{{ route('posts.index') }}" @click="open = false" class="block rounded-md px-3 py-2 text-base font-medium text-gray-700 hover:bg-gray-50 hover:text-primary" wire:navigate>Artikel</a>
            <a href="#testimonials" @click="open = false" class="block rounded-md px-3 py-2 text-base font-medium text-gray-700 hover:bg-gray-50 hover:text-primary">Testimoni</a>
            <a href="{{ route('about') }}" @click="open = false" class="block rounded-md px-3 py-2 text-base font-medium text-gray-700 hover:bg-gray-50 hover:text-primary" wire:navigate>Tentang Kami</a>
        </div>
        <div class="border-t border-gray-200 pt-4 pb-3">
            <div class="flex flex-col space-y-2 px-4">
                <a href="{{ \App\Helpers\WhatsAppHelper::generateConsultationUrl() }}" 
                   target="_blank" 
                   rel="noopener noreferrer"
                   @click="open = false" 
                   class="btn btn-primary gap-2">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.890-5.335 11.893-11.893A11.821 11.821 0 0020.885 3.487"/>
                    </svg>
                    Konsultasi Sekarang
                </a>
            </div>
        </div>
    </div>
</header> 