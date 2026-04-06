@extends('layouts.app')

@section('title', 'Pengajuan Surat - BSKJI')

@section('content')
    {{-- Page Header --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-8">
        <div>
            <div class="flex items-center gap-2 text-sm text-gray-400 mb-1">
                <span>BSKJI</span>
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5" />
                </svg>
                <span class="text-blue-500 font-medium">Pengajuan Surat</span>
            </div>
            <h1 class="text-2xl sm:text-3xl font-bold text-gray-900">
                Pengajuan <span class="text-blue-600">Surat</span>
            </h1>
            <p class="text-sm text-gray-500 mt-1">Kelola pengajuan surat Anda ke admin</p>
        </div>
        <a href="{{ route('pengajuan.create') }}"
           class="inline-flex items-center gap-2 rounded-xl bg-blue-600 px-5 py-2.5 text-sm font-semibold text-white shadow-lg shadow-blue-600/25 hover:bg-blue-700 transition-all">
            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
            </svg>
            Buat Pengajuan
        </a>
    </div>

    {{-- Filter Tabs --}}
    <div class="flex items-center gap-2 mb-6 flex-wrap">
        <a href="{{ route('pengajuan.index') }}"
           class="rounded-xl px-4 py-2 text-sm font-medium {{ !request('status') ? 'bg-blue-600 text-white shadow-md shadow-blue-600/25' : 'bg-white text-gray-600 border border-gray-200 hover:bg-gray-50' }} transition-all">
            Semua
        </a>
        @foreach(['pending' => ['label' => 'Menunggu', 'color' => 'yellow'], 'diproses' => ['label' => 'Diproses', 'color' => 'blue'], 'disetujui' => ['label' => 'Disetujui', 'color' => 'emerald'], 'ditolak' => ['label' => 'Ditolak', 'color' => 'red']] as $status => $cfg)
            <a href="{{ route('pengajuan.index', ['status' => $status]) }}"
               class="rounded-xl px-4 py-2 text-sm font-medium transition-all
               {{ request('status') == $status
                  ? ($status == 'disetujui' ? 'bg-emerald-500 text-white' : ($status == 'ditolak' ? 'bg-red-500 text-white' : ($status == 'diproses' ? 'bg-blue-500 text-white' : 'bg-yellow-400 text-yellow-900')))
                  : 'bg-white text-gray-600 border border-gray-200 hover:bg-gray-50' }}">
                {{ $cfg['label'] }}
            </a>
        @endforeach
    </div>

    {{-- List --}}
    @if($pengajuans->isEmpty())
        <div class="rounded-2xl bg-white border border-gray-100 p-16 text-center shadow-sm">
            <svg class="h-16 w-16 text-gray-200 mx-auto mb-4" fill="none" viewBox="0 0 24 24" stroke-width="1" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z" />
            </svg>
            <p class="text-gray-400 text-sm mb-4">Belum ada pengajuan surat</p>
            <a href="{{ route('pengajuan.create') }}"
               class="inline-flex items-center gap-2 rounded-xl bg-blue-600 px-5 py-2.5 text-sm font-semibold text-white hover:bg-blue-700 transition-all">
                + Buat Pengajuan Pertama
            </a>
        </div>
    @else
        <div class="space-y-3">
            @foreach($pengajuans as $item)
                @php
                    $statusConfig = [
                        'pending'   => ['label' => 'Menunggu', 'class' => 'bg-yellow-50 text-yellow-700 border-yellow-200'],
                        'diproses'  => ['label' => 'Diproses',  'class' => 'bg-blue-50 text-blue-700 border-blue-200'],
                        'disetujui' => ['label' => 'Disetujui', 'class' => 'bg-emerald-50 text-emerald-700 border-emerald-200'],
                        'ditolak'   => ['label' => 'Ditolak',   'class' => 'bg-red-50 text-red-700 border-red-200'],
                    ];
                    $sc = $statusConfig[$item->status] ?? ['label' => $item->status, 'class' => 'bg-gray-50 text-gray-700 border-gray-200'];
                @endphp
                <div class="group rounded-2xl bg-white border border-gray-100 p-5 shadow-sm hover:shadow-md hover:border-blue-100 transition-all duration-200">
                    <div class="flex items-start justify-between gap-4">
                        <div class="flex-1 min-w-0">
                            <div class="flex items-center gap-3 mb-2">
                                <span class="inline-flex text-xs font-bold px-2.5 py-1 rounded-full border {{ $sc['class'] }}">
                                    {{ $sc['label'] }}
                                </span>
                                <span class="text-xs text-gray-400">{{ $item->jenis_surat }}</span>
                                @if($item->nomor_surat)
                                    <span class="text-xs font-mono text-gray-500 bg-gray-50 px-2 py-0.5 rounded-lg">{{ $item->nomor_surat }}</span>
                                @endif
                            </div>
                            <h3 class="text-sm font-bold text-gray-800 group-hover:text-blue-600 transition-colors mb-1">
                                {{ $item->judul }}
                            </h3>
                            <p class="text-xs text-gray-500 line-clamp-1">{{ $item->keperluan }}</p>
                        </div>
                        <div class="flex items-center gap-2 shrink-0">
                            <div class="text-right mr-2">
                                <p class="text-xs text-gray-400">Diajukan</p>
                                <p class="text-xs font-medium text-gray-600">{{ $item->tanggal_pengajuan->format('d M Y') }}</p>
                            </div>
                            <a href="{{ route('pengajuan.show', $item->id) }}"
                               class="rounded-xl p-2.5 text-gray-400 hover:bg-blue-50 hover:text-blue-600 transition-colors">
                                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 6H5.25A2.25 2.25 0 003 8.25v10.5A2.25 2.25 0 005.25 21h10.5A2.25 2.25 0 0018 18.75V10.5m-10.5 6L21 3m0 0h-5.25M21 3v5.25" />
                                </svg>
                            </a>
                            @if($item->status === 'pending')
                                <a href="{{ route('pengajuan.edit', $item->id) }}"
                                   class="rounded-xl p-2.5 text-gray-400 hover:bg-yellow-50 hover:text-yellow-600 transition-colors">
                                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931z" />
                                    </svg>
                                </a>
                                <form method="POST" action="{{ route('pengajuan.destroy', $item->id) }}" onsubmit="return confirm('Batalkan pengajuan ini?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="rounded-xl p-2.5 text-gray-400 hover:bg-red-50 hover:text-red-500 transition-colors">
                                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0" />
                                        </svg>
                                    </button>
                                </form>
                            @endif
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        {{-- Pagination --}}
        @if($pengajuans->hasPages())
            <div class="mt-6">
                {{ $pengajuans->links() }}
            </div>
        @endif
    @endif
@endsection
