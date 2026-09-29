{{--
    Layout admin. Halaman mengisi @section('title') dan @section('content').
    @section('guest', '') dipakai halaman login: tanpa navbar admin.
--}}
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <title>@yield('title') · Admin Lab IR</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@400;500;700&family=Space+Grotesk:wght@400;500;700&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-neutral-normal text-secondary-normal antialiased">
    @unless (View::hasSection('guest'))
        <x-admin.navbar />
    @endunless

    @if (session('status'))
        <div x-data="{ show: true }" x-init="setTimeout(() => show = false, 6000)" x-show="show" x-transition.opacity
             role="status" class="fixed top-[88px] right-4 z-50 flex max-w-sm items-start gap-3 border-2 border-primary-normal bg-primary-light px-4 py-3 shadow-lg xl:top-[116px] xl:right-6">
            <x-icon name="check" class="mt-0.5 size-5 text-primary-normal" />
            <p class="font-heading text-base font-medium">{{ session('status') }}</p>
            <button type="button" @click="show = false" class="ml-auto text-neutral-darker hover:text-secondary-normal">
                <span class="sr-only">Tutup</span>
                <x-icon name="x" class="size-5" />
            </button>
        </div>
    @endif

    <main class="min-h-[calc(100vh-72px)] bg-lab-grid pt-10 pb-16 xl:min-h-[calc(100vh-100px)] xl:pt-20 xl:pb-20">
        @yield('content')
    </main>
</body>
</html>
