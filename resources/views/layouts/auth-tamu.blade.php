<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    {{-- Tautan reset memuat token di URL: jangan bocorkan lewat header Referer ke pihak lain (font, dll). --}}
    <meta name="referrer" content="no-referrer">
    <title>@yield('title', 'Kata Sandi') — KampusLMS</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=Nunito:400,500,600,700,800,900" rel="stylesheet">

    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/css/welcome.css', 'resources/js/app.js'])
    @else
        <link rel="stylesheet" href="{{ asset('css/welcome.css') }}">
    @endif

    <style>
        .auth-note { font-size: 12.5px; color: #64748B; font-weight: 600; margin-top: 6px; line-height: 1.5; }
        .auth-alert { padding: 12px 16px; border-radius: 12px; font-size: 13.5px; font-weight: 700; margin-bottom: 20px; line-height: 1.5; display: flex; align-items: flex-start; justify-content: space-between; gap: 12px; }
        .auth-alert-ok  { background: #ECFDF5; color: #065F46; border-left: 4px solid #10B981; }
        .auth-alert-err { background: #FFF1F2; color: #9F1239; border-left: 4px solid #F43F5E; }
        .auth-alert-close { background: none; border: none; color: inherit; font-size: 18px; font-weight: 900; line-height: 1; cursor: pointer; flex-shrink: 0; }
        .auth-field-error { display: block; margin-top: 6px; font-size: 12.5px; font-weight: 700; color: #B42318; }
        .auth-back { display: block; text-align: center; margin-top: 18px; font-size: 13.5px; font-weight: 800; color: #039FFA; text-decoration: none; }
        .auth-back:hover { text-decoration: underline; }
    </style>
</head>

<body>
    <div class="background-shape shape-one"></div>
    <div class="background-shape shape-two"></div>
    <div class="background-shape shape-three"></div>

    <header class="navbar">
        <div class="brand">
            <div class="brand-icon">🎓</div>
            <div class="brand-text">
                <h2>KampusLMS</h2>
                <p>Sistem Manajemen Pembelajaran Kampus</p>
            </div>
        </div>
        <nav class="nav-links">
            <a href="{{ url('/') }}" class="nav-link nav-register">Kembali ke Login</a>
        </nav>
    </header>

    <main class="main-container" style="grid-template-columns: 1fr;">
        <section class="right-content">
            <div class="login-card" style="max-width: 500px;">
                <div class="card-decoration"></div>
                <div class="card-decoration-two"></div>

                <div class="login-card-content">
                    @yield('content')
                </div>
            </div>
        </section>
    </main>

    <footer class="footer">
        &copy; {{ date('Y') }} KampusLMS &bull; Kelompok 02 Pemrograman Web
    </footer>

    @stack('scripts')
</body>

</html>
