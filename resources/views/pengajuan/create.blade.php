@extends('layouts.app')

@section('title', 'Buat Pengajuan Surat - BSKJI')

@section('content')
    <div class="max-w-2xl mx-auto">
        {{-- Back --}}
        <a href="{{ route('pengajuan.index') }}" class="inline-flex items-center gap-2 text-sm text-gray-500 hover:text-gray-800 mb-6 transition-colors">
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18"/></svg>
            Kembali ke Daftar Pengajuan
        </a>

        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
            {{-- Header --}}
            <div class="bg-gradient-to-r from-blue-600 to-indigo-600 px-6 py-5">
                <div class="flex items-center gap-3">
                    <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-white/20">
                        <svg class="h-5 w-5 text-white" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m3.75 9v6m3-3H9m1.5-12H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z" />
                        </svg>
                    </div>
                    <div>
                        <h2 class="text-lg font-bold text-white">Buat Pengajuan Surat</h2>
                        <p class="text-blue-100 text-sm">Isi formulir di bawah ini dengan lengkap</p>
                    </div>
                </div>
            </div>

            {{-- Form --}}
            <form method="POST" action="{{ route('pengajuan.store') }}" class="p-6 space-y-5">
                @csrf

                {{-- Validation Errors --}}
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
                    <input type="text" id="judul" name="judul" value="{{ old('judul') }}"
                           placeholder="Contoh: Permohonan Surat Tugas ke Jakarta"
                           class="w-full rounded-xl border {{ $errors->has('judul') ? 'border-red-300 bg-red-50' : 'border-gray-200 bg-gray-50' }} px-4 py-2.5 text-sm text-gray-700 focus:border-blue-400 focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-100 transition-all">
                </div>

                {{-- Jenis Surat --}}
                <div>
                    <label for="jenis_surat" class="block text-sm font-semibold text-gray-700 mb-1.5">
                        Jenis Surat <span class="text-red-500">*</span>
                    </label>
                    <select id="jenis_surat" name="jenis_surat"
                            class="w-full rounded-xl border {{ $errors->has('jenis_surat') ? 'border-red-300 bg-red-50' : 'border-gray-200 bg-gray-50' }} px-4 py-2.5 text-sm text-gray-700 focus:border-blue-400 focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-100 transition-all">
                        <option value="">-- Pilih Jenis Surat --</option>
                        @foreach(['Surat Tugas', 'Surat Keterangan', 'Surat Izin', 'Surat Rekomendasi', 'Surat Permohonan', 'Surat Pengantar', 'Lainnya'] as $jenis)
                            <option value="{{ $jenis }}" {{ old('jenis_surat') == $jenis ? 'selected' : '' }}>{{ $jenis }}</option>
                        @endforeach
                    </select>
                </div>

                {{-- Tujuan & Tanggal Dibutuhkan (2 col) --}}
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                    <div>
                        <label for="tujuan" class="block text-sm font-semibold text-gray-700 mb-1.5">
                            Ditujukan Kepada
                        </label>
                        <input type="text" id="tujuan" name="tujuan" value="{{ old('tujuan') }}"
                               placeholder="Contoh: Kepala Bagian SDM"
                               class="w-full rounded-xl border border-gray-200 bg-gray-50 px-4 py-2.5 text-sm text-gray-700 focus:border-blue-400 focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-100 transition-all">
                    </div>
                    <div>
                        <label for="tanggal_dibutuhkan" class="block text-sm font-semibold text-gray-700 mb-1.5">
                            Tanggal Dibutuhkan
                        </label>
                        <input type="date" id="tanggal_dibutuhkan" name="tanggal_dibutuhkan"
                               value="{{ old('tanggal_dibutuhkan') }}"
                               min="{{ now()->toDateString() }}"
                               class="w-full rounded-xl border {{ $errors->has('tanggal_dibutuhkan') ? 'border-red-300 bg-red-50' : 'border-gray-200 bg-gray-50' }} px-4 py-2.5 text-sm text-gray-700 focus:border-blue-400 focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-100 transition-all">
                    </div>
                </div>

                {{-- Keperluan --}}
                <div>
                    <label for="keperluan" class="block text-sm font-semibold text-gray-700 mb-1.5">
                        Keperluan / Keterangan <span class="text-red-500">*</span>
                    </label>
                    <textarea id="keperluan" name="keperluan" rows="4"
                              placeholder="Jelaskan keperluan pengajuan surat ini secara detail..."
                              class="w-full rounded-xl border {{ $errors->has('keperluan') ? 'border-red-300 bg-red-50' : 'border-gray-200 bg-gray-50' }} px-4 py-2.5 text-sm text-gray-700 focus:border-blue-400 focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-100 transition-all resize-none">{{ old('keperluan') }}</textarea>
                </div>

                {{-- Info Box --}}
                <div class="rounded-xl bg-blue-50 border border-blue-100 p-4 flex gap-3">
                    <svg class="h-5 w-5 text-blue-500 shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M11.25 11.25l.041-.02a.75.75 0 011.063.852l-.708 2.836a.75.75 0 001.063.853l.041-.021M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-9-3.75h.008v.008H12V8.25z" />
                    </svg>
                    <p class="text-xs text-blue-700 leading-relaxed">
                        Pengajuan akan diproses oleh admin. Anda akan dapat melihat status dan catatan dari admin di halaman detail.
                        Pengajuan yang sudah diproses tidak dapat diedit atau dibatalkan.
                    </p>
                </div>

                {{-- Submit --}}
                <div class="flex items-center justify-end gap-3 pt-2">
                    <a href="{{ route('pengajuan.index') }}"
                       class="rounded-xl border border-gray-200 px-5 py-2.5 text-sm font-medium text-gray-600 hover:bg-gray-50 transition-all">
                        Batal
                    </a>
                    <button type="submit"
                            class="rounded-xl bg-blue-600 px-6 py-2.5 text-sm font-semibold text-white shadow-lg shadow-blue-600/25 hover:bg-blue-700 transition-all">
                        Kirim Pengajuan
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection
