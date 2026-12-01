<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Manajemen Pengguna — KampusLMS Admin</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=Nunito:400,500,600,700,800,900" rel="stylesheet">
    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js', 'resources/js/admin/admin.pengguna.js'])
    @endif
    <style>
        #userModalOverlay { display: none; }
        #userModalOverlay.active { display: flex; }
    </style>
</head>
<body class="bg-[#F1F5F9] min-h-screen text-slate-800 antialiased font-['Nunito',sans-serif] relative overflow-x-hidden">

    <!-- Soft Decorative Atmospheric Glow -->
    <div class="fixed top-[-80px] right-[-80px] w-96 h-96 bg-sky-400/15 rounded-full blur-3xl pointer-events-none -z-10"></div>
    <div class="fixed bottom-[-80px] left-[-80px] w-96 h-96 bg-amber-400/15 rounded-full blur-3xl pointer-events-none -z-10"></div>
    <div class="fixed top-1/2 right-1/4 w-72 h-72 bg-orange-400/10 rounded-full blur-3xl pointer-events-none -z-10"></div>

    <div class="min-h-screen flex flex-col justify-between relative z-10">

        <!-- Navbar Admin -->
        <x-navbar-admin />

        <!-- [RESPONSIVE-MOBILE] Konten Utama Manajemen Pengguna (Responsif Mobile & Desktop) -->
        <main class="flex-1 w-full max-w-[1360px] mx-auto px-3 sm:px-6 lg:px-8 py-4 sm:py-8 flex flex-col gap-4 sm:gap-6 box-border">

            <!-- Topbar Header -->
            <header class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 sm:gap-4 pb-2 border-b border-slate-200/80">
                <div>
                    <div class="flex items-center gap-3">
                        <h1 class="text-xl sm:text-2xl lg:text-3xl font-black text-slate-900 tracking-tight">Manajemen Pengguna</h1>
                    </div>
                </div>
                <div>
                    <button type="button" class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl font-bold text-xs sm:text-sm text-white bg-gradient-to-r from-sky-500 to-sky-600 hover:from-sky-600 hover:to-sky-700 shadow-md shadow-sky-500/20 hover:shadow-lg hover:shadow-sky-500/30 hover:-translate-y-0.5 active:translate-y-0 transition-all cursor-pointer" id="btnOpenAddUserModal">
                        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                            <line x1="12" y1="5" x2="12" y2="19"></line>
                            <line x1="5" y1="12" x2="19" y2="12"></line>
                        </svg>
                        <span>Tambah Pengguna</span>
                    </button>
                </div>
            </header>

            <!-- Alert Box Halaman -->
            <div id="userPageAlert" style="display:none;" class="text-xs sm:text-sm font-bold px-4 py-3 rounded-xl shadow-xs border-l-4 flex items-center justify-between gap-3 transition-all"></div>

            <!-- Card Utama: Tabel Pengguna -->
            <section class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden flex flex-col">

                <!-- Toolbar: Filter Tabs & Pencarian -->
                <div class="p-4 sm:p-5 border-b border-slate-100 flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                    <!-- Role Filter Group Buttons -->
                    <div class="role-filter-group flex flex-wrap items-center gap-2">
                        <a href="{{ request()->fullUrlWithQuery(['role' => null, 'page' => 1]) }}" class="role-filter-btn inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-xl text-xs {{ empty($role) || $role === 'all' ? 'font-extrabold bg-[#039FFA] text-white shadow-sm border border-transparent' : 'font-bold bg-white text-slate-600 border border-slate-200/80 hover:bg-slate-50 hover:text-slate-900' }} transition-all cursor-pointer">
                            <span>Semua</span>
                            <span class="px-1.5 py-0.5 rounded-md text-[10px] {{ empty($role) || $role === 'all' ? 'bg-white/20' : 'bg-slate-100 text-slate-600' }}" id="filterCountAll">{{ $countTotal }}</span>
                        </a>
                        <a href="{{ request()->fullUrlWithQuery(['role' => 'admin', 'page' => 1]) }}" class="role-filter-btn inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-xl text-xs {{ $role === 'admin' ? 'font-extrabold bg-[#039FFA] text-white shadow-sm border border-transparent' : 'font-bold bg-white text-slate-600 border border-slate-200/80 hover:bg-slate-50 hover:text-slate-900' }} transition-all cursor-pointer">
                            <span>👑 Admin</span>
                            <span class="px-1.5 py-0.5 rounded-md text-[10px] {{ $role === 'admin' ? 'bg-white/20' : 'bg-slate-100 text-slate-600' }}" id="filterCountAdmin">{{ $countAdmin }}</span>
                        </a>
                        <a href="{{ request()->fullUrlWithQuery(['role' => 'dosen', 'page' => 1]) }}" class="role-filter-btn inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-xl text-xs {{ $role === 'dosen' ? 'font-extrabold bg-[#039FFA] text-white shadow-sm border border-transparent' : 'font-bold bg-white text-slate-600 border border-slate-200/80 hover:bg-slate-50 hover:text-slate-900' }} transition-all cursor-pointer">
                            <span>🎓 Dosen</span>
                            <span class="px-1.5 py-0.5 rounded-md text-[10px] {{ $role === 'dosen' ? 'bg-white/20' : 'bg-slate-100 text-slate-600' }}" id="filterCountDosen">{{ $countDosen }}</span>
                        </a>
                        <a href="{{ request()->fullUrlWithQuery(['role' => 'mahasiswa', 'page' => 1]) }}" class="role-filter-btn inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-xl text-xs {{ $role === 'mahasiswa' ? 'font-extrabold bg-[#039FFA] text-white shadow-sm border border-transparent' : 'font-bold bg-white text-slate-600 border border-slate-200/80 hover:bg-slate-50 hover:text-slate-900' }} transition-all cursor-pointer">
                            <span>👥 Mahasiswa</span>
                            <span class="px-1.5 py-0.5 rounded-md text-[10px] {{ $role === 'mahasiswa' ? 'bg-white/20' : 'bg-slate-100 text-slate-600' }}" id="filterCountMhs">{{ $countMahasiswa }}</span>
                        </a>
                    </div>

                    <!-- Search Input Box -->
                    @php
                        $hasUserFilter = !empty($search) || (!empty($role) && $role !== 'all');
                    @endphp
                    <form method="GET" action="{{ route('admin.pengguna') }}" class="flex items-center gap-2 w-full md:w-auto">
                        @if (!empty($role))
                            <input type="hidden" name="role" value="{{ $role }}">
                        @endif
                        <div class="relative flex-1 md:w-72">
                            <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                                <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                    <circle cx="11" cy="11" r="8"></circle>
                                    <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                                </svg>
                            </div>
                            <input type="text" name="q" value="{{ $search ?? '' }}" id="searchUserInput" placeholder="Cari nama, NIM/NIP, atau email..."
                                   class="w-full pl-10 pr-4 py-2 bg-slate-50/80 border border-slate-200/80 rounded-xl text-xs sm:text-sm font-semibold text-slate-800 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-sky-500/20 focus:border-[#039FFA] focus:bg-white transition-all shadow-xs">
                        </div>
                        @if ($hasUserFilter)
                            <a href="{{ route('admin.pengguna') }}" class="inline-flex items-center gap-1.5 px-3 py-2 rounded-xl text-xs font-bold text-rose-600 bg-rose-50 hover:bg-rose-100 border border-rose-200/70 transition-all whitespace-nowrap shrink-0">
                                Reset Filter
                            </a>
                        @endif
                    </form>
                </div>

                <!-- Tabel Daftar Pengguna -->
                <div class="overflow-x-auto" style="max-height: 580px; overflow-y: auto;">
                    <table class="w-full text-left border-collapse" id="userTable">
                        <thead>
                            <tr class="sticky top-0 z-10 bg-slate-50/95 backdrop-blur-xs border-b border-slate-200 text-[11px] font-black uppercase tracking-wider text-slate-500">
                                <th class="py-3.5 px-5">Pengguna</th>
                                <th class="py-3.5 px-5">Role</th>
                                <th class="py-3.5 px-5">Status</th>
                                <th class="py-3.5 px-5 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody id="userTableBody" class="divide-y divide-slate-100 text-xs sm:text-sm font-semibold">
                            @forelse ($userList as $u)
                            @php
                                $initials = collect(explode(' ', $u->name))->map(fn($w) => mb_substr($w, 0, 1))->join('');
                                $initials = strtoupper(mb_substr($initials, 0, 2));
                                $isNonAktif = $u->trashed();
                                $avatarBg = 'bg-sky-50 text-[#039FFA] border-sky-100';
                                if ($u->role === 'admin') $avatarBg = 'bg-orange-50 text-orange-600 border-orange-100';
                                elseif ($u->role === 'dosen') $avatarBg = 'bg-amber-50 text-amber-600 border-amber-100';
                            @endphp
                            <tr data-id="{{ $u->id }}"
                                data-name="{{ $u->name }}"
                                data-nim-nip="{{ $u->nim_nip }}"
                                data-email="{{ $u->email }}"
                                data-role="{{ $u->role }}"
                                data-status="{{ $isNonAktif ? 'nonaktif' : 'aktif' }}"
                                class="hover:bg-slate-50/80 transition-colors">
                                <td class="py-3.5 px-5">
                                    <div class="flex items-center gap-3">
                                        <div class="w-10 h-10 rounded-xl flex items-center justify-center font-black text-xs shrink-0 border {{ $avatarBg }}">
                                            {{ $initials }}
                                        </div>
                                        <div class="flex flex-col min-w-0">
                                            <span class="font-bold text-slate-900 text-sm leading-snug">{{ $u->name }}</span>
                                            <div class="flex items-center gap-2 text-[11px] font-semibold text-slate-500">
                                                <span>{{ $u->nim_nip ?? '-' }}</span>
                                                @if ($u->email)
                                                    <span class="text-slate-300">•</span>
                                                    <span class="truncate max-w-[200px] text-slate-400">{{ $u->email }}</span>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                </td>
                                <td class="py-3.5 px-5">
                                    @if ($u->role === 'admin')
                                        <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-[11px] font-extrabold bg-orange-50 text-orange-600 border border-orange-200/70">👑 Admin</span>
                                    @elseif ($u->role === 'dosen')
                                        <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-[11px] font-extrabold bg-amber-50 text-amber-700 border border-amber-200/70">🎓 Dosen</span>
                                    @else
                                        <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-[11px] font-extrabold bg-sky-50 text-[#039FFA] border border-sky-200/70">👥 Mahasiswa</span>
                                    @endif
                                </td>
                                <td class="py-3.5 px-5">
                                    @if ($isNonAktif)
                                        <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[11px] font-extrabold bg-slate-100 text-slate-500 border border-slate-200/70">
                                            <span class="w-1.5 h-1.5 rounded-full bg-slate-400"></span>Non-aktif
                                        </span>
                                    @else
                                        <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[11px] font-extrabold bg-emerald-50 text-emerald-600 border border-emerald-200/70">
                                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>Aktif
                                        </span>
                                    @endif
                                </td>
                                <td class="py-3.5 px-5 text-right">
                                    <div class="inline-flex items-center justify-end gap-1.5">
                                        <button type="button" class="btn-edit-user p-2 rounded-xl border border-slate-200/80 bg-white text-slate-600 hover:text-[#039FFA] hover:border-sky-300 hover:bg-sky-50/60 shadow-xs transition-all cursor-pointer" title="Edit pengguna">
                                            <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                                <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"></path>
                                                <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"></path>
                                            </svg>
                                        </button>
                                        <button type="button" class="btn-delete-user p-2 rounded-xl border border-rose-200 bg-rose-50/70 text-rose-600 hover:text-white hover:border-rose-600 hover:bg-rose-600 shadow-xs transition-all cursor-pointer" title="Hapus pengguna">
                                            <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                                <polyline points="3 6 5 6 21 6"></polyline>
                                                <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6"></path>
                                            </svg>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr id="userEmptyRow">
                                <td colspan="4" class="text-center py-10 px-4">
                                    <div class="flex flex-col items-center justify-center max-w-sm mx-auto">
                                        @if ($hasUserFilter)
                                            <svg class="w-10 h-10 text-slate-300 mb-3" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                                <circle cx="11" cy="11" r="8"></circle>
                                                <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                                            </svg>
                                            <p class="text-sm font-extrabold text-slate-700">Data tidak ditemukan untuk filter atau pencarian ini.</p>
                                            <p class="text-xs text-slate-500 mt-1">Coba ubah kata kunci pencarian atau pilih peran lain.</p>
                                            <a href="{{ route('admin.pengguna') }}" class="mt-3 inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl text-xs font-bold text-slate-700 bg-slate-100 hover:bg-slate-200 transition-all">
                                                Reset Filter
                                            </a>
                                        @else
                                            <svg class="w-10 h-10 text-slate-300 mb-3" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                                <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path>
                                                <circle cx="9" cy="7" r="4"></circle>
                                            </svg>
                                            <p class="text-sm font-extrabold text-slate-700">Belum ada pengguna terdaftar.</p>
                                            <p class="text-xs text-slate-500 mt-1">Klik 'Tambah Pengguna' untuk mulai membuat akun baru.</p>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                {{-- Navigasi Pagination Laravel --}}
                @if ($userList->hasPages())
                    <div class="p-4 bg-slate-50/60 border-t border-slate-100 flex items-center justify-between">
                        {{ $userList->links() }}
                    </div>
                @endif

                <!-- Footer Ringkasan Kartu -->
                <div class="p-4 bg-slate-50/60 border-t border-slate-100 flex items-center justify-between text-xs font-semibold text-slate-500">
                    <div class="text-slate-500">
                        @if ($userList->total() > 0)
                            Menampilkan {{ $userList->firstItem() }}–{{ $userList->lastItem() }} dari {{ $userList->total() }} akun terdaftar
                        @else
                            Tidak ada akun terdaftar
                        @endif
                    </div>
                    <div class="flex items-center gap-1.5 font-bold text-slate-700">
                        <span>Total:</span>
                        <span class="inline-flex items-center px-2 py-0.5 rounded-md bg-white border border-slate-200 text-slate-900 text-xs font-black" id="userTableCount">{{ $userList->total() }}</span>
                        <span>pengguna</span>
                    </div>
                </div>
            </section>

        </main>

        <!-- [RESPONSIVE-MOBILE] MODAL FORM TAMBAH / EDIT PENGGUNA (Scrollable & Responsive) -->
        <div class="fixed inset-0 z-50 bg-slate-900/40 backdrop-blur-xs flex items-center justify-center p-3 sm:p-4 transition-all duration-200" id="userModalOverlay">
            <div class="bg-white rounded-2xl shadow-2xl border border-slate-100 max-w-lg w-full max-h-[92vh] flex flex-col overflow-hidden animate-in fade-in zoom-in-95 duration-150">
                <!-- Modal Header -->
                <div class="px-5 sm:px-6 py-4 bg-gradient-to-r from-sky-50 via-white to-amber-50/40 border-b border-slate-100 flex items-center justify-between shrink-0">
                    <div class="flex items-center gap-3">
                        <div class="w-9 h-9 sm:w-10 sm:h-10 rounded-xl flex items-center justify-center bg-sky-100/80 text-[#039FFA] shrink-0 border border-sky-200/60">
                            <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path>
                                <circle cx="9" cy="7" r="4"></circle>
                                <path d="M23 21v-2a4 4 0 0 0-3-3.87"></path>
                                <path d="M16 3.13a4 4 0 0 1 0 7.75"></path>
                            </svg>
                        </div>
                        <div>
                            <h3 id="formUserTitle" class="text-sm sm:text-base font-black text-slate-900 m-0">
                                <span>Tambah Pengguna Baru</span>
                            </h3>
                        </div>
                    </div>
                    <button type="button" class="w-8 h-8 rounded-lg flex items-center justify-center text-slate-400 hover:text-slate-700 hover:bg-slate-100 transition-colors cursor-pointer" id="btnCloseUserModal" aria-label="Tutup modal">
                        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                            <line x1="18" y1="6" x2="6" y2="18"></line>
                            <line x1="6" y1="6" x2="18" y2="18"></line>
                        </svg>
                    </button>
                </div>

                <!-- Modal Body -->
                <div class="p-5 sm:p-6 overflow-y-auto flex-1">
                    <form id="formAddUser" class="flex flex-col gap-4 m-0">
                        <input type="hidden" id="userDbId" value="">

                        <div id="userFormAlert" style="display:none;" class="text-xs font-bold px-3.5 py-2.5 rounded-xl"></div>

                        <div>
                            <label for="userNama" class="block text-xs font-bold text-slate-700 mb-1.5">Nama Lengkap <span class="text-rose-500">*</span></label>
                            <input type="text" id="userNama" class="w-full px-3.5 py-2.5 bg-slate-50/80 border border-slate-200 rounded-xl text-xs sm:text-sm font-semibold text-slate-800 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-sky-500/20 focus:border-[#039FFA] focus:bg-white transition-all" placeholder="Contoh: Budi Santoso" required>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                            <div>
                                <label for="userId" class="block text-xs font-bold text-slate-700 mb-1.5">NIM / NIP / ID <span class="text-rose-500">*</span></label>
                                <input type="text" id="userId" class="w-full px-3.5 py-2.5 bg-slate-50/80 border border-slate-200 rounded-xl text-xs sm:text-sm font-semibold text-slate-800 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-sky-500/20 focus:border-[#039FFA] focus:bg-white transition-all" placeholder="Contoh: 10241014" required>
                            </div>
                            <div>
                                <label for="userRole" class="block text-xs font-bold text-slate-700 mb-1.5">Role <span class="text-rose-500">*</span></label>
                                <select id="userRole" class="w-full px-3.5 py-2.5 bg-slate-50/80 border border-slate-200 rounded-xl text-xs sm:text-sm font-bold text-slate-800 focus:outline-none focus:ring-2 focus:ring-sky-500/20 focus:border-[#039FFA] focus:bg-white transition-all cursor-pointer" required>
                                    <option value="mahasiswa">Mahasiswa</option>
                                    <option value="dosen">Dosen</option>
                                    <option value="admin">Admin</option>
                                </select>
                            </div>
                        </div>

                        <div>
                            <label for="userEmail" class="block text-xs font-bold text-slate-700 mb-1.5">Alamat Email <span class="text-rose-500">*</span></label>
                            <input type="email" id="userEmail" class="w-full px-3.5 py-2.5 bg-slate-50/80 border border-slate-200 rounded-xl text-xs sm:text-sm font-semibold text-slate-800 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-sky-500/20 focus:border-[#039FFA] focus:bg-white transition-all" placeholder="email@kampus.ac.id">
                        </div>

                        <div>
                            <label for="userPassword" class="block text-xs font-bold text-slate-700 mb-1.5">Password <span class="text-rose-500" id="passwordRequiredMark">*</span></label>
                            <input type="password" id="userPassword" class="w-full px-3.5 py-2.5 bg-slate-50/80 border border-slate-200 rounded-xl text-xs sm:text-sm font-semibold text-slate-800 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-sky-500/20 focus:border-[#039FFA] focus:bg-white transition-all" placeholder="Min. 8 karakter, huruf dan angka" autocomplete="new-password">
                            <small id="passwordHint" style="display:none;" class="block mt-1 text-[11px] font-semibold text-slate-500">Kosongkan jika tidak ingin mengubah password.</small>
                        </div>

                        <div>
                            <label for="userStatus" class="block text-xs font-bold text-slate-700 mb-1.5">Status Akun</label>
                            <select id="userStatus" class="w-full px-3.5 py-2.5 bg-slate-50/80 border border-slate-200 rounded-xl text-xs sm:text-sm font-bold text-slate-800 focus:outline-none focus:ring-2 focus:ring-sky-500/20 focus:border-[#039FFA] focus:bg-white transition-all cursor-pointer">
                                <option value="aktif">Aktif</option>
                                <option value="nonaktif">Non-aktif</option>
                            </select>
                        </div>

                        <div class="flex gap-2.5 mt-2 pt-4 border-t border-slate-100">
                            <button type="submit" class="flex-1 inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl font-bold text-xs sm:text-sm text-white bg-gradient-to-r from-sky-500 to-sky-600 hover:from-sky-600 hover:to-sky-700 shadow-sm cursor-pointer transition-all" id="btnSubmitUser">
                                <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                    <polyline points="20 6 9 17 4 12"></polyline>
                                </svg>
                                <span>Simpan Pengguna</span>
                            </button>
                            <button type="button" id="userCancelEditBtn" class="px-4 py-2.5 rounded-xl border border-slate-200 text-xs sm:text-sm font-bold text-slate-600 hover:bg-slate-50 hover:text-slate-800 transition-all cursor-pointer">Batal</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <x-footer />
    </div>

    <div id="penggunaRoutes" style="display:none;" data-store-url="{{ route('admin.pengguna.store') }}" data-update-url-template="{{ route('admin.pengguna.update', ['user' => '__ID__']) }}" data-delete-url-template="{{ route('admin.pengguna.destroy', ['user' => '__ID__']) }}"></div>
</body>
</html>
