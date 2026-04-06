@extends('layouts.app')

@section('title', 'Detail Pengajuan - BSKJI')

@section('content')
    <div class="max-w-3xl mx-auto">
        {{-- Back --}}
        <a href="{{ route('pengajuan.index') }}" class="inline-flex items-center gap-2 text-sm text-gray-500 hover:text-gray-800 mb-6 transition-colors">
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18"/></svg>
            Kembali ke Daftar Pengajuan
        </a>

        @php
            $statusMap = [
                'pending'   => ['label' => 'Menunggu Review',  'class' => 'badge-pending'],
                'diproses'  => ['label' => 'Sedang Diproses',  'class' => 'badge-diproses'],
                'disetujui' => ['label' => 'Disetujui',        'class' => 'badge-disetujui'],
                'ditolak'   => ['label' => 'Ditolak',          'class' => 'badge-ditolak'],
            ];
            $sm = $statusMap[$pengajuan->status] ?? ['label' => $pengajuan->status, 'class' => ''];
        @endphp

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            {{-- Main Card --}}
            <div class="lg:col-span-2 space-y-5">
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
                    <div class="flex items-start justify-between gap-4 mb-5">
                        <div>
                            <h2 class="text-lg font-bold text-gray-900">{{ $pengajuan->judul }}</h2>
                            @if($pengajuan->nomor_surat)
                                <p class="text-sm font-mono text-gray-500 mt-0.5">{{ $pengajuan->nomor_surat }}</p>
                            @endif
                        </div>
                        <span class="{{ $sm['class'] }} text-xs font-bold px-3 py-1.5 rounded-full whitespace-nowrap">
                            {{ $sm['label'] }}
                        </span>
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider mb-1">Jenis Surat</p>
                            <p class="text-sm font-medium text-gray-800">{{ $pengajuan->jenis_surat }}</p>
                        </div>
                        <div>
                            <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider mb-1">Tgl Pengajuan</p>
                            <p class="text-sm font-medium text-gray-800">{{ $pengajuan->tanggal_pengajuan->format('d F Y') }}</p>
                        </div>
                        @if($pengajuan->tujuan)
                            <div>
                                <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider mb-1">Ditujukan</p>
                                <p class="text-sm font-medium text-gray-800">{{ $pengajuan->tujuan }}</p>
                            </div>
                        @endif
                        @if($pengajuan->tanggal_dibutuhkan)
                            <div>
                                <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider mb-1">Dibutuhkan</p>
                                <p class="text-sm font-medium text-gray-800">{{ $pengajuan->tanggal_dibutuhkan->format('d F Y') }}</p>
                            </div>
                        @endif
                    </div>

                    <div class="mt-4">
                        <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider mb-2">Keperluan</p>
                        <div class="bg-gray-50 rounded-xl p-4 text-sm text-gray-700 leading-relaxed">{{ $pengajuan->keperluan }}</div>
                    </div>

                    {{-- Catatan Admin --}}
                    @if($pengajuan->catatan_admin)
                        <div class="mt-4">
                            <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider mb-2">Catatan dari Admin</p>
                            <div class="bg-amber-50 border border-amber-200 rounded-xl p-4 text-sm text-amber-800 leading-relaxed flex gap-2">
                                <svg class="h-4 w-4 text-amber-500 shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M7.5 8.25h9m-9 3H12m-9.75 1.51c0 1.6 1.123 2.994 2.707 3.227 1.129.166 2.27.293 3.423.379.35.026.67.21.865.501L12 21l2.755-4.133a1.14 1.14 0 01.865-.501 48.172 48.172 0 003.423-.379c1.584-.233 2.707-1.626 2.707-3.228V6.741c0-1.602-1.123-2.995-2.707-3.228A48.394 48.394 0 0012 3c-2.392 0-4.744.175-7.043.513C3.373 3.746 2.25 5.14 2.25 6.741v6.018z" />
                                </svg>
                                {{ $pengajuan->catatan_admin }}
                            </div>
                        </div>
                    @endif

                    @if($pengajuan->approved_by && $pengajuan->approvedBy)
                        <div class="mt-4 flex items-center gap-2 text-xs text-gray-400 border-t border-gray-100 pt-4">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            Ditangani oleh <strong class="text-gray-600">{{ $pengajuan->approvedBy->name }}</strong>
                            pada {{ $pengajuan->approved_at?->format('d M Y, H:i') }}
                        </div>
                    @endif
                </div>

                {{-- Actions --}}
                @if($pengajuan->status === 'pending')
                    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-5">
                        <h3 class="text-sm font-bold text-gray-800 mb-4">Tindakan</h3>
                        <div class="flex items-center gap-3">
                            <a href="{{ route('pengajuan.edit', $pengajuan->id) }}"
                               class="inline-flex items-center gap-2 rounded-xl bg-blue-50 text-blue-700 border border-blue-200 px-4 py-2.5 text-sm font-semibold hover:bg-blue-100 transition-all">
                                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931z" />
                                </svg>
                                Edit Pengajuan
                            </a>
                            <form method="POST" action="{{ route('pengajuan.destroy', $pengajuan->id) }}"
                                  onsubmit="return confirm('Batalkan pengajuan ini? Tindakan ini tidak bisa diurungkan.')">
                                @csrf @method('DELETE')
                                <button type="submit"
                                        class="inline-flex items-center gap-2 rounded-xl bg-red-50 text-red-600 border border-red-200 px-4 py-2.5 text-sm font-semibold hover:bg-red-100 transition-all">
                                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                                    </svg>
                                    Batalkan
                                </button>
                            </form>
                        </div>
                    </div>
                @endif
            </div>

            {{-- Sidebar Timeline --}}
            <div class="space-y-5">
                {{-- Status Info --}}
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-5">
                    <h3 class="text-sm font-bold text-gray-800 mb-3">Status Pengajuan</h3>
                    @php
                        $steps = ['pending', 'diproses', 'disetujui'];
                        $isTolak = $pengajuan->status === 'ditolak';
                    @endphp
                    @if(!$isTolak)
                        <div class="space-y-3">
                            @foreach([
                                'pending'   => ['label' => 'Pengajuan Dikirim', 'desc' => 'Menunggu review admin'],
                                'diproses'  => ['label' => 'Sedang Diproses',   'desc' => 'Admin sedang memproses'],
                                'disetujui' => ['label' => 'Disetujui',         'desc' => 'Surat telah diterbitkan'],
                            ] as $key => $info)
                                @php
                                    $done = array_search($pengajuan->status, $steps) >= array_search($key, $steps);
                                    $current = $pengajuan->status === $key;
                                @endphp
                                <div class="flex items-start gap-3">
                                    <div class="w-6 h-6 rounded-full flex items-center justify-center flex-shrink-0 mt-0.5
                                        {{ $done ? ($current ? 'bg-blue-500' : 'bg-emerald-500') : 'bg-gray-100' }}">
                                        @if($done && !$current)
                                            <svg class="w-3 h-3 text-white" fill="none" viewBox="0 0 24 24" stroke-width="3" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5"/></svg>
                                        @else
                                            <div class="w-2 h-2 rounded-full {{ $done ? 'bg-white' : 'bg-gray-300' }}"></div>
                                        @endif
                                    </div>
                                    <div>
                                        <p class="text-xs font-semibold {{ $current ? 'text-blue-600' : ($done ? 'text-gray-700' : 'text-gray-400') }}">{{ $info['label'] }}</p>
                                        <p class="text-[11px] text-gray-400">{{ $info['desc'] }}</p>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="flex items-start gap-3">
                            <div class="w-6 h-6 rounded-full bg-red-500 flex items-center justify-center flex-shrink-0">
                                <svg class="w-3 h-3 text-white" fill="none" viewBox="0 0 24 24" stroke-width="3" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                            </div>
                            <div>
                                <p class="text-xs font-semibold text-red-600">Pengajuan Ditolak</p>
                                <p class="text-[11px] text-gray-400">Lihat catatan dari admin</p>
                            </div>
                        </div>
                    @endif
                </div>

                {{-- Timeline --}}
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-5">
                    <h3 class="text-sm font-bold text-gray-800 mb-4">Timeline</h3>
                    <div class="space-y-3">
                        <div class="flex items-start gap-3">
                            <div class="w-6 h-6 rounded-full bg-blue-100 flex items-center justify-center flex-shrink-0 mt-0.5">
                                <div class="w-2 h-2 rounded-full bg-blue-500"></div>
                            </div>
                            <div>
                                <p class="text-xs font-semibold text-gray-700">Pengajuan dibuat</p>
                                <p class="text-xs text-gray-400">{{ $pengajuan->created_at->format('d M Y, H:i') }}</p>
                            </div>
                        </div>
                        @if($pengajuan->approved_at)
                            <div class="flex items-start gap-3">
                                <div class="w-6 h-6 rounded-full {{ $pengajuan->status === 'disetujui' ? 'bg-emerald-100' : 'bg-red-100' }} flex items-center justify-center flex-shrink-0 mt-0.5">
                                    <div class="w-2 h-2 rounded-full {{ $pengajuan->status === 'disetujui' ? 'bg-emerald-500' : 'bg-red-500' }}"></div>
                                </div>
                                <div>
                                    <p class="text-xs font-semibold text-gray-700">{{ ucfirst($pengajuan->status) }}</p>
                                    <p class="text-xs text-gray-400">{{ $pengajuan->approved_at->format('d M Y, H:i') }}</p>
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
