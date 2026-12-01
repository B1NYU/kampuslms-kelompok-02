<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin — KampusLMS</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=Nunito:400,500,600,700,800,900" rel="stylesheet">
    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @endif
</head>
<body class="bg-[#F1F5F9] min-h-screen text-slate-800 antialiased font-['Nunito',sans-serif] relative overflow-x-hidden">

    <!-- Soft Decorative Atmospheric Glow -->
    <div class="fixed top-[-80px] right-[-80px] w-96 h-96 bg-sky-400/15 rounded-full blur-3xl pointer-events-none -z-10"></div>
    <div class="fixed bottom-[-80px] left-[-80px] w-96 h-96 bg-amber-400/15 rounded-full blur-3xl pointer-events-none -z-10"></div>
    <div class="fixed top-1/2 right-1/4 w-72 h-72 bg-orange-400/10 rounded-full blur-3xl pointer-events-none -z-10"></div>

    <div class="min-h-screen flex flex-col justify-between relative z-10">

        <!-- Navbar Admin -->
        <x-navbar-admin />

        <!-- [RESPONSIVE-MOBILE] Konten Utama Dashboard Admin (Responsif Mobile & Desktop) -->
        <main class="flex-1 w-full max-w-[1360px] mx-auto px-3 sm:px-6 lg:px-8 py-4 sm:py-8 flex flex-col gap-4 sm:gap-6 box-border">

            <!-- Topbar Header -->
            <header class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 sm:gap-4 pb-2 border-b border-slate-200/80">
                <div>
                    <div class="flex items-center gap-3">
                        <h1 class="text-xl sm:text-2xl lg:text-3xl font-black text-slate-900 tracking-tight">Selamat Datang, Admin :)</h1>
                    </div>
                </div>
                <div class="inline-flex items-center gap-2 text-xs font-extrabold text-slate-600 bg-white px-3 py-2 sm:px-4 sm:py-2.5 rounded-xl border border-sky-100 shadow-xs w-fit self-start sm:self-auto">
                    <svg class="w-4 h-4 text-[#039FFA]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2">
                        <rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect>
                        <line x1="16" y1="2" x2="16" y2="6"></line>
                        <line x1="8" y1="2" x2="8" y2="6"></line>
                        <line x1="3" y1="10" x2="21" y2="10"></line>
                    </svg>
                    <span>{{ now()->translatedFormat('l, d F Y') }}</span>
                </div>
            </header>

            @php
                // Optimasi query: semua angka kartu diambil dengan SATU query (subselect), dan tiap daftar
                // aktivitas memakai JOIN (1 query per daftar). Sebelumnya 9 COUNT + 5 eager load (±19 query).
                $hitung = fn ($q) => $q->selectRaw('count(*)')->toBase();

                $dbCount = \Illuminate\Support\Facades\DB::query()
                    ->selectSub($hitung(\App\Models\User::where('role', 'mahasiswa')), 'mahasiswa')
                    ->selectSub($hitung(\App\Models\User::where('role', 'dosen')), 'dosen')
                    ->selectSub($hitung(\App\Models\Course::query()), 'courses')
                    ->selectSub(\Illuminate\Support\Facades\DB::table('course_user')->selectRaw('count(*)'), 'enroll')
                    ->selectSub($hitung(\App\Models\Material::query()), 'materials')
                    ->selectSub($hitung(\App\Models\Assignment::query()), 'assignments')
                    ->selectSub($hitung(\App\Models\Submission::query()), 'submissions')
                    ->selectSub($hitung(\App\Models\Grade::query()), 'grades')
                    ->first();

                $dbMahasiswaCount = (int) $dbCount->mahasiswa;
                $dbDosenCount     = (int) $dbCount->dosen;
                $dbCourseCount    = (int) $dbCount->courses;
                $dbEnrollCount    = (int) $dbCount->enroll;
                $dbMaterialCount  = (int) $dbCount->materials;
                $dbAssignCount    = (int) $dbCount->assignments;
                $dbSubmissCount   = (int) $dbCount->submissions;
                $dbGradeCount     = (int) $dbCount->grades;
                $gradePercent     = $dbSubmissCount > 0 ? round(($dbGradeCount / $dbSubmissCount) * 100) : 0;

                // Mengumpulkan riwayat aktivitas dinamis dari database
                $activities = collect();

                foreach (\App\Models\User::latest()->take(3)->get(['id', 'name', 'role', 'nim_nip', 'created_at']) as $u) {
                    $activities->push([
                        'time_sort' => $u->created_at ?? now(),
                        'dot' => '#039FFA',
                        'title' => 'Pengguna baru terdaftar',
                        'desc' => e($u->name) . ' (' . ucfirst($u->role) . ')' . ($u->nim_nip ? ' &mdash; ' . e($u->nim_nip) : ''),
                        'time' => $u->created_at ? $u->created_at->diffForHumans() : 'Baru saja',
                    ]);
                }

                // Dosen pengampu tidak ditampilkan di aktivitas, jadi relasi lecturer tidak dimuat.
                foreach (\App\Models\Course::latest()->take(3)->get(['id', 'code', 'name', 'sks', 'created_at']) as $c) {
                    $activities->push([
                        'time_sort' => $c->created_at ?? now(),
                        'dot' => '#10B981',
                        'title' => 'Mata kuliah ditambahkan',
                        'desc' => e($c->code) . ' &bull; ' . e($c->name) . ' (' . $c->sks . ' SKS)',
                        'time' => $c->created_at ? $c->created_at->diffForHumans() : 'Baru saja',
                    ]);
                }

                $materiBaru = \App\Models\Material::query()
                    ->leftJoin('courses', 'courses.id', '=', 'materials.course_id')
                    ->latest('materials.created_at')
                    ->take(3)
                    ->get(['materials.title', 'materials.created_at', 'courses.code as course_code']);

                foreach ($materiBaru as $m) {
                    $activities->push([
                        'time_sort' => $m->created_at ?? now(),
                        'dot' => '#F59E0B',
                        'title' => 'Materi kuliah diunggah',
                        'desc' => e($m->title) . ($m->course_code ? ' pada ' . e($m->course_code) : ''),
                        'time' => $m->created_at ? $m->created_at->diffForHumans() : 'Baru saja',
                    ]);
                }

                $tugasBaru = \App\Models\Assignment::query()
                    ->leftJoin('courses', 'courses.id', '=', 'assignments.course_id')
                    ->latest('assignments.created_at')
                    ->take(3)
                    ->get(['assignments.title', 'assignments.created_at', 'courses.code as course_code']);

                foreach ($tugasBaru as $a) {
                    $activities->push([
                        'time_sort' => $a->created_at ?? now(),
                        'dot' => '#F96305',
                        'title' => 'Assignment dibuat',
                        'desc' => e($a->title) . ($a->course_code ? ' &bull; ' . e($a->course_code) : ''),
                        'time' => $a->created_at ? $a->created_at->diffForHumans() : 'Baru saja',
                    ]);
                }

                // Mahasiswa yang akunnya sudah dihapus (soft delete) tetap tampil sebagai "Mahasiswa", seperti sebelumnya.
                $pengumpulanBaru = \App\Models\Submission::query()
                    ->leftJoin('users', fn ($j) => $j->on('users.id', '=', 'submissions.user_id')->whereNull('users.deleted_at'))
                    ->leftJoin('assignments', 'assignments.id', '=', 'submissions.assignment_id')
                    ->orderByDesc('submissions.submitted_at')
                    ->take(3)
                    ->get([
                        'submissions.submitted_at',
                        'submissions.created_at',
                        'users.name as student_name',
                        'assignments.title as assignment_title',
                    ]);

                foreach ($pengumpulanBaru as $s) {
                    $subTime = $s->submitted_at ? \Illuminate\Support\Carbon::parse($s->submitted_at) : ($s->created_at ?? now());
                    $activities->push([
                        'time_sort' => $subTime,
                        'dot' => '#8B5CF6',
                        'title' => 'Submission masuk',
                        'desc' => e($s->student_name ?? 'Mahasiswa') . ' &mdash; ' . e($s->assignment_title ?? 'Assignment'),
                        'time' => $subTime->diffForHumans(),
                    ]);
                }

                $recentActivities = $activities->sortByDesc('time_sort')->take(6);
            @endphp

            <!-- 1. 4 Stat Cards (Padat & Proporsional) -->
            <section class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-5">

                <!-- 1. Total Mahasiswa -->
                <div class="bg-white rounded-2xl p-5 border border-sky-100 shadow-sm hover:shadow-md hover:-translate-y-1 transition duration-200 flex items-center justify-between group">
                    <div class="flex flex-col min-w-0 pr-3">
                        <span class="text-[11px] font-extrabold text-slate-400 uppercase tracking-wider">Total Mahasiswa</span>
                        <span class="text-3xl font-black text-slate-900 leading-tight mt-1">{{ $dbMahasiswaCount }}</span>
                        <span class="text-[11px] font-semibold text-slate-400 truncate mt-0.5">Mahasiswa terdaftar</span>
                    </div>
                    <div class="w-13 h-13 rounded-2xl bg-sky-50 text-[#039FFA] flex items-center justify-center shrink-0 border border-sky-100 group-hover:scale-105 transition-transform duration-200">
                        <svg class="w-6 h-6 stroke-current" fill="none" viewBox="0 0 24 24" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path>
                            <circle cx="9" cy="7" r="4"></circle>
                            <path d="M23 21v-2a4 4 0 0 0-3-3.87"></path>
                            <path d="M16 3.13a4 4 0 0 1 0 7.75"></path>
                        </svg>
                    </div>
                </div>

                <!-- 2. Total Dosen -->
                <div class="bg-white rounded-2xl p-5 border border-amber-100 shadow-sm hover:shadow-md hover:-translate-y-1 transition duration-200 flex items-center justify-between group">
                    <div class="flex flex-col min-w-0 pr-3">
                        <span class="text-[11px] font-extrabold text-slate-400 uppercase tracking-wider">Total Dosen</span>
                        <span class="text-3xl font-black text-slate-900 leading-tight mt-1">{{ $dbDosenCount }}</span>
                        <span class="text-[11px] font-semibold text-slate-400 truncate mt-0.5">Dosen pengampu aktif</span>
                    </div>
                    <div class="w-13 h-13 rounded-2xl bg-amber-50 text-amber-500 flex items-center justify-center shrink-0 border border-amber-100 group-hover:scale-105 transition-transform duration-200">
                        <svg class="w-6 h-6 stroke-current" fill="none" viewBox="0 0 24 24" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
                            <circle cx="12" cy="7" r="4"></circle>
                        </svg>
                    </div>
                </div>

                <!-- 3. Mata Kuliah -->
                <div class="bg-white rounded-2xl p-5 border border-emerald-100 shadow-sm hover:shadow-md hover:-translate-y-1 transition duration-200 flex items-center justify-between group">
                    <div class="flex flex-col min-w-0 pr-3">
                        <span class="text-[11px] font-extrabold text-slate-400 uppercase tracking-wider">Mata Kuliah</span>
                        <span class="text-3xl font-black text-slate-900 leading-tight mt-1">{{ $dbCourseCount }}</span>
                        <span class="text-[11px] font-semibold text-slate-400 truncate mt-0.5">MK aktif semester ini</span>
                    </div>
                    <div class="w-13 h-13 rounded-2xl bg-emerald-50 text-emerald-500 flex items-center justify-center shrink-0 border border-emerald-100 group-hover:scale-105 transition-transform duration-200">
                        <svg class="w-6 h-6 stroke-current" fill="none" viewBox="0 0 24 24" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z"></path>
                            <path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"></path>
                        </svg>
                    </div>
                </div>

                <!-- 4. Pendaftaran Aktif -->
                <div class="bg-white rounded-2xl p-5 border border-orange-100 shadow-sm hover:shadow-md hover:-translate-y-1 transition duration-200 flex items-center justify-between group">
                    <div class="flex flex-col min-w-0 pr-3">
                        <span class="text-[11px] font-extrabold text-slate-400 uppercase tracking-wider">Pendaftaran</span>
                        <span class="text-3xl font-black text-slate-900 leading-tight mt-1">{{ $dbEnrollCount }}</span>
                        <span class="text-[11px] font-semibold text-slate-400 truncate mt-0.5">Total pendaftaran aktif</span>
                    </div>
                    <div class="w-13 h-13 rounded-2xl bg-orange-50 text-orange-500 flex items-center justify-center shrink-0 border border-orange-100 group-hover:scale-105 transition-transform duration-200">
                        <svg class="w-6 h-6 stroke-current" fill="none" viewBox="0 0 24 24" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                            <polyline points="22 12 18 12 15 21 9 3 6 12 2 12"></polyline>
                        </svg>
                    </div>
                </div>

            </section>

            <!-- 2. Middle Grid: Aktivitas (7 Kolom) vs Status & Aksi Cepat (5 Kolom) -->
            <section class="grid grid-cols-1 lg:grid-cols-12 gap-6">

                <!-- Kolom Kiri: Aktivitas Sistem Terkini (7 Kolom) -->
                <div class="lg:col-span-7 bg-white rounded-2xl p-6 border border-slate-200/80 shadow-sm flex flex-col justify-between">
                    <div>
                        <div class="flex items-center justify-between pb-4 mb-4 border-b border-slate-100">
                            <div class="flex items-center gap-2.5">
                                <div class="w-8 h-8 rounded-xl bg-sky-50 text-[#039FFA] flex items-center justify-center border border-sky-100">
                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2">
                                        <polyline points="22 12 18 12 15 21 9 3 6 12 2 12"></polyline>
                                    </svg>
                                </div>
                                <h3 class="text-base font-extrabold text-slate-900">Aktivitas Sistem Terkini</h3>
                            </div>
                            <span class="text-[11px] font-extrabold text-slate-400 bg-slate-50 px-3 py-1 rounded-full border border-slate-200/70">
                                Real-time Log
                            </span>
                        </div>

                        <div class="flex flex-col gap-2.5">
                            @forelse ($recentActivities as $act)
                                <div class="flex items-center gap-3.5 p-3.5 rounded-xl bg-slate-50/70 border border-slate-100 hover:bg-sky-50/40 hover:border-sky-300/60 hover:translate-x-1 transition-all duration-150">
                                    <span class="w-2.5 h-2.5 rounded-full shrink-0 shadow-sm" style="background: {{ $act['dot'] }}; box-shadow: 0 0 8px {{ $act['dot'] }}88;"></span>
                                    <div class="flex-1 min-w-0">
                                        <strong class="block text-xs sm:text-[13px] font-extrabold text-slate-800 truncate">{{ $act['title'] }}</strong>
                                        <span class="block text-xs font-semibold text-slate-500 truncate mt-0.5">{!! $act['desc'] !!}</span>
                                    </div>
                                    <span class="text-[11px] font-bold text-slate-400 whitespace-nowrap bg-white px-2 py-0.5 rounded-md border border-slate-200/60">{{ $act['time'] }}</span>
                                </div>
                            @empty
                                <div class="text-center py-10 px-4 flex flex-col items-center justify-center">
                                    <svg class="w-10 h-10 text-slate-300 mb-3" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                        <polyline points="22 12 18 12 15 21 9 3 6 12 2 12"></polyline>
                                    </svg>
                                    <p class="text-sm font-extrabold text-slate-700">Belum ada aktivitas sistem.</p>
                                    <p class="text-xs text-slate-500 mt-1">Riwayat pendaftaran, materi, assignment, dan submission terbaru akan muncul di sini.</p>
                                </div>
                            @endforelse
                        </div>
                    </div>
                </div>

                <!-- Kolom Kanan: Status Sistem & Aksi Cepat (5 Kolom) -->
                <div class="lg:col-span-5 flex flex-col gap-6">

                    <!-- Kotak 1: Status Sistem & Akademik -->
                    <div class="bg-white rounded-2xl p-6 border border-slate-200/80 shadow-sm">
                        <div class="flex items-center gap-2.5 pb-4 mb-4 border-b border-slate-100">
                            <div class="w-8 h-8 rounded-xl bg-emerald-50 text-[#10B981] flex items-center justify-center border border-emerald-100">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2">
                                    <rect x="2" y="2" width="20" height="8" rx="2" ry="2"></rect>
                                    <rect x="2" y="14" width="20" height="8" rx="2" ry="2"></rect>
                                    <line x1="6" y1="6" x2="6.01" y2="6"></line>
                                    <line x1="6" y1="18" x2="6.01" y2="18"></line>
                                </svg>
                            </div>
                            <h3 class="text-base font-extrabold text-slate-900">Status Sistem & Akademik</h3>
                        </div>

                        <div class="flex flex-col gap-3">
                            <!-- Item 1: Server & Framework -->
                            <div class="p-3.5 rounded-xl bg-slate-50 border border-slate-100 flex items-center justify-between gap-3">
                                <div class="flex flex-col">
                                    <span class="text-[10px] font-extrabold text-slate-400 uppercase tracking-wider">Server & Framework</span>
                                    <strong class="text-xs sm:text-[13px] font-extrabold text-slate-800 mt-0.5">PHP {{ PHP_VERSION }} &bull; Laravel {{ app()->version() }}</strong>
                                </div>
                                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[11px] font-extrabold bg-sky-50 text-[#039FFA] border border-sky-200 shrink-0">
                                    <span class="w-1.5 h-1.5 rounded-full bg-[#039FFA]"></span>
                                    Aktif
                                </span>
                            </div>

                            <!-- Item 2: Progres Grade -->
                            <div class="p-3.5 rounded-xl bg-slate-50 border border-slate-100 flex flex-col gap-2">
                                <div class="flex items-center justify-between gap-3">
                                    <div class="flex flex-col">
                                        <span class="text-[10px] font-extrabold text-slate-400 uppercase tracking-wider">Progres Grade</span>
                                        <strong class="text-xs sm:text-[13px] font-extrabold text-slate-800 mt-0.5">{{ $dbGradeCount }} dari {{ $dbSubmissCount }} submission</strong>
                                    </div>
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-[11px] font-extrabold bg-emerald-50 text-[#10B981] border border-emerald-200 shrink-0">
                                        {{ $gradePercent }}% Selesai
                                    </span>
                                </div>
                                <!-- Progress Bar -->
                                <div class="w-full bg-slate-200/70 h-2 rounded-full overflow-hidden">
                                    <div class="bg-gradient-to-r from-emerald-400 to-[#10B981] h-full rounded-full transition-all duration-500" style="width: {{ $dbSubmissCount > 0 ? min(100, max(5, $gradePercent)) : 0 }}%"></div>
                                </div>
                            </div>

                            <!-- Item 3: Database & Konten -->
                            <div class="p-3.5 rounded-xl bg-slate-50 border border-slate-100 flex items-center justify-between gap-3">
                                <div class="flex flex-col">
                                    <span class="text-[10px] font-extrabold text-slate-400 uppercase tracking-wider">Database & Konten</span>
                                    <strong class="text-xs sm:text-[13px] font-extrabold text-slate-800 mt-0.5">{{ config('database.default') == 'sqlite' ? 'SQLite' : 'MySQL' }} &bull; {{ $dbMaterialCount }} Materi</strong>
                                </div>
                                <span class="inline-flex items-center px-2.5 py-1 rounded-full text-[11px] font-extrabold bg-slate-100 text-slate-600 border border-slate-200 shrink-0">
                                    Optimal
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
        </main>

        <!-- Footer Global -->
        <x-footer />
    </div>
</body>
</html>