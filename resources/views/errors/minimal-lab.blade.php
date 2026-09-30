{{--
    Halaman error mandiri (419, 429, 500, 503): tanpa Vite, database, atau sesi,
    supaya tetap tampil walau penyebab error-nya salah satu dari itu. Gaya inline mengikuti design system.
--}}
<!DOCTYPE html>
<html lang="id">
<head>
    @include('partials.head-common')
    <meta name="robots" content="noindex">
    <title>@yield('title') · {{ config('lab.name') }}</title>
    <style>
        *, *::before, *::after { box-sizing: border-box; }
        body { margin: 0; min-height: 100vh; display: flex; align-items: center; justify-content: center; padding: 32px 16px;
               background: #FFFFFF; color: #123A52; font-family: 'Space Grotesk', ui-sans-serif, system-ui, sans-serif; text-align: center; }
        main { max-width: 640px; }
        img { width: 96px; height: 96px; }
        .badge { display: inline-flex; align-items: center; height: 40px; margin-top: 24px; padding: 0 12px; border-radius: 5px;
                 background: #123A52; color: #FFFFFF; font-weight: 500; font-size: 16px; }
        h1 { margin: 20px 0 0; font-size: clamp(28px, 6vw, 49px); line-height: 1.2; font-weight: 700; color: #146578; }
        p { margin: 16px 0 0; font-size: 18px; line-height: 1.4; }
        a.btn { display: inline-flex; align-items: center; justify-content: center; height: 56px; margin-top: 32px; padding: 0 24px;
                background: #1A86A0; color: #FFFFFF; font-size: 20px; text-decoration: none; }
        a.btn:hover { background: #177990; }
        a.btn:focus-visible { outline: 3px solid #123A52; outline-offset: 3px; }
    </style>
</head>
<body>
    <main>
        <img src="{{ asset('images/logo-ir.webp') }}" alt="Logo Lab IR" width="96" height="96">
        <div><span class="badge">Error @yield('code')</span></div>
        <h1>@yield('title')</h1>
        <p>@yield('message')</p>
        <a class="btn" href="{{ url('/') }}">Kembali ke Home</a>
    </main>
</body>
</html>
