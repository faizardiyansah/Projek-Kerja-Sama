@extends('admin.layouts.admin')

@section('title', 'Detail Survei Manfaat - Admin')
@section('page-title', 'Detail Survei Manfaat')

@section('content')
    <div class="mb-6 flex items-center justify-between">
        <a href="{{ route('admin.survei') }}" class="inline-flex items-center gap-2 text-sm font-semibold text-gray-500 hover:text-blue-600 transition-colors">
            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18"/></svg>
            Kembali ke Daftar
        </a>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        {{-- Left: Informasi Satker & Kerja Sama --}}
        <div class="lg:col-span-2 space-y-8">
            <div class="bg-white rounded-3xl border border-gray-100 shadow-sm p-8">
                <h3 class="text-xs font-black text-gray-400 uppercase tracking-widest mb-6">Informasi Dasar</h3>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-8">
                    <div>
                        <p class="text-[10px] font-black text-blue-500 uppercase tracking-tighter mb-1">Satuan Kerja</p>
                        <p class="text-sm font-bold text-gray-800">{{ $survei->satker }}</p>
                    </div>
                    <div>
                        <p class="text-[10px] font-black text-blue-500 uppercase tracking-tighter mb-1">Pihak Pengaju</p>
                        <p class="text-sm font-bold text-gray-800">{{ $survei->user->name ?? '-' }} ({{ $survei->user->email ?? '-' }})</p>
                    </div>
                    <div class="sm:col-span-2">
                        <p class="text-[10px] font-black text-blue-500 uppercase tracking-tighter mb-1">Judul Kerja Sama</p>
                        <p class="text-sm font-bold text-gray-800 leading-relaxed">{{ $survei->judul_kerjasama }}</p>
                    </div>
                    <div class="sm:col-span-2">
                        <p class="text-[10px] font-black text-blue-500 uppercase tracking-tighter mb-1">Mitra Kerja Sama</p>
                        <p class="text-sm font-bold text-gray-800 leading-relaxed">{{ $survei->mitra_kerjasama }}</p>
                    </div>
                    <div>
                        <p class="text-[10px] font-black text-blue-500 uppercase tracking-tighter mb-1">Jenis Kerja Sama</p>
                        <span class="inline-flex rounded-lg bg-blue-50 px-3 py-1 text-xs font-bold text-blue-600">{{ $survei->jenis_kerjasama }}</span>
                    </div>
                    <div>
                        <p class="text-[10px] font-black text-blue-500 uppercase tracking-tighter mb-1">Periode Kegiatan</p>
                        <p class="text-sm font-bold text-gray-800">{{ \Carbon\Carbon::parse($survei->tanggal_mulai)->format('d M Y') }} - {{ \Carbon\Carbon::parse($survei->tanggal_akhir)->format('d M Y') }}</p>
                    </div>
                </div>
            </div>

            {{-- Hasil Penilaian --}}
            <div class="bg-white rounded-3xl border border-gray-100 shadow-sm overflow-hidden">
                <div class="p-8 border-b border-gray-50 flex items-center justify-between">
                    <h3 class="text-xs font-black text-gray-400 uppercase tracking-widest">Detail Penilaian Kuesioner</h3>
                    <div class="flex gap-4">
                        <div class="text-center">
                            <p class="text-[10px] font-black text-orange-500 uppercase mb-1">Dampak</p>
                            <span class="text-lg font-black text-gray-800">
                                {{ number_format(($survei->dampak_1 + $survei->dampak_2 + $survei->dampak_3 + $survei->dampak_4 + $survei->dampak_5 + $survei->dampak_6) / 6, 1) }}
                            </span>
                        </div>
                        <div class="text-center">
                            <p class="text-[10px] font-black text-sky-500 uppercase mb-1">Efektivitas</p>
                            <span class="text-lg font-black text-gray-800">
                                {{ number_format(($survei->efektivitas_1 + $survei->efektivitas_2 + $survei->efektivitas_3 + $survei->efektivitas_4) / 4, 1) }}
                            </span>
                        </div>
                    </div>
                </div>
                
                <div class="p-8 space-y-10">
                    {{-- Dampak Questions --}}
                    <div>
                        <h4 class="text-xs font-black text-orange-600 uppercase tracking-widest mb-4 flex items-center gap-2">
                            <span class="h-1.5 w-1.5 rounded-full bg-orange-600"></span>
                            Dimensi Dampak (Bobot 0,6)
                        </h4>
                        <div class="grid grid-cols-1 gap-4">
                            @php
                                $dampakQuestions = [
                                    1 => "Sesuai kebutuhan satker",
                                    2 => "Meningkatkan kompetensi SDM",
                                    3 => "Meningkatkan produktivitas SDM",
                                    4 => "Meningkatkan sarana/prasarana",
                                    5 => "Meningkatkan kualitas pelayanan",
                                    6 => "Meningkatkan kinerja keseluruhan"
                                ];
                            @endphp
                            @foreach($dampakQuestions as $k => $v)
                                <div class="flex items-center justify-between p-4 bg-orange-50/50 rounded-2xl border border-orange-100">
                                    <p class="text-xs font-bold text-gray-700">{{ $k }}. {{ $v }}</p>
                                    <div class="flex items-center gap-1">
                                        @for($i=1; $i<=5; $i++)
                                            <span class="h-6 w-6 rounded-md flex items-center justify-center text-[10px] font-black {{ $survei->{'dampak_'.$k} == $i ? 'bg-orange-600 text-white shadow-md' : 'bg-white border border-orange-100 text-orange-300' }}">
                                                {{ $i }}
                                            </span>
                                        @endfor
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    {{-- Efektivitas Questions --}}
                    <div>
                        <h4 class="text-xs font-black text-sky-600 uppercase tracking-widest mb-4 flex items-center gap-2">
                            <span class="h-1.5 w-1.5 rounded-full bg-sky-600"></span>
                            Dimensi Efektivitas (Bobot 0,4)
                        </h4>
                        <div class="grid grid-cols-1 gap-4">
                            @php
                                $efekQuestions = [
                                    1 => "Kompetensi internal sesuai",
                                    2 => "Kompetensi mitra sesuai",
                                    3 => "Kesesuaian jadwal/kegiatan",
                                    4 => "Komunikasi/koordinasi baik"
                                ];
                            @endphp
                            @foreach($efekQuestions as $k => $v)
                                <div class="flex items-center justify-between p-4 bg-sky-50/50 rounded-2xl border border-sky-100">
                                    <p class="text-xs font-bold text-gray-700">{{ $k }}. {{ $v }}</p>
                                    <div class="flex items-center gap-1">
                                        @for($i=1; $i<=5; $i++)
                                            <span class="h-6 w-6 rounded-md flex items-center justify-center text-[10px] font-black {{ $survei->{'efektivitas_'.$k} == $i ? 'bg-sky-600 text-white shadow-md' : 'bg-white border border-sky-100 text-sky-300' }}">
                                                {{ $i }}
                                            </span>
                                        @endfor
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Right: Sidebar (File & Actions) --}}
        <div class="space-y-8">
            <div class="bg-gray-900 rounded-3xl p-8 shadow-2xl relative overflow-hidden group">
                <div class="absolute top-0 right-0 w-32 h-32 bg-pink-500/10 rounded-full blur-2xl -mr-16 -mt-16 group-hover:scale-125 transition-transform duration-700"></div>
                
                <h3 class="text-xs font-black text-gray-400 uppercase tracking-widest mb-8 relative">Lampiran Pendukung</h3>
                
                @if($survei->file_path)
                    <div class="relative bg-white/5 border border-white/10 rounded-2xl p-6 text-center">
                        <div class="h-12 w-12 rounded-xl bg-pink-500 text-white flex items-center justify-center mx-auto mb-4 shadow-xl shadow-pink-900/20">
                            <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z"/></svg>
                        </div>
                        <p class="text-xs font-bold text-white truncate px-2">{{ basename($survei->file_path) }}</p>
                        <div class="mt-6 flex flex-col gap-3">
                            <a href="{{ asset('storage/' . $survei->file_path) }}" target="_blank" class="w-full py-2.5 rounded-xl bg-white text-gray-900 text-xs font-black uppercase tracking-widest hover:bg-gray-100 transition-colors">
                                Pratinjau
                            </a>
                            <a href="{{ asset('storage/' . $survei->file_path) }}" download class="w-full py-2.5 rounded-xl bg-white/10 text-white text-xs font-black uppercase tracking-widest hover:bg-white/20 border border-white/5 transition-colors">
                                Unduh File
                            </a>
                        </div>
                    </div>
                @else
                    <div class="bg-white/5 border border-dashed border-white/10 rounded-2xl p-8 text-center">
                        <p class="text-xs font-bold text-gray-500">Tidak ada lampiran</p>
                    </div>
                @endif
            </div>

            <div class="bg-white rounded-3xl border border-gray-100 shadow-sm p-8">
                 <h3 class="text-xs font-black text-gray-400 uppercase tracking-widest mb-6">Kelola Data</h3>
                 <form action="{{ route('admin.survei.destroy', $survei->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus data survei ini?')">
                    @csrf @method('DELETE')
                    <button type="submit" class="w-full py-4 rounded-2xl bg-red-50 text-red-600 text-xs font-black uppercase tracking-widest hover:bg-red-600 hover:text-white transition-all duration-300">
                        Hapus Permanen
                    </button>
                 </form>
            </div>
        </div>
    </div>
@endsection
