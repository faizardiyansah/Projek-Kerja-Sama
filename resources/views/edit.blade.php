@extends('layouts.app')

@section('title', 'Edit ' . $kerjaSama->kode_kerjasama . ' - BSKJI')

@section('content')
    {{-- Page Header --}}
    <div class="flex items-center justify-between mb-8">
        <div>
            <div class="flex items-center gap-2 text-sm text-gray-400 mb-1">
                <a href="{{ route('dashboard') }}" class="hover:text-blue-500 transition-colors">Dashboard</a>
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5" />
                </svg>
                <a href="{{ route('kerja-sama.show', $kerjaSama->kode_kerjasama) }}" class="hover:text-blue-500 transition-colors">{{ $kerjaSama->kode_kerjasama }}</a>
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5" />
                </svg>
                <span class="text-blue-500 font-medium">Edit</span>
            </div>
            <h1 class="text-2xl sm:text-3xl font-bold text-gray-900">
                Edit <span class="text-blue-600">{{ $kerjaSama->kode_kerjasama }}</span>
            </h1>
        </div>
    </div>

    {{-- Form Card --}}
    <div class="mx-auto max-w-3xl">
        <div class="rounded-2xl bg-white border border-gray-100 shadow-sm overflow-hidden">
            <div class="flex items-center justify-between px-8 pt-8 pb-2">
                <div>
                    <h2 class="text-xl font-bold text-gray-900">Edit Data Kerja Sama</h2>
                    <p class="text-sm text-gray-400 mt-1">Perbarui detail perjanjian kerja sama.</p>
                </div>
            </div>

            <form action="{{ route('kerja-sama.update', $kerjaSama->kode_kerjasama) }}" method="POST" class="p-8 pt-6 space-y-6">
                @csrf
                @method('PUT')

                {{-- Nomor Surat & Balai --}}
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Nomor Surat Kerja Sama</label>
                        <input type="text" value="{{ $kerjaSama->kode_kerjasama }}" readonly
                               class="w-full rounded-xl border border-gray-200 bg-gray-100 py-3 px-4 text-sm text-gray-700 font-bold">
                    </div>
                    <div>
                        <label for="balai" class="block text-sm font-semibold text-gray-700 mb-2">Balai / Unit Kerja</label>
                        <input type="text" name="balai" id="balai" value="{{ old('balai', $kerjaSama->balai) }}"
                               class="w-full rounded-xl border border-gray-200 bg-blue-50/30 py-3 px-4 text-sm text-gray-700 focus:border-blue-400 focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-100 transition-all"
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
                    <textarea name="judul_perjanjian" id="judul_perjanjian" rows="3"
                           class="w-full rounded-xl border border-gray-200 bg-gray-50 py-3 px-4 text-sm text-gray-700 focus:border-blue-400 focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-100 transition-all">{{ old('judul_perjanjian', $kerjaSama->judul_perjanjian) }}</textarea>
                    @error('judul_perjanjian') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
                </div>

                {{-- Mitra Section --}}
                <div class="rounded-2xl border border-gray-100 bg-gray-50/50 p-6">
                    <h3 class="text-sm font-bold text-gray-700 uppercase tracking-wider mb-5">Informasi Mitra</h3>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div class="sm:col-span-2">
                            <label for="para_pihak" class="block text-xs font-semibold text-indigo-600 uppercase tracking-wider mb-2">Nama Mitra / Para Pihak</label>
                            <input type="text" name="para_pihak" id="para_pihak" value="{{ old('para_pihak', $kerjaSama->para_pihak) }}"
                                   class="w-full rounded-xl border border-gray-200 bg-white py-3 px-4 text-sm text-gray-700 focus:border-blue-400 focus:outline-none focus:ring-2 focus:ring-blue-100 transition-all">
                        </div>
                        <div>
                            <label for="jenis_pihak_select" class="block text-xs font-semibold text-indigo-600 uppercase tracking-wider mb-2">Jenis Pihak</label>
                            @php
                                $jenisPihakOptions = ['Pemerintah', 'Swasta', 'Pendidikan', 'Asosiasi', 'Luar Negeri'];
                                $currentJenis = old('jenis_pihak', $kerjaSama->jenis_pihak);
                                $isJenisLain = !empty($currentJenis) && !in_array($currentJenis, $jenisPihakOptions);
                            @endphp
                            <select id="jenis_pihak_select" onchange="handleJenisPihakChange(this)"
                                    class="w-full rounded-xl border border-gray-200 bg-white py-3 px-4 text-sm text-gray-700 focus:border-blue-400 focus:outline-none focus:ring-2 focus:ring-blue-100 transition-all">
                                <option value="">-- Pilih Jenis Pihak --</option>
                                @foreach($jenisPihakOptions as $opt)
                                    <option value="{{ $opt }}" {{ $currentJenis == $opt ? 'selected' : '' }}>{{ $opt }}</option>
                                @endforeach
                                <option value="Lain-lain" {{ $isJenisLain ? 'selected' : '' }}>Lain-lain</option>
                            </select>
                            <input type="hidden" name="jenis_pihak" id="jenis_pihak" value="{{ $currentJenis }}">
                            <div id="div-jenis-pihak-lainnya" class="mt-3 {{ $isJenisLain ? '' : 'hidden' }}">
                                <input type="text" id="jenis_pihak_lainnya" value="{{ $isJenisLain ? $currentJenis : '' }}" 
                                       placeholder="Sebutkan jenis pihak lainnya..."
                                       oninput="updateJenisPihakValue(this.value)"
                                       class="w-full rounded-xl border border-gray-200 bg-white py-3 px-4 text-sm text-gray-700 focus:border-blue-400 focus:outline-none transition-all">
                            </div>
                        </div>

                        <div class="sm:col-span-2">
                            <label for="ruang_lingkup_select" class="block text-xs font-semibold text-indigo-600 uppercase tracking-wider mb-2">Ruang Lingkup</label>
                            @php
                                $standardOptions = ['Sertifikasi', 'Konsultasi', 'Pengujian', 'Optimalisasi Pemanfaatan Teknologi'];
                                $currentValue = old('ruang_lingkup', $kerjaSama->ruang_lingkup);
                                $isLainLain = !empty($currentValue) && !in_array($currentValue, $standardOptions);
                            @endphp
                            <select id="ruang_lingkup_select" onchange="handleRuangLingkupChange(this)"
                                    class="w-full rounded-xl border border-gray-200 bg-white py-3 px-4 text-sm text-gray-700 focus:border-blue-400 focus:outline-none focus:ring-2 focus:ring-blue-100 transition-all">
                                <option value="">-- Pilih Ruang Lingkup --</option>
                                @foreach($standardOptions as $opt)
                                    <option value="{{ $opt }}" {{ $currentValue == $opt ? 'selected' : '' }}>{{ $opt }}</option>
                                @endforeach
                                <option value="Lain-lain" {{ $isLainLain ? 'selected' : '' }}>Lain-lain</option>
                            </select>
                            <input type="hidden" name="ruang_lingkup" id="ruang_lingkup" value="{{ $currentValue }}">
                            <div id="div-ruang-lingkup-lainnya" class="mt-3 {{ $isLainLain ? '' : 'hidden' }}">
                                <input type="text" id="ruang_lingkup_lainnya" value="{{ $isLainLain ? $currentValue : '' }}" 
                                       placeholder="Sebutkan ruang lingkup lainnya..."
                                       oninput="updateRuangLingkupValue(this.value)"
                                       class="w-full rounded-xl border border-gray-200 bg-white py-3 px-4 text-sm text-gray-700 focus:border-blue-400 focus:outline-none transition-all">
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Detail Perjanjian --}}
                <div class="rounded-2xl border border-gray-100 bg-gray-50/50 p-6">
                    <h3 class="text-sm font-bold text-gray-700 uppercase tracking-wider mb-5">Detail Perjanjian</h3>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label for="tanggal_penandatangan" class="block text-xs font-semibold text-violet-600 uppercase tracking-wider mb-2">Tanggal Penandatangan</label>
                            <input type="date" name="tanggal_penandatangan" id="tanggal_penandatangan" 
                                   value="{{ old('tanggal_penandatangan', $kerjaSama->tanggal_penandatangan ? $kerjaSama->tanggal_penandatangan->format('Y-m-d') : '') }}"
                                   class="w-full rounded-xl border border-gray-200 bg-white py-3 px-4 text-sm text-gray-700 focus:border-blue-400 focus:outline-none focus:ring-2 focus:ring-blue-100 transition-all">
                        </div>
                        <div>
                            <label for="tanggal_akhir" class="block text-xs font-semibold text-violet-600 uppercase tracking-wider mb-2">Tanggal Akhir</label>
                            <input type="date" name="tanggal_akhir" id="tanggal_akhir" 
                                   value="{{ old('tanggal_akhir', $kerjaSama->tanggal_akhir ? $kerjaSama->tanggal_akhir->format('Y-m-d') : '') }}"
                                   class="w-full rounded-xl border border-gray-200 bg-white py-3 px-4 text-sm text-gray-700 focus:border-blue-400 focus:outline-none focus:ring-2 focus:ring-blue-100 transition-all">
                        </div>
                        <div>
                            <label for="durasi_perjanjian" class="block text-xs font-semibold text-violet-600 uppercase tracking-wider mb-2">Durasi Perjanjian</label>
                            <input type="text" name="durasi_perjanjian" id="durasi_perjanjian" value="{{ old('durasi_perjanjian', $kerjaSama->durasi_perjanjian) }}"
                                   class="w-full rounded-xl border border-gray-200 bg-white py-3 px-4 text-sm text-gray-700 focus:border-blue-400 focus:outline-none focus:ring-2 focus:ring-blue-100 transition-all">
                        </div>
                        <div>
                            <label for="durasi_bulan" class="block text-xs font-semibold text-violet-600 uppercase tracking-wider mb-2">Durasi (bulan)</label>
                            <input type="number" name="durasi_bulan" id="durasi_bulan" value="{{ old('durasi_bulan', $kerjaSama->durasi_bulan) }}"
                                   class="w-full rounded-xl border border-gray-200 bg-white py-3 px-4 text-sm text-gray-700 focus:border-blue-400 focus:outline-none focus:ring-2 focus:ring-blue-100 transition-all">
                        </div>
                        <div>
                            <label for="status" class="block text-xs font-semibold text-violet-600 uppercase tracking-wider mb-2">Status</label>
                            <select name="status" id="status"
                                    class="w-full rounded-xl border border-gray-200 bg-white py-3 px-4 text-sm text-gray-700 focus:border-blue-400 focus:outline-none focus:ring-2 focus:ring-blue-100 transition-all">
                                <option value="AKTIF" {{ old('status', $kerjaSama->status) == 'AKTIF' ? 'selected' : '' }}>AKTIF</option>
                                <optgroup label="── In Progress (Penjajakan) ──">
                                    <option value="Penjajakan" {{ old('status', $kerjaSama->status) == 'Penjajakan' ? 'selected' : '' }}>Penjajakan</option>
                                    <option value="Rapat Kedua" {{ old('status', $kerjaSama->status) == 'Rapat Kedua' ? 'selected' : '' }}>Rapat Kedua</option>
                                    <option value="Penentuan PIC" {{ old('status', $kerjaSama->status) == 'Penentuan PIC' ? 'selected' : '' }}>Penentuan PIC</option>
                                </optgroup>
                                <option value="Tidak Aktif" {{ old('status', $kerjaSama->status) == 'Tidak Aktif' || old('status', $kerjaSama->status) == 'DRAFT' ? 'selected' : '' }}>INAKTIF</option>
                                <option value="" {{ !old('status', $kerjaSama->status) ? 'selected' : '' }}>— (Kosong)</option>
                            </select>
                        </div>
                        <div>
                            <label for="proses_pelaksanaan" class="block text-xs font-semibold text-violet-600 uppercase tracking-wider mb-2">Proses Pelaksanaan</label>
                            <input type="text" name="proses_pelaksanaan" id="proses_pelaksanaan" value="{{ old('proses_pelaksanaan', $kerjaSama->proses_pelaksanaan) }}"
                                   class="w-full rounded-xl border border-gray-200 bg-white py-3 px-4 text-sm text-gray-700 focus:border-blue-400 focus:outline-none focus:ring-2 focus:ring-blue-100 transition-all">
                        </div>
                    </div>
                </div>

                {{-- Additional --}}
                <div class="grid grid-cols-1 gap-4">
                    <div>
                        <label for="link" class="block text-sm font-semibold text-gray-700 mb-2">Link Dokumen</label>
                        <input type="text" name="link" id="link" value="{{ old('link', $kerjaSama->link) }}"
                               class="w-full rounded-xl border border-gray-200 bg-gray-50 py-3 px-4 text-sm text-gray-700 focus:border-blue-400 focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-100 transition-all">
                    </div>
                    <div>
                        <label for="kendala" class="block text-sm font-semibold text-gray-700 mb-2">Kendala / Keterangan</label>
                        <textarea name="kendala" id="kendala" rows="3"
                                  class="w-full rounded-xl border border-gray-200 bg-gray-50 py-3 px-4 text-sm text-gray-700 focus:border-blue-400 focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-100 transition-all">{{ old('kendala', $kerjaSama->kendala) }}</textarea>
                    </div>
                </div>

                {{-- Submit --}}
                <div class="flex items-center justify-end gap-3 pt-4 border-t border-gray-100">
                    <a href="{{ route('kerja-sama.show', $kerjaSama->kode_kerjasama) }}" class="rounded-xl border border-gray-200 bg-white px-6 py-3 text-sm font-medium text-gray-600 hover:bg-gray-50 transition-colors">
                        Batal
                    </a>
                    <button type="submit" class="rounded-xl bg-blue-600 px-6 py-3 text-sm font-semibold text-white shadow-lg shadow-blue-600/25 hover:bg-blue-700 transition-all">
                        Simpan Perubahan
                    </button>
                </div>
    </form>
        </div>
    </div>

    <script>
        function handleRuangLingkupChange(select) {
            const divLainnya = document.getElementById('div-ruang-lingkup-lainnya');
            const hiddenInput = document.getElementById('ruang_lingkup');
            const inputLainnya = document.getElementById('ruang_lingkup_lainnya');

            if (select.value === 'Lain-lain') {
                divLainnya.classList.remove('hidden');
                hiddenInput.value = inputLainnya.value;
                inputLainnya.focus();
            } else {
                divLainnya.classList.add('hidden');
                hiddenInput.value = select.value;
            }
        }

        function updateRuangLingkupValue(val) {
            document.getElementById('ruang_lingkup').value = val;
        }

        function handleJenisPihakChange(select) {
            const divLainnya = document.getElementById('div-jenis-pihak-lainnya');
            const hiddenInput = document.getElementById('jenis_pihak');
            const inputLainnya = document.getElementById('jenis_pihak_lainnya');

            if (select.value === 'Lain-lain') {
                divLainnya.classList.remove('hidden');
                hiddenInput.value = inputLainnya.value;
                inputLainnya.focus();
            } else {
                divLainnya.classList.add('hidden');
                hiddenInput.value = select.value;
            }
        }

        function updateJenisPihakValue(val) {
            document.getElementById('jenis_pihak').value = val;
        }
    </script>
@endsection
