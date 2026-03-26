@extends('layouts.app')

@section('title', 'Lapor Baru - BSKJI')

@section('content')
    {{-- Page Header --}}
    <div class="flex items-center justify-between mb-8">
        <div>
            <div class="flex items-center gap-2 text-sm text-gray-400 mb-1">
                <a href="{{ route('dashboard') }}" class="hover:text-blue-500 transition-colors">Dashboard</a>
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5" />
                </svg>
                <span class="text-blue-500 font-medium">Lapor Baru</span>
            </div>
            <h1 class="text-2xl sm:text-3xl font-bold text-gray-900">
                Tambah Kerja Sama <span class="text-blue-600">Baru</span>
            </h1>
        </div>
    </div>

    {{-- Form Card --}}
    <div class="mx-auto max-w-3xl">
        <div class="rounded-2xl bg-white border border-gray-100 shadow-sm overflow-hidden">
            {{-- Form Header --}}
            <div class="flex items-center justify-between px-8 pt-8 pb-2">
                <div>
                    <h2 class="text-xl font-bold text-gray-900">Pelaporan Kerja Sama Baru</h2>
                    <p class="text-sm text-gray-400 mt-1">Lengkapi detail perjanjian kerja sama.</p>
                </div>
                <a href="{{ route('dashboard') }}" class="rounded-xl p-2 text-gray-400 hover:bg-gray-100 hover:text-gray-600 transition-colors">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </a>
            </div>

            <form action="{{ route('kerja-sama.store') }}" method="POST" class="p-8 pt-6 space-y-6">
                @csrf

                {{-- Nomor Surat & Balai --}}
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="kode_kerjasama" class="block text-sm font-semibold text-gray-700 mb-2">Nomor Surat Kerja Sama <span class="text-red-500">*</span></label>
                        <input type="text" name="kode_kerjasama" id="kode_kerjasama" value="{{ old('kode_kerjasama') }}"
                               placeholder="Contoh: 001/KS/BSKJI/III/2026"
                               class="w-full rounded-xl border border-gray-200 bg-white py-3 px-4 text-sm text-gray-700 font-medium placeholder-gray-400 focus:border-blue-400 focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-100 transition-all">
                        @error('kode_kerjasama') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label for="balai" class="block text-sm font-semibold text-gray-700 mb-2">Balai / Unit Kerja</label>
                        <input type="text" name="balai" id="balai" value="{{ old('balai') }}" placeholder="Pilih atau ketik balai"
                               class="w-full rounded-xl border border-gray-200 bg-blue-50/30 py-3 px-4 text-sm text-gray-700 placeholder-gray-400 focus:border-blue-400 focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-100 transition-all"
                               list="balai_list">
                        <datalist id="balai_list">
                            @foreach($balaiList as $balai)
                                <option value="{{ $balai }}">
                            @endforeach
                        </datalist>
                        @error('balai') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
                    </div>
                </div>

                {{-- Judul Perjanjian --}}
                <div>
                    <label for="judul_perjanjian" class="block text-sm font-semibold text-gray-700 mb-2">Judul Perjanjian</label>
                    <textarea name="judul_perjanjian" id="judul_perjanjian" rows="3" placeholder="Judul lengkap perjanjian kerja sama"
                           class="w-full rounded-xl border border-gray-200 bg-gray-50 py-3 px-4 text-sm text-gray-700 focus:border-blue-400 focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-100 transition-all">{{ old('judul_perjanjian') }}</textarea>
                    @error('judul_perjanjian') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
                </div>

                {{-- Mitra Section --}}
                <div class="rounded-2xl border border-gray-100 bg-gray-50/50 p-6">
                    <div class="flex items-center gap-2 mb-5">
                        <svg class="h-5 w-5 text-indigo-500" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 21h19.5m-18-18v18m10.5-18v18m6-13.5V21M6.75 6.75h.75m-.75 3h.75m-.75 3h.75m3-6h.75m-.75 3h.75m-.75 3h.75M6.75 21v-3.375c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21M3 3h12m-.75 4.5H21m-3.75 3.75h.008v.008h-.008v-.008zm0 3h.008v.008h-.008v-.008zm0 3h.008v.008h-.008v-.008z" />
                        </svg>
                        <h3 class="text-sm font-bold text-gray-700 uppercase tracking-wider">Informasi Mitra</h3>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div class="sm:col-span-2">
                            <label for="para_pihak" class="block text-xs font-semibold text-indigo-600 uppercase tracking-wider mb-2">Nama Mitra / Para Pihak</label>
                            <input type="text" name="para_pihak" id="para_pihak" value="{{ old('para_pihak') }}"
                                   class="w-full rounded-xl border border-gray-200 bg-white py-3 px-4 text-sm text-gray-700 focus:border-blue-400 focus:outline-none focus:ring-2 focus:ring-blue-100 transition-all">
                        </div>
                        <div>
                            <label for="jenis_pihak" class="block text-xs font-semibold text-indigo-600 uppercase tracking-wider mb-2">Jenis Pihak</label>
                            <input type="text" name="jenis_pihak" id="jenis_pihak" value="{{ old('jenis_pihak') }}" placeholder="Contoh: perusahaan, universitas"
                                   class="w-full rounded-xl border border-gray-200 bg-white py-3 px-4 text-sm text-gray-700 focus:border-blue-400 focus:outline-none focus:ring-2 focus:ring-blue-100 transition-all"
                                   list="jenis_pihak_list">
                            <datalist id="jenis_pihak_list">
                                @foreach($jenisPihakList as $jp)
                                    <option value="{{ $jp }}">
                                @endforeach
                            </datalist>
                        </div>
                        <div>
                            <label for="negara_mitra" class="block text-xs font-semibold text-indigo-600 uppercase tracking-wider mb-2">Asal Negara Mitra</label>
                            <input type="text" name="negara_mitra" id="negara_mitra" value="{{ old('negara_mitra', 'Indonesia') }}" placeholder="Contoh: Indonesia, Jepang, Amerika Serikat"
                                   class="w-full rounded-xl border border-gray-200 bg-white py-3 px-4 text-sm text-gray-700 focus:border-blue-400 focus:outline-none focus:ring-2 focus:ring-blue-100 transition-all">
                        </div>
                        <div>
                            <label for="ruang_lingkup_umum" class="block text-xs font-semibold text-indigo-600 uppercase tracking-wider mb-2">Ruang Lingkup Umum</label>
                            <input type="text" name="ruang_lingkup_umum" id="ruang_lingkup_umum" value="{{ old('ruang_lingkup_umum') }}"
                                   class="w-full rounded-xl border border-gray-200 bg-white py-3 px-4 text-sm text-gray-700 focus:border-blue-400 focus:outline-none focus:ring-2 focus:ring-blue-100 transition-all"
                                   list="ruang_lingkup_list">
                            <datalist id="ruang_lingkup_list">
                                @foreach($ruangLingkupList as $rl)
                                    <option value="{{ $rl }}">
                                @endforeach
                            </datalist>
                        </div>
                        <div class="sm:col-span-2">
                            <label for="ruang_lingkup" class="block text-xs font-semibold text-indigo-600 uppercase tracking-wider mb-2">Ruang Lingkup Detail</label>
                            <input type="text" name="ruang_lingkup" id="ruang_lingkup" value="{{ old('ruang_lingkup') }}"
                                   class="w-full rounded-xl border border-gray-200 bg-white py-3 px-4 text-sm text-gray-700 focus:border-blue-400 focus:outline-none focus:ring-2 focus:ring-blue-100 transition-all">
                        </div>
                    </div>
                </div>

                {{-- Detail Perjanjian --}}
                <div class="rounded-2xl border border-gray-100 bg-gray-50/50 p-6">
                    <div class="flex items-center gap-2 mb-5">
                        <svg class="h-5 w-5 text-violet-500" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 012.25-2.25h13.5A2.25 2.25 0 0121 7.5v11.25m-18 0A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75m-18 0v-7.5A2.25 2.25 0 015.25 9h13.5A2.25 2.25 0 0121 11.25v7.5" />
                        </svg>
                        <h3 class="text-sm font-bold text-gray-700 uppercase tracking-wider">Detail Perjanjian</h3>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label for="tanggal_penandatangan" class="block text-xs font-semibold text-violet-600 uppercase tracking-wider mb-2">Tanggal Penandatangan</label>
                            <input type="date" name="tanggal_penandatangan" id="tanggal_penandatangan" value="{{ old('tanggal_penandatangan') }}"
                                   class="w-full rounded-xl border border-gray-200 bg-white py-3 px-4 text-sm text-gray-700 focus:border-blue-400 focus:outline-none focus:ring-2 focus:ring-blue-100 transition-all">
                        </div>
                        <div>
                            <label for="tanggal_akhir" class="block text-xs font-semibold text-violet-600 uppercase tracking-wider mb-2">Tanggal Akhir</label>
                            <input type="date" name="tanggal_akhir" id="tanggal_akhir" value="{{ old('tanggal_akhir') }}"
                                   class="w-full rounded-xl border border-gray-200 bg-white py-3 px-4 text-sm text-gray-700 focus:border-blue-400 focus:outline-none focus:ring-2 focus:ring-blue-100 transition-all">
                        </div>
                        <div>
                            <label for="durasi_perjanjian" class="block text-xs font-semibold text-violet-600 uppercase tracking-wider mb-2">Durasi Perjanjian</label>
                            <input type="text" name="durasi_perjanjian" id="durasi_perjanjian" value="{{ old('durasi_perjanjian') }}" placeholder="Contoh: 3 tahun"
                                   class="w-full rounded-xl border border-gray-200 bg-white py-3 px-4 text-sm text-gray-700 focus:border-blue-400 focus:outline-none focus:ring-2 focus:ring-blue-100 transition-all">
                        </div>
                        <div>
                            <label for="durasi_bulan" class="block text-xs font-semibold text-violet-600 uppercase tracking-wider mb-2">Durasi (bulan)</label>
                            <input type="number" name="durasi_bulan" id="durasi_bulan" value="{{ old('durasi_bulan') }}"
                                   class="w-full rounded-xl border border-gray-200 bg-white py-3 px-4 text-sm text-gray-700 focus:border-blue-400 focus:outline-none focus:ring-2 focus:ring-blue-100 transition-all">
                        </div>
                        <div>
                            <label for="status" class="block text-xs font-semibold text-violet-600 uppercase tracking-wider mb-2">Status</label>
                            <select name="status" id="status"
                                    class="w-full rounded-xl border border-gray-200 bg-white py-3 px-4 text-sm text-gray-700 focus:border-blue-400 focus:outline-none focus:ring-2 focus:ring-blue-100 transition-all">
                                <option value="AKTIF" {{ old('status') == 'AKTIF' ? 'selected' : '' }}>AKTIF</option>
                                <optgroup label="── In Progress (Penjajakan) ──">
                                    <option value="Penjajakan" {{ old('status') == 'Penjajakan' ? 'selected' : '' }}>Penjajakan</option>
                                    <option value="Rapat Kedua" {{ old('status') == 'Rapat Kedua' ? 'selected' : '' }}>Rapat Kedua</option>
                                    <option value="Penentuan PIC" {{ old('status') == 'Penentuan PIC' ? 'selected' : '' }}>Penentuan PIC</option>
                                </optgroup>
                                <option value="Tidak Aktif" {{ old('status') == 'Tidak Aktif' ? 'selected' : '' }}>Tidak Aktif</option>
                                <option value="" {{ old('status') === '' ? 'selected' : '' }}>— (Kosong)</option>
                            </select>
                        </div>
                        <div>
                            <label for="proses_pelaksanaan" class="block text-xs font-semibold text-violet-600 uppercase tracking-wider mb-2">Proses Pelaksanaan</label>
                            <input type="text" name="proses_pelaksanaan" id="proses_pelaksanaan" value="{{ old('proses_pelaksanaan') }}"
                                   class="w-full rounded-xl border border-gray-200 bg-white py-3 px-4 text-sm text-gray-700 focus:border-blue-400 focus:outline-none focus:ring-2 focus:ring-blue-100 transition-all">
                        </div>
                    </div>
                </div>

                {{-- Additional Info --}}
                <div class="grid grid-cols-1 gap-4">
                    <div>
                        <label for="link" class="block text-sm font-semibold text-gray-700 mb-2">Link Dokumen</label>
                        <input type="text" name="link" id="link" value="{{ old('link') }}" placeholder="URL dokumen (opsional)"
                               class="w-full rounded-xl border border-gray-200 bg-gray-50 py-3 px-4 text-sm text-gray-700 focus:border-blue-400 focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-100 transition-all">
                    </div>
                    <div>
                        <label for="kendala" class="block text-sm font-semibold text-gray-700 mb-2">Kendala / Keterangan</label>
                        <textarea name="kendala" id="kendala" rows="3" placeholder="Catatan atau kendala (opsional)"
                                  class="w-full rounded-xl border border-gray-200 bg-gray-50 py-3 px-4 text-sm text-gray-700 focus:border-blue-400 focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-100 transition-all">{{ old('kendala') }}</textarea>
                    </div>
                    <div>
                        <label for="catatan_pengaju" class="block text-sm font-semibold text-gray-700 mb-2">Catatan Tambahan untuk Admin</label>
                        <textarea name="catatan_pengaju" id="catatan_pengaju" rows="2" placeholder="Informasi tambahan yang ingin disampaikan ke admin (opsional)"
                                  class="w-full rounded-xl border border-gray-200 bg-gray-50 py-3 px-4 text-sm text-gray-700 focus:border-blue-400 focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-100 transition-all">{{ old('catatan_pengaju') }}</textarea>
                    </div>
                </div>

                {{-- Submit --}}
                <div class="flex items-center justify-end gap-3 pt-4 border-t border-gray-100">
                    <a href="{{ route('dashboard') }}" class="rounded-xl border border-gray-200 bg-white px-6 py-3 text-sm font-medium text-gray-600 hover:bg-gray-50 transition-colors">
                        Batal
                    </a>
                    <button type="submit" class="rounded-xl bg-blue-600 px-6 py-3 text-sm font-semibold text-white shadow-lg shadow-blue-600/25 hover:bg-blue-700 transition-all flex items-center gap-2">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M6 12L3.269 3.126A59.768 59.768 0 0121.485 12 59.77 59.77 0 013.27 20.876L5.999 12zm0 0h7.5"/></svg>
                        Kirim untuk Review Admin
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection
