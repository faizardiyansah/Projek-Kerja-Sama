@extends('admin.layouts.admin')

@section('title', 'Pengajuan Surat')
@section('page-title', 'Pengajuan Surat')

@section('content')
{{-- Header --}}
<div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
    <div>
        <h2 class="text-xl font-bold text-gray-900">Daftar Pengajuan Surat</h2>
        <p class="text-sm text-gray-500 mt-0.5">Kelola semua pengajuan surat dari member</p>
    </div>
</div>

{{-- Filter Bar --}}
<form method="GET" action="{{ route('admin.pengajuan') }}" class="bg-white rounded-2xl p-4 shadow-sm border border-gray-100 mb-6">
    <div class="flex flex-wrap gap-3 items-end">
        <div class="flex-1 min-w-40">
            <label class="text-xs font-medium text-gray-600 mb-1 block">Cari</label>
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Judul, nomor, atau nama..."
                   class="w-full rounded-xl border border-gray-200 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-[#f4c900]/50 focus:border-[#f4c900]">
        </div>
        <div class="w-40">
            <label class="text-xs font-medium text-gray-600 mb-1 block">Status</label>
            <select name="status" class="w-full rounded-xl border border-gray-200 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-[#f4c900]/50 focus:border-[#f4c900]">
                <option value="">Semua Status</option>
                <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>Menunggu</option>
                <option value="diproses" {{ request('status') === 'diproses' ? 'selected' : '' }}>Diproses</option>
                <option value="disetujui" {{ request('status') === 'disetujui' ? 'selected' : '' }}>Disetujui</option>
                <option value="ditolak" {{ request('status') === 'ditolak' ? 'selected' : '' }}>Ditolak</option>
            </select>
        </div>
        @if($jenisList->isNotEmpty())
        <div class="w-44">
            <label class="text-xs font-medium text-gray-600 mb-1 block">Jenis Surat</label>
            <select name="jenis" class="w-full rounded-xl border border-gray-200 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-[#f4c900]/50 focus:border-[#f4c900]">
                <option value="">Semua Jenis</option>
                @foreach($jenisList as $j)
                    <option value="{{ $j }}" {{ request('jenis') === $j ? 'selected' : '' }}>{{ $j }}</option>
                @endforeach
            </select>
        </div>
        @endif
        <button type="submit" class="bg-[#f4c900] hover:bg-[#e6b800] text-[#0f172a] font-semibold px-5 py-2 rounded-xl text-sm transition-colors">
            Filter
        </button>
        @if(request()->hasAny(['search','status','jenis']))
            <a href="{{ route('admin.pengajuan') }}" class="text-sm text-gray-500 hover:text-gray-700 px-3 py-2 rounded-xl hover:bg-gray-100 transition-colors">Reset</a>
        @endif
    </div>
</form>

{{-- Table --}}
<div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead>
                <tr class="border-b border-gray-100 bg-gray-50/60">
                    <th class="text-left text-xs font-semibold text-gray-500 px-5 py-3.5 uppercase tracking-wider">Pemohon</th>
                    <th class="text-left text-xs font-semibold text-gray-500 px-5 py-3.5 uppercase tracking-wider">Pengajuan</th>
                    <th class="text-left text-xs font-semibold text-gray-500 px-5 py-3.5 uppercase tracking-wider hidden md:table-cell">Jenis</th>
                    <th class="text-left text-xs font-semibold text-gray-500 px-5 py-3.5 uppercase tracking-wider hidden lg:table-cell">Tgl Pengajuan</th>
                    <th class="text-left text-xs font-semibold text-gray-500 px-5 py-3.5 uppercase tracking-wider">Status</th>
                    <th class="text-right text-xs font-semibold text-gray-500 px-5 py-3.5 uppercase tracking-wider">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-50">
                @forelse($pengajuans as $item)
                    <tr class="hover:bg-gray-50/50 transition-colors">
                        <td class="px-5 py-4">
                            <div class="flex items-center gap-3">
                                <div class="w-8 h-8 rounded-full bg-gradient-to-br from-slate-600 to-slate-800 flex items-center justify-center flex-shrink-0">
                                    <span class="text-xs font-bold text-white">{{ strtoupper(substr($item->user->name, 0, 1)) }}</span>
                                </div>
                                <div class="min-w-0">
                                    <p class="font-semibold text-gray-800 truncate">{{ $item->user->name }}</p>
                                    <p class="text-xs text-gray-400 truncate">{{ $item->user->unit_kerja ?? $item->user->email }}</p>
                                </div>
                            </div>
                        </td>
                        <td class="px-5 py-4">
                            <p class="font-medium text-gray-800 line-clamp-1">{{ $item->judul }}</p>
                            @if($item->nomor_surat)
                                <p class="text-xs text-gray-400 font-mono">{{ $item->nomor_surat }}</p>
                            @endif
                        </td>
                        <td class="px-5 py-4 hidden md:table-cell">
                            <span class="text-xs bg-slate-100 text-slate-600 px-2 py-1 rounded-lg font-medium">{{ $item->jenis_surat }}</span>
                        </td>
                        <td class="px-5 py-4 hidden lg:table-cell text-gray-500 text-xs">
                            {{ $item->tanggal_pengajuan->format('d M Y') }}
                        </td>
                        <td class="px-5 py-4">
                            @php $colors = ['pending'=>'badge-pending','diproses'=>'badge-diproses','disetujui'=>'badge-disetujui','ditolak'=>'badge-ditolak']; @endphp
                            <span class="{{ $colors[$item->status] ?? '' }} text-xs font-semibold px-2.5 py-1 rounded-full">
                                {{ $item->status_label }}
                            </span>
                        </td>
                        <td class="px-5 py-4 text-right">
                            <div class="flex items-center justify-end gap-2">
                                <a href="{{ route('admin.pengajuan.show', $item->id) }}"
                                   class="inline-flex items-center gap-1 text-xs font-medium text-blue-600 hover:text-blue-800 bg-blue-50 hover:bg-blue-100 px-3 py-1.5 rounded-lg transition-colors">
                                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                    Detail
                                </a>
                                @if($item->status === 'pending')
                                    <a href="{{ route('admin.pengajuan.show', $item->id) }}"
                                       class="inline-flex items-center gap-1 text-xs font-medium text-amber-700 bg-amber-50 hover:bg-amber-100 px-3 py-1.5 rounded-lg transition-colors">
                                        <span class="w-1.5 h-1.5 rounded-full bg-amber-500 animate-pulse"></span>
                                        Review
                                    </a>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-5 py-16 text-center">
                            <div class="flex flex-col items-center gap-3">
                                <div class="w-16 h-16 rounded-2xl bg-gray-100 flex items-center justify-center">
                                    <svg class="w-8 h-8 text-gray-300" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m6.75 12l-3-3m0 0l-3 3m3-3v6m-1.5-15H5.625"/>
                                    </svg>
                                </div>
                                <p class="text-gray-500 font-medium">Tidak ada pengajuan ditemukan</p>
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($pengajuans->hasPages())
        <div class="px-5 py-4 border-t border-gray-100">
            {{ $pengajuans->withQueryString()->links() }}
        </div>
    @endif
</div>
@endsection
