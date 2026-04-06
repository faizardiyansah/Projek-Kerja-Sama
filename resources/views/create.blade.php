@extends('layouts.app')

@section('title', 'Buat Laporan - BSKJI')

@section('content')
    {{-- Page Header --}}
    <div class="flex items-center justify-between mb-8">
        <div>
            <div class="flex items-center gap-2 text-sm text-gray-400 mb-1">
                <a href="{{ route('dashboard') }}" class="hover:text-blue-500 transition-colors">Dashboard</a>
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5" />
                </svg>
                <span class="text-blue-500 font-medium">Buat Laporan</span>
            </div>
            <h1 class="text-2xl sm:text-3xl font-bold text-gray-900">
                Buat Laporan <span class="text-blue-600">Kerja Sama</span>
            </h1>
        </div>
    </div>

    {{-- Form Card --}}
    <div class="mx-auto max-w-4xl">
        <div class="rounded-3xl bg-white border border-gray-100 shadow-xl shadow-blue-900/5 overflow-hidden mb-12">
            {{-- Form Header --}}
            <div class="px-8 pt-8 pb-6 bg-gradient-to-r from-blue-50/50 to-transparent border-b border-gray-50 flex items-center justify-between">
                <div>
                    <h2 class="text-xl font-bold text-gray-900">Formulir Pelaporan</h2>
                    <p class="text-sm text-gray-400 mt-1">Silakan pilih kategori laporan dan lengkapi data yang diperlukan.</p>
                </div>
                <div class="h-12 w-12 rounded-2xl bg-blue-100/50 flex items-center justify-center text-blue-600">
                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z"/></svg>
                </div>
            </div>

            {{-- Type Selector (Only show if NOT specific to survei) --}}
            @if(request('type') != 'survei')
                <div class="px-8 py-6 bg-gray-50/30 flex items-center justify-center">
                    <div class="inline-flex p-1.5 bg-gray-200/50 rounded-2xl w-full sm:w-auto backdrop-blur-sm gap-1">
                        <button type="button" onclick="setReportType('mou')" id="btn-mou"
                                class="flex-1 sm:flex-none px-6 py-2.5 text-xs font-bold rounded-xl transition-all duration-300 transform active:scale-95 bg-white shadow-md text-blue-600">
                            Laporan MoU
                        </button>
                        <button type="button" onclick="setReportType('rapat')" id="btn-rapat"
                                class="flex-1 sm:flex-none px-6 py-2.5 text-xs font-semibold rounded-xl transition-all duration-300 transform active:scale-95 text-gray-500 hover:text-gray-700">
                            Hasil Rapat
                        </button>
                    </div>
                </div>
            @endif

            <form action="{{ route('kerja-sama.store') }}" method="POST" enctype="multipart/form-data" class="p-8 space-y-10">
                @csrf
                <input type="hidden" name="tipe_laporan" id="tipe_laporan" value="{{ request('type', 'mou') }}">

                {{-- SECTION: MOU --}}
                <div id="section-mou" class="space-y-8 animate-fadeIn {{ request('type') == 'survei' ? 'hidden' : '' }}">
                    {{-- Identitas Utama --}}
                    <div class="space-y-6">
                        <div class="flex items-center gap-3">
                            <div class="h-8 w-8 rounded-lg bg-blue-600 flex items-center justify-center text-white shadow-lg shadow-blue-600/30">
                                <span class="text-xs font-bold">01</span>
                            </div>
                            <h3 class="text-base font-bold text-gray-800">Identitas Kerja Sama</h3>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                            <div class="group">
                                <label for="kode_kerjasama" class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-2 group-focus-within:text-blue-600 transition-colors">Nomor MoU <span class="text-red-500">*</span></label>
                                <input type="text" name="kode_kerjasama" id="kode_kerjasama" value="{{ old('kode_kerjasama') }}"
                                       placeholder="Contoh: 001/KS/BSKJI/III/2026"
                                       class="w-full rounded-2xl border-2 border-gray-100 bg-gray-50/50 py-3.5 px-5 text-sm text-gray-700 font-medium placeholder-gray-400 focus:border-blue-400 focus:bg-white focus:outline-none focus:ring-4 focus:ring-blue-100/50 transition-all">
                                @error('kode_kerjasama') <p class="text-xs text-red-500 mt-1.5">{{ $message }}</p> @enderror
                            </div>
                            <div class="group">
                                <label for="balai" class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-2 group-focus-within:text-blue-600 transition-colors">Balai / Unit Kerja</label>
                                <input type="text" name="balai" id="balai" value="{{ old('balai') }}" placeholder="Pilih balai unit"
                                       class="w-full rounded-2xl border-2 border-gray-100 bg-gray-50/50 py-3.5 px-5 text-sm text-gray-700 placeholder-gray-400 focus:border-blue-400 focus:bg-white focus:outline-none focus:ring-4 focus:ring-blue-100/50 transition-all"
                                       list="balai_list">
                                <datalist id="balai_list">
                                    @foreach($balaiList as $balai)
                                        <option value="{{ $balai }}">
                                    @endforeach
                                </datalist>
                                @error('balai') <p class="text-xs text-red-500 mt-1.5">{{ $message }}</p> @enderror
                            </div>
                        </div>

                        <div class="group">
                            <label for="judul_perjanjian" class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-2 group-focus-within:text-blue-600 transition-colors">Judul Lengkap Perjanjian</label>
                            <textarea name="judul_perjanjian" id="judul_perjanjian" rows="3" placeholder="Masukkan judul sesuai dokumen PDF..."
                                   class="w-full rounded-2xl border-2 border-gray-100 bg-gray-50/50 py-3.5 px-5 text-sm text-gray-700 focus:border-blue-400 focus:bg-white focus:outline-none focus:ring-4 focus:ring-blue-100/50 transition-all">{{ old('judul_perjanjian') }}</textarea>
                            @error('judul_perjanjian') <p class="text-xs text-red-500 mt-1.5">{{ $message }}</p> @enderror
                        </div>
                    </div>

                    {{-- Informasi Mitra --}}
                    <div class="space-y-6 pt-2">
                        <div class="flex items-center gap-3">
                            <div class="h-8 w-8 rounded-lg bg-indigo-600 flex items-center justify-center text-white shadow-lg shadow-indigo-600/30">
                                <span class="text-xs font-bold">02</span>
                            </div>
                            <h3 class="text-base font-bold text-gray-800">Detail Mitra & Ruang Lingkup</h3>
                        </div>

                        <div class="p-8 rounded-3xl bg-indigo-50/30 border border-indigo-100/50 grid grid-cols-1 sm:grid-cols-2 gap-6">
                            <div class="sm:col-span-2 group">
                                <label for="para_pihak" class="block text-[10px] font-black text-indigo-400 uppercase tracking-widest mb-2 group-focus-within:text-indigo-600">Pihak Mitra</label>
                                <input type="text" name="para_pihak" id="para_pihak" value="{{ old('para_pihak') }}" placeholder="Contoh: PT. Sumber Maju Jaya"
                                       class="w-full rounded-2xl border-2 border-white bg-white/70 py-3.5 px-5 text-sm text-gray-700 focus:border-indigo-300 focus:outline-none focus:ring-4 focus:ring-indigo-100/50 transition-all shadow-sm">
                            </div>
                            <div>
                                <label for="jenis_pihak_select" class="block text-[10px] font-black text-indigo-400 uppercase tracking-widest mb-2">Jenis Pihak</label>
                                <select id="jenis_pihak_select" onchange="handleJenisPihakChange(this)"
                                        class="w-full rounded-2xl border-2 border-white bg-white/70 py-3.5 px-5 text-sm text-gray-700 focus:border-indigo-300 focus:outline-none focus:ring-4 focus:ring-indigo-100/50 transition-all shadow-sm">
                                    <option value="">-- Pilih Jenis Pihak --</option>
                                    <option value="Pemerintah">Pemerintah</option>
                                    <option value="Swasta">Swasta</option>
                                    <option value="Pendidikan">Pendidikan</option>
                                    <option value="Asosiasi">Asosiasi</option>
                                    <option value="Luar Negeri">Luar Negeri</option>
                                    <option value="Lain-lain">Lain-lain</option>
                                </select>
                                <input type="hidden" name="jenis_pihak" id="jenis_pihak" value="{{ old('jenis_pihak') }}">
                                <div id="div-jenis-pihak-lainnya" class="mt-3 hidden animate-fadeIn">
                                    <input type="text" id="jenis_pihak_lainnya" placeholder="Sebutkan jenis pihak lainnya..."
                                           oninput="updateJenisPihakValue(this.value)"
                                           class="w-full rounded-2xl border-2 border-indigo-100 bg-white py-3.5 px-5 text-sm text-gray-700 focus:border-indigo-300 focus:outline-none transition-all shadow-sm">
                                </div>
                            </div>
                            <div>
                                <label for="negara_mitra" class="block text-[10px] font-black text-indigo-400 uppercase tracking-widest mb-2">Negara Asal</label>
                                <input type="text" name="negara_mitra" id="negara_mitra" value="{{ old('negara_mitra', 'Indonesia') }}"
                                       class="w-full rounded-2xl border-2 border-white bg-white/70 py-3.5 px-5 text-sm text-gray-700 focus:border-indigo-300 focus:outline-none focus:ring-4 focus:ring-indigo-100/50 transition-all shadow-sm">
                            </div>

                            <div>
                                <label for="ruang_lingkup_select" class="block text-[10px] font-black text-indigo-400 uppercase tracking-widest mb-2">Ruang Lingkup</label>
                                <select id="ruang_lingkup_select" onchange="handleRuangLingkupChange(this)"
                                        class="w-full rounded-2xl border-2 border-white bg-white/70 py-3.5 px-5 text-sm text-gray-700 focus:border-indigo-300 focus:outline-none focus:ring-4 focus:ring-indigo-100/50 transition-all shadow-sm">
                                    <option value="">-- Pilih Ruang Lingkup --</option>
                                    <option value="Sertifikasi">Sertifikasi</option>
                                    <option value="Konsultasi">Konsultasi</option>
                                    <option value="Pengujian">Pengujian</option>
                                    <option value="Optimalisasi Pemanfaatan Teknologi">Optimalisasi Pemanfaatan Teknologi</option>
                                    <option value="Lain-lain">Lain-lain</option>
                                </select>
                                <input type="hidden" name="ruang_lingkup" id="ruang_lingkup" value="{{ old('ruang_lingkup') }}">
                                <div id="div-ruang-lingkup-lainnya" class="mt-3 hidden animate-fadeIn">
                                    <input type="text" id="ruang_lingkup_lainnya" placeholder="Sebutkan ruang lingkup lainnya..."
                                           oninput="updateRuangLingkupValue(this.value)"
                                           class="w-full rounded-2xl border-2 border-indigo-100 bg-white py-3.5 px-5 text-sm text-gray-700 focus:border-indigo-300 focus:outline-none transition-all shadow-sm">
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Detail Perjanjian --}}
                    <div class="space-y-6 pt-2">
                        <div class="flex items-center gap-3">
                            <div class="h-8 w-8 rounded-lg bg-violet-600 flex items-center justify-center text-white shadow-lg shadow-violet-600/30">
                                <span class="text-xs font-bold">03</span>
                            </div>
                            <h3 class="text-base font-bold text-gray-800">Timeline & Status</h3>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-6">
                            <div>
                                <label for="tanggal_penandatangan" class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-2">Tgl Penandatangan</label>
                                <input type="date" name="tanggal_penandatangan" id="tanggal_penandatangan" value="{{ old('tanggal_penandatangan') }}"
                                       class="w-full rounded-2xl border-2 border-gray-100 bg-gray-50/50 py-3.5 px-5 text-sm focus:border-violet-400 focus:bg-white focus:outline-none focus:ring-4 focus:ring-violet-100/50 transition-all">
                            </div>
                            <div>
                                <label for="tanggal_akhir" class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-2">Tgl Berakhir</label>
                                <input type="date" name="tanggal_akhir" id="tanggal_akhir" value="{{ old('tanggal_akhir') }}"
                                       class="w-full rounded-2xl border-2 border-gray-100 bg-gray-50/50 py-3.5 px-5 text-sm focus:border-violet-400 focus:bg-white focus:outline-none focus:ring-4 focus:ring-violet-100/50 transition-all">
                            </div>
                            <div>
                                <label for="status" class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-2">Status Saat Ini</label>
                                <select name="status" id="status"
                                        class="w-full rounded-2xl border-2 border-gray-100 bg-gray-50/50 py-3.5 px-5 text-sm focus:border-violet-400 focus:bg-white focus:outline-none focus:ring-4 focus:ring-violet-100/50 transition-all">
                                    <option value="AKTIF">AKTIF</option>
                                    <option value="INAKTIF">INAKTIF</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    {{-- Meta / Link --}}
                    <div class="pt-2">
                        <div class="p-8 rounded-3xl bg-gray-50 border border-gray-100 space-y-6">
                            <div class="group">
                                <label for="file_dokumen" class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-2">Upload Dokumen Laporan (PDF/Doc) <span class="text-red-500">*</span></label>
                                <div class="relative group/file h-40">
                                    <input type="file" name="file_dokumen" id="file_dokumen" accept=".pdf,.doc,.docx"
                                           class="absolute inset-0 w-full h-full opacity-0 cursor-pointer z-10"
                                           onchange="updateFileName(this)">
                                    <div class="w-full h-full rounded-2xl border-2 border-dashed border-gray-200 bg-gray-50/50 flex flex-col items-center justify-center gap-3 group-hover/file:border-blue-400 group-hover/file:bg-blue-50/30 transition-all">
                                        <div class="h-12 w-12 rounded-xl bg-white flex items-center justify-center text-blue-600 shadow-sm transition-transform group-hover/file:scale-110">
                                            <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5m-13.5-9L12 3m0 0l4.5 4.5M12 3v13.5"/></svg>
                                        </div>
                                        <div class="text-center">
                                            <p class="text-sm font-bold text-gray-700" id="file-name-display">Pilih file atau tarik ke sini</p>
                                            <p class="text-[10px] text-gray-400 mt-1 uppercase tracking-widest font-black">PDF, DOC, DOCX (Maks. 5MB)</p>
                                        </div>
                                    </div>
                                </div>
                                @error('file_dokumen') <p class="text-xs text-red-500 mt-1.5">{{ $message }}</p> @enderror
                            </div>
                            <div class="group">
                                <label for="catatan_pengaju" class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-2">Pesan Tambahan</label>
                                <textarea name="catatan_pengaju" id="catatan_pengaju" rows="2" placeholder="Catatan untuk admin..."
                                          class="w-full rounded-2xl border-2 border-white bg-white py-3.5 px-5 text-sm focus:border-blue-300 focus:outline-none transition-all shadow-sm">{{ old('catatan_pengaju') }}</textarea>
                            </div>
                        </div>
                    </div>
                </div> {{-- End Section RAPAT --}}

                {{-- SECTION: SURVEI --}}
                <div id="section-survei" style="display: {{ request('type') == 'survei' ? 'block' : 'none' }};" class="space-y-12 animate-fadeIn">
                    {{-- Introduction Card --}}
                    <div class="bg-white border-2 border-gray-100 rounded-[2.5rem] p-10 shadow-2xl shadow-blue-900/5 relative overflow-hidden">
                        {{-- Decoration --}}
                        <div class="absolute top-0 right-0 w-64 h-64 bg-blue-50 rounded-full blur-3xl -mr-32 -mt-32 opacity-60"></div>
                        
                        <div class="relative">
                            <h2 class="text-2xl sm:text-3xl font-black text-gray-900 leading-tight tracking-tight uppercase mb-8">
                                SURVEI MANFAAT KERJA SAMA DI <br>
                                <span class="text-blue-600">LINGKUNGAN BSKJI TAHUN 2025</span>
                            </h2>

                            <div class="space-y-6 text-sm text-gray-600 leading-relaxed font-medium">
                                <p>
                                    Dalam rangka <strong>memenuhi capaian Perjanjian Kinerja Kepala BSKJI tahun 2025</strong>, perlu dilakukan survei terhadap manfaat <strong>kerja sama yang telah dilaksanakan</strong> di lingkungan BSKJI. Dalam mengukur manfaat kerja sama tersebut, perlu dilakukan pengisian kuesioner untuk mendapatkan nilai indeks manfaat kerja sama.
                                </p>

                                <p>
                                    Sesuai dengan cara perhitungan pada dokumen Rencana Strategis BSKJI, dalam pengisian kuesioner mohon untuk memperhatikan hal-hal sebagai berikut:
                                </p>

                                <div class="bg-gray-50/80 rounded-3xl p-8 border border-gray-100 space-y-4">
                                    <div class="flex gap-4">
                                        <div class="h-6 w-6 rounded-full bg-blue-100 text-blue-600 flex items-center justify-center text-xs font-bold shrink-0 mt-0.5">1</div>
                                        <p>Kerja sama yang disurvei adalah kerja sama <strong>di luar jasa layanan teknis dan kontrak yang menghasilkan PNBP</strong> yang dibuktikan dengan dokumen MoU/RoD/dokumen lainnya.</p>
                                    </div>
                                    <div class="flex gap-4">
                                        <div class="h-6 w-6 rounded-full bg-blue-100 text-blue-600 flex items-center justify-center text-xs font-bold shrink-0 mt-0.5">2</div>
                                        <p>Dalam pengisian survei ini masing-masing Satker dapat mengisi lebih dari 1 (satu) kerja sama dalam maupun luar negeri yang <strong>telah selesai dilaksanakan pada t-1 (2024)</strong> dan manfaatnya dapat dievaluasi selama pelaksanaan kegiatan tahun 2025.</p>
                                    </div>
                                    <div class="flex gap-4">
                                        <div class="h-6 w-6 rounded-full bg-blue-100 text-blue-600 flex items-center justify-center text-xs font-bold shrink-0 mt-0.5">3</div>
                                        <p>Survei untuk 1 (satu) kerja sama agar diisi oleh minimal 5 (lima) orang.</p>
                                    </div>
                                </div>

                                <p>
                                    Indeks manfaat kerja sama dihitung dari: 1) Dimensi dampak bagi organisasi (bobot 0,6) dan 2) Dimensi efektivitas pelaksanaan kerja sama (bobot 0,4). Setiap pertanyaan dalam masing-masing dimensi dinilai dalam skala 1 s/d 5 oleh responden (Satker), kemudian hasilnya dihitung menggunakan rata-rata tertimbang sesuai pembobotan untuk mendapatkan hasil akhir Indeks Manfaat Kerja Sama.
                                </p>

                                <p>
                                    Mohon partisipasi Bapak/Ibu untuk dapat mengisi kuesioner ini. Atas perhatian dan kerja sama Bapak/Ibu kami sampaikan terima kasih.
                                </p>

                                <div class="pt-6 border-t border-gray-100 mt-8">
                                    <p class="font-bold text-gray-900">Salam,</p>
                                    <p class="font-black text-blue-600 uppercase tracking-wider mt-1">Tim Kerja Sama</p>
                                    <p class="text-gray-500 font-bold uppercase tracking-widest text-[10px]">Sekretariat BSKJI</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Part 1: Satker --}}
                    <div class="bg-white rounded-[2.5rem] border-2 border-gray-100 p-10 shadow-xl shadow-gray-200/20 group hover:border-indigo-200 transition-all duration-500">
                        <div class="flex items-center gap-5 mb-8">
                            <div class="h-14 w-14 rounded-2xl bg-gradient-to-br from-indigo-600 to-violet-700 flex items-center justify-center text-white shadow-lg shadow-indigo-600/30 group-hover:scale-110 transition-transform duration-500">
                                <svg class="h-7 w-7" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                            </div>
                            <div>
                                <h3 class="text-xl font-black text-gray-900 tracking-tight">Satuan Kerja</h3>
                                <p class="text-xs text-indigo-500 font-bold uppercase tracking-widest mt-1">Identitas Unit Pengaju</p>
                            </div>
                        </div>
                        <div class="relative">
                            <select name="satker" 
                                    class="w-full rounded-2xl border-2 border-gray-100 bg-gray-50/50 py-5 px-8 text-sm font-bold text-gray-700 focus:border-indigo-400 focus:bg-white focus:outline-none focus:ring-8 focus:ring-indigo-100/50 transition-all appearance-none cursor-pointer">
                                <option value="">-- Silakan Pilih Satker Anda --</option>
                                @foreach(['Pusat PPP Standardisasi Industri','Pusat Industri Hijau','Pusat Pengawasan Standardisasi Industri','Pusat OPTIKJI','BBSPJI Kimia, Farmasi, dan Kemasan','BBSPJI Agro','BBSPJI Keramik dan Mineral Nonlogam','BBSPJI Tekstil','BBSPJI Bahan dan Barang Teknik','BBSPJI Selulosa','BBSPJI Logam dan Mesin'] as $sk)
                                    <option>{{ $sk }}</option>
                                @endforeach
                            </select>
                            <div class="absolute right-6 top-1/2 -translate-y-1/2 pointer-events-none text-indigo-500">
                                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5"/></svg>
                            </div>
                        </div>
                    </div>

                    {{-- Part 2: Detail --}}
                    <div class="bg-white rounded-[2.5rem] border-2 border-gray-100 p-10 shadow-xl shadow-gray-200/20 group hover:border-violet-200 transition-all duration-500">
                        <div class="flex items-center gap-5 mb-10">
                            <div class="h-14 w-14 rounded-2xl bg-gradient-to-br from-violet-600 to-fuchsia-700 flex items-center justify-center text-white shadow-lg shadow-violet-600/30 group-hover:scale-110 transition-transform duration-500">
                                <svg class="h-7 w-7" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                            </div>
                            <div>
                                <h3 class="text-xl font-black text-gray-900 tracking-tight">Karakteristik Kerja Sama</h3>
                                <p class="text-xs text-violet-500 font-bold uppercase tracking-widest mt-1">Jenis, Judul & Mitra</p>
                            </div>
                        </div>

                        <div class="space-y-12">
                            <div>
                                <label class="block text-xs font-black text-gray-400 uppercase tracking-widest mb-6">A. JENIS KERJA SAMA <span class="text-red-500">*</span></label>
                                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                                    @foreach(['Hibah Alat','Joint Research/Study','Pelatihan/Workshop','Magang','Capacity Building','Expert Dispatch'] as $jks)
                                        <label class="relative group/radio cursor-pointer">
                                            <input type="radio" name="jenis_kerjasama" value="{{ $jks }}" class="sr-only peer">
                                            <div class="p-5 rounded-2xl border-2 border-gray-50 bg-gray-50/50 flex flex-col gap-1 transition-all duration-300 peer-checked:bg-white peer-checked:border-violet-500 peer-checked:ring-4 peer-checked:ring-violet-100 shadow-sm peer-checked:shadow-xl peer-checked:shadow-violet-900/10">
                                                <span class="text-xs font-black text-gray-400 peer-checked:text-violet-600 uppercase tracking-tighter">Opsi</span>
                                                <span class="text-sm font-bold text-gray-700 peer-checked:text-gray-900">{{ $jks }}</span>
                                            </div>
                                        </label>
                                    @endforeach
                                    <div class="sm:col-span-2 lg:col-span-3 flex flex-col gap-4">
                                        <label class="relative group/radio cursor-pointer">
                                            <input type="radio" name="jenis_kerjasama" value="Lainnya" class="sr-only peer" id="radio-jks-lainnya">
                                            <div class="p-5 rounded-2xl border-2 border-gray-50 bg-gray-50/50 flex flex-col gap-1 transition-all duration-300 peer-checked:bg-white peer-checked:border-violet-500 peer-checked:ring-4 peer-checked:ring-violet-100 shadow-sm peer-checked:shadow-xl peer-checked:shadow-violet-900/10">
                                                <span class="text-xs font-black text-gray-400 peer-checked:text-violet-600 uppercase tracking-tighter">Opsi Khusus</span>
                                                <span class="text-sm font-bold text-gray-700 peer-checked:text-gray-900">Yang lain...</span>
                                            </div>
                                        </label>
                                        <input type="text" name="jenis_kerjasama_lainnya" id="input-jks-lainnya" placeholder="Tuliskan jenis kerja sama lain secara spesifik..."
                                               class="hidden w-full rounded-2xl border-2 border-violet-100 bg-violet-50/20 py-4 px-6 text-sm font-bold focus:border-violet-400 focus:bg-white focus:outline-none focus:ring-4 focus:ring-violet-100 transition-all animate-fadeIn">
                                    </div>
                                </div>
                            </div>

                            <div class="grid grid-cols-1 gap-8">
                                <div class="group/input">
                                    <label class="block text-xs font-black text-gray-400 uppercase tracking-widest mb-3 group-focus-within/input:text-violet-600 transition-colors">B. JUDUL KERJA SAMA <span class="text-red-500">*</span></label>
                                    <input type="text" name="judul_kerjasama" placeholder="Contoh: Implementasi Teknologi Digital Factory di Satker..."
                                           class="w-full rounded-3xl border-2 border-gray-100 bg-gray-50/30 py-4 px-8 text-sm font-bold text-gray-800 placeholder-gray-400 focus:border-violet-400 focus:bg-white focus:outline-none focus:ring-8 focus:ring-violet-50 transition-all shadow-inner">
                                </div>
                                <div class="group/input">
                                    <label class="block text-xs font-black text-gray-400 uppercase tracking-widest mb-3 group-focus-within/input:text-violet-600 transition-colors">C. MITRA KERJA SAMA <span class="text-red-500">*</span></label>
                                    <textarea name="mitra_kerjasama" rows="3" placeholder="Sebutkan nama lengkap instansi mitra kerja sama..."
                                              class="w-full rounded-3xl border-2 border-gray-100 bg-gray-50/30 py-5 px-8 text-sm font-bold text-gray-800 placeholder-gray-400 focus:border-violet-400 focus:bg-white focus:outline-none focus:ring-8 focus:ring-violet-50 transition-all shadow-inner"></textarea>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Part 3: Periode --}}
                    <div class="bg-white rounded-[2.5rem] border-2 border-gray-100 p-10 shadow-xl shadow-gray-200/20 group hover:border-emerald-200 transition-all duration-500">
                        <div class="flex items-center gap-5 mb-10">
                            <div class="h-14 w-14 rounded-2xl bg-gradient-to-br from-emerald-600 to-teal-700 flex items-center justify-center text-white shadow-lg shadow-emerald-600/30 group-hover:scale-110 transition-transform duration-500">
                                <svg class="h-7 w-7" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 012.25-2.25h13.5A2.25 2.25 0 0121 7.5v11.25m-18 0A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75m-18 0v-7.5A2.25 2.25 0 015.25 9h13.5A2.25 2.25 0 0121 11.25v7.5m-9-6h.008v.008H12v-.008zM12 15h.008v.008H12V15zm0 2.25h.008v.008H12v-.008zM9.75 15h.008v.008H9.75V15zm0 2.25h.008v.008H9.75v-.008zM7.5 15h.008v.008H7.5V15zm0 2.25h.008v.008H7.5v-.008zm6.75-4.5h.008v.008h-.008v-.008zm0 2.25h.008v.008h-.008V15zm0 2.25h.008v.008h-.008v-.008zm2.25-4.5h.008v.008H16.5v-.008zm0 2.25h.008v.008H16.5V15z"/></svg>
                            </div>
                            <div>
                                <h3 class="text-xl font-black text-gray-900 tracking-tight">Rentang Waktu</h3>
                                <p class="text-xs text-emerald-500 font-bold uppercase tracking-widest mt-1">Masa Berlaku Kegiatan</p>
                            </div>
                        </div>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-8">
                            <div class="group/input">
                                <label class="block text-xs font-black text-gray-400 uppercase tracking-widest mb-3 group-focus-within/input:text-emerald-600 transition-colors">Tanggal Mulai <span class="text-red-500">*</span></label>
                                <input type="date" name="tanggal_mulai_survei"
                                       class="w-full rounded-2xl border-2 border-gray-100 bg-gray-50/50 py-4 px-8 text-sm font-bold text-gray-800 focus:border-emerald-400 focus:bg-white focus:outline-none focus:ring-8 focus:ring-emerald-50 transition-all shadow-sm">
                            </div>
                            <div class="group/input">
                                <label class="block text-xs font-black text-gray-400 uppercase tracking-widest mb-3 group-focus-within/input:text-emerald-600 transition-colors">Tanggal Berakhir <span class="text-red-500">*</span></label>
                                <input type="date" name="tanggal_akhir_survei"
                                       class="w-full rounded-2xl border-2 border-gray-100 bg-gray-50/50 py-4 px-8 text-sm font-bold text-gray-800 focus:border-emerald-400 focus:bg-white focus:outline-none focus:ring-8 focus:ring-emerald-50 transition-all shadow-sm">
                            </div>
                        </div>
                    </div>
                        
                    {{-- Part 4: Dimensi Dampak --}}
                    @php
                        $dampakQuestions = [
                            1 => "Kerja sama yang dilakukan sesuai dengan kebutuhan satker saudara/i",
                            2 => "Kerja sama yang dilakukan telah meningkatkan kompetensi SDM",
                            3 => "Kerja sama yang dilakukan telah meningkatkan produktivitas SDM",
                            4 => "Kerja sama yang dilakukan meningkatkan kualitas sarana/prasarana",
                            5 => "Kerja sama yang dilakukan telah meningkatkan kualitas pelayanan/output bagi masyarakat",
                            6 => "Kerja sama yang dilakukan meningkatkan kinerja satker anda (pendapatan, pencapaian KPI, dan/atau kinerja lainnya)"
                        ];
                    @endphp
                    <div class="space-y-10 pt-6">
                        <div class="flex items-center gap-5">
                            <div class="h-14 w-14 rounded-2xl bg-gradient-to-br from-orange-500 to-red-600 flex items-center justify-center text-white shadow-lg shadow-orange-600/30">
                                <span class="text-xl font-black">4.</span>
                            </div>
                            <div>
                                <h3 class="text-xl font-black text-gray-900 tracking-tight">Dimensi Dampak Organisasi</h3>
                                <p class="text-xs font-black text-orange-600 uppercase tracking-widest mt-1 flex items-center gap-2">
                                    Bobot Efektivitas 60%
                                    <span class="inline-block w-12 h-1 bg-gray-100 rounded-full overflow-hidden">
                                        <span class="block w-3/5 h-full bg-orange-600"></span>
                                    </span>
                                </p>
                            </div>
                        </div>
                        
                        <div class="grid grid-cols-1 gap-6">
                            {{-- Instruction Box (Dampak) --}}
                            <div class="bg-orange-50/50 border-2 border-dashed border-orange-200 rounded-[2rem] p-8 mb-4">
                                <h4 class="text-xs font-black text-orange-600 uppercase tracking-[0.2em] mb-4 flex items-center gap-2">
                                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M11.25 11.25l.041-.02a.75.75 0 011.063.852l-.708 2.835a.75.75 0 001.063.853l.041-.021M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-9-3.75h.008v.008H12V8.25z" /></svg>
                                    Petunjuk Pengisian
                                </h4>
                                <div class="space-y-4 text-xs font-bold text-orange-800/80 leading-relaxed">
                                    <p class="uppercase tracking-tight">DIMENSI DAMPAK BAGI ORGANISASI (bobot 0,6):</p>
                                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                                        <div class="space-y-2">
                                            <p class="text-[10px] text-orange-400 uppercase tracking-widest">Kriteria Kualitas:</p>
                                            <p class opacity-70>Berikan penilaian sejauh mana kerja sama ini memberikan dampak positif bagi peningkatan kompetensi, produktivitas, sarana prasarana, dan kinerja Satuan Kerja Anda.</p>
                                        </div>
                                        <div class="space-y-2">
                                            <p class="text-[10px] text-orange-400 uppercase tracking-widest">Skala Penilaian:</p>
                                            <ul class="space-y-1">
                                                <li class="flex items-center gap-2"><span class="h-4 w-4 rounded-md bg-white border border-orange-100 flex items-center justify-center text-[10px] font-black">1</span> Sangat Tidak Setuju</li>
                                                <li class="flex items-center gap-2"><span class="h-4 w-4 rounded-md bg-white border border-orange-100 flex items-center justify-center text-[10px] font-black">2</span> Tidak Setuju</li>
                                                <li class="flex items-center gap-2"><span class="h-4 w-4 rounded-md bg-white border border-orange-100 flex items-center justify-center text-[10px] font-black">3</span> Netral</li>
                                                <li class="flex items-center gap-2"><span class="h-4 w-4 rounded-md bg-white border border-orange-100 flex items-center justify-center text-[10px] font-black">4</span> Setuju</li>
                                                <li class="flex items-center gap-2"><span class="h-4 w-4 rounded-md bg-white border border-orange-100 flex items-center justify-center text-[10px] font-black">5</span> Sangat Setuju</li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            @foreach($dampakQuestions as $key => $q)
                                <div class="bg-white rounded-[2.5rem] border-2 border-gray-100 p-8 shadow-xl shadow-gray-200/20 group hover:border-orange-200 transition-all duration-500">
                                    <div class="flex gap-6 mb-8">
                                        <div class="h-10 w-10 shrink-0 rounded-xl bg-orange-50 text-orange-600 flex items-center justify-center font-black text-sm">
                                            {{ $key }}
                                        </div>
                                        <p class="text-base font-bold text-gray-800 leading-relaxed">{{ $q }} <span class="text-red-500">*</span></p>
                                    </div>
                                    <div class="flex flex-col sm:flex-row items-center justify-between gap-8 px-4 py-6 bg-orange-50/30 rounded-3xl border border-orange-100/50">
                                        <div class="text-center sm:text-left flex flex-col gap-1">
                                            <span class="text-[10px] font-black text-gray-400 uppercase tracking-wider">Lemah</span>
                                            <span class="text-[9px] font-bold text-gray-300">Tidak Setuju</span>
                                        </div>
                                        <div class="flex items-center gap-1 sm:gap-3 flex-1 justify-center">
                                            @for($i=1; $i<=5; $i++)
                                                <label class="group/likert relative flex flex-col items-center cursor-pointer">
                                                    <input type="radio" name="dampak_{{ $key }}" value="{{ $i }}" class="sr-only peer" required>
                                                    <div class="h-14 w-14 sm:h-16 sm:w-16 rounded-[1.25rem] bg-white border-2 border-transparent flex items-center justify-center transition-all duration-300 text-gray-400 shadow-sm peer-checked:bg-orange-600 peer-checked:text-white peer-checked:shadow-xl peer-checked:shadow-orange-600/30 group-hover/likert:border-orange-200 peer-checked:border-orange-600">
                                                        <span class="text-lg font-black">{{ $i }}</span>
                                                    </div>
                                                </label>
                                            @endfor
                                        </div>
                                        <div class="text-center sm:text-right flex flex-col gap-1">
                                            <span class="text-[10px] font-black text-orange-600 uppercase tracking-wider">Kuat</span>
                                            <span class="text-[9px] font-bold text-orange-400">Sangat Setuju</span>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    {{-- Part 5: Dimensi Efektivitas --}}
                    @php
                        $efektivitasQuestions = [
                            1 => "Perwakilan dari pihak satker anda yang terlibat kerja sama memiliki kompetensi yang sesuai",
                            2 => "Perwakilan dari mitra kerja sama yang terlibat memiliki kompetensi yang sesuai",
                            3 => "Pelaksanaan kerja sama sesuai dengan jadwal dan kegiatan yang disepakati",
                            4 => "Adanya komunikasi dan koordinasi yang baik dalam pelaksanaan kerja sama"
                        ];
                    @endphp
                    <div class="space-y-10 pt-6">
                        <div class="flex items-center gap-5">
                            <div class="h-14 w-14 rounded-2xl bg-gradient-to-br from-sky-500 to-indigo-600 flex items-center justify-center text-white shadow-lg shadow-sky-600/30">
                                <span class="text-xl font-black">5.</span>
                            </div>
                            <div>
                                <h3 class="text-xl font-black text-gray-900 tracking-tight">Dimensi Efektivitas Pelaksanaan</h3>
                                <p class="text-xs font-black text-sky-600 uppercase tracking-widest mt-1 flex items-center gap-2">
                                    Bobot Efektivitas 40%
                                    <span class="inline-block w-12 h-1 bg-gray-100 rounded-full overflow-hidden">
                                        <span class="block w-2/5 h-full bg-sky-600"></span>
                                    </span>
                                </p>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 gap-6">
                            {{-- Instruction Box (Efektivitas) --}}
                            <div class="bg-sky-50/50 border-2 border-dashed border-sky-200 rounded-[2rem] p-8 mb-4">
                                <h4 class="text-xs font-black text-sky-600 uppercase tracking-[0.2em] mb-4 flex items-center gap-2">
                                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M11.25 11.25l.041-.02a.75.75 0 011.063.852l-.708 2.835a.75.75 0 001.063.853l.041-.021M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-9-3.75h.008v.008H12V8.25z" /></svg>
                                    Petunjuk Pengisian
                                </h4>
                                <div class="space-y-4 text-xs font-bold text-sky-800/80 leading-relaxed">
                                    <p class="uppercase tracking-tight">DIMENSI EFEKTIVITAS PELAKSANAAN KERJA SAMA (bobot 0,4):</p>
                                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                                        <div class="space-y-2">
                                            <p class="text-[10px] text-sky-400 uppercase tracking-widest">Daftar Pertanyaan:</p>
                                            <ol class="list-decimal pl-4 space-y-1 opacity-80">
                                                <li>Perwakilan dari pihak satker memiliki kompetensi yang sesuai</li>
                                                <li>Perwakilan mitra memiliki kompetensi yang sesuai</li>
                                                <li>Pelaksanaan sesuai jadwal dan kegiatan</li>
                                                <li>Adanya komunikasi dan koordinasi yang baik</li>
                                            </ol>
                                        </div>
                                        <div class="space-y-2">
                                            <p class="text-[10px] text-sky-400 uppercase tracking-widest">Kriteria Penilaian:</p>
                                            <ul class="space-y-1">
                                                <li class="flex items-center gap-2"><span class="h-4 w-4 rounded-md bg-white border border-sky-100 flex items-center justify-center text-[10px] font-black">1</span> Sangat Tidak Setuju</li>
                                                <li class="flex items-center gap-2"><span class="h-4 w-4 rounded-md bg-white border border-sky-100 flex items-center justify-center text-[10px] font-black">2</span> Tidak Setuju</li>
                                                <li class="flex items-center gap-2"><span class="h-4 w-4 rounded-md bg-white border border-sky-100 flex items-center justify-center text-[10px] font-black">3</span> Netral</li>
                                                <li class="flex items-center gap-2"><span class="h-4 w-4 rounded-md bg-white border border-sky-100 flex items-center justify-center text-[10px] font-black">4</span> Setuju</li>
                                                <li class="flex items-center gap-2"><span class="h-4 w-4 rounded-md bg-white border border-sky-100 flex items-center justify-center text-[10px] font-black">5</span> Sangat Setuju</li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            @foreach($efektivitasQuestions as $key => $q)
                                <div class="bg-white rounded-[2.5rem] border-2 border-gray-100 p-8 shadow-xl shadow-gray-200/20 group hover:border-sky-200 transition-all duration-500">
                                    <div class="flex gap-6 mb-8">
                                        <div class="h-10 w-10 shrink-0 rounded-xl bg-sky-50 text-sky-600 flex items-center justify-center font-black text-sm">
                                            {{ $key }}
                                        </div>
                                        <p class="text-base font-bold text-gray-800 leading-relaxed">{{ $q }} <span class="text-red-500">*</span></p>
                                    </div>
                                    <div class="flex flex-col sm:flex-row items-center justify-between gap-8 px-4 py-6 bg-sky-50/30 rounded-3xl border border-sky-100/50">
                                        <div class="text-center sm:text-left flex flex-col gap-1">
                                            <span class="text-[10px] font-black text-gray-400 uppercase tracking-wider">Kurang</span>
                                        </div>
                                        <div class="flex items-center gap-1 sm:gap-3 flex-1 justify-center">
                                            @for($i=1; $i<=5; $i++)
                                                <label class="group/likert relative flex flex-col items-center cursor-pointer">
                                                    <input type="radio" name="efektivitas_{{ $key }}" value="{{ $i }}" class="sr-only peer" required>
                                                    <div class="h-14 w-14 sm:h-16 sm:w-16 rounded-[1.25rem] bg-white border-2 border-transparent flex items-center justify-center transition-all duration-300 text-gray-400 shadow-sm peer-checked:bg-sky-600 peer-checked:text-white peer-checked:shadow-xl peer-checked:shadow-sky-600/30 group-hover/likert:border-sky-200 peer-checked:border-sky-600">
                                                        <span class="text-lg font-black">{{ $i }}</span>
                                                    </div>
                                                </label>
                                            @endfor
                                        </div>
                                        <div class="text-center sm:text-right flex flex-col gap-1">
                                            <span class="text-[10px] font-black text-sky-600 uppercase tracking-wider">Optimal</span>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    {{-- Part 6: Upload --}}
                    <div class="bg-slate-900 rounded-3xl p-8 shadow-xl relative overflow-hidden group">
                        <div class="absolute top-0 right-0 w-32 h-32 bg-pink-500/10 rounded-full blur-2xl -mr-16 -mt-16"></div>
                        
                        <div class="relative flex flex-col sm:flex-row items-center gap-8">
                            <div class="h-16 w-16 shrink-0 rounded-2xl bg-pink-600/20 border border-pink-500/30 flex items-center justify-center text-pink-400 shadow-lg">
                                <svg class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5M16.5 12L12 16.5m0 0L7.5 12m4.5 4.5V3"/></svg>
                            </div>
                            
                            <div class="flex-1 text-center sm:text-left">
                                <h3 class="text-lg font-bold text-white mb-1">Lampiran Dokumen</h3>
                                <p class="text-gray-400 text-xs font-medium">Unggah MoU/RoD untuk validasi data survei ini.</p>
                            </div>

                            <div class="w-full sm:w-64 relative group/file">
                                <input type="file" name="file_survei" id="file_survei" accept=".pdf,.doc,.docx,image/*"
                                       class="absolute inset-0 w-full h-full opacity-0 cursor-pointer z-10"
                                       onchange="updateSurveiFileName(this)">
                                <div class="w-full py-4 border-2 border-dashed border-slate-700 rounded-2xl bg-white/5 backdrop-blur-sm group-hover/file:border-pink-500 group-hover/file:bg-white/10 transition-all duration-300 text-center">
                                    <span class="text-[10px] font-black text-pink-500 uppercase tracking-widest block mb-0.5" id="survei-file-name-display">Pilih File</span>
                                    <span class="text-[8px] text-gray-500 font-bold uppercase tracking-tighter">PDF, DOC, IMG (Maks. 5MB)</span>
                                </div>
                            </div>
                        </div>
                    </div>
                    </div>
                </div> {{-- End Section SURVEI --}}

                {{-- SECTION: RAPAT --}}
                <div id="section-rapat" style="display: {{ request('type') == 'rapat' ? 'block' : 'none' }};" class="space-y-8 animate-fadeIn {{ request('type') == 'survei' ? 'hidden' : '' }}">
                    {{-- Detail Rapat Card --}}
                    <div class="p-8 rounded-3xl bg-blue-50/50 border border-blue-100 space-y-8">
                        <div class="flex items-center gap-4">
                            <div class="h-12 w-12 rounded-2xl bg-blue-600 flex items-center justify-center text-white shadow-xl shadow-blue-600/20">
                                <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z"/></svg>
                            </div>
                            <div>
                                <h3 class="text-lg font-bold text-gray-800">Ringkasan Hasil Rapat</h3>
                                <p class="text-sm text-gray-500">Catat setiap progres pertemuan dengan mitra.</p>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-8 mt-4">
                            <div class="group">
                                <label for="tanggal_kegiatan" class="block text-xs font-black text-blue-600 uppercase tracking-widest mb-2">Tanggal Pelaksanaan <span class="text-red-500">*</span></label>
                                <input type="date" name="tanggal_kegiatan" id="tanggal_kegiatan"
                                       class="w-full rounded-2xl border-2 border-white bg-white py-4 px-6 text-sm font-semibold text-gray-700 shadow-sm focus:border-blue-400 focus:outline-none focus:ring-4 focus:ring-blue-100 transition-all">
                            </div>
                            <div class="group">
                                <label for="pj" class="block text-xs font-black text-blue-600 uppercase tracking-widest mb-2">Penanggung Jawab (PJ) <span class="text-red-500">*</span></label>
                                <input type="text" name="pj" id="pj" placeholder="Siapa yang memimpin rapat?"
                                       class="w-full rounded-2xl border-2 border-white bg-white py-4 px-6 text-sm font-semibold text-gray-700 shadow-sm focus:border-blue-400 focus:outline-none focus:ring-4 focus:ring-blue-100 transition-all">
                            </div>
                            <div class="sm:col-span-2 group">
                                <label for="judul_rapat" class="block text-xs font-black text-blue-600 uppercase tracking-widest mb-2">Topik Utama / Agenda <span class="text-red-500">*</span></label>
                                <input type="text" name="judul_rapat" id="judul_rapat" placeholder="Contoh: Pembahasan Teknis Kerja Sama Sertifikasi"
                                       class="w-full rounded-2xl border-2 border-white bg-white py-4 px-6 text-sm font-semibold text-gray-700 shadow-sm focus:border-blue-400 focus:outline-none focus:ring-4 focus:ring-blue-100 transition-all">
                            </div>
                            <div class="sm:col-span-2 group">
                                <label class="block text-xs font-black text-blue-600 uppercase tracking-widest mb-3">Status Capaian <span class="text-red-500">*</span></label>
                                <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
                                    @foreach(['Penjajakan','Penentuan PIC','Rapat Lanjutan','Lain-lain'] as $st)
                                        <label class="status-option relative flex flex-col items-center p-3 rounded-xl border-2 border-gray-100 bg-white/50 cursor-pointer hover:border-blue-400 transition-all">
                                            <input type="radio" name="status_rapat" value="{{ $st }}" class="absolute opacity-0" 
                                                   @if($loop->first) checked @endif
                                                   onchange="toggleStatusLainnya(this)">
                                            <span class="text-xs font-bold text-gray-500 status-label">{{ $st }}</span>
                                        </label>
                                    @endforeach
                                </div>
                                <div id="div-status-lainnya" class="mt-4 hidden animate-fadeIn">
                                    <input type="text" name="status_rapat_lainnya" id="status_rapat_lainnya" placeholder="Sebutkan status lainnya..."
                                           class="w-full rounded-xl border-2 border-blue-100 bg-blue-50/20 py-3 px-5 text-sm focus:border-blue-400 focus:bg-white focus:outline-none transition-all">
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="space-y-4">
                        <label for="detail_kegiatan" class="block text-sm font-bold text-gray-800 flex items-center gap-2">
                            <span class="p-1.5 rounded-lg bg-gray-100 text-gray-500"><svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg></span>
                            Detail Pembahasan & Kesepakatan <span class="text-red-500">*</span>
                        </label>
                        <textarea name="detail_kegiatan" id="detail_kegiatan" rows="10" placeholder="Tuliskan poin-poin penting yang dibahas dalam rapat..."
                                  class="w-full rounded-3xl border-2 border-gray-100 bg-gray-50 py-5 px-6 text-sm text-gray-700 focus:border-blue-400 focus:bg-white focus:outline-none focus:ring-4 focus:ring-blue-100 transition-all shadow-inner"></textarea>
                    </div>
                </div> {{-- End Section RAPAT --}}

                {{-- Submit Actions --}}
                <div class="flex items-center justify-between pt-8 border-t border-gray-100">
                    <a href="{{ route('dashboard') }}" class="px-8 py-4 text-sm font-bold text-gray-400 hover:text-gray-600 transition-colors">
                        Batal
                    </a>
                    <button type="submit" class="group relative px-10 py-5 bg-blue-600 rounded-2xl overflow-hidden hover:bg-blue-700 transition-all shadow-2xl shadow-blue-500/40 transform hover:-translate-y-1 active:translate-y-0">
                        <div class="absolute inset-0 w-3 bg-white/20 skew-x-[-20deg] animate-shine"></div>
                        <span class="relative flex items-center gap-3 text-sm font-black text-white uppercase tracking-widest">
                            Kirim Laporan
                            <svg class="h-5 w-5 transition-transform group-hover:translate-x-1" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3"/></svg>
                        </span>
                    </button>
                </div>
            </form>
        </div>
    </div>

<style>
    .animate-fadeIn { animation: fadeIn 0.4s ease-out; }
    @keyframes fadeIn { from { opacity: 0; transform: translateY(10px); } to { opacity: 1; transform: translateY(0); } }
    
    @keyframes bounce-slow {
        0%, 100% { transform: translateY(0); }
        50% { transform: translateY(-10px); }
    }
    .animate-bounce-slow { animation: bounce-slow 3s ease-in-out infinite; }
    
    @keyframes shine {
        0% { left: -100%; opacity: 0; }
        20% { opacity: 1; }
        40% { left: 100%; opacity: 0; }
        100% { left: 100%; opacity: 0; }
    }
    .animate-shine { position: absolute; top: 0; height: 100%; width: 50px; background: linear-gradient(to right, transparent, rgba(255,255,255,0.3), transparent); animation: shine 3s infinite; }

    .status-option input:checked + .status-label {
        color: #2563eb !important;
    }
    .status-option:has(input:checked) {
        border-color: #3b82f6 !important;
        background-color: white !important;
        box-shadow: 0 4px 6px -1px rgba(59, 130, 246, 0.1);
    }
</style>

@push('scripts')
<script>
    function setReportType(type) {
        const tipeInput = document.getElementById('tipe_laporan');
        const btnMou = document.getElementById('btn-mou');
        const btnRapat = document.getElementById('btn-rapat');
        const btnSurvei = document.getElementById('btn-survei');
        const sectionMou = document.getElementById('section-mou');
        const sectionRapat = document.getElementById('section-rapat');
        const sectionSurvei = document.getElementById('section-survei');

        tipeInput.value = type;

        const activeClass = "flex-1 sm:flex-none px-6 py-2.5 text-xs font-bold rounded-xl transition-all duration-300 transform active:scale-95 bg-white shadow-md text-blue-600";
        const inactiveClass = "flex-1 sm:flex-none px-6 py-2.5 text-xs font-semibold rounded-xl transition-all duration-300 transform active:scale-95 text-gray-500 hover:text-gray-700";

        // Reset all
        if(btnMou) btnMou.className = inactiveClass;
        if(btnRapat) btnRapat.className = inactiveClass;
        if(btnSurvei) btnSurvei.className = inactiveClass;
        if(sectionMou) sectionMou.style.display = 'none';
        if(sectionRapat) sectionRapat.style.display = 'none';
        if(sectionSurvei) sectionSurvei.style.display = 'none';

        if (type === 'mou') {
            if(btnMou) btnMou.className = activeClass;
            sectionMou.style.display = 'block';
        } else if (type === 'rapat') {
            if(btnRapat) btnRapat.className = activeClass;
            sectionRapat.style.display = 'block';
        } else if (type === 'survei') {
            if(btnSurvei) btnSurvei.className = activeClass;
            sectionSurvei.style.display = 'block';
        }
    }

    function updateSurveiFileName(input) {
        const display = document.getElementById('survei-file-name-display');
        if (input.files && input.files[0]) {
            display.innerText = input.files[0].name;
            display.classList.add('text-emerald-600');
            display.classList.remove('text-gray-400');
        } else {
            display.innerText = 'Tambahkan File';
            display.classList.remove('text-emerald-600');
            display.classList.add('text-gray-400');
        }
    }

    function toggleStatusLainnya(input) {
        const divLainnya = document.getElementById('div-status-lainnya');
        const inputLainnya = document.getElementById('status_rapat_lainnya');
        if (input.value === 'Lain-lain' && input.checked) {
            divLainnya.classList.remove('hidden');
            inputLainnya.focus();
        } else {
            divLainnya.classList.add('hidden');
            inputLainnya.value = '';
        }
    }

    function updateFileName(input) {
        const display = document.getElementById('file-name-display');
        if (input.files && input.files[0]) {
            display.innerText = input.files[0].name;
            display.classList.add('text-blue-600');
        } else {
            display.innerText = 'Pilih file atau tarik ke sini';
            display.classList.remove('text-blue-600');
        }
    }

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

    document.addEventListener('DOMContentLoaded', function() {
        const urlParams = new URLSearchParams(window.location.search);
        const typeParam = urlParams.get('type');
        
        if (typeParam === 'survei') {
            setReportType('survei');
        } else if (typeParam === 'rapat') {
            setReportType('rapat');
        } else {
            setReportType('mou');
        }

        // Logic for Radio Lainnya in Survei
        const radios = document.querySelectorAll('input[name="jenis_kerjasama"]');
        const inputLainnya = document.getElementById('input-jks-lainnya');
        radios.forEach(r => {
            r.addEventListener('change', function() {
                if (this.id === 'radio-jks-lainnya') {
                    inputLainnya.classList.remove('hidden');
                    inputLainnya.focus();
                } else {
                    inputLainnya.classList.add('hidden');
                    inputLainnya.value = '';
                }
            });
        });
    });
</script>
@endpush
@endsection
