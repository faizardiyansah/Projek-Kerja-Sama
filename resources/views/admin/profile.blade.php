@extends('admin.layouts.admin')

@section('title', 'Profil Saya - Admin')
@section('page-title', 'Profil Saya')

@section('content')
<div class="max-w-2xl mx-auto space-y-6">

    {{-- Flash --}}
    @if(session('success'))
        <div class="flex items-center gap-3 rounded-xl bg-emerald-50 border border-emerald-200 px-4 py-3">
            <svg class="h-5 w-5 text-emerald-500 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            <p class="text-sm text-emerald-700 font-medium">{{ session('success') }}</p>
        </div>
    @endif

    {{-- Kartu Profil --}}
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
        {{-- Banner & Avatar --}}
        <div class="h-24 bg-gradient-to-r from-[#0f172a] via-[#1e3a5f] to-[#0f172a]"></div>
        <div class="px-6 pb-6">
            <div class="-mt-8 mb-4 flex items-end justify-between">
                @if($user->profile_path)
                    <div class="h-20 w-20 rounded-2xl border-4 border-white shadow-lg overflow-hidden bg-white">
                        <img id="main_preview" src="{{ asset('storage/' . $user->profile_path) }}" class="w-full h-full object-cover">
                    </div>
                @else
                    <div id="main_placeholder" class="h-16 w-16 rounded-2xl bg-gradient-to-br from-[#f4c900] to-orange-400 flex items-center justify-center shadow-lg border-4 border-white">
                        <span class="text-2xl font-black text-[#0f172a]">{{ strtoupper(substr($user->name, 0, 1)) }}</span>
                    </div>
                @endif
                <span class="inline-flex items-center gap-1.5 rounded-full bg-amber-100 px-3 py-1 text-xs font-bold text-amber-700 border border-amber-200">
                    🛡️ Administrator
                </span>
            </div>
            <h2 class="text-xl font-bold text-gray-900">{{ $user->name }}</h2>
            <p class="text-sm text-gray-500">{{ $user->email }}</p>
            <p class="text-xs text-gray-400 mt-1">Bergabung sejak {{ $user->created_at->format('d M Y') }}</p>
        </div>
    </div>

    {{-- Form Edit Profil --}}
    <form action="{{ route('admin.profile.update') }}" method="POST" enctype="multipart/form-data">
        @csrf @method('PUT')

        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 space-y-5">
            <h3 class="text-base font-bold text-gray-800 border-b border-gray-100 pb-3">Informasi Profil</h3>

            @if($errors->any())
                <div class="rounded-xl bg-red-50 border border-red-200 p-4">
                    <ul class="list-disc list-inside text-sm text-red-600 space-y-1">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            {{-- Avatar Upload Row --}}
            <div class="flex flex-col sm:flex-row items-center gap-5 p-4 rounded-xl bg-slate-50/50 border border-slate-100">
                <div class="relative group">
                    <div id="upload_preview" class="h-20 w-20 rounded-2xl bg-white border border-gray-200 overflow-hidden shadow-sm flex items-center justify-center">
                        @if($user->profile_path)
                            <img id="img_thumb" src="{{ asset('storage/' . $user->profile_path) }}" class="w-full h-full object-cover">
                        @else
                            <span id="initial_label" class="text-2xl font-bold text-gray-300">{{ strtoupper(substr($user->name, 0, 1)) }}</span>
                        @endif
                    </div>
                </div>
                <div class="flex-1 w-full text-center sm:text-left">
                    <label class="block text-sm font-bold text-gray-700 mb-1">Ganti Foto Profil</label>
                    <input type="file" name="profile_photo" id="profile_photo" accept="image/*" onchange="previewAvatar(event)"
                           class="block w-full text-xs text-gray-500 file:mr-4 file:py-1.5 file:px-4 file:rounded-xl file:border-0 file:text-[10px] file:font-semibold file:bg-blue-600 file:text-white hover:file:bg-blue-700 transition-all cursor-pointer">
                    <p class="mt-1.5 text-[10px] text-gray-400 italic font-medium leading-relaxed">
                        Format PNG, JPG, JPEG (Maks. 2MB). Gunakan foto formal untuk profisionalisme.
                    </p>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 pt-2">
                <div class="sm:col-span-2">
                    <label class="block text-sm font-semibold text-gray-700 mb-1.5">Nama Lengkap <span class="text-red-500">*</span></label>
                    <input type="text" name="name" value="{{ old('name', $user->name) }}" required
                           class="w-full rounded-xl border border-gray-200 px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-[#f4c900]/50 focus:border-[#f4c900] transition-colors">
                </div>
                <div class="sm:col-span-2">
                    <label class="block text-sm font-semibold text-gray-700 mb-1.5">Email <span class="text-red-500">*</span></label>
                    <input type="email" name="email" value="{{ old('email', $user->email) }}" required
                           class="w-full rounded-xl border border-gray-200 px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-[#f4c900]/50 focus:border-[#f4c900] transition-colors">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1.5">Jabatan</label>
                    <input type="text" name="jabatan" value="{{ old('jabatan', $user->jabatan) }}" placeholder="Jabatan Anda"
                           class="w-full rounded-xl border border-gray-200 px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-[#f4c900]/50 focus:border-[#f4c900] transition-colors">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1.5">Unit Kerja</label>
                    <input type="text" name="unit_kerja" value="{{ old('unit_kerja', $user->unit_kerja) }}" placeholder="Nama unit / balai"
                           class="w-full rounded-xl border border-gray-200 px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-[#f4c900]/50 focus:border-[#f4c900] transition-colors">
                </div>
            </div>

            <div class="flex justify-end pt-2">
                <button type="submit"
                        class="bg-[#f4c900] hover:bg-[#e6b800] text-[#0f172a] font-bold px-6 py-2.5 rounded-xl text-sm transition-all hover:shadow-lg hover:shadow-[#f4c900]/30 shadow-md">
                    Simpan Perubahan
                </button>
            </div>
        </div>
    </form>

    {{-- Form Ganti Password --}}
    <form action="{{ route('admin.profile.update') }}" method="POST">
        @csrf @method('PUT')
        {{-- Kirim data profil yang ada agar tidak kosong saat update password --}}
        <input type="hidden" name="name" value="{{ $user->name }}">
        <input type="hidden" name="email" value="{{ $user->email }}">
        <input type="hidden" name="jabatan" value="{{ $user->jabatan }}">
        <input type="hidden" name="unit_kerja" value="{{ $user->unit_kerja }}">

        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 space-y-4">
            <h3 class="text-base font-bold text-gray-800 border-b border-gray-100 pb-3">Ganti Password</h3>
            <p class="text-xs text-gray-500">Kosongkan jika tidak ingin mengganti password.</p>

            {{-- Password Lama --}}
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1.5">Password Lama</label>
                <div class="relative">
                    <input type="password" id="current_password" name="current_password" placeholder="••••••••"
                           class="w-full rounded-xl border border-gray-200 px-4 py-2.5 pr-11 text-sm focus:outline-none focus:ring-2 focus:ring-[#f4c900]/50 focus:border-[#f4c900] transition-colors">
                    <button type="button" onclick="togglePassword('current_password', this)"
                            class="absolute inset-y-0 right-0 flex items-center pr-3 text-gray-400 hover:text-gray-600 transition-colors">
                        {{-- Eye Open --}}
                        <svg class="eye-open h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                        </svg>
                        {{-- Eye Closed --}}
                        <svg class="eye-closed h-5 w-5 hidden" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3.98 8.223A10.477 10.477 0 001.934 12C3.226 16.338 7.244 19.5 12 19.5c.993 0 1.953-.138 2.863-.395M6.228 6.228A10.45 10.45 0 0112 4.5c4.756 0 8.773 3.162 10.065 7.498a10.523 10.523 0 01-4.293 5.774M6.228 6.228L3 3m3.228 3.228l3.65 3.65m7.894 7.894L21 21m-3.228-3.228l-3.65-3.65m0 0a3 3 0 10-4.243-4.243m4.242 4.242L9.88 9.88"/>
                        </svg>
                    </button>
                </div>
            </div>

            {{-- Password Baru & Konfirmasi --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1.5">Password Baru</label>
                    <div class="relative">
                        <input type="password" id="new_password" name="password" placeholder="Min. 8 karakter"
                               class="w-full rounded-xl border border-gray-200 px-4 py-2.5 pr-11 text-sm focus:outline-none focus:ring-2 focus:ring-[#f4c900]/50 focus:border-[#f4c900] transition-colors">
                        <button type="button" onclick="togglePassword('new_password', this)"
                                class="absolute inset-y-0 right-0 flex items-center pr-3 text-gray-400 hover:text-gray-600 transition-colors">
                            <svg class="eye-open h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                            </svg>
                            <svg class="eye-closed h-5 w-5 hidden" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3.98 8.223A10.477 10.477 0 001.934 12C3.226 16.338 7.244 19.5 12 19.5c.993 0 1.953-.138 2.863-.395M6.228 6.228A10.45 10.45 0 0112 4.5c4.756 0 8.773 3.162 10.065 7.498a10.523 10.523 0 01-4.293 5.774M6.228 6.228L3 3m3.228 3.228l3.65 3.65m7.894 7.894L21 21m-3.228-3.228l-3.65-3.65m0 0a3 3 0 10-4.243-4.243m4.242 4.242L9.88 9.88"/>
                            </svg>
                        </button>
                    </div>
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1.5">Konfirmasi Password Baru</label>
                    <div class="relative">
                        <input type="password" id="password_confirmation" name="password_confirmation" placeholder="Ulangi password baru"
                               class="w-full rounded-xl border border-gray-200 px-4 py-2.5 pr-11 text-sm focus:outline-none focus:ring-2 focus:ring-[#f4c900]/50 focus:border-[#f4c900] transition-colors">
                        <button type="button" onclick="togglePassword('password_confirmation', this)"
                                class="absolute inset-y-0 right-0 flex items-center pr-3 text-gray-400 hover:text-gray-600 transition-colors">
                            <svg class="eye-open h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                            </svg>
                            <svg class="eye-closed h-5 w-5 hidden" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3.98 8.223A10.477 10.477 0 001.934 12C3.226 16.338 7.244 19.5 12 19.5c.993 0 1.953-.138 2.863-.395M6.228 6.228A10.45 10.45 0 0112 4.5c4.756 0 8.773 3.162 10.065 7.498a10.523 10.523 0 01-4.293 5.774M6.228 6.228L3 3m3.228 3.228l3.65 3.65m7.894 7.894L21 21m-3.228-3.228l-3.65-3.65m0 0a3 3 0 10-4.243-4.243m4.242 4.242L9.88 9.88"/>
                            </svg>
                        </button>
                    </div>
                </div>
            </div>

            <div class="flex justify-end pt-2">
                <button type="submit"
                        class="bg-[#0f172a] hover:bg-[#1e293b] text-white font-bold px-6 py-2.5 rounded-xl text-sm transition-all">
                    Ganti Password
                </button>
            </div>
        </div>
    </form>

    <script>
        function previewAvatar(event) {
            const file = event.target.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    const mainPreview = document.getElementById('main_preview');
                    const mainPlaceholder = document.getElementById('main_placeholder');
                    const thumb = document.getElementById('img_thumb');
                    const initialLabel = document.getElementById('initial_label');
                    const uploadPreview = document.getElementById('upload_preview');

                    // Update main card preview
                    if (mainPreview) {
                        mainPreview.src = e.target.result;
                    } else if (mainPlaceholder) {
                        // Create image element if it was a placeholder
                        const img = document.createElement('img');
                        img.id = "main_preview";
                        img.src = e.target.result;
                        img.className = "w-full h-full object-cover";
                        
                        const parent = mainPlaceholder.parentElement;
                        const container = document.createElement('div');
                        container.className = "h-20 w-20 rounded-2xl border-4 border-white shadow-lg overflow-hidden bg-white";
                        container.appendChild(img);
                        
                        parent.replaceChild(container, mainPlaceholder);
                    }

                    // Update upload row thumb
                    if (thumb) {
                        thumb.src = e.target.result;
                    } else if (initialLabel) {
                        const img = document.createElement('img');
                        img.id = "img_thumb";
                        img.src = e.target.result;
                        img.className = "w-full h-full object-cover";
                        uploadPreview.replaceChild(img, initialLabel);
                    }
                }
                reader.readAsDataURL(file);
            }
        }

        function togglePassword(inputId, btn) {
            const input = document.getElementById(inputId);
            const eyeOpen   = btn.querySelector('.eye-open');
            const eyeClosed = btn.querySelector('.eye-closed');

            if (input.type === 'password') {
                input.type = 'text';
                eyeOpen.classList.add('hidden');
                eyeClosed.classList.remove('hidden');
                btn.classList.add('text-[#f4c900]');
                btn.classList.remove('text-gray-400');
            } else {
                input.type = 'password';
                eyeOpen.classList.remove('hidden');
                eyeClosed.classList.add('hidden');
                btn.classList.remove('text-[#f4c900]');
                btn.classList.add('text-gray-400');
            }
        }
    </script>

</div>
@endsection
