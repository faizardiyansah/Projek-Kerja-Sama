@extends('admin.layouts.admin')

@section('title', 'Manajemen Pengguna')
@section('page-title', 'Manajemen Pengguna')

@section('content')
<div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
    <div>
        <h2 class="text-xl font-bold text-gray-900">Manajemen Pengguna</h2>
        <p class="text-sm text-gray-500 mt-0.5">Kelola akun Admin dan Member yang dapat mengakses sistem</p>
    </div>
    <a href="{{ route('admin.members.create') }}"
       class="inline-flex items-center gap-2 bg-[#f4c900] hover:bg-[#e6b800] text-[#0f172a] font-bold px-5 py-2.5 rounded-xl text-sm transition-all hover:shadow-lg hover:shadow-[#f4c900]/30">
        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
        </svg>
        Tambah Pengguna
    </a>
</div>

{{-- Flash --}}
@if(session('success'))
    <div class="mb-5 flex items-center gap-3 rounded-xl bg-emerald-50 border border-emerald-200 px-4 py-3">
        <svg class="h-5 w-5 text-emerald-500 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
        <p class="text-sm text-emerald-700 font-medium">{{ session('success') }}</p>
    </div>
@endif

{{-- Tabs Admin / Member --}}
<div class="flex items-center gap-1 bg-gray-100 rounded-2xl p-1 mb-5 w-fit">
    <a href="{{ route('admin.members', array_merge(request()->query(), ['role' => 'admin'])) }}"
       class="flex items-center gap-2 rounded-xl px-5 py-2 text-sm font-semibold transition-all
              {{ $role === 'admin' ? 'bg-white shadow text-[#0f172a]' : 'text-gray-500 hover:text-gray-700' }}">
        🛡️ Admin
        <span class="flex h-5 w-5 items-center justify-center rounded-full text-[10px] font-bold
                     {{ $role === 'admin' ? 'bg-[#0f172a] text-white' : 'bg-gray-300 text-gray-600' }}">
            {{ $totalAdmin }}
        </span>
    </a>
    <a href="{{ route('admin.members', array_merge(request()->query(), ['role' => 'member'])) }}"
       class="flex items-center gap-2 rounded-xl px-5 py-2 text-sm font-semibold transition-all
              {{ $role === 'member' ? 'bg-white shadow text-[#0f172a]' : 'text-gray-500 hover:text-gray-700' }}">
        👤 Member
        <span class="flex h-5 w-5 items-center justify-center rounded-full text-[10px] font-bold
                     {{ $role === 'member' ? 'bg-[#0f172a] text-white' : 'bg-gray-300 text-gray-600' }}">
            {{ $totalMember }}
        </span>
    </a>
</div>

{{-- Filter --}}
<form method="GET" action="{{ route('admin.members') }}" class="bg-white rounded-2xl p-4 shadow-sm border border-gray-100 mb-6">
    <input type="hidden" name="role" value="{{ $role }}">
    <div class="flex flex-wrap gap-3 items-end">
        <div class="flex-1 min-w-40">
            <label class="text-xs font-medium text-gray-600 mb-1 block">Cari</label>
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Nama, email, jabatan..."
                   class="w-full rounded-xl border border-gray-200 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-[#f4c900]/50 focus:border-[#f4c900]">
        </div>
        <div class="w-36">
            <label class="text-xs font-medium text-gray-600 mb-1 block">Status</label>
            <select name="status" class="w-full rounded-xl border border-gray-200 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-[#f4c900]/50 focus:border-[#f4c900]">
                <option value="">Semua</option>
                <option value="aktif" {{ request('status') === 'aktif' ? 'selected' : '' }}>Aktif</option>
                <option value="nonaktif" {{ request('status') === 'nonaktif' ? 'selected' : '' }}>Nonaktif</option>
            </select>
        </div>
        <button type="submit" class="bg-[#f4c900] hover:bg-[#e6b800] text-[#0f172a] font-semibold px-5 py-2 rounded-xl text-sm transition-colors">Filter</button>
        @if(request()->hasAny(['search','status']))
            <a href="{{ route('admin.members', ['role' => $role]) }}" class="text-sm text-gray-500 hover:text-gray-700 px-3 py-2 rounded-xl hover:bg-gray-100 transition-colors">Reset</a>
        @endif
    </div>
</form>

{{-- Table --}}
<div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead>
                <tr class="border-b border-gray-100 bg-gray-50/60">
                    <th class="text-left text-xs font-semibold text-gray-500 px-5 py-3.5 uppercase tracking-wider">Pengguna</th>
                    <th class="text-left text-xs font-semibold text-gray-500 px-5 py-3.5 uppercase tracking-wider hidden md:table-cell">Jabatan / Unit</th>
                    <th class="text-left text-xs font-semibold text-gray-500 px-5 py-3.5 uppercase tracking-wider hidden lg:table-cell">Bergabung</th>
                    <th class="text-center text-xs font-semibold text-gray-500 px-5 py-3.5 uppercase tracking-wider">Role</th>
                    <th class="text-left text-xs font-semibold text-gray-500 px-5 py-3.5 uppercase tracking-wider">Status</th>
                    <th class="text-right text-xs font-semibold text-gray-500 px-5 py-3.5 uppercase tracking-wider">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-50">
                @forelse($members as $member)
                    <tr class="hover:bg-gray-50/50 transition-colors">
                        <td class="px-5 py-4">
                            <div class="flex items-center gap-3">
                                <div class="w-9 h-9 rounded-full flex items-center justify-center flex-shrink-0
                                           {{ $member->role === 'admin' ? 'bg-gradient-to-br from-amber-400 to-orange-500' : 'bg-gradient-to-br from-blue-500 to-indigo-600' }}">
                                    <span class="text-sm font-bold text-white">{{ strtoupper(substr($member->name, 0, 1)) }}</span>
                                </div>
                                <div class="min-w-0">
                                    <p class="font-semibold text-gray-800 truncate">{{ $member->name }}</p>
                                    <p class="text-xs text-gray-400 truncate">{{ $member->email }}</p>
                                </div>
                            </div>
                        </td>
                        <td class="px-5 py-4 hidden md:table-cell">
                            <p class="text-sm text-gray-700">{{ $member->jabatan ?? '-' }}</p>
                            <p class="text-xs text-gray-400">{{ $member->unit_kerja ?? '-' }}</p>
                        </td>
                        <td class="px-5 py-4 hidden lg:table-cell text-xs text-gray-500">
                            {{ $member->created_at->format('d M Y') }}
                        </td>
                        <td class="px-5 py-4 text-center">
                            @if($member->role === 'admin')
                                <span class="inline-flex items-center gap-1 rounded-full bg-amber-100 px-2.5 py-1 text-[10px] font-bold text-amber-700">🛡️ Admin</span>
                            @else
                                <span class="inline-flex items-center gap-1 rounded-full bg-blue-100 px-2.5 py-1 text-[10px] font-bold text-blue-700">👤 Member</span>
                            @endif
                        </td>
                        <td class="px-5 py-4">
                            {{-- Jangan ubah status admin yang sedang login --}}
                            @if($member->id !== auth()->id())
                                <form method="POST" action="{{ route('admin.members.toggle-status', $member->id) }}">
                                    @csrf @method('PATCH')
                                    <button type="submit"
                                        class="inline-flex items-center gap-1.5 text-xs font-semibold px-2.5 py-1 rounded-full transition-all
                                            {{ $member->is_active
                                                ? 'bg-emerald-100 text-emerald-700 hover:bg-emerald-200'
                                                : 'bg-red-100 text-red-600 hover:bg-red-200' }}">
                                        <span class="w-1.5 h-1.5 rounded-full {{ $member->is_active ? 'bg-emerald-500' : 'bg-red-400' }}"></span>
                                        {{ $member->is_active ? 'Aktif' : 'Nonaktif' }}
                                    </button>
                                </form>
                            @else
                                <span class="inline-flex items-center gap-1.5 text-xs font-semibold px-2.5 py-1 rounded-full bg-emerald-100 text-emerald-700">
                                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                    Aktif (Kamu)
                                </span>
                            @endif
                        </td>
                        <td class="px-5 py-4 text-right">
                            <div class="flex items-center justify-end gap-2">
                                <a href="{{ route('admin.members.edit', $member->id) }}"
                                   class="inline-flex items-center gap-1 text-xs font-medium text-blue-600 hover:text-blue-800 bg-blue-50 hover:bg-blue-100 px-3 py-1.5 rounded-lg transition-colors">
                                    <svg class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931z"/></svg>
                                    Edit
                                </a>
                                @if($member->id !== auth()->id())
                                    <form method="POST" action="{{ route('admin.members.destroy', $member->id) }}"
                                          onsubmit="return confirm('Hapus akun {{ addslashes($member->name) }}?')">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="inline-flex items-center gap-1 text-xs font-medium text-red-600 hover:text-red-800 bg-red-50 hover:bg-red-100 px-3 py-1.5 rounded-lg transition-colors">
                                            <svg class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0"/></svg>
                                            Hapus
                                        </button>
                                    </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-5 py-16 text-center">
                            <p class="text-gray-400 text-sm">Belum ada pengguna dengan role ini</p>
                            <a href="{{ route('admin.members.create') }}" class="text-sm text-blue-600 hover:text-blue-800 font-medium mt-2 inline-block">+ Tambah Sekarang</a>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($members->hasPages())
        <div class="px-5 py-4 border-t border-gray-100">
            {{ $members->withQueryString()->links() }}
        </div>
    @endif
</div>
@endsection
