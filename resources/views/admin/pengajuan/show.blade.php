@extends('admin.layouts.admin')

@section('title', 'Detail Pengajuan')
@section('page-title', 'Detail Pengajuan Surat')

@section('content')
<div class="max-w-4xl mx-auto">
    {{-- Back Button --}}
    <a href="{{ route('admin.pengajuan') }}" class="inline-flex items-center gap-2 text-sm text-gray-500 hover:text-gray-800 mb-6 transition-colors">
        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18"/></svg>
        Kembali ke Daftar Pengajuan
    </a>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        {{-- Main Card --}}
        <div class="lg:col-span-2 space-y-5">
            {{-- Info Pengajuan --}}
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
                <div class="flex items-start justify-between gap-4 mb-5">
                    <div>
                        <h2 class="text-lg font-bold text-gray-900">{{ $pengajuan->judul }}</h2>
                        @if($pengajuan->nomor_surat)
                            <p class="text-sm font-mono text-gray-500 mt-0.5">{{ $pengajuan->nomor_surat }}</p>
                        @endif
                    </div>
                    @php $colors = ['pending'=>'badge-pending','diproses'=>'badge-diproses','disetujui'=>'badge-disetujui','ditolak'=>'badge-ditolak']; @endphp
                    <span class="{{ $colors[$pengajuan->status] ?? '' }} text-xs font-bold px-3 py-1.5 rounded-full whitespace-nowrap">
                        {{ $pengajuan->status_label }}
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
                    <div>
                        <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider mb-1">Dibutuhkan</p>
                        <p class="text-sm font-medium text-gray-800">{{ $pengajuan->tanggal_dibutuhkan ? $pengajuan->tanggal_dibutuhkan->format('d F Y') : '-' }}</p>
                    </div>
                    <div>
                        <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider mb-1">Tujuan</p>
                        <p class="text-sm font-medium text-gray-800">{{ $pengajuan->tujuan ?? '-' }}</p>
                    </div>
                </div>

                <div class="mt-4">
                    <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider mb-2">Keperluan</p>
                    <div class="bg-gray-50 rounded-xl p-4 text-sm text-gray-700 leading-relaxed">{{ $pengajuan->keperluan }}</div>
                </div>

                @if($pengajuan->catatan_admin)
                    <div class="mt-4">
                        <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider mb-2">Catatan Admin</p>
                        <div class="bg-amber-50 border border-amber-200 rounded-xl p-4 text-sm text-amber-800 leading-relaxed">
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

            {{-- Action Buttons (jika masih pending/diproses) --}}
            @if(in_array($pengajuan->status, ['pending', 'diproses']))
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
                    <h3 class="text-sm font-bold text-gray-800 mb-4">Tindakan Admin</h3>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        {{-- Approve Form --}}
                        <div class="border border-emerald-200 rounded-xl p-4 bg-emerald-50/50">
                            <p class="text-sm font-semibold text-emerald-800 mb-3 flex items-center gap-2">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                Setujui Pengajuan
                            </p>
                            <form method="POST" action="{{ route('admin.pengajuan.approve', $pengajuan->id) }}">
                                @csrf @method('PATCH')
                                <textarea name="catatan_admin" rows="2" placeholder="Catatan persetujuan (opsional)..."
                                    class="w-full rounded-lg border border-emerald-200 px-3 py-2 text-sm text-gray-700 focus:outline-none focus:ring-2 focus:ring-emerald-300 mb-3 resize-none bg-white"></textarea>
                                <button type="submit"
                                    onclick="return confirm('Setujui pengajuan ini?')"
                                    class="w-full bg-emerald-500 hover:bg-emerald-600 text-white font-semibold py-2 rounded-lg text-sm transition-colors">
                                    ✓ Setujui
                                </button>
                            </form>
                        </div>

                        {{-- Reject Form --}}
                        <div class="border border-red-200 rounded-xl p-4 bg-red-50/50">
                            <p class="text-sm font-semibold text-red-800 mb-3 flex items-center gap-2">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                                Tolak Pengajuan
                            </p>
                            <form method="POST" action="{{ route('admin.pengajuan.reject', $pengajuan->id) }}">
                                @csrf @method('PATCH')
                                <textarea name="catatan_admin" rows="2" placeholder="Alasan penolakan (wajib)..."
                                    required
                                    class="w-full rounded-lg border border-red-200 px-3 py-2 text-sm text-gray-700 focus:outline-none focus:ring-2 focus:ring-red-300 mb-3 resize-none bg-white"></textarea>
                                <button type="submit"
                                    onclick="return confirm('Tolak pengajuan ini?')"
                                    class="w-full bg-red-500 hover:bg-red-600 text-white font-semibold py-2 rounded-lg text-sm transition-colors">
                                    ✗ Tolak
                                </button>
                            </form>
                        </div>
                    </div>

                    <div class="mt-3 text-center">
                        <a href="{{ route('admin.pengajuan.edit', $pengajuan->id) }}"
                           class="text-sm text-blue-600 hover:text-blue-800 font-medium">
                            ✎ Edit detail pengajuan
                        </a>
                    </div>
                </div>
            @else
                <div class="text-center">
                    <a href="{{ route('admin.pengajuan.edit', $pengajuan->id) }}"
                       class="inline-flex items-center gap-2 text-sm font-medium text-blue-600 hover:text-blue-800 bg-blue-50 hover:bg-blue-100 px-5 py-2.5 rounded-xl transition-colors">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931z"/></svg>
                        Edit Pengajuan
                    </a>
                </div>
            @endif
        </div>

        {{-- Sidebar Info --}}
        <div class="space-y-5">
            {{-- Info Pemohon --}}
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-5">
                <h3 class="text-sm font-bold text-gray-800 mb-4">Info Pemohon</h3>
                <div class="flex items-center gap-3 mb-4">
                    <div class="w-12 h-12 rounded-full bg-gradient-to-br from-slate-600 to-slate-800 flex items-center justify-center flex-shrink-0">
                        <span class="text-lg font-bold text-white">{{ strtoupper(substr($pengajuan->user->name, 0, 1)) }}</span>
                    </div>
                    <div>
                        <p class="font-bold text-gray-800">{{ $pengajuan->user->name }}</p>
                        <p class="text-xs text-gray-500">{{ $pengajuan->user->email }}</p>
                    </div>
                </div>
                <div class="space-y-2 text-sm">
                    <div class="flex justify-between">
                        <span class="text-gray-500">Jabatan</span>
                        <span class="font-medium text-gray-700">{{ $pengajuan->user->jabatan ?? '-' }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-500">Unit Kerja</span>
                        <span class="font-medium text-gray-700 text-right text-xs">{{ $pengajuan->user->unit_kerja ?? '-' }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-500">Status Akun</span>
                        <span class="{{ $pengajuan->user->is_active ? 'text-emerald-600' : 'text-red-500' }} font-semibold text-xs">
                            {{ $pengajuan->user->is_active ? '● Aktif' : '● Nonaktif' }}
                        </span>
                    </div>
                </div>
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
