@extends('layouts.app')

@section('title', 'Edit Pengajuan - BSKJI')

@section('content')
    <div class="max-w-2xl mx-auto">
        {{-- Back --}}
        <a href="{{ route('pengajuan.show', $pengajuan->id) }}" class="inline-flex items-center gap-2 text-sm text-gray-500 hover:text-gray-800 mb-6 transition-colors">
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18"/></svg>
            Kembali ke Detail
        </a>

        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
            {{-- Header --}}
            <div class="bg-gradient-to-r from-amber-500 to-orange-500 px-6 py-5">
                <div class="flex items-center gap-3">
                    <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-white/20">
                        <svg class="h-5 w-5 text-white" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931z" />
                        </svg>
                    </div>
                    <div>
                        <h2 class="text-lg font-bold text-white">Edit Pengajuan</h2>
                        <p class="text-amber-100 text-sm">Perubahan hanya bisa dilakukan selama status masih "Menunggu"</p>
                    </div>
                </div>
            </div>

            {{-- Form --}}
            <form method="POST" action="{{ route('pengajuan.update', $pengajuan->id) }}" class="p-6 space-y-5">
                @csrf @method('PUT')

                @if($errors->any())
                    <div class="rounded-xl bg-red-50 border border-red-200 p-4">
                        <ul class="list-disc list-inside space-y-1">
                            @foreach($errors->all() as $error)
                                <li class="text-sm text-red-600">{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                {{-- Judul --}}
                <div>
                    <label for="judul" class="block text-sm font-semibold text-gray-700 mb-1.5">
                        Judul Pengajuan <span class="text-red-500">*</span>
                    </label>
                    <input type="text" id="judul" name="judul" value="{{ old('judul', $pengajuan->judul) }}"
                           class="w-full rounded-xl border {{ $errors->has('judul') ? 'border-red-300 bg-red-50' : 'border-gray-200 bg-gray-50' }} px-4 py-2.5 text-sm text-gray-700 focus:border-blue-400 focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-100 transition-all">
                </div>

                {{-- Jenis Surat --}}
                <div>
                    <label for="jenis_surat" class="block text-sm font-semibold text-gray-700 mb-1.5">
                        Jenis Surat <span class="text-red-500">*</span>
                    </label>
                    <select id="jenis_surat" name="jenis_surat"
                            class="w-full rounded-xl border {{ $errors->has('jenis_surat') ? 'border-red-300 bg-red-50' : 'border-gray-200 bg-gray-50' }} px-4 py-2.5 text-sm text-gray-700 focus:border-blue-400 focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-100 transition-all">
                        @foreach(['Surat Tugas', 'Surat Keterangan', 'Surat Izin', 'Surat Rekomendasi', 'Surat Permohonan', 'Surat Pengantar', 'Lainnya'] as $jenis)
                            <option value="{{ $jenis }}" {{ old('jenis_surat', $pengajuan->jenis_surat) == $jenis ? 'selected' : '' }}>{{ $jenis }}</option>
                        @endforeach
                    </select>
                </div>

                {{-- Tujuan & Tanggal --}}
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                    <div>
                        <label for="tujuan" class="block text-sm font-semibold text-gray-700 mb-1.5">Ditujukan Kepada</label>
                        <input type="text" id="tujuan" name="tujuan" value="{{ old('tujuan', $pengajuan->tujuan) }}"
                               class="w-full rounded-xl border border-gray-200 bg-gray-50 px-4 py-2.5 text-sm text-gray-700 focus:border-blue-400 focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-100 transition-all">
                    </div>
                    <div>
                        <label for="tanggal_dibutuhkan" class="block text-sm font-semibold text-gray-700 mb-1.5">Tanggal Dibutuhkan</label>
                        <input type="date" id="tanggal_dibutuhkan" name="tanggal_dibutuhkan"
                               value="{{ old('tanggal_dibutuhkan', $pengajuan->tanggal_dibutuhkan?->format('Y-m-d')) }}"
                               class="w-full rounded-xl border border-gray-200 bg-gray-50 px-4 py-2.5 text-sm text-gray-700 focus:border-blue-400 focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-100 transition-all">
                    </div>
                </div>

                {{-- Keperluan --}}
                <div>
                    <label for="keperluan" class="block text-sm font-semibold text-gray-700 mb-1.5">
                        Keperluan / Keterangan <span class="text-red-500">*</span>
                    </label>
                    <textarea id="keperluan" name="keperluan" rows="4"
                              class="w-full rounded-xl border {{ $errors->has('keperluan') ? 'border-red-300 bg-red-50' : 'border-gray-200 bg-gray-50' }} px-4 py-2.5 text-sm text-gray-700 focus:border-blue-400 focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-100 transition-all resize-none">{{ old('keperluan', $pengajuan->keperluan) }}</textarea>
                </div>

                {{-- Actions --}}
                <div class="flex items-center justify-end gap-3 pt-2">
                    <a href="{{ route('pengajuan.show', $pengajuan->id) }}"
                       class="rounded-xl border border-gray-200 px-5 py-2.5 text-sm font-medium text-gray-600 hover:bg-gray-50 transition-all">
                        Batal
                    </a>
                    <button type="submit"
                            class="rounded-xl bg-amber-500 px-6 py-2.5 text-sm font-semibold text-white shadow-lg shadow-amber-500/25 hover:bg-amber-600 transition-all">
                        Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection
