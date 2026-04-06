@extends('layouts.app')

@section('title', 'Detail Pengajuan - BSKJI')

@section('content')
    <div class="max-w-3xl mx-auto">
        <a href="{{ route('pengajuan-ks.index') }}" class="inline-flex items-center gap-2 text-sm text-gray-500 hover:text-gray-800 mb-6 transition-colors">
            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18"/></svg>
            Kembali ke Daftar
        </a>

        @php
            $statusColor = match($pengajuanKs->status_pengajuan) {
                'pending'   => 'from-amber-500 to-orange-500',
                'disetujui' => 'from-emerald-500 to-teal-600',
                'ditolak'   => 'from-red-500 to-rose-600',
                default     => 'from-gray-500 to-gray-600',
            };
        @endphp

        <div class="rounded-2xl bg-white border border-gray-100 shadow-sm overflow-hidden">
            {{-- Header --}}
            <div class="bg-gradient-to-r {{ $statusColor }} px-6 py-5">
                <div class="flex items-start justify-between">
                    <div>
                        <p class="text-white/70 text-xs font-medium mb-1">Pengajuan #{{ $pengajuanKs->id }}</p>
                        <h2 class="text-lg font-bold text-white leading-tight">{{ $pengajuanKs->judul_perjanjian }}</h2>
                        <p class="text-white/80 text-sm mt-1">{{ $pengajuanKs->balai ?? '-' }}</p>
                    </div>
                    <span class="flex-shrink-0 inline-flex items-center gap-1.5 rounded-xl bg-white/20 px-3 py-1.5 text-sm font-bold text-white border border-white/20">
                        {{ $pengajuanKs->statusLabel }}
                    </span>
                </div>
            </div>

            {{-- Timeline Status --}}
            <div class="px-6 py-5 border-b border-gray-100">
                <div class="flex items-center gap-0">
                    @php $steps = [
                        ['label'=>'Diajukan','done'=>true,'icon'=>'📤'],
                        ['label'=>'Review Admin','done'=>$pengajuanKs->status_pengajuan !== 'pending','icon'=>'👀'],
                        ['label'=>$pengajuanKs->status_pengajuan === 'ditolak' ? 'Ditolak' : 'Disetujui','done'=>in_array($pengajuanKs->status_pengajuan,['disetujui','ditolak']),'icon'=>$pengajuanKs->status_pengajuan === 'ditolak' ? '❌' : '✅'],
                    ]; @endphp
                    @foreach($steps as $i => $step)
                        <div class="flex items-center {{ $i > 0 ? 'flex-1' : '' }}">
                            @if($i > 0)
                                <div class="flex-1 h-0.5 {{ $step['done'] ? 'bg-blue-500' : 'bg-gray-200' }} mx-2"></div>
                            @endif
                            <div class="flex flex-col items-center gap-1">
                                <div class="flex h-9 w-9 items-center justify-center rounded-full text-base
                                           {{ $step['done'] ? 'bg-blue-100' : 'bg-gray-100' }}">
                                    {{ $step['icon'] }}
                                </div>
                                <p class="text-xs font-medium {{ $step['done'] ? 'text-blue-600' : 'text-gray-400' }}">{{ $step['label'] }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            {{-- Catatan Admin (jika sudah diproses) --}}
            @if($pengajuanKs->catatan_admin && $pengajuanKs->status_pengajuan !== 'pending')
                <div class="mx-6 my-4 rounded-xl {{ $pengajuanKs->status_pengajuan === 'ditolak' ? 'bg-red-50 border-red-200' : 'bg-emerald-50 border-emerald-200' }} border p-4">
                    <p class="text-xs font-semibold text-gray-500 mb-1">Catatan Admin</p>
                    <p class="text-sm text-gray-700">{{ $pengajuanKs->catatan_admin }}</p>
                    <p class="text-xs text-gray-400 mt-2">Direview oleh {{ $pengajuanKs->reviewer?->name ?? '-' }} pada {{ $pengajuanKs->reviewed_at?->format('d M Y H:i') }}</p>
                </div>
            @endif

            {{-- Detail Data --}}
            <div class="p-6 space-y-5">
                <h3 class="text-sm font-bold text-gray-700 border-b border-gray-100 pb-2">Detail Kerja Sama yang Diajukan</h3>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <p class="text-xs text-gray-400 font-medium">Balai / Unit Kerja</p>
                        <p class="text-sm font-semibold text-gray-800 mt-0.5">{{ $pengajuanKs->balai ?? '-' }}</p>
                    </div>
                    <div>
                        <p class="text-xs text-gray-400 font-medium">Para Pihak / Mitra</p>
                        <p class="text-sm font-semibold text-gray-800 mt-0.5">{{ $pengajuanKs->para_pihak ?? '-' }}</p>
                    </div>
                    <div>
                        <p class="text-xs text-gray-400 font-medium">Jenis Pihak</p>
                        <p class="text-sm font-medium text-gray-700 mt-0.5 capitalize">{{ $pengajuanKs->jenis_pihak ?? '-' }}</p>
                    </div>
                    <div>
                        <p class="text-xs text-gray-400 font-medium">Ruang Lingkup</p>
                        <p class="text-sm font-medium text-gray-700 mt-0.5">{{ $pengajuanKs->ruang_lingkup ?? '-' }}</p>
                    </div>
                    <div>
                        <p class="text-xs text-gray-400 font-medium">Tgl Penandatangan</p>
                        <p class="text-sm font-medium text-gray-700 mt-0.5">{{ $pengajuanKs->tanggal_penandatangan?->format('d M Y') ?? '-' }}</p>
                    </div>
                    <div>
                        <p class="text-xs text-gray-400 font-medium">Tgl Akhir</p>
                        <p class="text-sm font-medium text-gray-700 mt-0.5">{{ $pengajuanKs->tanggal_akhir?->format('d M Y') ?? '-' }}</p>
                    </div>
                    <div>
                        <p class="text-xs text-gray-400 font-medium">Durasi Perjanjian</p>
                        <p class="text-sm font-medium text-gray-700 mt-0.5">{{ $pengajuanKs->durasi_perjanjian ?? '-' }}</p>
                    </div>
                    <div>
                        <p class="text-xs text-gray-400 font-medium">Status Kerja Sama</p>
                        <p class="text-sm font-medium text-gray-700 mt-0.5">{{ $pengajuanKs->status ?? '-' }}</p>
                    </div>
                </div>

                @if($pengajuanKs->kendala)
                    <div>
                        <p class="text-xs text-gray-400 font-medium">Kendala / Keterangan</p>
                        <p class="text-sm text-gray-700 mt-0.5 leading-relaxed">{{ $pengajuanKs->kendala }}</p>
                    </div>
                @endif

                @if($pengajuanKs->catatan_pengaju)
                    <div class="rounded-xl bg-blue-50 border border-blue-100 p-4">
                        <p class="text-xs text-blue-600 font-semibold mb-1">Catatan Pengaju</p>
                        <p class="text-sm text-gray-700">{{ $pengajuanKs->catatan_pengaju }}</p>
                    </div>
                @endif

                {{-- Batalkan jika masih pending --}}
                @if($pengajuanKs->status_pengajuan === 'pending')
                    <div class="flex justify-end pt-2 border-t border-gray-100">
                        <form action="{{ route('pengajuan-ks.destroy', $pengajuanKs->id) }}" method="POST"
                              onsubmit="return confirm('Batalkan pengajuan ini?')">
                            @csrf @method('DELETE')
                            <button type="submit"
                                    class="inline-flex items-center gap-2 rounded-xl border border-red-200 bg-white px-4 py-2 text-sm font-medium text-red-500 hover:bg-red-50 transition-all">
                                Batalkan Pengajuan
                            </button>
                        </form>
                    </div>
                @endif
            </div>
        </div>
    </div>
@endsection
