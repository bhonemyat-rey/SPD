<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="bg-[#111111] text-[#F5F5F0]">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#111111">

    @php
        $seo = $siteSeo ?? [];
        $profile = $siteProfile ?? [];
        $defaultSiteTitle = $seo['default_title'] ?? ($profile['title'] ?? 'Full-stack Web Developer');
        $pageTitle = trim((string) ($title ?? ''));
        $fullTitle = $pageTitle !== '' && $pageTitle !== $defaultSiteTitle
            ? $pageTitle.' — '.$defaultSiteTitle
            : $defaultSiteTitle;

        $metaDescription = trim((string) ($description ?? ($seo['default_description'] ?? 'Full-stack Web Developer portfolio.')));
        $metaKeywords = $seo['default_keywords'] ?? null;
        $ogTitle = trim((string) ($ogTitle ?? ($seo['og_title'] ?? $fullTitle)));
        $ogDescription = trim((string) ($ogDescription ?? ($seo['og_description'] ?? $metaDescription)));
        $ogType = $ogType ?? 'website';
        $ogImage = $ogImage ?? ($seo['og_image_url'] ?? null);
        $faviconUrl = $seo['favicon_url'] ?? asset('favicon.svg');
        $canonicalUrl = url()->current();
    @endphp

    <title>{{ $fullTitle }}</title>
    <meta name="description" content="{{ $metaDescription }}">
    @if (is_string($metaKeywords) && $metaKeywords !== '')
        <meta name="keywords" content="{{ $metaKeywords }}">
    @endif
    <link rel="canonical" href="{{ $canonicalUrl }}">
    <link rel="icon" href="{{ $faviconUrl }}">

    <!-- Open Graph -->
    <meta property="og:site_name" content="{{ $defaultSiteTitle }}">
    <meta property="og:title" content="{{ $ogTitle }}">
    <meta property="og:description" content="{{ $ogDescription }}">
    <meta property="og:type" content="{{ $ogType }}">
    <meta property="og:url" content="{{ $canonicalUrl }}">
    @if (is_string($ogImage) && $ogImage !== '')
        <meta property="og:image" content="{{ str_starts_with($ogImage, 'http') ? $ogImage : asset($ogImage) }}">
    @endif

    <!-- Twitter / Summary Card -->
    <meta name="twitter:card" content="{{ is_string($ogImage) && $ogImage !== '' ? 'summary_large_image' : 'summary' }}">
    <meta name="twitter:title" content="{{ $ogTitle }}">
    <meta name="twitter:description" content="{{ $ogDescription }}">

    @fonts

    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @endif

    @stack('head')
</head>
<body class="bg-[#111111] text-[#F5F5F0] antialiased selection:bg-[#C6FF4D] selection:text-[#111111]">
    <a
        href="#main-content"
        class="sr-only focus:not-sr-only focus:fixed focus:top-4 focus:left-4 focus:z-[100] focus:bg-[#C6FF4D] focus:px-4 focus:py-2 focus:text-sm focus:font-semibold focus:text-[#111111]"
    >
        Skip to main content
    </a>

    <!-- Subtle grain texture layer -->
    <div aria-hidden="true" class="grain-overlay pointer-events-none fixed inset-0 z-0 opacity-45"></div>

    <!-- Custom desktop pointer ring (hidden on touch/reduced-motion) -->
    <div id="custom-cursor" aria-hidden="true" class="custom-cursor"></div>

    <div class="relative z-10 flex min-h-screen flex-col">
        <x-navbar />

        <main id="main-content" data-page-transition class="flex-1 pt-[4.5rem]">
            @yield('content')
        </main>

        <x-footer />
    </div>

    @stack('scripts')
</body>
</html>
