@extends('admin.layouts.admin')

@section('title', 'Edit Member')
@section('page-title', 'Edit Akun Member')

@section('content')
<div class="max-w-xl mx-auto">
    <a href="{{ route('admin.members') }}" class="inline-flex items-center gap-2 text-sm text-gray-500 hover:text-gray-800 mb-6 transition-colors">
        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18"/></svg>
        Kembali ke Daftar Member
    </a>

    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
        <div class="flex items-center gap-3 mb-6">
            <div class="w-12 h-12 rounded-full bg-gradient-to-br from-blue-500 to-indigo-600 flex items-center justify-center flex-shrink-0">
                <span class="text-lg font-bold text-white">{{ strtoupper(substr($user->name, 0, 1)) }}</span>
            </div>
            <div>
                <h2 class="text-base font-bold text-gray-900">{{ $user->name }}</h2>
                <p class="text-sm text-gray-500">{{ $user->email }}</p>
            </div>
        </div>

        @if($errors->any())
            <div class="mb-5 rounded-xl bg-red-50 border border-red-200 p-4">
                <ul class="list-disc list-inside text-sm text-red-600 space-y-1">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('admin.members.update', $user->id) }}" class="space-y-4">
            @csrf @method('PUT')

            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1.5">Nama Lengkap <span class="text-red-500">*</span></label>
                <input type="text" name="name" value="{{ old('name', $user->name) }}" required
                       class="w-full rounded-xl border border-gray-200 px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-[#f4c900]/50 focus:border-[#f4c900] transition-colors">
            </div>

            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1.5">Email <span class="text-red-500">*</span></label>
                <input type="email" name="email" value="{{ old('email', $user->email) }}" required
                       class="w-full rounded-xl border border-gray-200 px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-[#f4c900]/50 focus:border-[#f4c900] transition-colors">
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1.5">Password Baru</label>
                    <input type="password" name="password"
                           placeholder="Kosongkan jika tidak diubah"
                           class="w-full rounded-xl border border-gray-200 px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-[#f4c900]/50 focus:border-[#f4c900] transition-colors">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1.5">Konfirmasi Password</label>
                    <input type="password" name="password_confirmation"
                           placeholder="Ulangi password baru"
                           class="w-full rounded-xl border border-gray-200 px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-[#f4c900]/50 focus:border-[#f4c900] transition-colors">
                </div>
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1.5">Jabatan</label>
                    <input type="text" name="jabatan" value="{{ old('jabatan', $user->jabatan) }}"
                           class="w-full rounded-xl border border-gray-200 px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-[#f4c900]/50 focus:border-[#f4c900] transition-colors">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1.5">Unit Kerja</label>
                    <input type="text" name="unit_kerja" value="{{ old('unit_kerja', $user->unit_kerja) }}"
                           class="w-full rounded-xl border border-gray-200 px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-[#f4c900]/50 focus:border-[#f4c900] transition-colors">
                </div>
            </div>

            {{-- Pilihan Role --}}
            <div class="rounded-xl border border-gray-200 p-4">
                <label class="block text-sm font-semibold text-gray-700 mb-3">Role Pengguna <span class="text-red-500">*</span></label>
                <div class="grid grid-cols-2 gap-3">
                    <label class="flex items-center gap-3 p-3 rounded-xl border-2 cursor-pointer transition-all
                                  {{ old('role', $user->role) === 'member' ? 'border-[#f4c900] bg-amber-50' : 'border-gray-200 hover:border-gray-300' }}">
                        <input type="radio" name="role" value="member" class="accent-[#f4c900]"
                               {{ old('role', $user->role) === 'member' ? 'checked' : '' }}>
                        <div>
                            <p class="text-sm font-bold text-gray-800">👤 Member</p>
                            <p class="text-xs text-gray-500">Dapat mengajukan laporan kerja sama</p>
                        </div>
                    </label>
                    <label class="flex items-center gap-3 p-3 rounded-xl border-2 cursor-pointer transition-all
                                  {{ old('role', $user->role) === 'admin' ? 'border-[#f4c900] bg-amber-50' : 'border-gray-200 hover:border-gray-300' }}">
                        <input type="radio" name="role" value="admin" class="accent-[#f4c900]"
                               {{ old('role', $user->role) === 'admin' ? 'checked' : '' }}>
                        <div>
                            <p class="text-sm font-bold text-gray-800">🛡️ Admin</p>
                            <p class="text-xs text-gray-500">Akses penuh ke panel admin</p>
                        </div>
                    </label>
                </div>
            </div>

            <div class="flex items-center gap-3 p-4 bg-gray-50 rounded-xl">
                <input type="checkbox" id="is_active" name="is_active" value="1"
                       {{ old('is_active', $user->is_active) ? 'checked' : '' }}
                       class="w-4 h-4 rounded accent-[#f4c900]">
                <div>
                    <label for="is_active" class="text-sm font-semibold text-gray-700 cursor-pointer">Akun Aktif</label>
                    <p class="text-xs text-gray-500">Nonaktifkan jika member tidak boleh login</p>
                </div>
            </div>

            <div class="flex items-center gap-3 pt-4 border-t border-gray-100">
                <button type="submit" class="bg-[#f4c900] hover:bg-[#e6b800] text-[#0f172a] font-bold px-6 py-2.5 rounded-xl text-sm transition-all hover:shadow-lg hover:shadow-[#f4c900]/30">
                    Simpan Perubahan
                </button>
                <a href="{{ route('admin.members') }}" class="text-sm text-gray-500 hover:text-gray-700 px-4 py-2.5 rounded-xl hover:bg-gray-100 transition-colors">
                    Batal
                </a>
            </div>
        </form>
    </div>
</div>
@endsection
