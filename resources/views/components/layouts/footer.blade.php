<?php

declare(strict_types=1);

?>
<div class="bg-primary text-white">
    <footer class="footer container mx-auto max-w-7xl p-6 md:p-10 grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 md:gap-8">
        <aside class="col-span-1 sm:col-span-2 lg:col-span-1">
            <img src="{{ asset('images/logo/urusin-legal-logo-white.svg') }}" alt="UrusinLegal Logo" class="h-6 w-auto">
            <p class="mt-2 text-sm md:text-base">
                Solusi hukum terpercaya sejak 2024
            </p>
        </aside>
        <nav>
            <h6 class="footer-title opacity-80 text-sm md:text-base">Layanan</h6>
            <a href="{{ route('services.pendirian-perusahaan') }}" class="link link-hover hover:text-secondary text-sm md:text-base" wire:navigate>Pendirian Perusahaan</a>
            <a href="{{ route('services.haki') }}" class="link link-hover hover:text-secondary text-sm md:text-base" wire:navigate>Pendaftaran HAKI</a>
        </nav>
        <nav>
            <h6 class="footer-title opacity-80 text-sm md:text-base">Perusahaan</h6>
            <a href="{{ route('about') }}" class="link link-hover hover:text-secondary text-sm md:text-base" wire:navigate>Tentang Kami</a>
            <a href="#cta" class="link link-hover hover:text-secondary text-sm md:text-base">Kontak</a>
            <a href="#cta" class="link link-hover hover:text-secondary text-sm md:text-base">Karir</a>
        </nav>
        <nav>
            <h6 class="footer-title opacity-80 text-sm md:text-base">Legal</h6>
            <a href="#" class="link link-hover hover:text-secondary text-sm md:text-base">Syarat & Ketentuan</a>
            <a href="#" class="link link-hover hover:text-secondary text-sm md:text-base">Kebijakan Privasi</a>
        </nav>
    </footer>
</div>
<div class="bg-accent">
    <footer class="footer footer-center container mx-auto max-w-7xl p-4 text-white/60">
        <aside>
            <p class="text-xs md:text-sm">© {{ date('Y') }} UrusinLegal. Semua Hak Cipta Dilindungi.</p>
        </aside>
    </footer>
</div> 