@extends('admin.layouts.admin')

@section('title', 'Edit Pengajuan')
@section('page-title', 'Edit Pengajuan Surat')

@section('content')
<div class="max-w-2xl mx-auto">
    <a href="{{ route('admin.pengajuan.show', $pengajuan->id) }}" class="inline-flex items-center gap-2 text-sm text-gray-500 hover:text-gray-800 mb-6 transition-colors">
        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18"/></svg>
        Kembali ke Detail
    </a>

    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
        <h2 class="text-lg font-bold text-gray-900 mb-5">Edit Pengajuan</h2>

        @if($errors->any())
            <div class="mb-5 rounded-xl bg-red-50 border border-red-200 p-4">
                <ul class="list-disc list-inside text-sm text-red-600 space-y-1">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('admin.pengajuan.update', $pengajuan->id) }}">
            @csrf @method('PUT')

            <div class="space-y-4">
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1.5">Judul Pengajuan <span class="text-red-500">*</span></label>
                    <input type="text" name="judul" value="{{ old('judul', $pengajuan->judul) }}" required
                           class="w-full rounded-xl border border-gray-200 px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-[#f4c900]/50 focus:border-[#f4c900]">
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1.5">Jenis Surat <span class="text-red-500">*</span></label>
                        <input type="text" name="jenis_surat" value="{{ old('jenis_surat', $pengajuan->jenis_surat) }}" required
                               placeholder="Surat Tugas, MoU, dll"
                               class="w-full rounded-xl border border-gray-200 px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-[#f4c900]/50 focus:border-[#f4c900]">
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1.5">Status <span class="text-red-500">*</span></label>
                        <select name="status" required
                                class="w-full rounded-xl border border-gray-200 px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-[#f4c900]/50 focus:border-[#f4c900]">
                            <option value="pending" {{ old('status', $pengajuan->status) === 'pending' ? 'selected' : '' }}>Menunggu</option>
                            <option value="diproses" {{ old('status', $pengajuan->status) === 'diproses' ? 'selected' : '' }}>Diproses</option>
                            <option value="disetujui" {{ old('status', $pengajuan->status) === 'disetujui' ? 'selected' : '' }}>Disetujui</option>
                            <option value="ditolak" {{ old('status', $pengajuan->status) === 'ditolak' ? 'selected' : '' }}>Ditolak</option>
                        </select>
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1.5">Tujuan</label>
                    <input type="text" name="tujuan" value="{{ old('tujuan', $pengajuan->tujuan) }}"
                           class="w-full rounded-xl border border-gray-200 px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-[#f4c900]/50 focus:border-[#f4c900]">
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1.5">Tanggal Dibutuhkan</label>
                    <input type="date" name="tanggal_dibutuhkan"
                           value="{{ old('tanggal_dibutuhkan', $pengajuan->tanggal_dibutuhkan?->format('Y-m-d')) }}"
                           class="w-full rounded-xl border border-gray-200 px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-[#f4c900]/50 focus:border-[#f4c900]">
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1.5">Keperluan <span class="text-red-500">*</span></label>
                    <textarea name="keperluan" rows="4" required
                              class="w-full rounded-xl border border-gray-200 px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-[#f4c900]/50 focus:border-[#f4c900] resize-none">{{ old('keperluan', $pengajuan->keperluan) }}</textarea>
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1.5">Catatan Admin</label>
                    <textarea name="catatan_admin" rows="3" placeholder="Catatan untuk pemohon..."
                              class="w-full rounded-xl border border-gray-200 px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-[#f4c900]/50 focus:border-[#f4c900] resize-none">{{ old('catatan_admin', $pengajuan->catatan_admin) }}</textarea>
                </div>
            </div>

            <div class="flex items-center gap-3 mt-6 pt-5 border-t border-gray-100">
                <button type="submit" class="bg-[#f4c900] hover:bg-[#e6b800] text-[#0f172a] font-bold px-6 py-2.5 rounded-xl text-sm transition-colors">
                    Simpan Perubahan
                </button>
                <a href="{{ route('admin.pengajuan.show', $pengajuan->id) }}" class="text-sm text-gray-500 hover:text-gray-700 px-4 py-2.5 rounded-xl hover:bg-gray-100 transition-colors">
                    Batal
                </a>
            </div>
        </form>
    </div>
</div>
@endsection
