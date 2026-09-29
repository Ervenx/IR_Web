{{--
    Layout publik. Setiap halaman mengisi:
    - @section('title', '...')        judul tab (otomatis ditambah nama lab)
    - @section('full_title', '...')   opsional, judul tab utuh tanpa tambahan
    - @section('description', '...')  meta description
    - @section('content')             isi halaman
    - @section('plain_background')    opsional, matikan latar grid
--}}
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    @php
        // Isi @section inline sudah di-escape oleh Blade, jadi aman dicetak mentah.
        $pageTitle = View::hasSection('full_title')
            ? View::getSection('full_title')
            : (View::hasSection('title') ? View::getSection('title').' · ' : '').e(config('lab.name'));
    @endphp
    <title>{!! $pageTitle !!}</title>
    <meta name="description" content="@yield('description', 'Laboratorium Information Retrieval, Institut Teknologi PLN.')">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@400;500;700&family=Space+Grotesk:wght@400;500;700&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-neutral-normal text-secondary-normal antialiased">
    <a href="#konten" class="sr-only focus:not-sr-only focus:fixed focus:top-2 focus:left-2 focus:z-50 focus:bg-neutral-normal focus:px-4 focus:py-2 focus:font-heading focus:text-secondary-normal focus:outline-2 focus:outline-primary-normal">
        Lewati ke konten
    </a>

    <x-navbar />

    <main id="konten" class="@unless (View::hasSection('plain_background')) bg-lab-grid @endunless pb-12 xl:pb-20">
        @yield('content')
    </main>

    <x-contact-section />

    <x-footer />
</body>
</html>
