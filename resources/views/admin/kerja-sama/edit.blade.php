@extends('admin.layouts.admin')

@section('title', 'Edit Data Kerja Sama - ' . $kerjaSama->kode_kerjasama)
@section('page-title', 'Edit Data Kerja Sama')

@section('content')
<div class="mb-6 flex items-center justify-between">
    <div>
        <h1 class="text-xl font-bold text-gray-900">Ubah Detail Kerja Sama</h1>
        <p class="text-xs text-gray-500 mt-1">Nomor MOU: <span class="font-bold text-blue-600">{{ $kerjaSama->kode_kerjasama }}</span></p>
    </div>
    <a href="{{ route('admin.kerja-sama') }}" 
       class="flex items-center gap-2 px-4 py-2 text-sm font-semibold text-gray-600 bg-white border border-gray-200 rounded-xl hover:bg-gray-50 transition-all">
        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h16.5" />
        </svg>
        Batal
    </a>
</div>

<div class="bg-white rounded-2xl p-6 lg:p-8 shadow-sm border border-gray-100 max-w-4xl">
    <form action="{{ route('admin.kerja-sama.update', $kerjaSama->kode_kerjasama) }}" method="POST" class="space-y-8">
        @csrf
        @method('PUT')

        {{-- Section 1: Identitas --}}
        <div>
            <div class="flex items-center gap-2 mb-5">
                <div class="w-8 h-8 rounded-lg bg-blue-50 flex items-center justify-center text-blue-600">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 11-6 0 3 3 0 016 0z" />
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1115 0z" />
                    </svg>
                </div>
                <h2 class="text-sm font-bold text-gray-800 uppercase tracking-widest italic font-serif">Identitas Kerja Sama</h2>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label for="balai" class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-2">Satker / Balai</label>
                    <select name="balai" id="balai" class="w-full rounded-xl border-gray-200 bg-gray-50/50 py-3 px-4 text-sm focus:ring-blue-500 focus:border-blue-500 transition-all">
                        @foreach($balaiList as $balai)
                            <option value="{{ $balai }}" {{ old('balai', $kerjaSama->balai) == $balai ? 'selected' : '' }}>{{ $balai }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label for="para_pihak" class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-2">Instansi / Mitra</label>
                    <input type="text" name="para_pihak" id="para_pihak" value="{{ old('para_pihak', $kerjaSama->para_pihak) }}" 
                           class="w-full rounded-xl border-gray-200 bg-gray-50/50 py-3 px-4 text-sm focus:ring-blue-500 focus:border-blue-500 transition-all">
                </div>
                <div class="md:col-span-2">
                    <label for="judul_perjanjian" class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-2">Judul Perjanjian</label>
                    <textarea name="judul_perjanjian" id="judul_perjanjian" rows="3" 
                              class="w-full rounded-xl border-gray-200 bg-gray-50/50 py-3 px-4 text-sm focus:ring-blue-500 focus:border-blue-500 transition-all">{{ old('judul_perjanjian', $kerjaSama->judul_perjanjian) }}</textarea>
                </div>
            </div>
        </div>

        <hr class="border-gray-100">

        {{-- Section 2: Detail --}}
        <div>
            <div class="flex items-center gap-2 mb-5">
                <div class="w-8 h-8 rounded-lg bg-indigo-50 flex items-center justify-center text-indigo-600">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
                <h2 class="text-sm font-bold text-gray-800 uppercase tracking-widest italic font-serif">Masa Berlaku & Ruang Lingkup</h2>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label for="tanggal_penandatangan" class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-2">Tgl Penandatangan</label>
                    <input type="date" name="tanggal_penandatangan" id="tanggal_penandatangan" 
                           value="{{ old('tanggal_penandatangan', $kerjaSama->tanggal_penandatangan ? \Carbon\Carbon::parse($kerjaSama->tanggal_penandatangan)->format('Y-m-d') : '') }}"
                           class="w-full rounded-xl border-gray-200 bg-gray-50/50 py-3 px-4 text-sm focus:ring-blue-500 focus:border-blue-500 transition-all">
                </div>
                <div>
                    <label for="tanggal_akhir" class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-2">Tgl Berakhir</label>
                    <input type="date" name="tanggal_akhir" id="tanggal_akhir" 
                           value="{{ old('tanggal_akhir', $kerjaSama->tanggal_akhir ? \Carbon\Carbon::parse($kerjaSama->tanggal_akhir)->format('Y-m-d') : '') }}"
                           class="w-full rounded-xl border-gray-200 bg-gray-50/50 py-3 px-4 text-sm focus:ring-blue-500 focus:border-blue-500 transition-all">
                </div>
                <div>
                    <label for="ruang_lingkup_umum" class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-2">Ruang Lingkup</label>
                    <select name="ruang_lingkup_umum" id="ruang_lingkup_umum" class="w-full rounded-xl border-gray-200 bg-gray-50/50 py-3 px-4 text-sm focus:ring-blue-500 focus:border-blue-500 transition-all">
                        <option value="">-- Pilih Ruang Lingkup --</option>
                        <option value="Sertifikasi" {{ old('ruang_lingkup_umum', $kerjaSama->ruang_lingkup_umum) == 'Sertifikasi' ? 'selected' : '' }}>Sertifikasi</option>
                        <option value="Konsultasi" {{ old('ruang_lingkup_umum', $kerjaSama->ruang_lingkup_umum) == 'Konsultasi' ? 'selected' : '' }}>Konsultasi</option>
                        <option value="Pengujian" {{ old('ruang_lingkup_umum', $kerjaSama->ruang_lingkup_umum) == 'Pengujian' ? 'selected' : '' }}>Pengujian</option>
                        <option value="Optimalisasi Pemanfaatan Teknologi" {{ old('ruang_lingkup_umum', $kerjaSama->ruang_lingkup_umum) == 'Optimalisasi Pemanfaatan Teknologi' ? 'selected' : '' }}>Optimalisasi Pemanfaatan Teknologi</option>
                        <option value="Lain-lain" {{ !in_array(old('ruang_lingkup_umum', $kerjaSama->ruang_lingkup_umum), ['Sertifikasi', 'Konsultasi', 'Pengujian', 'Optimalisasi Pemanfaatan Teknologi']) && $kerjaSama->ruang_lingkup_umum ? 'selected' : '' }}>Lain-lain</option>
                    </select>
                </div>
                <div>
                    <label for="status" class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-2">Status Saat Ini</label>
                    <select name="status" id="status" class="w-full rounded-xl border-gray-200 bg-gray-50/50 py-3 px-4 text-sm focus:ring-blue-500 focus:border-blue-500 transition-all font-bold">
                        <option value="AKTIF" class="text-emerald-600" {{ old('status', $kerjaSama->status) == 'AKTIF' ? 'selected' : '' }}>✅ AKTIF</option>
                        <option value="Penjajakan" class="text-blue-600" {{ old('status', $kerjaSama->status) == 'Penjajakan' ? 'selected' : '' }}>⏳ Penjajakan</option>
                        <option value="Rapat Kedua" class="text-blue-600" {{ old('status', $kerjaSama->status) == 'Rapat Kedua' ? 'selected' : '' }}>⏳ Rapat Kedua</option>
                        <option value="Penentuan PIC" class="text-blue-600" {{ old('status', $kerjaSama->status) == 'Penentuan PIC' ? 'selected' : '' }}>⏳ Penentuan PIC</option>
                        <option value="Tidak Aktif" class="text-red-600" {{ in_array(old('status', $kerjaSama->status), ['Tidak Aktif', 'DRAFT', null]) ? 'selected' : '' }}>❌ INAKTIF</option>
                    </select>
                </div>
            </div>
        </div>

        <div class="pt-6 border-t border-gray-100 flex items-center justify-end gap-3">
            <button type="submit" 
                    class="bg-blue-600 text-white px-8 py-3 rounded-xl text-sm font-bold shadow-lg shadow-blue-200 hover:bg-blue-700 hover:shadow-xl transition-all active:scale-95">
                Simpan Perubahan
            </button>
        </div>
    </form>
</div>
@endsection
