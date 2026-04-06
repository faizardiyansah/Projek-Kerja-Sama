@extends('admin.layouts.admin')

@section('title', 'Manajemen Data Kerja Sama')
@section('page-title', 'Manajemen Data Kerja Sama')

@section('content')
<div class="mb-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
    <div>
        <h1 class="text-xl font-bold text-gray-900">Data Kerja Sama (MOU/PKS)</h1>
        <p class="text-xs text-gray-500 mt-1">Kelola data seluruh kerja sama yang terdaftar di sistem.</p>
    </div>
    
    <div class="flex items-center gap-3">
        <div class="bg-white rounded-xl border border-gray-100 p-3 shadow-sm flex items-center gap-3">
            <div class="text-right">
                <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest">Total Data</p>
                <p class="text-lg font-bold text-gray-900 leading-tight">{{ $totalKerjaSama }}</p>
            </div>
            <div class="w-10 h-10 rounded-lg bg-blue-50 flex items-center justify-center text-blue-600">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25" />
                </svg>
            </div>
        </div>
    </div>
</div>

{{-- Filters --}}
<div class="bg-white rounded-2xl p-4 mb-6 shadow-sm border border-gray-100">
    <form action="{{ route('admin.kerja-sama') }}" method="GET" class="flex flex-col md:flex-row gap-4 items-center">
        <div class="relative flex-1 w-full">
            <span class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                <svg class="h-5 w-5 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                </svg>
            </span>
            <input type="text" name="search" value="{{ request('search') }}" 
                   placeholder="Cari berdasarkan No. MoU, Balai, Mitra, atau Judul..." 
                   class="block w-full pl-10 pr-3 py-2.5 border border-gray-200 rounded-xl text-sm focus:ring-blue-500 focus:border-blue-500">
        </div>
        
        <div class="flex items-center gap-2 w-full md:w-auto">
            <select name="status" class="bg-gray-50 border border-gray-200 text-gray-900 text-sm rounded-xl focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5">
                <option value="">Semua Status</option>
                <option value="AKTIF" {{ request('status') == 'AKTIF' ? 'selected' : '' }}>AKTIF</option>
                <option value="INAKTIF" {{ request('status') == 'INAKTIF' ? 'selected' : '' }}>INAKTIF</option>
                <option value="Penjajakan" {{ request('status') == 'Penjajakan' ? 'selected' : '' }}>Penjajakan</option>
            </select>
            <button type="submit" class="bg-blue-600 text-white px-5 py-2.5 rounded-xl text-sm font-semibold hover:bg-blue-700 transition-colors">
                Filter
            </button>
            @if(request()->anyFilled(['search', 'status']))
                <a href="{{ route('admin.kerja-sama') }}" class="text-gray-500 hover:text-red-500 p-2">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </a>
            @endif
        </div>
    </form>
</div>

{{-- Data Table --}}
<div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-sm text-left">
            <thead class="text-xs text-gray-500 uppercase bg-gray-50 border-b border-gray-100">
                <tr>
                    <th class="px-6 py-4 font-bold">No. MOU</th>
                    <th class="px-6 py-4 font-bold">Balai / Mitra</th>
                    <th class="px-6 py-4 font-bold">Judul Perjanjian</th>
                    <th class="px-6 py-4 font-bold">Status</th>
                    <th class="px-6 py-4 font-bold text-center">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($kerjaSama as $item)
                <tr class="hover:bg-gray-50/50 transition-colors">
                    <td class="px-6 py-4">
                        <span class="text-xs font-bold text-blue-600 bg-blue-50 px-2.5 py-1 rounded-lg whitespace-nowrap">
                            {{ $item->kode_kerjasama }}
                        </span>
                    </td>
                    <td class="px-6 py-4">
                        <p class="font-bold text-gray-900">{{ $item->balai }}</p>
                        <p class="text-[10px] text-gray-500 uppercase mt-0.5 tracking-wider">{{ $item->para_pihak ?? '-' }}</p>
                    </td>
                    <td class="px-6 py-4">
                        <div class="max-w-xs sm:max-w-md lg:max-w-lg">
                            <p class="font-semibold text-gray-800 line-clamp-2 leading-relaxed">
                                {{ $item->judul_perjanjian }}
                            </p>
                        </div>
                    </td>
                    <td class="px-6 py-4">
                        @php $ipStatuses = ['Penjajakan','Rapat Kedua','Penentuan PIC']; @endphp
                        @if($item->status === 'AKTIF')
                            <span class="inline-flex items-center gap-1 text-[10px] font-bold text-emerald-600 bg-emerald-50 px-2.5 py-1 rounded-full border border-emerald-100">
                                <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                AKTIF
                            </span>
                        @elseif(in_array($item->status, $ipStatuses))
                            <span class="inline-flex items-center gap-1 text-[10px] font-bold text-blue-600 bg-blue-50 px-2.5 py-1 rounded-full border border-blue-100">
                                <span class="w-1.5 h-1.5 rounded-full bg-blue-400 animate-pulse"></span>
                                {{ $item->status }}
                            </span>
                        @elseif(in_array($item->status, ['DRAFT', 'Tidak Aktif']) || is_null($item->status))
                            <span class="inline-flex items-center text-[10px] font-bold text-red-500 bg-red-50 px-2.5 py-1 rounded-full border border-red-100">
                                INAKTIF
                            </span>
                        @else
                            <span class="inline-flex items-center text-[10px] font-bold text-gray-500 bg-gray-50 px-2.5 py-1 rounded-full border border-gray-200">
                                {{ $item->status }}
                            </span>
                        @endif
                    </td>
                    <td class="px-6 py-4">
                        <div class="flex items-center justify-center gap-2">
                            <a href="{{ route('admin.kerja-sama.edit', $item->kode_kerjasama) }}" 
                               class="w-8 h-8 rounded-lg bg-amber-50 text-amber-600 flex items-center justify-center hover:bg-amber-100 transition-colors"
                               title="Edit Data">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0115.75 21H5.25A2.25 2.25 0 013 18.75V8.25A2.25 2.25 0 015.25 6H10" />
                                </svg>
                            </a>
                            <form action="{{ route('admin.kerja-sama.destroy', $item->kode_kerjasama) }}" method="POST" 
                                  onsubmit="return confirm('Apakah Anda yakin ingin menghapus data ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" 
                                        class="w-8 h-8 rounded-lg bg-red-50 text-red-600 flex items-center justify-center hover:bg-red-100 transition-colors"
                                        title="Hapus Data">
                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0" />
                                    </svg>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="px-6 py-12 text-center text-gray-500">
                        <div class="flex flex-col items-center">
                            <div class="w-12 h-12 bg-gray-50 rounded-2xl flex items-center justify-center mb-3">
                                <svg class="w-6 h-6 text-gray-300" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.172 9.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                            </div>
                            <p class="font-medium text-sm">Data tidak ditemukan</p>
                            <p class="text-xs text-gray-400 mt-1">Coba gunakan kata kunci pencarian atau filter yang berbeda.</p>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    
    @if($kerjaSama->hasPages())
    <div class="px-6 py-4 bg-gray-50 border-t border-gray-100">
        {{ $kerjaSama->links() }}
    </div>
    @endif
</div>
@endsection
