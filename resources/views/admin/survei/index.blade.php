@extends('admin.layouts.admin')

@section('title', 'Hasil Survei Manfaat - Admin')
@section('page-title', 'Hasil Survei Manfaat')

@section('content')
    {{-- Header --}}
    <div class="flex items-center justify-between mb-6">
        <div>
            <h1 class="text-xl font-bold text-gray-800">Hasil Survei Manfaat</h1>
            <p class="text-sm text-gray-500 mt-0.5">Pantau hasil penilaian indeks manfaat kerja sama dari Satuan Kerja.</p>
        </div>
        <a href="{{ route('admin.survei.export') }}" class="inline-flex items-center gap-2 rounded-xl bg-emerald-600 px-4 py-2.5 text-sm font-bold text-white hover:bg-emerald-700 transition-all shadow-lg shadow-emerald-600/20 active:scale-95">
            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5M16.5 12L12 16.5m0 0L7.5 12m4.5 4.5V3" /></svg>
            Download Excel
        </a>
    </div>

    {{-- Filter --}}
    <div class="flex items-center gap-3 mb-5">
        <form class="flex-1 relative">
            <input name="search" value="{{ request('search') }}" type="search" placeholder="Cari judul, satker, atau mitra..."
                   class="w-full rounded-xl border border-gray-200 bg-white pl-10 pr-4 py-2.5 text-sm text-gray-700 focus:border-blue-400 focus:outline-none focus:ring-2 focus:ring-blue-100">
            <svg class="absolute left-3 top-1/2 -translate-y-1/2 h-4 w-4 text-gray-400" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 15.803 7.5 7.5 0 0016.803 15.803z"/></svg>
            @if(request('satker'))<input type="hidden" name="satker" value="{{ request('satker') }}">@endif
        </form>
        <div class="flex gap-2">
            <select onchange="window.location.href=this.value" class="rounded-xl px-3 py-2 text-sm font-medium border border-gray-200 bg-white text-gray-600 focus:outline-none">
                <option value="{{ route('admin.survei', request()->except('satker')) }}">Semua Satker</option>
                @foreach($satkerList as $s)
                    <option value="{{ route('admin.survei', array_merge(request()->query(), ['satker'=>$s])) }}" {{ request('satker') == $s ? 'selected' : '' }}>
                        {{ Str::limit($s, 20) }}
                    </option>
                @endforeach
            </select>
        </div>
    </div>

    @if($surveis->isEmpty())
        <div class="rounded-2xl bg-white border border-gray-100 shadow-sm p-16 text-center">
            <div class="mx-auto w-16 h-16 rounded-2xl bg-gray-50 flex items-center justify-center mb-4">
                <svg class="h-8 w-8 text-gray-300" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M11.35 3.836c-.065.21-.1.433-.1.664 0 .407.16.795.446 1.081a1.53 1.53 0 001.082.446c.23 0 .453-.035.663-.1L11.35 3.836zm10.662 10.662L16.5 10.162M12 3v1.5m0 16.5V21m9-9h-1.5M4.5 12H3m14.121-7.121l-1.06 1.06m-9.122 9.122l-1.06 1.06m9.122 0l1.06 1.06M7.121 7.121l1.06 1.06"/>
                </svg>
            </div>
            <p class="text-gray-500 font-medium">Tidak ada hasil survei ditemukan</p>
        </div>
    @else
        <div class="rounded-2xl bg-white border border-gray-100 shadow-sm overflow-hidden">
            <table class="w-full text-sm text-left">
                <thead class="bg-gray-50 border-b border-gray-100 uppercase text-[10px] font-black text-gray-400 tracking-wider">
                    <tr>
                        <th class="px-6 py-4">Satuan Kerja</th>
                        <th class="px-6 py-4">Judul Kerja Sama</th>
                        <th class="px-6 py-4">Mitra</th>
                        <th class="px-6 py-4 text-center">Dampak</th>
                        <th class="px-6 py-4 text-center">Efektivitas</th>
                        <th class="px-6 py-4 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    @foreach($surveis as $item)
                        <tr class="hover:bg-gray-50/50 transition-colors">
                            <td class="px-6 py-4">
                                <p class="text-sm font-bold text-gray-800">{{ $item->satker }}</p>
                                <p class="text-[10px] text-gray-400 font-medium mt-0.5">{{ $item->user->name ?? 'User dihapus' }}</p>
                            </td>
                            <td class="px-6 py-4">
                                <p class="font-medium text-gray-700 leading-snug line-clamp-2 max-w-xs">{{ $item->judul_kerjasama }}</p>
                                <p class="text-[10px] text-gray-400 mt-1 uppercase font-bold">{{ $item->jenis_kerjasama }}</p>
                            </td>
                            <td class="px-6 py-4">
                                <p class="text-sm text-gray-600">{{ $item->mitra_kerjasama }}</p>
                            </td>
                            <td class="px-6 py-4 text-center">
                                @php
                                    $avgDampak = ($item->dampak_1 + $item->dampak_2 + $item->dampak_3 + $item->dampak_4 + $item->dampak_5 + $item->dampak_6) / 6;
                                @endphp
                                <span class="inline-flex items-center gap-1 rounded-lg bg-orange-50 border border-orange-100 px-2 py-1 text-xs font-bold text-orange-600">
                                    {{ number_format($avgDampak, 1) }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-center">
                                @php
                                    $avgEfek = ($item->efektivitas_1 + $item->efektivitas_2 + $item->efektivitas_3 + $item->efektivitas_4) / 4;
                                @endphp
                                <span class="inline-flex items-center gap-1 rounded-lg bg-sky-50 border border-sky-100 px-2 py-1 text-xs font-bold text-sky-600">
                                    {{ number_format($avgEfek, 1) }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-center">
                                <div class="flex items-center justify-center gap-2">
                                    <a href="{{ route('admin.survei.show', $item->id) }}" class="p-2 text-blue-600 hover:bg-blue-50 rounded-lg transition-colors" title="Lihat Detail">
                                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                    </a>
                                    <form action="{{ route('admin.survei.destroy', $item->id) }}" method="POST" onsubmit="return confirm('Hapus data survei ini?')">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="p-2 text-red-600 hover:bg-red-50 rounded-lg transition-colors" title="Hapus">
                                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0"/></svg>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="mt-4">
            {{ $surveis->links() }}
        </div>
    @endif
@endsection
