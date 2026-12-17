<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Primary Meta Tags -->
    <title>{{ isset($title) ? $title . ' - SuperManga' : 'SuperManga - Read Comic & Manga English SUB Online' }}</title>
    <meta name="title" content="{{ isset($title) ? $title : 'SuperManga - Read Comic & Manga English SUB Online' }}">
    <meta name="description" content="{{ $description ?? 'Read comic, manga, manhwa, and manhua in English with subtitles for free on SuperManga.' }}">
    <meta name="keywords" content="{{ $keywords ?? 'read manga, read comic, supermanga, mangadex english, comic online, manga english sub, read manhwa' }}">
    <meta name="robots" content="index, follow">
    <meta name="language" content="English">
    <meta name="author" content="SuperManga">

    <!-- Canonical URL (Nyegah duplicate content di Google) -->
    <link rel="canonical" href="{{ url()->current() }}">

    <!-- Open Graph / Facebook / WhatsApp / Discord -->
    <meta property="og:type" content="{{ $ogType ?? 'website' }}">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:title" content="{{ isset($title) ? $title . ' - SuperManga' : 'SuperManga - Read Comic Online' }}">
    <meta property="og:description" content="{{ $description ?? 'Read comic, manga, manhwa, and manhua in English with subtitles for free on SuperManga.' }}">
    <meta property="og:image" content="{{ $image ?? asset('images/default-og.jpg') }}">
    <meta property="og:site_name" content="SuperManga">

    <!-- Twitter Card -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:url" content="{{ url()->current() }}">
    <meta name="twitter:title" content="{{ isset($title) ? $title . ' - SuperManga' : 'SuperManga - Read Comic Online' }}">
    <meta name="twitter:description" content="{{ $description ?? 'Read comic, manga, manhwa, and manhua in English with subtitles for free on SuperManga.' }}">
    <meta name="twitter:image" content="{{ $image ?? asset('images/default-og.jpg') }}">

    <!-- Favicon -->
    <link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
</head>
<body class="bg-ba-cream text-ba-text font-secondary antialiased selection:bg-ba-cyan selection:text-white flex flex-col min-h-screen">

    <!-- Navbar Wrapper (Desktop & Mobile) -->
    <header class="sticky top-0 z-50 bg-ba-white/80 backdrop-blur-md border-b border-gray-100 shadow-sm">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16">
                <!-- Logo -->
                <a href="/" wire:navigate class="font-primary text-3xl text-ba-blue tracking-wider">
                    SuperManga
                </a>

                <!-- Desktop Nav & Search -->
                <div class="hidden md:flex items-center space-x-6">
                    <x-nav.desktop />
                    @livewire('search-component')
                </div>

                <!-- Mobile Burger Button -->
                <div class="flex items-center md:hidden">
                    <x-nav.mobile-burger />
                </div>
            </div>
        </div>
    </header>

    <!-- Adsterra Header Placement -->
    <div class="max-w-7xl mx-auto w-full px-4 mt-4">
        <x-ads.adsterra placement="header" />
    </div>

    <!-- Main Content Area -->
    <main class="grow max-w-7xl mx-auto w-full p-4 sm:p-6 lg:p-8">
        {{ $slot }}
    </main>

    <div class="max-w-7xl mx-auto w-full px-4 mt-4">
        <x-ads.adsterra placement="header" />
    </div>

    <!-- Footer -->
    <x-footer />

    @livewireScripts
    <x-ads.adsterra placement="floating" />
</body>
</html>