@extends('admin.layouts.admin')

@section('title', 'Review Pengajuan - Admin')
@section('page-title', 'Review Pengajuan Kerja Sama')

@section('content')
    <a href="{{ route('admin.pengajuan-ks') }}" class="inline-flex items-center gap-2 text-sm text-gray-500 hover:text-gray-800 mb-6 transition-colors">
        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18"/></svg>
        Kembali ke Daftar
    </a>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        {{-- Kolom Kiri: Detail Data --}}
        <div class="lg:col-span-2 space-y-5">
            {{-- Info Pengaju --}}
            <div class="rounded-2xl bg-white border border-gray-100 shadow-sm p-5">
                <div class="flex items-center gap-3 pb-4 border-b border-gray-100 mb-4">
                    <div class="h-10 w-10 rounded-full bg-gradient-to-br from-blue-400 to-indigo-500 flex items-center justify-center">
                        <span class="text-sm font-bold text-white">{{ strtoupper(substr($pengajuanKs->user->name ?? '?', 0, 1)) }}</span>
                    </div>
                    <div>
                        <p class="text-sm font-bold text-gray-800">{{ $pengajuanKs->user->name ?? '-' }}</p>
                        <p class="text-xs text-gray-400">{{ $pengajuanKs->user->jabatan ?? '' }} • {{ $pengajuanKs->user->unit_kerja ?? '-' }}</p>
                    </div>
                    <div class="ml-auto">
                        @php
                            $badge = match($pengajuanKs->status_pengajuan) {
                                'pending'   => 'badge-pending',
                                'disetujui' => 'badge-disetujui',
                                'ditolak'   => 'badge-ditolak',
                                default     => '',
                            };
                        @endphp
                        <span class="inline-flex items-center rounded-full px-3 py-1 text-xs font-semibold {{ $badge }}">
                            {{ $pengajuanKs->statusLabel }}
                        </span>
                    </div>
                </div>

                <h2 class="text-base font-bold text-gray-900 mb-4">{{ $pengajuanKs->judul_perjanjian }}</h2>

                <div class="grid grid-cols-2 gap-4">
                    @foreach([
                        'Balai / Unit Kerja' => $pengajuanKs->balai,
                        'Para Pihak / Mitra' => $pengajuanKs->para_pihak,
                        'Jenis Pihak' => $pengajuanKs->jenis_pihak,
                        'Ruang Lingkup Umum' => $pengajuanKs->ruang_lingkup_umum,
                        'Ruang Lingkup Detail' => $pengajuanKs->ruang_lingkup,
                        'Status Kerja Sama' => $pengajuanKs->status,
                        'Tgl Penandatangan' => $pengajuanKs->tanggal_penandatangan?->format('d M Y'),
                        'Tgl Akhir' => $pengajuanKs->tanggal_akhir?->format('d M Y'),
                        'Durasi' => $pengajuanKs->durasi_perjanjian,
                        'Proses Pelaksanaan' => $pengajuanKs->proses_pelaksanaan,
                    ] as $label => $value)
                        @if($value)
                        <div>
                            <p class="text-xs text-gray-400 font-medium">{{ $label }}</p>
                            <p class="text-sm font-semibold text-gray-800 mt-0.5">{{ $value }}</p>
                        </div>
                        @endif
                    @endforeach
                </div>

                @if($pengajuanKs->kendala)
                    <div class="mt-4 rounded-xl bg-gray-50 p-4">
                        <p class="text-xs text-gray-400 font-medium mb-1">Kendala / Keterangan</p>
                        <p class="text-sm text-gray-700 leading-relaxed">{{ $pengajuanKs->kendala }}</p>
                    </div>
                @endif

                @if($pengajuanKs->catatan_pengaju)
                    <div class="mt-4 rounded-xl bg-blue-50 border border-blue-100 p-4">
                        <p class="text-xs text-blue-600 font-semibold mb-1">Catatan dari Pengaju</p>
                        <p class="text-sm text-gray-700">{{ $pengajuanKs->catatan_pengaju }}</p>
                    </div>
                @endif

                @if($pengajuanKs->link)
                    <div class="mt-4">
                        <a href="{{ $pengajuanKs->link }}" target="_blank"
                           class="inline-flex items-center gap-2 text-sm text-blue-600 hover:text-blue-700">
                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M13.19 8.688a4.5 4.5 0 011.242 7.244l-4.5 4.5a4.5 4.5 0 01-6.364-6.364l1.757-1.757m13.35-.708l1.757-1.757a4.5 4.5 0 00-6.364-6.364l-4.5 4.5a4.5 4.5 0 001.242 7.244"/></svg>
                            Lihat Dokumen
                        </a>
                    </div>
                @endif
            </div>
        </div>

        {{-- Kolom Kanan: Panel Aksi --}}
        <div class="space-y-4">
            <div class="rounded-2xl bg-white border border-gray-100 shadow-sm p-5">
                <h3 class="text-sm font-bold text-gray-700 mb-1">Info Pengajuan</h3>
                <p class="text-xs text-gray-400 mb-4">Diajukan {{ $pengajuanKs->created_at->diffForHumans() }}</p>

                @if($pengajuanKs->status_pengajuan === 'pending')
                    {{-- ACC / SETUJUI --}}
                    <form action="{{ route('admin.pengajuan-ks.approve', $pengajuanKs->id) }}" method="POST" class="mb-3">
                        @csrf @method('PATCH')
                        <div class="mb-3">
                            <label class="block text-xs font-semibold text-gray-600 mb-1.5">
                                Nomor Surat Kerja Sama <span class="text-red-500">*</span>
                            </label>
                            <input type="text" name="nomor_surat" required
                                   placeholder="Contoh: 001/KS/BSKJI/III/2026"
                                   class="w-full rounded-xl border border-gray-200 bg-gray-50 px-3 py-2.5 text-sm text-gray-700 font-medium focus:border-emerald-400 focus:outline-none focus:ring-2 focus:ring-emerald-100 transition-all placeholder-gray-400">
                            <p class="text-[10px] text-gray-400 mt-1">Nomor surat resmi yang akan ditampilkan di sistem</p>
                        </div>
                        <div class="mb-3">
                            <label class="block text-xs font-semibold text-gray-600 mb-1.5">Catatan (opsional)</label>
                            <textarea name="catatan_admin" rows="2" placeholder="Catatan untuk member..."
                                      class="w-full rounded-xl border border-gray-200 bg-gray-50 px-3 py-2 text-sm text-gray-700 focus:border-emerald-400 focus:outline-none focus:ring-2 focus:ring-emerald-100 transition-all resize-none"></textarea>
                        </div>
                        <button type="submit"
                                onclick="return confirm('Setujui pengajuan ini? Data akan masuk ke database kerja sama.')"
                                class="w-full rounded-xl bg-emerald-500 px-4 py-3 text-sm font-bold text-white shadow-lg shadow-emerald-500/25 hover:bg-emerald-600 transition-all flex items-center justify-center gap-2">
                            ✅ Setujui & Tambahkan ke Database
                        </button>
                    </form>

                    <div class="border-t border-gray-100 pt-3">
                        {{-- TOLAK --}}
                        <form action="{{ route('admin.pengajuan-ks.reject', $pengajuanKs->id) }}" method="POST" id="rejectForm">
                            @csrf @method('PATCH')
                            <div class="mb-3">
                                <label class="block text-xs font-semibold text-gray-600 mb-1.5">Alasan Penolakan <span class="text-red-500">*</span></label>
                                <textarea name="catatan_admin" rows="3" placeholder="Jelaskan alasan penolakan..." required
                                          class="w-full rounded-xl border border-gray-200 bg-gray-50 px-3 py-2 text-sm text-gray-700 focus:border-red-400 focus:outline-none focus:ring-2 focus:ring-red-100 transition-all resize-none"></textarea>
                            </div>
                            <button type="submit"
                                    onclick="return confirm('Tolak pengajuan ini?')"
                                    class="w-full rounded-xl bg-red-500 px-4 py-2.5 text-sm font-bold text-white shadow-lg shadow-red-500/25 hover:bg-red-600 transition-all flex items-center justify-center gap-2">
                                ❌ Tolak Pengajuan
                            </button>
                        </form>
                    </div>

                @elseif($pengajuanKs->status_pengajuan === 'disetujui')
                    <div class="rounded-xl bg-emerald-50 border border-emerald-200 p-4 text-center">
                        <p class="text-2xl mb-2">✅</p>
                        <p class="text-sm font-bold text-emerald-700">Sudah Disetujui</p>
                        <p class="text-xs text-gray-500 mt-1">{{ $pengajuanKs->reviewed_at?->format('d M Y H:i') }}</p>
                        <p class="text-xs text-gray-400 mt-0.5">oleh {{ $pengajuanKs->reviewer?->name ?? '-' }}</p>
                    </div>
                    @if($pengajuanKs->catatan_admin)
                        <div class="mt-3 rounded-xl bg-gray-50 p-3">
                            <p class="text-xs text-gray-400 font-medium">Catatan</p>
                            <p class="text-sm text-gray-700 mt-0.5">{{ $pengajuanKs->catatan_admin }}</p>
                        </div>
                    @endif

                @elseif($pengajuanKs->status_pengajuan === 'ditolak')
                    <div class="rounded-xl bg-red-50 border border-red-200 p-4 text-center">
                        <p class="text-2xl mb-2">❌</p>
                        <p class="text-sm font-bold text-red-700">Ditolak</p>
                        <p class="text-xs text-gray-500 mt-1">{{ $pengajuanKs->reviewed_at?->format('d M Y H:i') }}</p>
                        <p class="text-xs text-gray-400 mt-0.5">oleh {{ $pengajuanKs->reviewer?->name ?? '-' }}</p>
                    </div>
                    @if($pengajuanKs->catatan_admin)
                        <div class="mt-3 rounded-xl bg-gray-50 p-3">
                            <p class="text-xs text-gray-400 font-medium">Alasan Penolakan</p>
                            <p class="text-sm text-gray-700 mt-0.5">{{ $pengajuanKs->catatan_admin }}</p>
                        </div>
                    @endif
                @endif
            </div>
        </div>
    </div>
@endsection
