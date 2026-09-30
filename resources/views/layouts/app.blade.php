{{--
    Layout publik. Setiap halaman mengisi:
    - @section('title', '...')        judul tab (otomatis ditambah nama lab)
    - @section('full_title', '...')   opsional, judul tab utuh tanpa tambahan
    - @section('description', '...')  meta description
    - @section('content')             isi halaman
    - @section('plain_background')    opsional, matikan latar grid
    - @section('canonical', url)      opsional, default URL tanpa query string
    - @section('og_image', url)       opsional, default public/images/og-default.jpg
    - @section('og_type', 'article')  opsional, default website
    - @section('robots', '...')       opsional, mis. "noindex" (halaman error)
--}}
<!DOCTYPE html>
<html lang="id">
<head>
    @include('partials.head-common')
    @php
        // Isi @section inline sudah di-escape oleh Blade, jadi aman dicetak mentah.
        $pageTitle = View::hasSection('full_title')
            ? View::getSection('full_title')
            : (View::hasSection('title') ? View::getSection('title').' · ' : '').e(config('lab.name'));
        $pageDescription = View::hasSection('description')
            ? View::getSection('description')
            : e('Laboratorium Information Retrieval, Institut Teknologi PLN.');
    @endphp
    <title>{!! $pageTitle !!}</title>
    <meta name="description" content="{!! $pageDescription !!}">
    @if (View::hasSection('robots'))
        <meta name="robots" content="@yield('robots')">
    @else
        <link rel="canonical" href="@yield('canonical', url()->current())">
    @endif

    <meta property="og:site_name" content="{{ config('lab.name') }}">
    <meta property="og:locale" content="id_ID">
    <meta property="og:type" content="@yield('og_type', 'website')">
    <meta property="og:title" content="{!! $pageTitle !!}">
    <meta property="og:description" content="{!! $pageDescription !!}">
    <meta property="og:url" content="@yield('canonical', url()->current())">
    <meta property="og:image" content="@yield('og_image', asset('images/og-default.jpg'))">
    <meta name="twitter:card" content="summary_large_image">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-neutral-normal text-secondary-normal antialiased">
    <a href="#konten" class="sr-only focus:not-sr-only focus:fixed focus:top-2 focus:left-2 focus:z-50 focus:bg-neutral-normal focus:px-4 focus:py-2 focus:font-heading focus:text-secondary-normal focus:outline-2 focus:outline-primary-normal">
        Lewati ke konten
    </a>

    <x-navbar />

    <main id="konten" tabindex="-1" class="outline-none @unless (View::hasSection('plain_background')) bg-lab-grid @endunless pb-12 xl:pb-20">
        @yield('content')
    </main>

    <x-contact-section />

    <x-footer />
</body>
</html>
