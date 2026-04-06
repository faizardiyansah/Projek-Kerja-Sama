@extends('layouts.app')

@section('title', 'Pengajuan Kerja Sama Saya - BSKJI')

@section('content')
    <div class="max-w-5xl mx-auto">
        {{-- Header --}}
        <div class="flex items-center justify-between mb-6">
            <div>
                <div class="flex items-center gap-2 text-sm text-gray-400 mb-1">
                    <a href="{{ route('dashboard') }}" class="hover:text-blue-500 transition-colors">Dashboard</a>
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5"/></svg>
                    <span class="font-medium text-gray-600">Pengajuan Kerja Sama</span>
                </div>
                <h1 class="text-2xl font-bold text-gray-900">Pengajuan <span class="text-blue-600">Kerja Sama</span> Saya</h1>
                <p class="text-sm text-gray-500 mt-1">Pantau status laporan kerja sama yang kamu ajukan ke admin.</p>
            </div>
            <a href="{{ route('kerja-sama.create') }}"
               class="inline-flex items-center gap-2 rounded-xl bg-blue-600 px-5 py-2.5 text-sm font-semibold text-white shadow-lg shadow-blue-600/25 hover:bg-blue-700 transition-all">
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/></svg>
                Ajukan Baru
            </a>
        </div>

        {{-- Flash --}}
        @if(session('success'))
            <div class="mb-5 flex items-center gap-3 rounded-xl bg-emerald-50 border border-emerald-200 px-4 py-3">
                <svg class="h-5 w-5 text-emerald-500 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                <p class="text-sm text-emerald-700 font-medium">{{ session('success') }}</p>
            </div>
        @endif

        {{-- Filter Tabs --}}
        <div class="flex items-center gap-2 mb-5">
            @foreach([''=>'Semua','pending'=>'Menunggu','disetujui'=>'Disetujui','ditolak'=>'Ditolak'] as $val => $label)
                <a href="{{ route('pengajuan-ks.index', $val ? ['status'=>$val] : []) }}"
                   class="rounded-xl px-4 py-2 text-sm font-medium transition-all border
                          {{ request('status') == $val ? 'bg-blue-600 text-white border-blue-600 shadow-md' : 'bg-white text-gray-600 border-gray-200 hover:border-blue-300' }}">
                    {{ $label }}
                </a>
            @endforeach
        </div>

        @if($pengajuans->isEmpty())
            <div class="rounded-2xl bg-white border border-gray-100 shadow-sm p-16 text-center">
                <div class="mx-auto w-16 h-16 rounded-2xl bg-gray-50 flex items-center justify-center mb-4">
                    <svg class="h-8 w-8 text-gray-300" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z"/>
                    </svg>
                </div>
                <p class="text-gray-500 font-medium mb-1">Belum ada pengajuan</p>
                <p class="text-sm text-gray-400 mb-5">Ajukan laporan kerja sama baru untuk ditinjau admin.</p>
                <a href="{{ route('kerja-sama.create') }}"
                   class="inline-flex items-center gap-2 rounded-xl bg-blue-600 px-5 py-2.5 text-sm font-semibold text-white hover:bg-blue-700 transition-all">
                    + Buat Pengajuan Pertama
                </a>
            </div>
        @else
            <div class="space-y-4">
                @foreach($pengajuans as $item)
                    @php
                        $badgeClass = match($item->status_pengajuan) {
                            'pending'   => 'bg-amber-50 text-amber-700 border-amber-200',
                            'disetujui' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
                            'ditolak'   => 'bg-red-50 text-red-700 border-red-200',
                            default     => 'bg-gray-50 text-gray-600 border-gray-200',
                        };
                        $badgeIcon = match($item->status_pengajuan) {
                            'pending'   => '🟡',
                            'disetujui' => '✅',
                            'ditolak'   => '❌',
                            default     => '⚪',
                        };
                    @endphp
                    <div class="rounded-2xl bg-white border border-gray-100 shadow-sm hover:shadow-md hover:border-blue-100 transition-all duration-200">
                        <div class="p-5 flex items-start gap-4">
                            <div class="flex-shrink-0 flex h-11 w-11 items-center justify-center rounded-xl bg-blue-50">
                                <svg class="h-5 w-5 text-blue-500" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z"/>
                                </svg>
                            </div>
                            <div class="flex-1 min-w-0">
                                <div class="flex items-start justify-between gap-3">
                                    <div>
                                        <p class="font-semibold text-gray-800 leading-snug">{{ Str::limit($item->judul_perjanjian, 80) }}</p>
                                        <div class="flex items-center gap-2 mt-1">
                                            <span class="text-[10px] font-bold uppercase tracking-wider px-2 py-0.5 rounded-md bg-gray-100 text-gray-500 border border-gray-200">
                                                {{ $item->tipe_laporan === 'rapat' ? 'Hasil Rapat' : 'MoU' }}
                                            </span>
                                            <p class="text-xs text-gray-400">{{ $item->balai ?? '-' }} • Diajukan {{ $item->created_at->diffForHumans() }}</p>
                                        </div>
                                    </div>
                                    <span class="flex-shrink-0 inline-flex items-center gap-1.5 rounded-full border px-3 py-1 text-xs font-semibold {{ $badgeClass }}">
                                        {{ $badgeIcon }} {{ $item->statusLabel }}
                                    </span>
                                </div>

                                @if($item->status_pengajuan === 'ditolak' && $item->catatan_admin)
                                    <div class="mt-3 rounded-lg bg-red-50 border border-red-100 px-3 py-2">
                                        <p class="text-xs text-red-600"><span class="font-semibold">Alasan ditolak:</span> {{ $item->catatan_admin }}</p>
                                    </div>
                                @elseif($item->status_pengajuan === 'disetujui')
                                    <div class="mt-3 rounded-lg bg-emerald-50 border border-emerald-100 px-3 py-2">
                                        <p class="text-xs text-emerald-600">✅ Pengajuan disetujui pada {{ $item->reviewed_at?->format('d M Y H:i') }}</p>
                                    </div>
                                @endif
                            </div>
                        </div>
                        <div class="border-t border-gray-50 px-5 py-3 flex items-center justify-between">
                            <div class="flex items-center gap-4 text-xs text-gray-400">
                                @if($item->para_pihak)<span>🏢 {{ Str::limit($item->para_pihak, 40) }}</span>@endif
                                @if($item->tanggal_penandatangan)<span>📅 {{ $item->tanggal_penandatangan->format('d M Y') }}</span>@endif
                            </div>
                            <div class="flex items-center gap-2">
                                <a href="{{ route('pengajuan-ks.show', $item->id) }}"
                                   class="rounded-lg px-3 py-1.5 text-xs font-medium text-blue-600 hover:bg-blue-50 transition-colors border border-blue-100">
                                    Detail
                                </a>
                                @if($item->status_pengajuan === 'pending')
                                    <form action="{{ route('pengajuan-ks.destroy', $item->id) }}" method="POST"
                                          onsubmit="return confirm('Batalkan pengajuan ini?')">
                                        @csrf @method('DELETE')
                                        <button type="submit"
                                                class="rounded-lg px-3 py-1.5 text-xs font-medium text-red-500 hover:bg-red-50 transition-colors border border-red-100">
                                            Batalkan
                                        </button>
                                    </form>
                                @endif
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="mt-6">{{ $pengajuans->links() }}</div>
        @endif
    </div>
@endsection
