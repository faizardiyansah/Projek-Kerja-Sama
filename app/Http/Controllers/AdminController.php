<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\PengajuanSurat;
use App\Models\PengajuanKerjaSama;
use App\Models\KerjaSama;
use App\Models\Survei;
use App\Exports\SurveiExport;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;

class AdminController extends Controller
{
    // ========================
    // DASHBOARD
    // ========================
    public function dashboard()
    {
        $totalMembers      = User::where('role', 'member')->count();
        $activeMembers     = User::where('role', 'member')->where('is_active', true)->count();
        $totalPengajuan    = PengajuanSurat::count();
        $pendingPengajuan  = PengajuanSurat::where('status', 'pending')->count();
        $disetujui         = PengajuanSurat::where('status', 'disetujui')->count();
        $ditolak           = PengajuanSurat::where('status', 'ditolak')->count();
        $totalKerjaSama    = KerjaSama::count();
        $recentPengajuan   = PengajuanSurat::with('user')
                                ->orderByDesc('created_at')
                                ->limit(5)
                                ->get();

        // Survey stats
        $totalSurvei = Survei::count();
        $avgDampak = 0;
        $avgEfektivitas = 0;
        $totalIndex = 0;

        if ($totalSurvei > 0) {
            $surveis = Survei::all();
            $dampakSum = 0;
            $efekSum = 0;
            foreach($surveis as $s) {
                $dampakSum += ($s->dampak_1 + $s->dampak_2 + $s->dampak_3 + $s->dampak_4 + $s->dampak_5 + $s->dampak_6) / 6;
                $efekSum += ($s->efektivitas_1 + $s->efektivitas_2 + $s->efektivitas_3 + $s->efektivitas_4) / 4;
            }
            $avgDampak = $dampakSum / $totalSurvei;
            $avgEfektivitas = $efekSum / $totalSurvei;
            $totalIndex = ($avgDampak * 0.6) + ($avgEfektivitas * 0.4);
        }

        return view('admin.dashboard', compact(
            'totalMembers', 'activeMembers',
            'totalPengajuan', 'pendingPengajuan',
            'disetujui', 'ditolak',
            'totalKerjaSama', 'recentPengajuan',
            'totalSurvei', 'avgDampak', 'avgEfektivitas', 'totalIndex'
        ));
    }

    // ========================
    // MANAJEMEN MEMBER
    // ========================
    public function members(Request $request)
    {
        $query = User::query();

        // Filter by role
        $role = $request->get('role', 'member');
        if ($role !== 'all') {
            $query->where('role', $role);
        }

        if ($request->search) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('jabatan', 'like', "%{$search}%")
                  ->orWhere('unit_kerja', 'like', "%{$search}%");
            });
        }

        if ($request->status) {
            $query->where('is_active', $request->status === 'aktif' ? 1 : 0);
        }

        $members = $query->orderByDesc('created_at')->paginate(10)->withQueryString();

        $totalAdmin  = User::where('role', 'admin')->count();
        $totalMember = User::where('role', 'member')->count();

        return view('admin.members.index', compact('members', 'role', 'totalAdmin', 'totalMember'));
    }

    public function createMember()
    {
        return view('admin.members.create');
    }

    public function storeMember(Request $request)
    {
        $validated = $request->validate([
            'name'       => 'required|string|max:255',
            'email'      => 'required|email|unique:users,email',
            'password'   => ['required', 'confirmed', Rules\Password::defaults()],
            'jabatan'    => 'nullable|string|max:255',
            'unit_kerja' => 'nullable|string|max:255',
            'role'       => 'required|in:admin,member',
            'is_active'  => 'boolean',
        ]);

        $validated['password'] = Hash::make($validated['password']);
        $validated['is_active'] = $request->boolean('is_active', true);

        User::create($validated);

        $roleLabel = $validated['role'] === 'admin' ? 'Admin' : 'Member';
        return redirect()->route('admin.members', ['role' => $validated['role']])
            ->with('success', "Akun {$roleLabel} '{$validated['name']}' berhasil dibuat!");
    }

    public function editMember(User $user)
    {
        return view('admin.members.edit', compact('user'));
    }

    public function updateMember(Request $request, User $user)
    {
        $validated = $request->validate([
            'name'       => 'required|string|max:255',
            'email'      => "required|email|unique:users,email,{$user->id}",
            'jabatan'    => 'nullable|string|max:255',
            'unit_kerja' => 'nullable|string|max:255',
            'role'       => 'required|in:admin,member',
            'is_active'  => 'boolean',
        ]);

        if ($request->filled('password')) {
            $request->validate(['password' => ['confirmed', Rules\Password::defaults()]]);
            $validated['password'] = Hash::make($request->password);
        }

        $validated['is_active'] = $request->boolean('is_active');
        $user->update($validated);

        return redirect()->route('admin.members', ['role' => $user->role])
            ->with('success', "Akun '{$user->name}' berhasil diperbarui!");
    }

    public function destroyMember(User $user)
    {
        $name = $user->name;
        $user->delete();
        return redirect()->route('admin.members')->with('success', "Akun '{$name}' berhasil dihapus!");
    }

    public function toggleMemberStatus(User $user)
    {
        $user->update(['is_active' => !$user->is_active]);
        $status = $user->is_active ? 'diaktifkan' : 'dinonaktifkan';
        return back()->with('success', "Akun '{$user->name}' berhasil {$status}!");
    }

    // ========================
    // PROFIL ADMIN SENDIRI
    // ========================
    public function profile()
    {
        $user = auth()->user();
        return view('admin.profile', compact('user'));
    }

    public function updateProfile(Request $request)
    {
        $user = auth()->user();

        $validated = $request->validate([
            'name'       => 'required|string|max:255',
            'email'      => "required|email|unique:users,email,{$user->id}",
            'jabatan'    => 'nullable|string|max:255',
            'unit_kerja' => 'nullable|string|max:255',
            'profile_photo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        if ($request->hasFile('profile_photo')) {
            // Hapus foto lama jika ada
            if ($user->profile_path && \Illuminate\Support\Facades\Storage::disk('public')->exists($user->profile_path)) {
                \Illuminate\Support\Facades\Storage::disk('public')->delete($user->profile_path);
            }
            $path = $request->file('profile_photo')->store('profile_photos', 'public');
            $validated['profile_path'] = $path;
        }

        if ($request->filled('password')) {
            $request->validate([
                'password'              => ['min:8', 'confirmed', Rules\Password::defaults()],
                'current_password'      => ['required', function ($attr, $value, $fail) use ($user) {
                    if (!\Illuminate\Support\Facades\Hash::check($value, $user->password)) {
                        $fail('Password lama tidak sesuai.');
                    }
                }],
            ]);
            $validated['password'] = Hash::make($request->password);
        }

        $user->update($validated);

        return back()->with('success', 'Profil berhasil diperbarui!');
    }

    // ========================
    public function pengajuan(Request $request)
    {
        $query = PengajuanSurat::with('user');

        if ($request->search) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('judul', 'like', "%{$search}%")
                  ->orWhere('nomor_surat', 'like', "%{$search}%")
                  ->orWhereHas('user', fn($u) => $u->where('name', 'like', "%{$search}%"));
            });
        }

        if ($request->status) {
            $query->where('status', $request->status);
        }

        if ($request->jenis) {
            $query->where('jenis_surat', $request->jenis);
        }

        $pengajuans   = $query->orderByDesc('created_at')->paginate(10)->withQueryString();
        $jenisList    = PengajuanSurat::select('jenis_surat')->distinct()->pluck('jenis_surat')->filter();

        return view('admin.pengajuan.index', compact('pengajuans', 'jenisList'));
    }

    public function showPengajuan(PengajuanSurat $pengajuan)
    {
        $pengajuan->load('user', 'approvedBy');
        return view('admin.pengajuan.show', compact('pengajuan'));
    }

    public function approvePengajuan(Request $request, PengajuanSurat $pengajuan)
    {
        $request->validate([
            'catatan_admin' => 'nullable|string|max:1000',
        ]);

        // Generate nomor surat otomatis jika belum ada
        if (!$pengajuan->nomor_surat) {
            $count = PengajuanSurat::whereYear('created_at', now()->year)
                ->whereNotNull('nomor_surat')->count() + 1;
            $pengajuan->nomor_surat = 'SURAT/' . now()->year . '/' . str_pad($count, 4, '0', STR_PAD_LEFT);
        }

        $pengajuan->update([
            'status'        => 'disetujui',
            'catatan_admin' => $request->catatan_admin,
            'approved_by'   => auth()->id(),
            'approved_at'   => now(),
        ]);

        return redirect()->route('admin.pengajuan')->with('success', "Pengajuan '{$pengajuan->judul}' berhasil disetujui!");
    }

    public function rejectPengajuan(Request $request, PengajuanSurat $pengajuan)
    {
        $request->validate([
            'catatan_admin' => 'required|string|max:1000',
        ]);

        $pengajuan->update([
            'status'        => 'ditolak',
            'catatan_admin' => $request->catatan_admin,
            'approved_by'   => auth()->id(),
            'approved_at'   => now(),
        ]);

        return redirect()->route('admin.pengajuan')->with('success', "Pengajuan '{$pengajuan->judul}' berhasil ditolak.");
    }

    public function editPengajuan(PengajuanSurat $pengajuan)
    {
        $pengajuan->load('user');
        return view('admin.pengajuan.edit', compact('pengajuan'));
    }

    public function updatePengajuan(Request $request, PengajuanSurat $pengajuan)
    {
        $validated = $request->validate([
            'judul'               => 'required|string|max:255',
            'jenis_surat'         => 'required|string|max:100',
            'keperluan'           => 'required|string',
            'tujuan'              => 'nullable|string|max:255',
            'tanggal_dibutuhkan'  => 'nullable|date',
            'status'              => 'required|in:pending,diproses,disetujui,ditolak',
            'catatan_admin'       => 'nullable|string|max:1000',
        ]);

        if (in_array($validated['status'], ['disetujui', 'ditolak'])) {
            $validated['approved_by'] = auth()->id();
            $validated['approved_at'] = now();
            if ($validated['status'] === 'disetujui' && !$pengajuan->nomor_surat) {
                $count = PengajuanSurat::whereYear('created_at', now()->year)
                    ->whereNotNull('nomor_surat')->count() + 1;
                $validated['nomor_surat'] = 'SURAT/' . now()->year . '/' . str_pad($count, 4, '0', STR_PAD_LEFT);
            }
        }

        $pengajuan->update($validated);

        return redirect()->route('admin.pengajuan.show', $pengajuan->id)
            ->with('success', "Pengajuan berhasil diperbarui!");
    }

    // ========================
    // PENGAJUAN KERJA SAMA (APPROVAL)
    // ========================
    public function pengajuanKs(Request $request)
    {
        $query = PengajuanKerjaSama::with('user');

        if ($request->status) {
            $query->where('status_pengajuan', $request->status);
        }

        if ($request->search) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('judul_perjanjian', 'like', "%{$search}%")
                  ->orWhere('balai', 'like', "%{$search}%")
                  ->orWhere('para_pihak', 'like', "%{$search}%")
                  ->orWhereHas('user', fn($u) => $u->where('name', 'like', "%{$search}%"));
            });
        }

        $pengajuans = $query->orderByDesc('created_at')->paginate(10)->withQueryString();
        $pendingCount = PengajuanKerjaSama::where('status_pengajuan', 'pending')->count();

        return view('admin.pengajuan-ks.index', compact('pengajuans', 'pendingCount'));
    }

    public function showPengajuanKs(PengajuanKerjaSama $pengajuanKs)
    {
        $pengajuanKs->load('user', 'reviewer');
        return view('admin.pengajuan-ks.show', compact('pengajuanKs'));
    }

    public function approvePengajuanKs(Request $request, PengajuanKerjaSama $pengajuanKs)
    {
        $request->validate([
            'nomor_surat'   => 'required|string|max:100|unique:kerja_sama,kode_kerjasama',
            'catatan_admin' => 'nullable|string|max:1000',
        ]);

        $kode = $request->nomor_surat;

        // Pindahkan data ke tabel kerja_sama
        KerjaSama::create([
            'kode_kerjasama'          => $kode,
            'tipe_laporan'            => $pengajuanKs->tipe_laporan ?? 'mou',
            'balai'                   => $pengajuanKs->balai,
            'judul_perjanjian'        => $pengajuanKs->judul_perjanjian,
            'pj'                      => $pengajuanKs->pj,
            'detail_kegiatan'         => $pengajuanKs->detail_kegiatan,
            'para_pihak'              => $pengajuanKs->para_pihak,
            'jenis_pihak'             => $pengajuanKs->jenis_pihak,
            'negara_mitra'            => $pengajuanKs->negara_mitra ?? 'Indonesia',
            'ruang_lingkup'           => $pengajuanKs->ruang_lingkup,
            'ruang_lingkup_umum'      => $pengajuanKs->ruang_lingkup_umum,
            'tanggal_penandatangan'   => $pengajuanKs->tanggal_penandatangan,
            'durasi_asli'             => $pengajuanKs->durasi_asli,
            'durasi_perjanjian'       => $pengajuanKs->durasi_perjanjian,
            'durasi_bulan'            => $pengajuanKs->durasi_bulan,
            'tanggal_akhir'           => $pengajuanKs->tanggal_akhir,
            'proses_pelaksanaan'      => $pengajuanKs->proses_pelaksanaan,
            'status'                  => $pengajuanKs->status,
            'kendala'                 => $pengajuanKs->kendala,
            'link'                    => $pengajuanKs->link,
            'file_path'               => $pengajuanKs->file_path,
        ]);

        // Update status pengajuan
        $pengajuanKs->update([
            'status_pengajuan' => 'disetujui',
            'catatan_admin'    => $request->catatan_admin,
            'reviewed_by'      => auth()->id(),
            'reviewed_at'      => now(),
        ]);

        return redirect()->route('admin.pengajuan-ks')
            ->with('success', "Pengajuan '{$pengajuanKs->judul_perjanjian}' disetujui! Nomor MoU: {$kode}");
    }

    public function rejectPengajuanKs(Request $request, PengajuanKerjaSama $pengajuanKs)
    {
        $request->validate([
            'catatan_admin' => 'required|string|max:1000',
        ]);

        $pengajuanKs->update([
            'status_pengajuan' => 'ditolak',
            'catatan_admin'    => $request->catatan_admin,
            'reviewed_by'      => auth()->id(),
            'reviewed_at'      => now(),
        ]);

        return redirect()->route('admin.pengajuan-ks')
            ->with('success', "Pengajuan '{$pengajuanKs->judul_perjanjian}' telah ditolak.");
    }

    // ========================
    // HASIL SURVEI MANFAAT
    // ========================
    public function survei(Request $request)
    {
        $query = Survei::with('user');

        if ($request->search) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('judul_kerjasama', 'like', "%{$search}%")
                  ->orWhere('satker', 'like', "%{$search}%")
                  ->orWhere('mitra_kerjasama', 'like', "%{$search}%")
                  ->orWhereHas('user', fn($u) => $u->where('name', 'like', "%{$search}%"));
            });
        }

        if ($request->satker) {
            $query->where('satker', $request->satker);
        }

        $surveis = $query->orderByDesc('created_at')->paginate(10)->withQueryString();
        $satkerList = Survei::select('satker')->distinct()->pluck('satker');

        return view('admin.survei.index', compact('surveis', 'satkerList'));
    }

    public function exportSurvei()
    {
        return Excel::download(new SurveiExport, 'Rekap_Survei_Manfaat_' . now()->format('Y-m-d') . '.xlsx');
    }

    public function showSurvei(Survei $survei)
    {
        $survei->load('user');
        return view('admin.survei.show', compact('survei'));
    }

    // ========================
    // MANAJEMEN DATA KERJA SAMA (MOU/PKS)
    // ========================
    public function kerjaSamaIndex(Request $request)
    {
        $baseQuery = KerjaSama::query();

        // Search
        if ($request->search) {
            $search = $request->search;
            $baseQuery->where(function ($q) use ($search) {
                $q->where('balai', 'like', "%{$search}%")
                  ->orWhere('para_pihak', 'like', "%{$search}%")
                  ->orWhere('judul_perjanjian', 'like', "%{$search}%")
                  ->orWhere('kode_kerjasama', 'like', "%{$search}%")
                  ->orWhere('ruang_lingkup', 'like', "%{$search}%");
            });
        }

        // Status filter
        if ($request->status) {
            if ($request->status === 'INAKTIF') {
                $baseQuery->where(function($q) {
                    $q->whereIn('status', ['DRAFT', 'Tidak Aktif'])
                      ->orWhereNull('status');
                });
            } else {
                $baseQuery->where('status', $request->status);
            }
        }

        $kerjaSama = $baseQuery->orderBy('kode_kerjasama', 'desc')->paginate(15)->withQueryString();
        
        $totalKerjaSama = KerjaSama::count();
        $totalAktif = KerjaSama::where('status', 'AKTIF')->count();
        $totalInaktif = KerjaSama::whereIn('status', ['DRAFT', 'Tidak Aktif'])->orWhereNull('status')->count();

        return view('admin.kerja-sama.index', compact('kerjaSama', 'totalKerjaSama', 'totalAktif', 'totalInaktif'));
    }

    public function editKerjaSama(string $kode)
    {
        $kerjaSama = KerjaSama::where('kode_kerjasama', $kode)->firstOrFail();
        $balaiList = KerjaSama::select('balai')->distinct()->orderBy('balai')->pluck('balai');
        $ruangLingkupList = KerjaSama::select('ruang_lingkup_umum')->distinct()->orderBy('ruang_lingkup_umum')->pluck('ruang_lingkup_umum')->filter();
        
        return view('admin.kerja-sama.edit', compact('kerjaSama', 'balaiList', 'ruangLingkupList'));
    }

    public function updateKerjaSama(Request $request, string $kode)
    {
        $kerjaSama = KerjaSama::where('kode_kerjasama', $kode)->firstOrFail();

        $validated = $request->validate([
            'balai' => 'required|string|max:255',
            'judul_perjanjian' => 'required|string',
            'para_pihak' => 'nullable|string|max:255',
            'jenis_pihak' => 'nullable|string|max:100',
            'ruang_lingkup' => 'nullable|string|max:255',
            'ruang_lingkup_umum' => 'nullable|string|max:255',
            'tanggal_penandatangan' => 'nullable|date',
            'durasi_perjanjian' => 'nullable|string|max:100',
            'durasi_bulan' => 'nullable|integer',
            'tanggal_akhir' => 'nullable|date',
            'proses_pelaksanaan' => 'nullable|string|max:255',
            'status' => 'nullable|string|max:100',
            'kendala' => 'nullable|string',
        ]);

        $kerjaSama->update($validated);

        return redirect()->route('admin.kerja-sama')->with('success', "Data kerja sama '{$kode}' berhasil diperbarui!");
    }

    public function destroyKerjaSama(string $kode)
    {
        $kerjaSama = KerjaSama::where('kode_kerjasama', $kode)->firstOrFail();
        $kerjaSama->delete();

        return redirect()->route('admin.kerja-sama')->with('success', "Data kerja sama '{$kode}' berhasil dihapus!");
    }
}
