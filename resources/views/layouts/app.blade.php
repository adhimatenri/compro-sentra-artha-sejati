<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    {{-- SEO Meta Tags --}}
    <title>@yield('title', 'CV Sentra Artha Sejati — Mitra Pengadaan Barang & Jasa B2B')</title>
    <meta name="description" content="@yield('meta_description', 'CV Sentra Artha Sejati adalah perusahaan pengadaan barang dan jasa (general supplier) B2B terpercaya dengan layanan cepat, legalitas lengkap, dan harga kompetitif.')">
    <meta name="keywords" content="@yield('meta_keywords', 'pengadaan barang dan jasa, general supplier, vendor B2B, CV Sentra Artha Sejati, pengadaan alat kantor, pengadaan IT')">
    <meta name="robots" content="index, follow">
    <link rel="canonical" href="{{ url()->current() }}">

    {{-- Open Graph / Social Sharing --}}
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="CV Sentra Artha Sejati">
    <meta property="og:title" content="@yield('title', 'CV Sentra Artha Sejati — Mitra Pengadaan Barang & Jasa B2B')">
    <meta property="og:description" content="@yield('meta_description', 'Solusi pengadaan barang dan jasa terpadu, tepat waktu, dan transparan untuk mendukung operasional bisnis Anda.')">
    <meta property="og:url" content="{{ url()->current() }}">

    {{-- Google Fonts: Plus Jakarta Sans & Inter --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet">

    {{-- Vite Assets --}}
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    {{-- Alpine.js untuk Interaksi Menu Mobile --}}
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
</head>
<body class="bg-white text-slate-800 font-sans antialiased flex flex-col min-h-screen overflow-x-hidden selection:bg-brand-gold selection:text-white">
    {{-- Global Sticky Navbar --}}
    <x-navbar />

    {{-- Main Page Content --}}
    <main class="flex-grow">
        @yield('content')
    </main>

    {{-- Global Corporate Footer --}}
    <x-footer />

</body>
</html>