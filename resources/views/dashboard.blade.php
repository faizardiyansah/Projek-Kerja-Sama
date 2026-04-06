@extends('layouts.app')

@section('title', 'Dashboard Kerja Sama - BSKJI')

@section('content')
    {{-- Page Header --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
        <div>
            <div class="flex items-center gap-2 text-sm text-gray-400 mb-1">
                <span>BSKJI</span>
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5" />
                </svg>
                <span class="text-blue-500 font-medium">Dashboard</span>
            </div>
            <p class="text-sm font-medium text-blue-600 mb-1">Selamat Datang, {{ auth()->user()->name }} 👋</p>
            <h1 class="text-2xl sm:text-3xl font-bold text-gray-900 uppercase tracking-tight">
                Dashboard Kerja Sama <span class="text-blue-600">BSKJI</span>
            </h1>
        </div>
        <div class="flex items-center gap-3">
            {{-- New Report Button --}}
            <a href="{{ route('kerja-sama.create') }}" 
               class="flex items-center gap-2 rounded-xl bg-blue-600 px-5 py-2.5 text-sm font-semibold text-white shadow-lg shadow-blue-600/25 hover:bg-blue-700 hover:shadow-blue-700/30 transition-all duration-200">
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                </svg>
                Buat Laporan
            </a>
        </div>
    </div>

    {{-- Filter Bar --}}
    <form id="filterForm" action="{{ route('dashboard') }}" method="GET" class="mb-6">
        <div class="rounded-2xl bg-white border border-gray-100 shadow-sm p-4">
            <div class="flex flex-col lg:flex-row lg:items-center gap-3">
                {{-- Filter Icon & Label --}}
                <div class="flex items-center gap-2 text-sm font-semibold text-gray-700 shrink-0">
                    <div class="flex h-8 w-8 items-center justify-center rounded-lg bg-blue-50">
                        <svg class="h-4 w-4 text-blue-600" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 3c2.755 0 5.455.232 8.083.678.533.09.917.556.917 1.096v1.044a2.25 2.25 0 01-.659 1.591l-5.432 5.432a2.25 2.25 0 00-.659 1.591v2.927a2.25 2.25 0 01-1.244 2.013L9.75 21v-6.568a2.25 2.25 0 00-.659-1.591L3.659 7.409A2.25 2.25 0 013 5.818V4.774c0-.54.384-1.006.917-1.096A48.32 48.32 0 0112 3z" />
                        </svg>
                    </div>
                    <span>Filter</span>
                </div>

                {{-- Search --}}
                <div class="relative flex-1 min-w-0 max-w-xs">
                    <svg class="absolute left-3 top-1/2 -translate-y-1/2 h-4 w-4 text-gray-400" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z" />
                    </svg>
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari balai, mitra, judul..."
                           class="w-full rounded-xl border border-gray-200 bg-gray-50 py-2.5 pl-10 pr-4 text-sm text-gray-600 placeholder-gray-400 focus:border-blue-400 focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-100 transition-all">
                </div>

                {{-- Balai Filter --}}
                <div class="relative min-w-0 lg:w-56">
                    <select name="balai" id="filterBalai" onchange="document.getElementById('filterForm').submit()"
                            class="w-full appearance-none rounded-xl border border-gray-200 bg-gray-50 py-2.5 pl-4 pr-10 text-sm text-gray-600 focus:border-blue-400 focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-100 transition-all cursor-pointer {{ request('balai') ? 'border-blue-300 bg-blue-50 text-blue-700 font-medium' : '' }}">
                        <option value="">Semua Balai</option>
                        @foreach($balaiList as $balai)
                            <option value="{{ $balai }}" {{ request('balai') == $balai ? 'selected' : '' }}>{{ $balai }}</option>
                        @endforeach
                    </select>
                    <svg class="absolute right-3 top-1/2 -translate-y-1/2 h-4 w-4 text-gray-400 pointer-events-none" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5" />
                    </svg>
                </div>

                {{-- Ruang Lingkup Filter --}}
                <div class="relative min-w-0 lg:w-56">
                    <select name="ruang_lingkup_umum" id="filterRuangLingkup" onchange="document.getElementById('filterForm').submit()"
                            class="w-full appearance-none rounded-xl border border-gray-200 bg-gray-50 py-2.5 pl-4 pr-10 text-sm text-gray-600 focus:border-blue-400 focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-100 transition-all cursor-pointer {{ request('ruang_lingkup_umum') ? 'border-blue-300 bg-blue-50 text-blue-700 font-medium' : '' }}">
                        <option value="">Semua Ruang Lingkup</option>
                        @foreach($ruangLingkupList as $rl)
                            <option value="{{ $rl }}" {{ request('ruang_lingkup_umum') == $rl ? 'selected' : '' }}>{{ $rl }}</option>
                        @endforeach
                    </select>
                    <svg class="absolute right-3 top-1/2 -translate-y-1/2 h-4 w-4 text-gray-400 pointer-events-none" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5" />
                    </svg>
                </div>

                {{-- Reset Filter --}}
                @if($isFiltered)
                    <a href="{{ route('dashboard') }}" 
                       class="flex items-center gap-1.5 rounded-xl bg-red-50 border border-red-200 px-4 py-2.5 text-sm font-medium text-red-600 hover:bg-red-100 transition-all duration-200 shrink-0">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                        Reset
                    </a>
                @endif
            </div>

            {{-- Active Filter Tags --}}
            @if($isFiltered)
                <div class="mt-3 pt-3 border-t border-gray-100 flex flex-wrap items-center gap-2">
                    <span class="text-xs text-gray-400 font-medium">Filter aktif:</span>
                    @if(request('search'))
                        <span class="inline-flex items-center gap-1 rounded-full bg-blue-50 border border-blue-200 px-3 py-1 text-xs font-medium text-blue-700">
                            <svg class="h-3 w-3" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z" />
                            </svg>
                            "{{ request('search') }}"
                        </span>
                    @endif
                    @if(request('balai'))
                        <span class="inline-flex items-center gap-1 rounded-full bg-indigo-50 border border-indigo-200 px-3 py-1 text-xs font-medium text-indigo-700">
                            <svg class="h-3 w-3" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 21h19.5m-18-18v18m10.5-18v18m6-13.5V21M6.75 6.75h.75m-.75 3h.75m-.75 3h.75m3-6h.75m-.75 3h.75m-.75 3h.75M6.75 21v-3.375c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21" />
                            </svg>
                            {{ request('balai') }}
                        </span>
                    @endif
                    @if(request('ruang_lingkup_umum'))
                        <span class="inline-flex items-center gap-1 rounded-full bg-violet-50 border border-violet-200 px-3 py-1 text-xs font-medium text-violet-700">
                            <svg class="h-3 w-3" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9.568 3H5.25A2.25 2.25 0 003 5.25v4.318c0 .597.237 1.17.659 1.591l9.581 9.581c.699.699 1.78.872 2.607.33a18.095 18.095 0 005.223-5.223c.542-.827.369-1.908-.33-2.607L11.16 3.66A2.25 2.25 0 009.568 3z" />
                            </svg>
                            {{ request('ruang_lingkup_umum') }}
                        </span>
                    @endif
                </div>
            @endif
        </div>
    </form>

    {{-- Success Message --}}
    @if(session('success'))
        <div class="mb-6 rounded-xl bg-emerald-50 border border-emerald-200 p-4 flex items-center gap-3">
            <svg class="h-5 w-5 text-emerald-500 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
            <p class="text-sm text-emerald-700 font-medium">{{ session('success') }}</p>
        </div>
    @endif

    {{-- Statistics Cards --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-5 mb-8">
        {{-- Total --}}
        <div class="stat-card rounded-2xl bg-white border border-gray-100 p-5 shadow-sm">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider">Total Kerja Sama</p>
                    <p class="text-3xl font-bold text-gray-900 mt-2">{{ number_format($totalKerjaSama) }}</p>
                </div>
                <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-gradient-to-br from-blue-50 to-blue-100">
                    <svg class="h-6 w-6 text-blue-600" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M20.25 14.15v4.25c0 1.094-.787 2.036-1.872 2.18-2.087.277-4.216.42-6.378.42s-4.291-.143-6.378-.42c-1.085-.144-1.872-1.086-1.872-2.18v-4.25m16.5 0a2.18 2.18 0 00.75-1.661V8.706c0-1.081-.768-2.015-1.837-2.175a48.114 48.114 0 00-3.413-.387m4.5 8.006c-.194.165-.42.295-.673.38A23.978 23.978 0 0112 15.75c-2.648 0-5.195-.429-7.577-1.22a2.016 2.016 0 01-.673-.38m0 0A2.18 2.18 0 013 12.489V8.706c0-1.081.768-2.015 1.837-2.175a48.111 48.111 0 013.413-.387m7.5 0V5.25A2.25 2.25 0 0013.5 3h-3a2.25 2.25 0 00-2.25 2.25v.894m7.5 0a48.667 48.667 0 00-7.5 0" />
                    </svg>
                </div>
            </div>
            <div class="mt-3 flex items-center gap-1 text-xs text-gray-400">
                @if($isFiltered)
                    <svg class="h-3 w-3 text-blue-400" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M12 3c2.755 0 5.455.232 8.083.678.533.09.917.556.917 1.096v1.044a2.25 2.25 0 01-.659 1.591l-5.432 5.432a2.25 2.25 0 00-.659 1.591v2.927a2.25 2.25 0 01-1.244 2.013L9.75 21v-6.568a2.25 2.25 0 00-.659-1.591L3.659 7.409A2.25 2.25 0 013 5.818V4.774c0-.54.384-1.006.917-1.096A48.32 48.32 0 0112 3z" /></svg>
                    <span class="text-blue-500">Hasil filter</span>
                @else
                    <span>Semua perjanjian</span>
                @endif
            </div>
        </div>

        {{-- Aktif --}}
        <div class="stat-card rounded-2xl bg-white border border-gray-100 p-5 shadow-sm">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider">Aktif</p>
                    <p class="text-3xl font-bold text-emerald-600 mt-2">{{ number_format($totalActive) }}</p>
                </div>
                <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-gradient-to-br from-emerald-50 to-emerald-100">
                    <svg class="h-6 w-6 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
            </div>
            <div class="mt-3 flex items-center gap-1 text-xs text-emerald-500">
                @if($isFiltered)
                    <svg class="h-3 w-3 text-blue-400" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M12 3c2.755 0 5.455.232 8.083.678.533.09.917.556.917 1.096v1.044a2.25 2.25 0 01-.659 1.591l-5.432 5.432a2.25 2.25 0 00-.659 1.591v2.927a2.25 2.25 0 01-1.244 2.013L9.75 21v-6.568a2.25 2.25 0 00-.659-1.591L3.659 7.409A2.25 2.25 0 013 5.818V4.774c0-.54.384-1.006.917-1.096A48.32 48.32 0 0112 3z" /></svg>
                    <span class="text-blue-500">Hasil filter</span>
                @else
                    <span>Status AKTIF</span>
                @endif
            </div>
        </div>

        {{-- Kadaluarsa --}}
        <div class="stat-card rounded-2xl bg-white border border-gray-100 p-5 shadow-sm">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider">Kadaluarsa</p>
                    <p class="text-3xl font-bold text-red-500 mt-2">{{ number_format($totalExpired) }}</p>
                </div>
                <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-gradient-to-br from-red-50 to-red-100">
                    <svg class="h-6 w-6 text-red-500" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
            </div>
            <div class="mt-3 flex items-center gap-1 text-xs text-red-400">
                @if($isFiltered)
                    <svg class="h-3 w-3 text-blue-400" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M12 3c2.755 0 5.455.232 8.083.678.533.09.917.556.917 1.096v1.044a2.25 2.25 0 01-.659 1.591l-5.432 5.432a2.25 2.25 0 00-.659 1.591v2.927a2.25 2.25 0 01-1.244 2.013L9.75 21v-6.568a2.25 2.25 0 00-.659-1.591L3.659 7.409A2.25 2.25 0 013 5.818V4.774c0-.54.384-1.006.917-1.096A48.32 48.32 0 0112 3z" /></svg>
                    <span class="text-blue-500">Hasil filter</span>
                @else
                    <span>Tanggal akhir sudah lewat</span>
                @endif
            </div>
        </div>

        {{-- Masih Berlaku --}}
        <div class="stat-card rounded-2xl bg-white border border-gray-100 p-5 shadow-sm">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider">Masih Berlaku</p>
                    <p class="text-3xl font-bold text-amber-500 mt-2">{{ number_format($totalBerlaku) }}</p>
                </div>
                <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-gradient-to-br from-amber-50 to-amber-100">
                    <svg class="h-6 w-6 text-amber-500" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z" />
                    </svg>
                </div>
            </div>
            <div class="mt-3 flex items-center gap-1 text-xs text-gray-400">
                @if($isFiltered)
                    <svg class="h-3 w-3 text-blue-400" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M12 3c2.755 0 5.455.232 8.083.678.533.09.917.556.917 1.096v1.044a2.25 2.25 0 01-.659 1.591l-5.432 5.432a2.25 2.25 0 00-.659 1.591v2.927a2.25 2.25 0 01-1.244 2.013L9.75 21v-6.568a2.25 2.25 0 00-.659-1.591L3.659 7.409A2.25 2.25 0 013 5.818V4.774c0-.54.384-1.006.917-1.096A48.32 48.32 0 0112 3z" /></svg>
                    <span class="text-blue-500">Hasil filter</span>
                @else
                    <span>Belum kadaluarsa</span>
                @endif
            </div>
        </div>
        {{-- Indeks Kerja Sama BSKJI --}}
        <div class="stat-card rounded-2xl bg-white border border-gray-100 p-5 shadow-sm">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider text-[10px]">Indeks Kerja Sama</p>
                    <p class="text-xl font-bold text-indigo-600 mt-2">{{ number_format($totalIndex, 8) }}</p>
                </div>
                <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-gradient-to-br from-indigo-50 to-indigo-100 shrink-0">
                    <svg class="h-6 w-6 text-indigo-600" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 13.125C3 12.504 3.504 12 4.125 12h2.25c.621 0 1.125.504 1.125 1.125v6.75C7.5 20.496 6.996 21 6.375 21h-2.25A1.125 1.125 0 013 19.875v-6.75zM9.75 8.625c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125v11.25c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 01-1.125-1.125V8.625zM16.5 4.125c0-.621.504-1.125 1.125-1.125h2.25C20.496 3 21 3.504 21 4.125v15.75c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 01-1.125-1.125V4.125z" />
                    </svg>
                </div>
            </div>
            <div class="mt-3 flex items-center gap-1 text-[10px] text-gray-400">
                <span>BSKJI Performance</span>
            </div>
        </div>
    </div>

    {{-- Data Table --}}
    <div class="rounded-2xl bg-white border border-gray-100 shadow-sm overflow-hidden">
        {{-- Table Header --}}
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 border-b border-gray-100 px-6 py-4">
            <h2 class="text-base font-semibold text-gray-900">Daftar Kerja Sama Terbaru</h2>
            <div class="flex items-center gap-2">
                <a href="{{ route('dashboard', array_merge(request()->except('status'), ['status' => ''])) }}" class="rounded-lg px-3 py-1.5 text-xs font-medium {{ !request('status') ? 'bg-blue-50 text-blue-600' : 'text-gray-500 hover:bg-gray-50' }} transition-colors">
                    Semua
                </a>
                <a href="{{ route('dashboard', array_merge(request()->except('status'), ['status' => 'AKTIF'])) }}" class="rounded-lg px-3 py-1.5 text-xs font-medium {{ request('status') == 'AKTIF' ? 'bg-emerald-50 text-emerald-600' : 'text-gray-500 hover:bg-gray-50' }} transition-colors">
                    Aktif
                </a>
                <a href="{{ route('dashboard', array_merge(request()->except('status'), ['status' => 'INAKTIF'])) }}" class="rounded-lg px-3 py-1.5 text-xs font-medium {{ request('status') == 'INAKTIF' ? 'bg-red-50 text-red-600' : 'text-gray-500 hover:bg-gray-50' }} transition-colors">
                    Inaktif
                </a>
            </div>
        </div>

        {{-- Table --}}
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead>
                    <tr class="border-b border-gray-100 text-left">
                        <th class="px-6 py-3.5 text-xs font-semibold text-gray-400 uppercase tracking-wider whitespace-nowrap">No. MoU</th>
                        <th class="px-6 py-3.5 text-xs font-semibold text-gray-400 uppercase tracking-wider">Balai</th>
                        <th class="px-6 py-3.5 text-xs font-semibold text-gray-400 uppercase tracking-wider">Judul Perjanjian</th>
                        <th class="px-6 py-3.5 text-xs font-semibold text-gray-400 uppercase tracking-wider">Mitra</th>
                        <th class="px-6 py-3.5 text-xs font-semibold text-gray-400 uppercase tracking-wider whitespace-nowrap">Asal Negara</th>
                        <th class="px-6 py-3.5 text-xs font-semibold text-gray-400 uppercase tracking-wider">Periode</th>
                        <th class="px-6 py-3.5 text-xs font-semibold text-gray-400 uppercase tracking-wider text-center">Status</th>
                        <th class="px-6 py-3.5 text-xs font-semibold text-gray-400 uppercase tracking-wider"></th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    @forelse($kerjaSama as $item)
                        <tr class="table-row group hover:bg-blue-50/30 transition-colors duration-150">
                            <td class="px-6 py-4">
                                <span class="text-xs font-bold text-blue-600 bg-blue-50 px-2 py-1 rounded-lg whitespace-nowrap">{{ $item->kode_kerjasama }}</span>
                            </td>
                            <td class="px-6 py-4">
                                <span class="text-sm font-semibold text-gray-800">{{ $item->balai }}</span>
                            </td>
                            <td class="px-6 py-4 max-w-[250px]">
                                <p class="text-sm font-semibold text-gray-800 truncate">{{ $item->judul_perjanjian }}</p>
                                <p class="text-xs text-blue-500 mt-0.5">{{ $item->ruang_lingkup_umum ?? '-' }}</p>
                            </td>
                            <td class="px-6 py-4">
                                <p class="text-sm text-gray-700">{{ $item->para_pihak ?? '-' }}</p>
                                <p class="text-xs text-gray-400 mt-0.5">{{ $item->jenis_pihak ?? '-' }}</p>
                            </td>
                            <td class="px-6 py-4">
                                @php
                                    $negara = $item->negara_mitra ?? 'Indonesia';
                                    $isDomestik = strtolower($negara) === 'indonesia';
                                @endphp
                                <span class="inline-flex items-center gap-1.5 rounded-full px-2.5 py-1 text-xs font-semibold whitespace-nowrap
                                             {{ $isDomestik ? 'bg-blue-50 text-blue-700' : 'bg-purple-50 text-purple-700' }}">
                                    {{ $isDomestik ? '🇮🇩' : '🌍' }} {{ $negara }}
                                </span>
                            </td>
                            <td class="px-6 py-4">
                                <div class="flex flex-col gap-0.5 text-xs text-gray-600">
                                    <span>{{ $item->tanggal_penandatangan ? $item->tanggal_penandatangan->format('d/m/Y') : '-' }}</span>
                                    <span class="text-gray-400">s/d {{ $item->tanggal_akhir ? $item->tanggal_akhir->format('d/m/Y') : '-' }}</span>
                                </div>
                            </td>
                            <td class="px-6 py-4 text-center">
                                @php $ipStatuses = ['Penjajakan','Rapat Kedua','Penentuan PIC']; @endphp
                                @if($item->status === 'AKTIF')
                                    <span class="status-active inline-flex items-center gap-1.5 rounded-full bg-emerald-50 px-3 py-1 pl-5 text-xs font-semibold text-emerald-600 border border-emerald-100">
                                        AKTIF
                                    </span>
                                @elseif(in_array($item->status, $ipStatuses))
                                    <span class="inline-flex items-center gap-1.5 rounded-full bg-blue-50 px-3 py-1 pl-4 text-xs font-semibold text-blue-600 border border-blue-100">
                                        <span class="w-1.5 h-1.5 rounded-full bg-blue-400 animate-pulse"></span>
                                        {{ $item->status }}
                                    </span>
                                @elseif($item->status && !in_array($item->status, ['DRAFT', 'Tidak Aktif']))
                                    <span class="inline-flex items-center rounded-full bg-gray-50 px-3 py-1 text-xs font-semibold text-gray-500 border border-gray-200">
                                        {{ $item->status }}
                                    </span>
                                @else
                                    <span class="inline-flex items-center justify-center whitespace-nowrap rounded-full bg-red-50 px-3 py-1 text-xs font-semibold text-red-500 border border-red-100">
                                        INAKTIF
                                    </span>
                                @endif
                            </td>
                            <td class="px-6 py-4">
                                <a href="{{ route('kerja-sama.show', $item->kode_kerjasama) }}" 
                                   class="rounded-lg p-2 text-gray-400 hover:bg-blue-50 hover:text-blue-600 transition-colors inline-flex">
                                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 6H5.25A2.25 2.25 0 003 8.25v10.5A2.25 2.25 0 005.25 21h10.5A2.25 2.25 0 0018 18.75V10.5m-10.5 6L21 3m0 0h-5.25M21 3v5.25" />
                                    </svg>
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-6 py-12 text-center">
                                <div class="flex flex-col items-center">
                                    <svg class="h-12 w-12 text-gray-300 mb-3" fill="none" viewBox="0 0 24 24" stroke-width="1" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M20.25 7.5l-.625 10.632a2.25 2.25 0 01-2.247 2.118H6.622a2.25 2.25 0 01-2.247-2.118L3.75 7.5M10 11.25h4M3.375 7.5h17.25c.621 0 1.125-.504 1.125-1.125v-1.5c0-.621-.504-1.125-1.125-1.125H3.375c-.621 0-1.125.504-1.125 1.125v1.5c0 .621.504 1.125 1.125 1.125z" />
                                    </svg>
                                    <p class="text-sm text-gray-400">Belum ada data kerja sama</p>
                                    <a href="{{ route('kerja-sama.create') }}" class="mt-3 text-sm font-medium text-blue-600 hover:text-blue-700">+ Tambahkan Laporan Baru</a>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Pagination --}}
        @if($kerjaSama->hasPages())
            <div class="border-t border-gray-100 px-6 py-4">
                {{ $kerjaSama->links() }}
            </div>
        @endif
    </div>
@endsection
