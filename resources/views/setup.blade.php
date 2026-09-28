{{-- Halaman sementara untuk mengecek setup (tahap 1). Diganti Home di tahap 6. --}}
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Cek Setup · Lab Information Retrieval</title>
    <meta name="description" content="Halaman sementara untuk mengecek token design system Lab IR.">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@400;500;700&family=Space+Grotesk:wght@400;500;700&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-primary-light text-secondary-normal">
    @php
        $palettes = ['primary', 'secondary', 'accent', 'tersier', 'neutral'];
        $levels = ['light', 'light-hover', 'light-active', 'normal', 'normal-hover', 'normal-active', 'dark', 'dark-hover', 'dark-active', 'darker'];
    @endphp

    <main class="mx-auto max-w-6xl space-y-12 px-4 py-12 md:px-8">
        <header class="space-y-4">
            <span class="inline-block rounded-full bg-primary-normal px-3 py-1 font-body text-caption text-neutral-normal">Cek Setup · Tahap 1</span>
            <h1 class="font-heading text-4xl font-bold md:text-headline">Information Retrieval Laboratory</h1>
            <p class="max-w-3xl font-body text-base md:text-body">Paragraf ini memakai JetBrains Mono (font-body). Judul di atas memakai Space Grotesk (font-heading).</p>
        </header>

        <section class="space-y-4">
            <h2 class="font-heading text-3xl font-medium md:text-judul">Swatch warna</h2>
            <div class="space-y-3">
                @foreach ($palettes as $palette)
                    <div>
                        <p class="mb-1 font-body text-caption font-bold capitalize">{{ $palette }}</p>
                        <div class="grid grid-cols-5 gap-1 md:grid-cols-10">
                            @foreach ($levels as $level)
                                {{-- Nama kelas ditulis utuh di safelist bawah agar Tailwind men-generate-nya. --}}
                                <div class="h-12 rounded border border-secondary-light-active bg-{{ $palette }}-{{ $level }}" title="{{ $palette }}-{{ $level }}"></div>
                            @endforeach
                        </div>
                    </div>
                @endforeach
            </div>
        </section>

        <section class="space-y-4">
            <h2 class="font-heading text-3xl font-medium md:text-judul">Tipografi</h2>
            <p class="font-heading text-2xl md:text-judul-card"><span class="font-bold">Judul Card Bold</span> · <span class="font-medium">Medium</span> · Reguler</p>
            <p class="font-heading text-nav"><span class="font-bold">Nav Link Bold</span> · <span class="font-medium">Medium</span> · Reguler</p>
            <p class="font-body text-caption"><span class="font-bold">Caption Kecil Bold</span> · <span class="font-medium">Medium</span> · Reguler</p>
        </section>

        <section class="space-y-4">
            <h2 class="font-heading text-3xl font-medium md:text-judul">Tombol</h2>
            <div class="flex flex-wrap items-center gap-4">
                <button type="button" class="rounded-lg bg-primary-normal px-6 py-3 font-heading text-xl font-bold text-neutral-normal transition-colors hover:bg-primary-normal-hover focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary-dark active:bg-primary-normal-active md:text-button">
                    Tombol Primary
                </button>
                <span class="font-body text-caption">Arahkan kursor untuk hover (#177990), tekan untuk active (#156B80).</span>
            </div>
        </section>

        <section class="space-y-2" x-data="{ count: 0 }">
            <h2 class="font-heading text-3xl font-medium md:text-judul">Alpine.js</h2>
            <p class="font-body text-caption" x-cloak x-show="true">Alpine aktif.</p>
            <button type="button" class="rounded-lg border-2 border-primary-normal px-4 py-2 font-heading font-medium text-primary-normal hover:bg-primary-light-hover" @click="count++">
                Diklik <span x-text="count">0</span> kali
            </button>
        </section>
    </main>

    {{--
        Safelist: kelas bg-{palet}-{tingkat} di atas dibentuk dinamis, jadi ditulis utuh di sini supaya ikut di-scan Tailwind.
        bg-primary-light bg-primary-light-hover bg-primary-light-active bg-primary-normal bg-primary-normal-hover bg-primary-normal-active bg-primary-dark bg-primary-dark-hover bg-primary-dark-active bg-primary-darker
        bg-secondary-light bg-secondary-light-hover bg-secondary-light-active bg-secondary-normal bg-secondary-normal-hover bg-secondary-normal-active bg-secondary-dark bg-secondary-dark-hover bg-secondary-dark-active bg-secondary-darker
        bg-accent-light bg-accent-light-hover bg-accent-light-active bg-accent-normal bg-accent-normal-hover bg-accent-normal-active bg-accent-dark bg-accent-dark-hover bg-accent-dark-active bg-accent-darker
        bg-tersier-light bg-tersier-light-hover bg-tersier-light-active bg-tersier-normal bg-tersier-normal-hover bg-tersier-normal-active bg-tersier-dark bg-tersier-dark-hover bg-tersier-dark-active bg-tersier-darker
        bg-neutral-light bg-neutral-light-hover bg-neutral-light-active bg-neutral-normal bg-neutral-normal-hover bg-neutral-normal-active bg-neutral-dark bg-neutral-dark-hover bg-neutral-dark-active bg-neutral-darker
    --}}
</body>
</html>
