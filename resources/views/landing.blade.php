<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" data-theme="light">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Urusin Legal') }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased">
    <div class="bg-base-100">
        <x-layouts.landing-header />

       
        
        <div class="hero-section">
            <div class="flex min-h-[100svh] md:h-screen md:min-h-[600px] items-center overflow-hidden pt-20 md:pt-0">
                {{-- Animated Blobs - Hidden on mobile for better performance --}}
                <div class="hidden md:block absolute top-1/4 -left-24 h-[32rem] w-[32rem] animate-blob rounded-full bg-primary/50 opacity-40 blur-3xl filter"></div>
                <div class="hidden md:block animation-delay-2000 absolute top-0 -right-48 h-[32rem] w-[32rem] animate-blob rounded-full bg-secondary/50 opacity-40 blur-3xl filter"></div>
                <div class="hidden md:block animation-delay-4000 absolute bottom-0 left-1/3 -translate-x-1/2 h-[32rem] w-[32rem] animate-blob rounded-full bg-primary/30 opacity-50 blur-3xl filter"></div>
                
                {{-- Mobile Background Gradient --}}
                <div class="md:hidden absolute inset-0 bg-gradient-to-br from-primary/10 via-transparent to-secondary/10"></div>
                
                {{-- Content --}}
                <div class="container relative mx-auto max-w-7xl px-4 py-8 md:py-0">
                    <x-landing.hero />
                </div>
            </div>
        </div>

        <x-banner-idul-fitri />
        {{-- Why Us Section --}}
        <div 
            id="why-us"
            class="relative bg-cover bg-center bg-fixed" 
            style="background-image: url('{{ asset('images/aerial-view-business-team.jpg') }}')"
        >
            <div class="absolute inset-0 bg-primary/95"></div>
            <div class="container relative mx-auto max-w-7xl px-4 py-20">
                <x-landing.why-us />
            </div>
        </div>

        {{-- Services Section --}}
        <div id="services" class="bg-white">
            <div class="container mx-auto max-w-7xl px-4 py-12">
                <x-services.legalitas />
            </div>
        </div>
        
        <div id="services" class="bg-white">
            <div class="container mx-auto max-w-7xl px-4 py-12">
                <x-services.sertifikasi />
            </div>
        </div>
        
        <div id="services" class="bg-white">
            <div class="container mx-auto max-w-7xl px-4 py-12">
                <x-services.haki />
            </div>
        </div>

        {{-- Promo Banner Section --}}
        <div id="promo-banner" class="bg-white">
            <div class="container mx-auto max-w-7xl px-4 py-12">
                <x-landing.promo-banner />
            </div>
        </div>
 

        {{-- Articles Section --}}
        <div id="articles" class="bg-base-200">
            <div class="container mx-auto max-w-7xl px-4 py-12">
                <x-landing.articles />
            </div>
        </div>

        <!--{{-- Testimonials Section --}}-->
        <!--<div id="testimonials" class="bg-white">-->
        <!--    <div class="container mx-auto max-w-7xl px-4 py-12">-->
        <!--        <x-landing.testimonials />-->
        <!--    </div>-->
        <!--</div>-->
        
        {{-- PSE Section --}}
        <div id="pse" class="bg-base-200">
            <div class="container mx-auto max-w-7xl px-4">
                <x-landing.pse />
            </div>
        </div>
        

        {{-- CTA Section --}}
        <div id="cta" class="bg-base-200">
            <div class="container mx-auto max-w-7xl px-4 py-12">
                <x-landing.cta />
            </div>
        </div>
    </div>
    <x-layouts.footer />
</body>
</html> 