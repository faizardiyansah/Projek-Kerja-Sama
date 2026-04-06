<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="description" content="BSKJI International Hub - Dashboard Kerja Sama Internasional">
    <title>@yield('title', 'BSKJI International Hub')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        html { scroll-behavior: smooth; }
        ::-webkit-scrollbar { width: 6px; height: 6px; }
        ::-webkit-scrollbar-track { background: #f1f5f9; border-radius: 10px; }
        ::-webkit-scrollbar-thumb { background: #94a3b8; border-radius: 10px; }
        .modal-overlay { animation: fadeIn 0.2s ease-out; }
        .modal-content { animation: slideUp 0.3s ease-out; }
        @keyframes fadeIn { from { opacity: 0; } to { opacity: 1; } }
        @keyframes slideUp { from { opacity: 0; transform: translateY(20px) scale(0.95); } to { opacity: 1; transform: translateY(0) scale(1); } }
        @keyframes slideIn { from { opacity: 0; transform: translateX(-10px); } to { opacity: 1; transform: translateX(0); } }
        .table-row { animation: slideIn 0.3s ease-out; animation-fill-mode: backwards; }
        .toast { animation: toastIn 0.4s ease-out, toastOut 0.3s ease-in 2.7s forwards; }
        @keyframes toastIn { from { opacity: 0; transform: translateY(-20px); } to { opacity: 1; transform: translateY(0); } }
        @keyframes toastOut { from { opacity: 1; } to { opacity: 0; transform: translateY(-20px); } }
        .nav-item { transition: all 0.2s ease; position: relative; overflow: hidden; }
        .nav-item::before { content: ''; position: absolute; left: 0; top: 0; height: 100%; width: 3px; background: #f4c900; transform: scaleY(0); transition: transform 0.2s ease; }
        .nav-item:hover::before, .nav-item.active::before { transform: scaleY(1); }
        .stat-card { transition: all 0.3s ease; }
        .stat-card:hover { transform: translateY(-2px); box-shadow: 0 10px 25px -5px rgba(0,0,0,0.1); }
        .badge-pending { background: rgba(234,179,8,0.15); color: #b45309; border: 1px solid rgba(234,179,8,0.4); }
        .badge-diproses { background: rgba(59,130,246,0.15); color: #1d4ed8; border: 1px solid rgba(59,130,246,0.4); }
        .badge-disetujui { background: rgba(34,197,94,0.15); color: #166534; border: 1px solid rgba(34,197,94,0.4); }
        .badge-ditolak { background: rgba(239,68,68,0.15); color: #b91c1c; border: 1px solid rgba(239,68,68,0.4); }
    </style>
</head>
<body class="bg-gray-50 font-sans antialiased">
    <div class="flex min-h-screen overflow-hidden">
        {{-- Sidebar --}}
        <aside id="sidebar" class="fixed inset-y-0 left-0 z-50 flex w-64 flex-col bg-[#275AED] text-white transition-transform duration-300 lg:translate-x-0 -translate-x-full">
            {{-- Logo Section --}}
            <div class="px-4 pt-5 pb-5 border-b border-white/10">
                {{-- Logo Card --}}
                <div class="relative rounded-2xl bg-white shadow-xl overflow-hidden">
                    {{-- Background decoration --}}
                    <div class="absolute inset-0 bg-gradient-to-br from-blue-50 to-white opacity-80"></div>
                    {{-- Logo image --}}
                    <div class="relative flex items-center justify-center px-3 py-3">
                        <img src="{{ asset('logo-kemenperin.png') }}"
                             alt="Logo Kementerian Perindustrian"
                             class="w-full h-auto object-contain drop-shadow-sm"
                             onerror="this.style.display='none'">
                    </div>
                </div>
                {{-- App title --}}
                <div class="mt-4 text-center">
                    <h1 class="text-base font-bold tracking-tight text-white">Kerja Sama BSKJI</h1>
                    <div class="mt-1 flex items-center justify-center gap-1.5">
                        <div class="h-px flex-1 bg-gradient-to-r from-transparent to-[#f4c900]/50"></div>
                        <p class="text-[9px] font-semibold tracking-widest text-[#f4c900]/80 uppercase">BSKJI</p>
                        <div class="h-px flex-1 bg-gradient-to-l from-transparent to-[#f4c900]/50"></div>
                    </div>
                </div>
            </div>

            {{-- Navigation --}}
            <nav class="flex-1 px-3 py-5 space-y-1">
                <a href="{{ route('dashboard') }}" 
                   class="nav-item flex items-center gap-3 rounded-xl px-4 py-3 text-sm font-medium transition-all duration-200
                          {{ request()->routeIs('dashboard') ? 'bg-[#f4c900] text-[#0f172a] shadow-lg shadow-[#f4c900]/25 active' : 'text-slate-300 hover:bg-white/5 hover:text-white' }}">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6A2.25 2.25 0 016 3.75h2.25A2.25 2.25 0 0110.5 6v2.25a2.25 2.25 0 01-2.25 2.25H6a2.25 2.25 0 01-2.25-2.25V6zM3.75 15.75A2.25 2.25 0 016 13.5h2.25a2.25 2.25 0 012.25 2.25V18a2.25 2.25 0 01-2.25 2.25H6A2.25 2.25 0 013.75 18v-2.25zM13.5 6a2.25 2.25 0 012.25-2.25H18A2.25 2.25 0 0120.25 6v2.25A2.25 2.25 0 0118 10.5h-2.25a2.25 2.25 0 01-2.25-2.25V6zM13.5 15.75a2.25 2.25 0 012.25-2.25H18a2.25 2.25 0 012.25 2.25V18A2.25 2.25 0 0118 20.25h-2.25a2.25 2.25 0 01-2.25-2.25v-2.25z" />
                    </svg>
                    Overview
                </a>

                <a href="{{ route('projects') }}" 
                   class="nav-item flex items-center gap-3 rounded-xl px-4 py-3 text-sm font-medium transition-all duration-200
                          {{ request()->routeIs('projects') ? 'bg-[#f4c900] text-[#0f172a] shadow-lg shadow-[#f4c900]/25 active' : 'text-slate-300 hover:bg-white/5 hover:text-white' }}">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 12.75V12A2.25 2.25 0 014.5 9.75h15A2.25 2.25 0 0121.75 12v.75m-8.69-6.44l-2.12-2.12a1.5 1.5 0 00-1.061-.44H4.5A2.25 2.25 0 002.25 6v12a2.25 2.25 0 002.25 2.25h15A2.25 2.25 0 0021.75 18V9a2.25 2.25 0 00-2.25-2.25h-5.379a1.5 1.5 0 01-1.06-.44z" />
                    </svg>
                    All Projects
                </a>

                <a href="{{ route('kerja-sama.create') }}" 
                   class="nav-item flex items-center gap-3 rounded-xl px-4 py-3 text-sm font-medium transition-all duration-200
                          {{ request()->routeIs('kerja-sama.create') && request('type') != 'survei' ? 'bg-[#f4c900] text-[#0f172a] shadow-lg shadow-[#f4c900]/25 active' : 'text-slate-300 hover:bg-white/5 hover:text-white' }}">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m3.75 9v6m3-3H9m1.5-12H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z" />
                    </svg>
                    Buat Laporan
                </a>

                <a href="{{ route('analytics') }}" 
                   class="nav-item flex items-center gap-3 rounded-xl px-4 py-3 text-sm font-medium transition-all duration-200
                          {{ request()->routeIs('analytics') ? 'bg-[#f4c900] text-[#0f172a] shadow-lg shadow-[#f4c900]/25 active' : 'text-slate-300 hover:bg-white/5 hover:text-white' }}">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 13.125C3 12.504 3.504 12 4.125 12h2.25c.621 0 1.125.504 1.125 1.125v6.75C7.5 20.496 6.996 21 6.375 21h-2.25A1.125 1.125 0 013 19.875v-6.75zM9.75 8.625c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125v11.25c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 01-1.125-1.125V8.625zM16.5 4.125c0-.621.504-1.125 1.125-1.125h2.25C20.496 3 21 3.504 21 4.125v15.75c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 01-1.125-1.125V4.125z" />
                    </svg>
                    Analytics
                </a>


                <a href="{{ route('kerja-sama.create', ['type' => 'survei']) }}" 
                   class="nav-item flex items-center gap-3 rounded-xl px-4 py-3 text-sm font-medium transition-all duration-200
                          {{ request('type') == 'survei' ? 'bg-[#f4c900] text-[#0f172a] shadow-lg shadow-[#f4c900]/25 active' : 'text-slate-300 hover:bg-white/5 hover:text-white' }}">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    Survei Manfaat
                </a>

            </nav>

            {{-- Bottom Section --}}
            <div class="border-t border-white/10 p-4">
                <div class="rounded-xl bg-gradient-to-r from-blue-600/20 to-indigo-600/20 border border-blue-500/20 p-4">
                    <p class="text-xs font-semibold text-blue-300">NEED HELP?</p>
                    <p class="mt-1 text-[11px] text-slate-400 leading-relaxed">Contact the International Cooperation Bureau for policy clarifications.</p>
                </div>
            </div>
        </aside>

        {{-- Mobile Overlay --}}
        <div id="sidebar-overlay" class="fixed inset-0 z-40 bg-black/50 backdrop-blur-sm hidden lg:hidden" onclick="toggleSidebar()"></div>

        {{-- Main Content --}}
        <main class="flex-1 min-w-0 lg:ml-64 overflow-x-hidden">
            {{-- Top Bar --}}
            <header class="sticky top-0 z-30 flex items-center justify-between bg-white/80 backdrop-blur-xl border-b border-gray-200/50 px-4 sm:px-6 lg:px-8 py-3">
                <div class="flex items-center gap-4">
                    {{-- Mobile Menu Toggle --}}
                    <button onclick="toggleSidebar()" class="lg:hidden rounded-lg p-2 text-gray-500 hover:bg-gray-100 transition-colors">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" />
                        </svg>
                    </button>
                    <div>
                        <p class="text-xs text-gray-400 font-medium">BSKJI International Cooperation Dashboard</p>
                    </div>
                </div>
                <div class="flex items-center gap-3">
                    @auth
                        @if(auth()->user()->isAdmin())
                            <a href="{{ route('admin.dashboard') }}"
                               class="hidden sm:inline-flex items-center gap-1.5 text-xs font-semibold bg-[#f4c900]/10 text-[#b38f00] hover:bg-[#f4c900]/20 px-3 py-1.5 rounded-lg transition-colors">
                                <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M9.594 3.94c.09-.542.56-.94 1.11-.94h2.593c.55 0 1.02.398 1.11.94l.213 1.281c.063.374.313.686.645.87.074.04.147.083.22.127.325.196.72.257 1.075.124l1.217-.456a1.125 1.125 0 011.37.49l1.296 2.247a1.125 1.125 0 01-.26 1.431l-1.003.827c-.293.24-.438.613-.431.992a6.759 6.759 0 010 .255c-.007.378.138.75.43.99l1.005.828c.424.35.534.954.26 1.43l-1.298 2.247a1.125 1.125 0 01-1.369.491l-1.217-.456c-.355-.133-.75-.072-1.076.124a6.57 6.57 0 01-.22.128c-.331.183-.581.495-.644.869l-.213 1.28c-.09.543-.56.941-1.11.941h-2.594c-.55 0-1.02-.398-1.11-.94l-.213-1.281c-.062-.374-.312-.686-.644-.87a6.52 6.52 0 01-.22-.127c-.325-.196-.72-.257-1.076-.124l-1.217.456a1.125 1.125 0 01-1.369-.49l-1.297-2.247a1.125 1.125 0 01.26-1.431l1.004-.827c.292-.24.437-.613.43-.992a6.932 6.932 0 010-.255c.007-.378-.138-.75-.43-.99l-1.004-.828a1.125 1.125 0 01-.26-1.43l1.297-2.247a1.125 1.125 0 011.37-.491l1.216.456c.356.133.751.072 1.076-.124.072-.044.146-.087.22-.128.332-.183.582-.495.644-.869l.214-1.281z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                Admin Panel
                            </a>
                        @endif
                        <div class="flex items-center gap-2 group cursor-default">
                             <div class="w-8 h-8 rounded-lg overflow-hidden border border-gray-100 shadow-sm">
                                @if(auth()->user()->profile_path)
                                    <img src="{{ asset('storage/' . auth()->user()->profile_path) }}" class="w-full h-full object-cover">
                                @else
                                    <div class="w-full h-full bg-blue-100 flex items-center justify-center text-blue-600 text-[10px] font-bold">
                                        {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                                    </div>
                                @endif
                             </div>
                             <span class="hidden sm:block text-xs font-bold text-gray-700">{{ auth()->user()->name }}</span>
                        </div>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="rounded-lg p-2 text-gray-400 hover:bg-red-50 hover:text-red-500 transition-colors" title="Logout">
                                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0013.5 3h-6a2.25 2.25 0 00-2.25 2.25v13.5A2.25 2.25 0 007.5 21h6a2.25 2.25 0 002.25-2.25V15m3 0l3-3m0 0l-3-3m3 3H9" />
                                </svg>
                            </button>
                        </form>
                    @endauth
                </div>
            </header>

            {{-- Flash Messages --}}
            @if(session('success'))
                <div class="toast fixed top-4 right-4 z-50 flex items-center gap-3 rounded-xl bg-emerald-500 px-5 py-3 text-white shadow-lg shadow-emerald-500/25">
                    <svg class="h-5 w-5 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <span class="text-sm font-medium">{{ session('success') }}</span>
                </div>
            @endif

            {{-- Page Content --}}
            <div class="p-4 sm:p-6 lg:p-8 min-w-0 max-w-full">
                @yield('content')
            </div>
        </main>
    </div>

    <script>
        function toggleSidebar() {
            const sidebar = document.getElementById('sidebar');
            const overlay = document.getElementById('sidebar-overlay');
            sidebar.classList.toggle('-translate-x-full');
            overlay.classList.toggle('hidden');
        }
    </script>

    @stack('scripts')
</body>
</html>

