<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin') — Kerja Sama BSKJI</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body { font-family: 'Inter', sans-serif; }
        .admin-sidebar { background: linear-gradient(180deg, #0f172a 0%, #1a2744 100%); }
        .nav-active { background: #f4c900; color: #0f172a !important; }
        .nav-active svg { stroke: #0f172a; }
        .nav-item:not(.nav-active):hover { background: rgba(255,255,255,0.07); }
        .badge-pending { background: rgba(234,179,8,0.2); color: #fbbf24; border: 1px solid rgba(234,179,8,0.3); }
        .badge-diproses { background: rgba(59,130,246,0.2); color: #93c5fd; border: 1px solid rgba(59,130,246,0.3); }
        .badge-disetujui { background: rgba(34,197,94,0.2); color: #86efac; border: 1px solid rgba(34,197,94,0.3); }
        .badge-ditolak { background: rgba(239,68,68,0.2); color: #fca5a5; border: 1px solid rgba(239,68,68,0.3); }
        .stat-card { transition: transform 0.2s, box-shadow 0.2s; }
        .stat-card:hover { transform: translateY(-2px); }
        @keyframes slideIn { from { transform: translateX(100%); opacity: 0; } to { transform: translateX(0); opacity: 1; } }
        .toast-anim { animation: slideIn 0.3s ease; }
    </style>
    @stack('styles')
</head>
<body class="bg-gray-50 font-sans antialiased">
<div class="flex min-h-screen">

    {{-- ADMIN SIDEBAR --}}
    <aside id="admin-sidebar" class="admin-sidebar fixed inset-y-0 left-0 z-50 flex w-64 flex-col text-white transition-transform duration-300 lg:translate-x-0 -translate-x-full">
        {{-- Logo --}}
        <div class="px-4 pt-5 pb-5 border-b border-white/10">
            <div class="relative rounded-xl bg-white shadow-xl overflow-hidden">
                <div class="absolute inset-0 bg-gradient-to-br from-blue-50 to-white opacity-80"></div>
                <div class="relative flex items-center justify-center px-3 py-2">
                    <img src="{{ asset('logo-kemenperin.png') }}" alt="Logo BSKJI" class="w-full h-auto object-contain drop-shadow-sm" onerror="this.style.display='none'">
                </div>
            </div>
            <div class="mt-3 text-center">
                <p class="text-sm font-bold text-white">Admin Panel</p>
                <p class="text-[10px] text-[#f4c900]/80 font-semibold tracking-widest uppercase mt-0.5">BSKJI</p>
            </div>
        </div>

        {{-- Admin Info --}}
        <div class="px-4 py-3 border-b border-white/10">
            <div class="flex items-center gap-3 bg-white/5 rounded-xl px-3 py-2.5">
                <div class="w-9 h-9 rounded-xl bg-gradient-to-br from-[#f4c900] to-[#e6b800] flex items-center justify-center flex-shrink-0 overflow-hidden shadow-sm border border-white/20">
                    @if(auth()->user()->profile_path)
                        <img src="{{ asset('storage/' . auth()->user()->profile_path) }}" class="w-full h-full object-cover">
                    @else
                        <span class="text-xs font-black text-[#0f172a]">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</span>
                    @endif
                </div>
                <div class="min-w-0">
                    <p class="text-xs font-semibold text-white truncate">{{ auth()->user()->name }}</p>
                    <p class="text-[10px] text-slate-400 truncate">Administrator</p>
                </div>
            </div>
        </div>

        {{-- Navigation --}}
        <nav class="flex-1 px-3 py-4 space-y-1 overflow-y-auto">
            {{-- Dashboard --}}
            <a href="{{ route('admin.dashboard') }}"
               class="nav-item {{ request()->routeIs('admin.dashboard') ? 'nav-active' : 'text-slate-300' }} flex items-center gap-3 rounded-xl px-4 py-3 text-sm font-medium transition-all duration-200">
                <svg class="h-5 w-5 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6A2.25 2.25 0 016 3.75h2.25A2.25 2.25 0 0110.5 6v2.25a2.25 2.25 0 01-2.25 2.25H6a2.25 2.25 0 01-2.25-2.25V6zM3.75 15.75A2.25 2.25 0 016 13.5h2.25a2.25 2.25 0 012.25 2.25V18a2.25 2.25 0 01-2.25 2.25H6A2.25 2.25 0 013.75 18v-2.25zM13.5 6a2.25 2.25 0 012.25-2.25H18A2.25 2.25 0 0120.25 6v2.25A2.25 2.25 0 0118 10.5h-2.25a2.25 2.25 0 01-2.25-2.25V6zM13.5 15.75a2.25 2.25 0 012.25-2.25H18a2.25 2.25 0 012.25 2.25V18A2.25 2.25 0 0118 20.25h-2.25a2.25 2.25 0 01-2.25-2.25v-2.25z" />
                </svg>
                Dashboard Admin
            </a>

            {{-- Pengajuan Surat --}}
            <a href="{{ route('admin.pengajuan') }}"
               class="nav-item {{ request()->routeIs('admin.pengajuan') || request()->routeIs('admin.pengajuan.show') || request()->routeIs('admin.pengajuan.edit') ? 'nav-active' : 'text-slate-300' }} flex items-center gap-3 rounded-xl px-4 py-3 text-sm font-medium transition-all duration-200">
                <svg class="h-5 w-5 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M21.75 6.75v10.5a2.25 2.25 0 01-2.25 2.25h-15a2.25 2.25 0 01-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25m19.5 0v.243a2.25 2.25 0 01-1.07 1.916l-7.5 4.615a2.25 2.25 0 01-2.36 0L3.32 8.91a2.25 2.25 0 01-1.07-1.916V6.75" />
                </svg>
                Pengajuan Surat
                @php $pendingSurat = \App\Models\PengajuanSurat::where('status','pending')->count(); @endphp
                @if($pendingSurat > 0)
                    <span class="ml-auto flex h-5 w-5 items-center justify-center rounded-full bg-orange-500 text-[10px] font-bold text-white">{{ $pendingSurat > 9 ? '9+' : $pendingSurat }}</span>
                @endif
            </a>

            {{-- Pengajuan Kerja Sama --}}
            <a href="{{ route('admin.pengajuan-ks') }}"
               class="nav-item {{ request()->routeIs('admin.pengajuan-ks*') ? 'nav-active' : 'text-slate-300' }} flex items-center gap-3 rounded-xl px-4 py-3 text-sm font-medium transition-all duration-200">
                <svg class="h-5 w-5 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z" />
                </svg>
                Pengajuan Kerja Sama
                @php $pendingKs = \App\Models\PengajuanKerjaSama::where('status_pengajuan','pending')->count(); @endphp
                @if($pendingKs > 0)
                    <span class="ml-auto flex h-5 w-5 items-center justify-center rounded-full bg-red-500 text-[10px] font-bold text-white">{{ $pendingKs > 9 ? '9+' : $pendingKs }}</span>
                @endif
            </a>

            {{-- Hasil Survei --}}
            <a href="{{ route('admin.survei') }}"
               class="nav-item {{ request()->routeIs('admin.survei*') ? 'nav-active' : 'text-slate-300' }} flex items-center gap-3 rounded-xl px-4 py-3 text-sm font-medium transition-all duration-200">
                <svg class="h-5 w-5 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M11.35 3.836c-.065.21-.1.433-.1.664 0 .407.16.795.446 1.081a1.53 1.53 0 001.082.446c.23 0 .453-.035.663-.1L11.35 3.836zm10.662 10.662L16.5 10.162M12 3v1.5m0 16.5V21m9-9h-1.5M4.5 12H3m14.121-7.121l-1.06 1.06m-9.122 9.122l-1.06 1.06m9.122 0l1.06 1.06M7.121 7.121l1.06 1.06" />
                </svg>
                Hasil Survei Manfaat
            </a>

            {{-- Data Kerja Sama (NEW) --}}
            <a href="{{ route('admin.kerja-sama') }}"
               class="nav-item {{ request()->routeIs('admin.kerja-sama*') ? 'nav-active' : 'text-slate-300' }} flex items-center gap-3 rounded-xl px-4 py-3 text-sm font-medium transition-all duration-200">
                <svg class="h-5 w-5 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z" />
                </svg>
                Data Kerja Sama
            </a>

            {{-- Manajemen Member --}}
            <a href="{{ route('admin.members') }}"
               class="nav-item {{ request()->routeIs('admin.members*') ? 'nav-active' : 'text-slate-300' }} flex items-center gap-3 rounded-xl px-4 py-3 text-sm font-medium transition-all duration-200">
                <svg class="h-5 w-5 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 002.625.372 9.337 9.337 0 004.121-.952 4.125 4.125 0 00-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 018.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0111.964-3.07M12 6.375a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0zm8.25 2.25a2.625 2.625 0 11-5.25 0 2.625 2.625 0 015.25 0z" />
                </svg>
                Manajemen Member
            </a>

            {{-- Divider --}}
            <div class="!mt-4 border-t border-white/10 pt-3 space-y-1">
                <a href="{{ route('admin.profile') }}"
                   class="nav-item {{ request()->routeIs('admin.profile') ? 'nav-active' : 'text-slate-400' }} flex items-center gap-3 rounded-xl px-4 py-2.5 text-sm font-medium transition-all duration-200">
                    <svg class="h-5 w-5 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M17.982 18.725A7.488 7.488 0 0012 15.75a7.488 7.488 0 00-5.982 2.975m11.963 0a9 9 0 10-11.963 0m11.963 0A8.966 8.966 0 0112 21a8.966 8.966 0 01-5.982-2.275M15 9.75a3 3 0 11-6 0 3 3 0 016 0z" />
                    </svg>
                    Profil Saya
                </a>
                <a href="{{ route('dashboard') }}"
                   class="nav-item text-slate-400 flex items-center gap-3 rounded-xl px-4 py-2.5 text-sm font-medium transition-all duration-200">
                    <svg class="h-5 w-5 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 12l8.954-8.955c.44-.439 1.152-.439 1.591 0L21.75 12M4.5 9.75v10.125c0 .621.504 1.125 1.125 1.125H9.75v-4.875c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21h4.125c.621 0 1.125-.504 1.125-1.125V9.75M8.25 21h8.25" />
                    </svg>
                    Ke Halaman Utama
                </a>
            </div>
        </nav>

        {{-- Logout --}}
        <div class="border-t border-white/10 p-4">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="nav-item w-full text-red-400 hover:bg-red-500/10 flex items-center gap-3 rounded-xl px-4 py-3 text-sm font-medium transition-all duration-200">
                    <svg class="h-5 w-5 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0013.5 3h-6a2.25 2.25 0 00-2.25 2.25v13.5A2.25 2.25 0 007.5 21h6a2.25 2.25 0 002.25-2.25V15m3 0l3-3m0 0l-3-3m3 3H9" />
                    </svg>
                    Keluar
                </button>
            </form>
        </div>
    </aside>

    {{-- Mobile Overlay --}}
    <div id="admin-overlay" class="fixed inset-0 z-40 bg-black/50 backdrop-blur-sm hidden lg:hidden" onclick="toggleAdminSidebar()"></div>

    {{-- MAIN CONTENT --}}
    <main class="flex-1 min-w-0 lg:ml-64 overflow-x-hidden">
        {{-- Top Header --}}
        <header class="sticky top-0 z-30 flex items-center justify-between bg-white/90 backdrop-blur-xl border-b border-gray-200/60 px-4 sm:px-6 py-3 shadow-sm">
            <div class="flex items-center gap-3">
                <button onclick="toggleAdminSidebar()" class="lg:hidden rounded-lg p-2 text-gray-500 hover:bg-gray-100 transition-colors">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" />
                    </svg>
                </button>
                <div>
                    <p class="text-xs text-gray-400 font-medium">Admin Panel</p>
                    <h2 class="text-sm font-bold text-gray-800">@yield('page-title', 'Dashboard')</h2>
                </div>
            </div>
            <div class="flex items-center gap-2">
                <span class="hidden sm:inline-flex items-center gap-1.5 bg-[#f4c900]/10 text-[#b38f00] rounded-full px-3 py-1 text-xs font-semibold">
                    <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd" /></svg>
                    Admin
                </span>
                <a href="{{ route('admin.profile') }}"
                   class="flex items-center gap-2 group">
                    <div class="w-8 h-8 rounded-lg overflow-hidden border border-gray-200 shadow-sm transition-transform group-hover:scale-105">
                        @if(auth()->user()->profile_path)
                            <img src="{{ asset('storage/' . auth()->user()->profile_path) }}" class="w-full h-full object-cover">
                        @else
                            <div class="w-full h-full bg-gradient-to-br from-blue-500 to-indigo-600 flex items-center justify-center text-white text-[10px] font-bold">
                                {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                            </div>
                        @endif
                    </div>
                    <span class="text-sm font-bold text-gray-700 group-hover:text-blue-600 transition-colors hidden sm:block">{{ auth()->user()->name }}</span>
                </a>
            </div>
        </header>

        {{-- Flash Messages --}}
        @if(session('success'))
            <div id="toast-msg" class="toast-anim fixed top-4 right-4 z-50 flex items-center gap-3 rounded-xl bg-emerald-500 px-5 py-3 text-white shadow-xl max-w-sm">
                <svg class="h-5 w-5 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                <span class="text-sm font-medium">{{ session('success') }}</span>
                <button onclick="document.getElementById('toast-msg').remove()" class="ml-auto">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" /></svg>
                </button>
            </div>
            <script>setTimeout(()=>{ const t=document.getElementById('toast-msg'); if(t) t.remove(); }, 4000);</script>
        @endif

        @if(session('error'))
            <div id="toast-err" class="toast-anim fixed top-4 right-4 z-50 flex items-center gap-3 rounded-xl bg-red-500 px-5 py-3 text-white shadow-xl max-w-sm">
                <svg class="h-5 w-5 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 11-18 0 9 9 0 0118 0zm-9 3.75h.008v.008H12v-.008z" />
                </svg>
                <span class="text-sm font-medium">{{ session('error') }}</span>
            </div>
            <script>setTimeout(()=>{ const t=document.getElementById('toast-err'); if(t) t.remove(); }, 4000);</script>
        @endif

        {{-- Content --}}
        <div class="p-4 sm:p-6 lg:p-8 min-w-0 max-w-full">
            @yield('content')
        </div>
    </main>
</div>

<script>
    function toggleAdminSidebar() {
        document.getElementById('admin-sidebar').classList.toggle('-translate-x-full');
        document.getElementById('admin-overlay').classList.toggle('hidden');
    }
</script>
@stack('scripts')
</body>
</html>
