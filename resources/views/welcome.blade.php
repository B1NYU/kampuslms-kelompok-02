<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Portal Login — KampusLMS</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=Nunito:400,500,600,700,800,900" rel="stylesheet">

    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/css/welcome.css', 'resources/js/app.js', 'resources/js/auth/welcome.js'])
    @else
        <link rel="stylesheet" href="{{ asset('css/welcome.css') }}">
    @endif
</head>

<body>

    <!-- Background Decoration -->
    <div class="background-shape shape-one"></div>
    <div class="background-shape shape-two"></div>
    <div class="background-shape shape-three"></div>


    <!-- =========================
         NAVBAR
    ========================== -->

    <header class="navbar">

        <div class="brand">
            <div class="brand-icon">
                🎓
            </div>
            <div class="brand-text">
                <h2>KampusLMS</h2>
                <p>Sistem Manajemen Pembelajaran Kampus</p>
            </div>
        </div>

        <nav class="nav-links">
            <a href="/tentang" class="nav-link nav-register">
                Tentang Kami
            </a>
        </nav>

    </header>


    <!-- =========================
         MAIN CONTENT
    ========================== -->

    <main class="main-container">

        <!-- =========================
             LEFT SIDE (DESKRIPSI & FITUR)
        ========================== -->

        <section class="left-content">

            <div class="welcome-label">
                <span class="welcome-dot"></span>
                PORTAL AKADEMIK TERPADU &bull; KELOMPOK 02
            </div>

            <h1>
                Kelola Aktivitas
                <span>Perkuliahan Anda</span>
                dalam Satu Tempat.
            </h1>

            <p class="description">
                Sistem manajemen perkuliahan daring terpusat untuk seluruh civitas akademika.
                Mempermudah mahasiswa, dosen, dan administrator dalam mengakses materi pembelajaran,
                jadwal perkuliahan, submission assignment, dan evaluasi grade secara transparan dan efisien.
            </p>

            <div class="features-grid">

                <div class="feature-card">
                    <div class="feature-icon-box feature-blue">
                        👨‍🎓
                    </div>
                    <div class="feature-info">
                        <h4>Mahasiswa</h4>
                        <p>Akses materi, kirim submission assignment, dan pantau grade mata kuliah.</p>
                    </div>
                </div>

                <div class="feature-card">
                    <div class="feature-icon-box feature-yellow">
                        👨‍🏫
                    </div>
                    <div class="feature-info">
                        <h4>Dosen</h4>
                        <p>Unggah materi ajar, buat assignment, dan berikan grade serta feedback.</p>
                    </div>
                </div>

                <div class="feature-card">
                    <div class="feature-icon-box feature-orange">
                        🛡️
                    </div>
                    <div class="feature-info">
                        <h4>Administrator</h4>
                        <p>Kelola data akun, kurikulum prodi, dan pendaftaran perkuliahan.</p>
                    </div>
                </div>

            </div>

        </section>


        <!-- =========================
             RIGHT SIDE (FORM LOGIN TERPADU)
        ========================== -->

        <section class="right-content">

            <div class="login-card" id="loginCard">

                <!-- Decorative circles -->
                <div class="card-decoration"></div>
                <div class="card-decoration-two"></div>

                <div class="login-card-content">

                    <div class="card-header-badge">
                        <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                            <rect x="3" y="11" width="18" height="11" rx="2" ry="2"></rect>
                            <path d="M7 11V7a5 5 0 0 1 10 0v4"></path>
                        </svg>
                        <span>PORTAL LOGIN TUNGGAL</span>
                    </div>

                    @if(session('status'))
                        <div style="background: #ECFDF5; color: #065F46; border-left: 4px solid #10B981; padding: 12px 16px; border-radius: 12px; font-size: 13.5px; font-weight: 700; margin-bottom: 20px; display: flex; align-items: center; justify-content: space-between; gap: 12px;" role="status">
                            <span>{{ session('status') }}</span>
                            <button type="button" onclick="this.parentElement.remove()" style="background: none; border: none; color: #065F46; font-size: 18px; font-weight: 900; line-height: 1; cursor: pointer;" aria-label="Tutup pesan">&times;</button>
                        </div>
                    @endif

                    @if($errors->any())
                        <div style="background: #FFF1F2; color: #9F1239; border-left: 4px solid #F43F5E; padding: 12px 16px; border-radius: 12px; font-size: 13.5px; font-weight: 700; margin-bottom: 20px; display: flex; align-items: center; justify-content: space-between; gap: 12px;" role="alert">
                            <span>{{ $errors->first() }}</span>
                            <button type="button" onclick="this.parentElement.remove()" style="background: none; border: none; color: #9F1239; font-size: 18px; font-weight: 900; line-height: 1; cursor: pointer;" aria-label="Tutup pesan">&times;</button>
                        </div>
                    @endif

                    <h2>Login ke Akun</h2>

                    <p class="login-subtitle">
                        Silakan masukkan kredensial akun Anda untuk mengakses sistem pembelajaran kampus.
                    </p>

                    <!-- =========================
                         LOGIN FORM (GENERAL UNTUK SEMUA ROLE)
                    ========================== -->
                    <form action="/login" method="POST" id="loginForm">
                        @csrf

                        <!-- Identitas: NIM / NIP / Email -->
                        <div class="form-group">
                            <label for="identifier" class="form-label">
                                NIM / NIP / Email
                            </label>
                            <div class="input-wrapper">
                                <span class="input-icon">
                                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
                                        <circle cx="12" cy="7" r="4"></circle>
                                    </svg>
                                </span>
                                <input
                                    type="text"
                                    id="identifier"
                                    name="identifier"
                                    value="{{ old('identifier') }}"
                                    class="form-input"
                                    placeholder="Contoh: 10241014 atau email@kampus.id"
                                    required
                                    autofocus
                                >
                            </div>
                        </div>

                        <!-- Kata Sandi -->
                        <div class="form-group">
                            <label for="password" class="form-label">
                                Kata Sandi
                            </label>
                            <div class="input-wrapper">
                                <span class="input-icon">
                                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                        <rect x="3" y="11" width="18" height="11" rx="2" ry="2"></rect>
                                        <path d="M7 11V7a5 5 0 0 1 10 0v4"></path>
                                    </svg>
                                </span>
                                <input
                                    type="password"
                                    id="password"
                                    name="password"
                                    class="form-input"
                                    placeholder="Masukkan kata sandi akun"
                                    autocomplete="current-password"
                                    required
                                >
                                <button type="button" class="toggle-password" onclick="togglePasswordVisibility()" title="Lihat / Sembunyikan Kata Sandi">
                                    <svg id="eyeIcon" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8z"></path>
                                        <circle cx="12" cy="12" r="3"></circle>
                                    </svg>
                                </button>
                            </div>
                        </div>

                        <div style="text-align: right; margin: -6px 0 18px;">
                            <a href="{{ route('password.request') }}" style="font-size: 13px; font-weight: 800; color: #039FFA; text-decoration: none;">
                                Lupa kata sandi?
                            </a>
                        </div>

                        <!-- Tombol Submit -->
                        <button
                            type="submit"
                            class="login-submit"
                            id="btnSubmitLogin"
                        >
                            <span>Login</span>
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                <line x1="5" y1="12" x2="19" y2="12"></line>
                                <polyline points="12 5 19 12 12 19"></polyline>
                            </svg>
                        </button>

                    </form>

                </div>

            </div>

        </section>

    </main>


    <!-- =========================
         FOOTER
    ========================== -->

    <footer class="footer">
        &copy; {{ date('Y') }} KampusLMS &bull; Kelompok 02 Pemrograman Web
    </footer>

</body>

</html>
