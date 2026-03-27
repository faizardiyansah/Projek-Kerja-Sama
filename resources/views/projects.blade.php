@extends('layouts.app')

@section('title', 'Semua Kerja Sama - BSKJI')

@section('content')
    {{-- Page Header --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-8">
        <div>
            <div class="flex items-center gap-2 text-sm text-gray-400 mb-1">
                <span>BSKJI</span>
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5" />
                </svg>
                <span class="text-blue-500 font-medium">Semua Data</span>
            </div>
            <h1 class="text-2xl sm:text-3xl font-bold text-gray-900">
                Semua <span class="text-blue-600">Kerja Sama</span>
            </h1>
        </div>
        <div class="flex items-center gap-3">
            <form action="{{ route('projects') }}" method="GET" class="relative">
                <svg class="absolute left-3 top-1/2 -translate-y-1/2 h-4 w-4 text-gray-400" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z" />
                </svg>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari kerja sama..."
                       class="w-56 rounded-xl border border-gray-200 bg-gray-50 py-2.5 pl-10 pr-4 text-sm text-gray-600 placeholder-gray-400 focus:border-blue-400 focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-100 transition-all">
            </form>
            <a href="{{ route('kerja-sama.create') }}" 
               class="flex items-center gap-2 rounded-xl bg-blue-600 px-5 py-2.5 text-sm font-semibold text-white shadow-lg shadow-blue-600/25 hover:bg-blue-700 transition-all">
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                </svg>
                Lapor Baru
            </a>
        </div>
    </div>

    {{-- Filter Tabs --}}
    <div class="flex items-center gap-2 mb-6 flex-wrap">
        <a href="{{ route('projects', request()->except('status')) }}" class="rounded-xl px-4 py-2 text-sm font-medium {{ !request('status') ? 'bg-blue-600 text-white shadow-md shadow-blue-600/25' : 'bg-white text-gray-600 border border-gray-200 hover:bg-gray-50' }} transition-all">
            Semua
        </a>
        <a href="{{ route('projects', array_merge(request()->except('status'), ['status' => 'AKTIF'])) }}" class="rounded-xl px-4 py-2 text-sm font-medium {{ request('status') == 'AKTIF' ? 'bg-emerald-500 text-white shadow-md shadow-emerald-500/25' : 'bg-white text-gray-600 border border-gray-200 hover:bg-gray-50' }} transition-all">
            Aktif
        </a>
        <a href="{{ route('projects', array_merge(request()->except('status'), ['status' => 'Penjajakan'])) }}" class="rounded-xl px-4 py-2 text-sm font-medium {{ request('status') == 'Penjajakan' ? 'bg-amber-500 text-white shadow-md shadow-amber-500/25' : 'bg-white text-gray-600 border border-gray-200 hover:bg-gray-50' }} transition-all">
            Penjajakan
        </a>
        <a href="{{ route('projects', array_merge(request()->except('status'), ['status' => 'Rapat Kedua'])) }}" class="rounded-xl px-4 py-2 text-sm font-medium {{ request('status') == 'Rapat Kedua' ? 'bg-purple-500 text-white shadow-md shadow-purple-500/25' : 'bg-white text-gray-600 border border-gray-200 hover:bg-gray-50' }} transition-all">
            Rapat Kedua
        </a>
        <a href="{{ route('projects', array_merge(request()->except('status'), ['status' => 'Penentuan PIC'])) }}" class="rounded-xl px-4 py-2 text-sm font-medium {{ request('status') == 'Penentuan PIC' ? 'bg-cyan-500 text-white shadow-md shadow-cyan-500/25' : 'bg-white text-gray-600 border border-gray-200 hover:bg-gray-50' }} transition-all">
            Penentuan PIC
        </a>
    </div>

    {{-- Project Cards Grid --}}
    <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-5">
        @forelse($kerjaSama as $item)
            <div class="group rounded-2xl bg-white border border-gray-100 p-6 shadow-sm hover:shadow-md hover:border-blue-100 transition-all duration-300">
                {{-- Header --}}
                <div class="flex items-start justify-between mb-4">
                    <div class="flex items-center gap-3">
                        <div class="flex h-10 w-10 items-center justify-center rounded-xl 
                            {{ $item->status === 'AKTIF' ? 'bg-emerald-50 text-emerald-600' : 'bg-gray-50 text-gray-500' }}">
                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m2.25 0H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z" />
                            </svg>
                        </div>
                        <div>
                            <span class="text-[10px] font-bold text-blue-600 bg-blue-50 px-1.5 py-0.5 rounded">{{ $item->kode_kerjasama }}</span>
                            <p class="text-xs font-medium text-gray-400 mt-0.5">{{ $item->balai }}</p>
                        </div>
                    </div>
                    @php $ipStatuses = ['Penjajakan','Rapat Kedua','Penentuan PIC']; @endphp
                    @if($item->status === 'AKTIF')
                        <span class="status-active inline-flex items-center gap-1.5 rounded-full bg-emerald-50 px-2.5 py-1 pl-5 text-[10px] font-semibold text-emerald-600 border border-emerald-100">AKTIF</span>
                    @elseif(in_array($item->status, $ipStatuses))
                        <span class="inline-flex items-center gap-1 rounded-full bg-blue-50 px-2.5 py-1 text-[10px] font-semibold text-blue-600 border border-blue-100">
                            <span class="w-1.5 h-1.5 rounded-full bg-blue-400 animate-pulse"></span>
                            {{ $item->status }}
                        </span>
                    @elseif($item->status)
                        <span class="inline-flex items-center rounded-full bg-gray-50 px-2.5 py-1 text-[10px] font-semibold text-gray-500 border border-gray-200">{{ $item->status }}</span>
                    @else
                        <span class="inline-flex items-center justify-center rounded-full bg-red-50 px-2.5 py-1 text-[10px] font-semibold text-red-500 border border-red-100">Tidak Aktif</span>
                    @endif
                </div>

                {{-- Title --}}
                <h3 class="text-sm font-bold text-gray-800 mb-2 line-clamp-2 group-hover:text-blue-600 transition-colors">{{ $item->judul_perjanjian }}</h3>

                {{-- Mitra Info --}}
                <div class="flex items-center gap-2 mb-2">
                    <p class="text-xs text-gray-500 truncate">{{ $item->para_pihak ?? '-' }}</p>
                </div>
                <div class="flex items-center gap-2 mb-4">
                    <span class="text-[10px] px-1.5 py-0.5 rounded bg-violet-50 text-violet-500 font-medium">{{ $item->ruang_lingkup_umum ?? '-' }}</span>
                    <span class="text-gray-300">&bull;</span>
                    <span class="text-[10px] text-gray-400">{{ $item->jenis_pihak ?? '-' }}</span>
                    <span class="text-gray-300">&bull;</span>
                    @php
                        $neg = $item->negara_mitra ?? 'Indonesia';
                        $isDom = strtolower($neg) === 'indonesia';
                    @endphp
                    <span class="inline-flex items-center gap-1 text-[10px] font-semibold rounded-full px-1.5 py-0.5
                                 {{ $isDom ? 'bg-blue-50 text-blue-600' : 'bg-purple-50 text-purple-600' }}">
                        {{ $isDom ? '🇮🇩' : '🌍' }} {{ $neg }}
                    </span>
                </div>

                {{-- Footer --}}
                <div class="flex items-center justify-between pt-4 border-t border-gray-100">
                    <div class="flex items-center gap-1.5 text-xs text-gray-400">
                        <svg class="h-3 w-3" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 012.25-2.25h13.5A2.25 2.25 0 0121 7.5v11.25m-18 0A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75m-18 0v-7.5A2.25 2.25 0 015.25 9h13.5A2.25 2.25 0 0121 11.25v7.5" />
                        </svg>
                        {{ $item->durasi_perjanjian ?? '-' }}
                    </div>
                    <a href="{{ route('kerja-sama.show', $item->kode_kerjasama) }}" class="rounded-lg p-1.5 text-gray-400 hover:bg-blue-50 hover:text-blue-600 transition-colors">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 6H5.25A2.25 2.25 0 003 8.25v10.5A2.25 2.25 0 005.25 21h10.5A2.25 2.25 0 0018 18.75V10.5m-10.5 6L21 3m0 0h-5.25M21 3v5.25" />
                        </svg>
                    </a>
                </div>
            </div>
        @empty
            <div class="col-span-full flex flex-col items-center justify-center py-16">
                <svg class="h-16 w-16 text-gray-200 mb-4" fill="none" viewBox="0 0 24 24" stroke-width="1" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 12.75V12A2.25 2.25 0 014.5 9.75h15A2.25 2.25 0 0121.75 12v.75m-8.69-6.44l-2.12-2.12a1.5 1.5 0 00-1.061-.44H4.5A2.25 2.25 0 002.25 6v12a2.25 2.25 0 002.25 2.25h15A2.25 2.25 0 0021.75 18V9a2.25 2.25 0 00-2.25-2.25h-5.379a1.5 1.5 0 01-1.06-.44z" />
                </svg>
                <p class="text-gray-400 text-sm">Tidak ada data ditemukan</p>
            </div>
        @endforelse
    </div>

    {{-- Pagination --}}
    @if($kerjaSama->hasPages())
        <div class="mt-8">
            {{ $kerjaSama->links() }}
        </div>
    @endif
@endsection
