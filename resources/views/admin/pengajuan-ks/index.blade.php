@extends('admin.layouts.admin')

@section('title', 'Pengajuan Kerja Sama - Admin')
@section('page-title', 'Pengajuan Kerja Sama')

@section('content')
    {{-- Header --}}
    <div class="flex items-center justify-between mb-6">
        <div>
            <h1 class="text-xl font-bold text-gray-800">Pengajuan Kerja Sama</h1>
            <p class="text-sm text-gray-500 mt-0.5">Review dan setujui laporan kerja sama baru dari member.</p>
        </div>
        @if($pendingCount > 0)
            <span class="inline-flex items-center gap-2 rounded-xl bg-amber-50 border border-amber-200 px-4 py-2 text-sm font-semibold text-amber-700">
                <span class="flex h-5 w-5 items-center justify-center rounded-full bg-amber-500 text-[10px] font-bold text-white">{{ $pendingCount }}</span>
                Menunggu Review
            </span>
        @endif
    </div>

    {{-- Filter --}}
    <div class="flex items-center gap-3 mb-5">
        <form class="flex-1 relative">
            <input name="search" value="{{ request('search') }}" type="search" placeholder="Cari judul, balai, atau pengaju..."
                   class="w-full rounded-xl border border-gray-200 bg-white pl-10 pr-4 py-2.5 text-sm text-gray-700 focus:border-blue-400 focus:outline-none focus:ring-2 focus:ring-blue-100">
            <svg class="absolute left-3 top-1/2 -translate-y-1/2 h-4 w-4 text-gray-400" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 15.803 7.5 7.5 0 0016.803 15.803z"/></svg>
            @if(request('status'))<input type="hidden" name="status" value="{{ request('status') }}">@endif
        </form>
        <div class="flex gap-2">
            @foreach([''=>'Semua','pending'=>'Menunggu','disetujui'=>'Disetujui','ditolak'=>'Ditolak'] as $val => $label)
                <a href="{{ route('admin.pengajuan-ks', array_merge(request()->query(), ['status'=>$val])) }}"
                   class="rounded-xl px-3 py-2 text-sm font-medium transition-all border
                          {{ request('status', '') === $val ? 'bg-[#0f172a] text-white border-[#0f172a]' : 'bg-white text-gray-600 border-gray-200 hover:border-gray-300' }}">
                    {{ $label }}
                </a>
            @endforeach
        </div>
    </div>

    @if($pengajuans->isEmpty())
        <div class="rounded-2xl bg-white border border-gray-100 shadow-sm p-16 text-center">
            <div class="mx-auto w-16 h-16 rounded-2xl bg-gray-50 flex items-center justify-center mb-4">
                <svg class="h-8 w-8 text-gray-300" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z"/>
                </svg>
            </div>
            <p class="text-gray-500 font-medium">Tidak ada pengajuan ditemukan</p>
        </div>
    @else
        <div class="rounded-2xl bg-white border border-gray-100 shadow-sm overflow-hidden">
            <table class="w-full text-sm">
                <thead class="bg-gray-50 border-b border-gray-100">
                    <tr>
                        <th class="px-5 py-3.5 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Pengaju</th>
                        <th class="px-5 py-3.5 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Judul Kerja Sama</th>
                        <th class="px-5 py-3.5 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Balai</th>
                        <th class="px-5 py-3.5 text-center text-xs font-semibold text-gray-500 uppercase tracking-wider">Status</th>
                        <th class="px-5 py-3.5 text-center text-xs font-semibold text-gray-500 uppercase tracking-wider">Tanggal</th>
                        <th class="px-5 py-3.5 text-center text-xs font-semibold text-gray-500 uppercase tracking-wider">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    @foreach($pengajuans as $item)
                        @php
                            $badge = match($item->status_pengajuan) {
                                'pending'   => 'badge-pending',
                                'disetujui' => 'badge-disetujui',
                                'ditolak'   => 'badge-ditolak',
                                default     => '',
                            };
                            $label = match($item->status_pengajuan) {
                                'pending'   => 'Menunggu',
                                'disetujui' => 'Disetujui',
                                'ditolak'   => 'Ditolak',
                                default     => '-',
                            };
                        @endphp
                        <tr class="hover:bg-gray-50/50 transition-colors table-row">
                            <td class="px-5 py-4">
                                <div class="flex items-center gap-3">
                                    <div class="h-8 w-8 rounded-full bg-gradient-to-br from-blue-400 to-indigo-500 flex items-center justify-center flex-shrink-0">
                                        <span class="text-xs font-bold text-white">{{ strtoupper(substr($item->user->name ?? '?', 0, 1)) }}</span>
                                    </div>
                                    <div class="min-w-0">
                                        <p class="text-sm font-semibold text-gray-800 truncate">{{ $item->user->name ?? '-' }}</p>
                                        <p class="text-xs text-gray-400 truncate">{{ $item->user->unit_kerja ?? '-' }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="px-5 py-4">
                                <p class="font-medium text-gray-800 leading-snug line-clamp-2 max-w-xs">{{ $item->judul_perjanjian }}</p>
                            </td>
                            <td class="px-5 py-4">
                                <p class="text-sm text-gray-600">{{ $item->balai ?? '-' }}</p>
                            </td>
                            <td class="px-5 py-4 text-center">
                                <span class="inline-flex items-center rounded-full px-2.5 py-1 text-xs font-semibold {{ $badge }}">
                                    {{ $label }}
                                </span>
                            </td>
                            <td class="px-5 py-4 text-center">
                                <p class="text-xs text-gray-500">{{ $item->created_at->format('d M Y') }}</p>
                                <p class="text-xs text-gray-400">{{ $item->created_at->format('H:i') }}</p>
                            </td>
                            <td class="px-5 py-4 text-center">
                                <a href="{{ route('admin.pengajuan-ks.show', $item->id) }}"
                                   class="inline-flex items-center gap-1 rounded-lg px-3 py-1.5 text-xs font-semibold
                                          {{ $item->status_pengajuan === 'pending' ? 'bg-[#f4c900] text-[#0f172a] hover:bg-[#e6b800]' : 'bg-gray-100 text-gray-700 hover:bg-gray-200' }}
                                          transition-colors">
                                    {{ $item->status_pengajuan === 'pending' ? '👁️ Review' : 'Detail' }}
                                </a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="mt-5">{{ $pengajuans->withQueryString()->links() }}</div>
    @endif
@endsection
