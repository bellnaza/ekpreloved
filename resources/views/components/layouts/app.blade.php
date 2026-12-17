<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-pt-24">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="theme-color" content="#933B5B">
    <title>{{ isset($title) ? $title.' · ' : '' }}EK Preloved — Loved once, loved again</title>
    <meta name="description" content="{{ $description ?? 'Preloved clothing for women, men and kids, plus household items. Quality-checked, honestly described, delivered across Malaysia.' }}">
    @php
        // Share previews (WhatsApp, Facebook, Telegram, X). Pages may pass :image, e.g. an item's photo.
        $shareTitle = isset($title) ? $title.' · EK Preloved' : 'EK Preloved — Loved once, loved again';
        $shareText = $description ?? 'Preloved clothing for women, men and kids, plus household items. Quality-checked, honestly described, delivered across Malaysia.';
        $itemPhoto = isset($image) && $image && ! str_ends_with($image, '.svg') ? $image : null; // social apps can't show SVG
        $shareImage = $itemPhoto ?? asset('images/og-image.jpg');
    @endphp
    <link rel="canonical" href="{{ url()->current() }}">
    <meta property="og:site_name" content="EK Preloved">
    <meta property="og:type" content="{{ isset($image) ? 'product' : 'website' }}">
    <meta property="og:title" content="{{ $shareTitle }}">
    <meta property="og:description" content="{{ $shareText }}">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:image" content="{{ $shareImage }}">
    @unless ($itemPhoto)
        <meta property="og:image:width" content="1200">
        <meta property="og:image:height" content="630">
    @endunless
    <meta property="og:image:alt" content="{{ $shareTitle }}">
    <meta property="og:locale" content="en_MY">
    <meta name="twitter:card" content="summary_large_image">
    <link rel="icon" href="{{ asset('favicon.png') }}" type="image/png">
    <link rel="apple-touch-icon" href="{{ asset('apple-touch-icon.png') }}">
    @fonts
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
</head>
<body class="min-h-dvh pb-[calc(4rem+env(safe-area-inset-bottom))] md:pb-0" x-data="{ menuOpen: false, searchOpen: false }" @keydown.escape.window="menuOpen = false; searchOpen = false">
    <a href="#main" class="sr-only focus:not-sr-only focus:fixed focus:left-3 focus:top-3 focus:z-[60] focus:rounded-full focus:bg-white focus:px-4 focus:py-2">Skip to content</a>

    <x-layout.header />
    <x-layout.flash />

    <main id="main">
        {{ $slot }}
    </main>

    <x-layout.footer />
    <x-layout.mobile-tabbar />
    <x-layout.mobile-menu />
    @livewireScripts
</body>
</html>
