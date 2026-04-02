@extends('layouts.app')

@section('title', $kerjaSama->kode_kerjasama . ' - ' . $kerjaSama->judul_perjanjian)

@section('content')
    {{-- Page Header --}}
    <div class="flex items-center justify-between mb-8">
        <div>
            <div class="flex items-center gap-2 text-sm text-gray-400 mb-1">
                <a href="{{ route('dashboard') }}" class="hover:text-blue-500 transition-colors">Dashboard</a>
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5" />
                </svg>
                <span class="text-blue-500 font-medium">{{ $kerjaSama->kode_kerjasama }}</span>
            </div>
            <h1 class="text-2xl font-bold text-gray-900">Detail Kerja Sama</h1>
        </div>
        <div class="flex items-center gap-2">
            <a href="{{ route('kerja-sama.edit', $kerjaSama->kode_kerjasama) }}" 
               class="flex items-center gap-2 rounded-xl border border-gray-200 bg-white px-4 py-2.5 text-sm font-medium text-gray-600 hover:bg-gray-50 transition-colors">
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0115.75 21H5.25A2.25 2.25 0 013 18.75V8.25A2.25 2.25 0 015.25 6H10" />
                </svg>
                Edit
            </a>
            <form action="{{ route('kerja-sama.destroy', $kerjaSama->kode_kerjasama) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus data ini?')">
                @csrf
                @method('DELETE')
                <button type="submit" class="flex items-center gap-2 rounded-xl border border-red-200 bg-white px-4 py-2.5 text-sm font-medium text-red-500 hover:bg-red-50 transition-colors">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0" />
                    </svg>
                    Hapus
                </button>
            </form>
        </div>
    </div>

    {{-- Success Message --}}
    @if(session('success'))
        <div class="mb-6 rounded-xl bg-emerald-50 border border-emerald-200 p-4 flex items-center gap-3">
            <svg class="h-5 w-5 text-emerald-500 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
            <p class="text-sm text-emerald-700 font-medium">{{ session('success') }}</p>
        </div>
    @endif

    <div class="mx-auto max-w-4xl space-y-6">
        {{-- Main Info Card --}}
        <div class="rounded-2xl bg-white border border-gray-100 shadow-sm overflow-hidden">
            <div class="bg-gradient-to-r from-blue-600 via-blue-500 to-indigo-600 p-6 sm:p-8">
                <div class="flex items-start justify-between">
                    <div>
                        <div class="flex items-center gap-2 mb-3">
                            <span class="inline-flex items-center rounded-lg bg-white/20 backdrop-blur-sm px-3 py-1 text-xs font-bold text-white">
                                {{ $kerjaSama->kode_kerjasama }}
                            </span>
                            <span class="inline-flex items-center rounded-lg bg-white/10 backdrop-blur-sm px-3 py-1 text-xs font-medium text-white/80">
                                {{ $kerjaSama->ruang_lingkup_umum ?? '-' }}
                            </span>
                        </div>
                        <h2 class="text-xl sm:text-2xl font-bold text-white mb-2">{{ $kerjaSama->judul_perjanjian }}</h2>
                        <p class="text-blue-100 text-sm">{{ $kerjaSama->balai }}</p>
                    </div>
                    @php
                        $inProgressStatuses = ['Penjajakan', 'Rapat Kedua', 'Penentuan PIC'];
                    @endphp
                    @if($kerjaSama->status === 'AKTIF')
                        <span class="inline-flex items-center gap-1.5 rounded-xl bg-emerald-400/20 backdrop-blur-sm px-4 py-2 text-sm font-bold text-white border border-emerald-300/30">
                            <span class="h-2 w-2 rounded-full bg-emerald-400 animate-pulse"></span>
                            AKTIF
                        </span>
                    @elseif(in_array($kerjaSama->status, $inProgressStatuses))
                        <span class="inline-flex items-center gap-1.5 rounded-xl bg-blue-400/20 backdrop-blur-sm px-4 py-2 text-sm font-bold text-white border border-blue-300/30">
                            <span class="h-2 w-2 rounded-full bg-blue-300 animate-pulse"></span>
                            {{ $kerjaSama->status }}
                        </span>
                    @else
                        <span class="inline-flex items-center gap-1.5 rounded-xl bg-red-400/20 backdrop-blur-sm px-4 py-2 text-sm font-bold text-white border border-red-300/30">
                            Tidak Aktif
                        </span>
                    @endif
                </div>
            </div>

            <div class="grid grid-cols-2 sm:grid-cols-4 divide-x divide-gray-100 border-b border-gray-100">
                <div class="p-5 text-center">
                    <p class="text-xs text-gray-400 font-medium uppercase tracking-wider">Tgl Penandatangan</p>
                    <p class="text-sm font-bold text-gray-800 mt-1">{{ $kerjaSama->tanggal_penandatangan ? $kerjaSama->tanggal_penandatangan->format('d M Y') : '-' }}</p>
                </div>
                <div class="p-5 text-center">
                    <p class="text-xs text-gray-400 font-medium uppercase tracking-wider">Tgl Akhir</p>
                    <p class="text-sm font-bold text-gray-800 mt-1">{{ $kerjaSama->tanggal_akhir ? $kerjaSama->tanggal_akhir->format('d M Y') : '-' }}</p>
                </div>
                <div class="p-5 text-center">
                    <p class="text-xs text-gray-400 font-medium uppercase tracking-wider">Durasi</p>
                    <p class="text-sm font-bold text-gray-800 mt-1">{{ $kerjaSama->durasi_perjanjian ?? '-' }}</p>
                </div>
                <div class="p-5 text-center">
                    <p class="text-xs text-gray-400 font-medium uppercase tracking-wider">Jenis Pihak</p>
                    <p class="text-sm font-bold text-gray-800 mt-1 capitalize">{{ $kerjaSama->jenis_pihak ?? '-' }}</p>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            {{-- Mitra Info --}}
            <div class="rounded-2xl bg-white border border-gray-100 shadow-sm p-6">
                <div class="flex items-center gap-2 mb-5">
                    <div class="flex h-8 w-8 items-center justify-center rounded-lg bg-indigo-50 text-indigo-500">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 21h19.5m-18-18v18m10.5-18v18m6-13.5V21M6.75 6.75h.75m-.75 3h.75m-.75 3h.75m3-6h.75m-.75 3h.75m-.75 3h.75M6.75 21v-3.375c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21M3 3h12m-.75 4.5H21m-3.75 3.75h.008v.008h-.008v-.008zm0 3h.008v.008h-.008v-.008zm0 3h.008v.008h-.008v-.008z" />
                        </svg>
                    </div>
                    <h3 class="text-sm font-bold text-gray-700">Informasi Mitra / Para Pihak</h3>
                </div>
                <div class="space-y-4">
                    <div>
                        <p class="text-xs text-gray-400 font-medium">Nama Mitra / Para Pihak</p>
                        <p class="text-sm font-semibold text-gray-800 mt-0.5">{{ $kerjaSama->para_pihak ?? '-' }}</p>
                    </div>
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <p class="text-xs text-gray-400 font-medium">Jenis Pihak</p>
                            <p class="text-sm font-medium text-gray-700 mt-0.5 capitalize">{{ $kerjaSama->jenis_pihak ?? '-' }}</p>
                        </div>
                        <div>
                            <p class="text-xs text-gray-400 font-medium">Ruang Lingkup</p>
                            <p class="text-sm font-medium text-gray-700 mt-0.5">{{ $kerjaSama->ruang_lingkup ?? '-' }}</p>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Detail Perjanjian --}}
            <div class="rounded-2xl bg-white border border-gray-100 shadow-sm p-6">
                <div class="flex items-center gap-2 mb-5">
                    <div class="flex h-8 w-8 items-center justify-center rounded-lg bg-blue-50 text-blue-500">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 012.25-2.25h13.5A2.25 2.25 0 0121 7.5v11.25m-18 0A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75m-18 0v-7.5A2.25 2.25 0 015.25 9h13.5A2.25 2.25 0 0121 11.25v7.5" />
                        </svg>
                    </div>
                    <h3 class="text-sm font-bold text-gray-700">Detail Perjanjian</h3>
                </div>
                <div class="space-y-4">
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <p class="text-xs text-gray-400 font-medium">Durasi Asli</p>
                            <p class="text-sm font-medium text-gray-700 mt-0.5">{{ $kerjaSama->durasi_asli ?? '-' }}</p>
                        </div>
                        <div>
                            <p class="text-xs text-gray-400 font-medium">Durasi (bulan)</p>
                            <p class="text-sm font-medium text-gray-700 mt-0.5">{{ $kerjaSama->durasi_bulan ? $kerjaSama->durasi_bulan . ' bulan' : '-' }}</p>
                        </div>
                    </div>
                    <div>
                        <p class="text-xs text-gray-400 font-medium">Proses Pelaksanaan</p>
                        <p class="text-sm font-medium text-gray-700 mt-0.5">{{ $kerjaSama->proses_pelaksanaan ?? '-' }}</p>
                    </div>
                    @if($kerjaSama->file_path)
                    <div>
                        <p class="text-xs text-gray-400 font-medium">Dokumen Lampiran</p>
                        <a href="{{ asset('storage/' . $kerjaSama->file_path) }}" target="_blank" class="inline-flex items-center gap-2 mt-2 px-4 py-2 bg-blue-50 text-blue-600 rounded-xl text-xs font-bold border border-blue-100 hover:bg-blue-100 transition-all">
                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5M7.5 12L12 16.5m0 0l4.5-4.5M12 16.5V3"/></svg>
                            Unduh Dokumen
                        </a>
                    </div>
                    @elseif($kerjaSama->link)
                    <div>
                        <p class="text-xs text-gray-400 font-medium">Link Dokumen</p>
                        <a href="{{ $kerjaSama->link }}" target="_blank" class="text-sm font-medium text-blue-600 hover:text-blue-700 mt-0.5 flex items-center gap-1">
                            <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M13.19 8.688a4.5 4.5 0 011.242 7.244l-4.5 4.5a4.5 4.5 0 01-6.364-6.364l1.757-1.757m13.35-.708l1.757-1.757a4.5 4.5 0 00-6.364-6.364l-4.5 4.5a4.5 4.5 0 001.242 7.244" />
                            </svg>
                            Buka Dokumen
                        </a>
                    </div>
                    @endif
                </div>
            </div>
        </div>

        {{-- Kendala --}}
        @if($kerjaSama->kendala)
            <div class="rounded-2xl bg-white border border-gray-100 shadow-sm p-6">
                <h3 class="text-sm font-bold text-gray-700 mb-3">Kendala / Keterangan</h3>
                <p class="text-sm text-gray-600 leading-relaxed">{{ $kerjaSama->kendala }}</p>
            </div>
        @endif

        {{-- Back Button --}}
        <div class="flex justify-start">
            <a href="{{ route('dashboard') }}" class="flex items-center gap-2 text-sm font-medium text-gray-500 hover:text-blue-600 transition-colors">
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18" />
                </svg>
                Kembali ke Dashboard
            </a>
        </div>
    </div>
@endsection
