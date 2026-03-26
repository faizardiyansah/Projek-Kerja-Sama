<?php

namespace App\Http\Controllers;

use App\Models\KerjaSama;
use App\Models\PengajuanKerjaSama;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\KerjaSamaExport;

class KerjaSamaController extends Controller
{
    /**
     * Display dashboard overview
     */
    public function index(Request $request)
    {
        // Build base filtered query
        $baseQuery = KerjaSama::query();

        // Search functionality
        if ($request->has('search') && $request->search) {
            $search = $request->search;
            $baseQuery->where(function ($q) use ($search) {
                $q->where('balai', 'like', "%{$search}%")
                  ->orWhere('para_pihak', 'like', "%{$search}%")
                  ->orWhere('judul_perjanjian', 'like', "%{$search}%")
                  ->orWhere('kode_kerjasama', 'like', "%{$search}%")
                  ->orWhere('ruang_lingkup', 'like', "%{$search}%");
            });
        }

        // Filter by balai
        if ($request->has('balai') && $request->balai) {
            $baseQuery->where('balai', $request->balai);
        }

        // Filter by ruang lingkup umum
        if ($request->has('ruang_lingkup_umum') && $request->ruang_lingkup_umum) {
            $baseQuery->where('ruang_lingkup_umum', $request->ruang_lingkup_umum);
        }

        // Clone the base filtered query for statistics (before status filter)
        $statsQuery = clone $baseQuery;

        // Filter by status (only for the table, after cloning for stats)
        if ($request->has('status') && $request->status) {
            $baseQuery->where('status', $request->status);
        }

        $kerjaSama = $baseQuery->orderBy('kode_kerjasama', 'desc')->paginate(10)->withQueryString();

        // Statistics based on filtered data (reflects balai & ruang_lingkup_umum filters)
        $totalKerjaSama = (clone $statsQuery)->count();
        $totalActive = (clone $statsQuery)->where('status', 'AKTIF')->count();
        $totalNonActive = (clone $statsQuery)->where(function ($q) {
            $q->whereNull('status')->orWhere('status', '!=', 'AKTIF');
        })->count();

        // Expired = tanggal_akhir sudah lewat
        $totalExpired = (clone $statsQuery)->whereNotNull('tanggal_akhir')
            ->where('tanggal_akhir', '<', now())
            ->count();

        // Masih berlaku = tanggal_akhir belum lewat atau NULL
        $totalBerlaku = (clone $statsQuery)->where(function ($q) {
            $q->whereNull('tanggal_akhir')
              ->orWhere('tanggal_akhir', '>=', now());
        })->count();

        // Data for charts (also filtered)
        $statusData = (clone $statsQuery)->selectRaw("COALESCE(status, 'Tidak Diketahui') as label, count(*) as total")
            ->groupBy('status')
            ->get();

        $unitKerjaData = (clone $statsQuery)->selectRaw('balai, count(*) as total')
            ->groupBy('balai')
            ->orderByDesc('total')
            ->get();

        $ruangLingkupData = (clone $statsQuery)->selectRaw("COALESCE(ruang_lingkup_umum, 'lain-lain') as ruang_lingkup_umum, count(*) as total")
            ->groupBy('ruang_lingkup_umum')
            ->orderByDesc('total')
            ->get();

        $periodeData = (clone $statsQuery)->selectRaw('YEAR(tanggal_penandatangan) as tahun, count(*) as total')
            ->whereNotNull('tanggal_penandatangan')
            ->groupBy('tahun')
            ->orderBy('tahun')
            ->get();

        $jenisPihakData = (clone $statsQuery)->selectRaw("COALESCE(jenis_pihak, 'lain-lain') as jenis_pihak, count(*) as total")
            ->groupBy('jenis_pihak')
            ->orderByDesc('total')
            ->get();

        // Get unique values for filter dropdowns (always from full data)
        $balaiList = KerjaSama::select('balai')->distinct()->orderBy('balai')->pluck('balai');
        $ruangLingkupList = KerjaSama::select('ruang_lingkup_umum')->distinct()->orderBy('ruang_lingkup_umum')->pluck('ruang_lingkup_umum')->filter();

        // Check if any filter is active
        $isFiltered = $request->has('balai') && $request->balai || $request->has('ruang_lingkup_umum') && $request->ruang_lingkup_umum || $request->has('search') && $request->search;

        return view('dashboard', compact(
            'kerjaSama',
            'totalKerjaSama',
            'totalActive',
            'totalNonActive',
            'totalExpired',
            'totalBerlaku',
            'statusData',
            'unitKerjaData',
            'ruangLingkupData',
            'periodeData',
            'jenisPihakData',
            'balaiList',
            'ruangLingkupList',
            'isFiltered'
        ));
    }

    /**
     * Display all projects
     */
    public function projects(Request $request)
    {
        $query = KerjaSama::query();

        if ($request->has('search') && $request->search) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('balai', 'like', "%{$search}%")
                  ->orWhere('para_pihak', 'like', "%{$search}%")
                  ->orWhere('judul_perjanjian', 'like', "%{$search}%")
                  ->orWhere('kode_kerjasama', 'like', "%{$search}%");
            });
        }

        if ($request->has('status') && $request->status) {
            $query->where('status', $request->status);
        }

        if ($request->has('balai') && $request->balai) {
            $query->where('balai', $request->balai);
        }

        $kerjaSama = $query->orderBy('kode_kerjasama', 'desc')->paginate(15)->withQueryString();
        $balaiList = KerjaSama::select('balai')->distinct()->orderBy('balai')->pluck('balai');

        return view('projects', compact('kerjaSama', 'balaiList'));
    }

    /**
     * Show the form for creating a new report
     */
    public function create()
    {
        $balaiList = KerjaSama::select('balai')->distinct()->orderBy('balai')->pluck('balai');
        $ruangLingkupList = KerjaSama::select('ruang_lingkup_umum')->distinct()->orderBy('ruang_lingkup_umum')->pluck('ruang_lingkup_umum')->filter();
        $jenisPihakList = KerjaSama::select('jenis_pihak')->distinct()->orderBy('jenis_pihak')->pluck('jenis_pihak')->filter();

        return view('create', compact('balaiList', 'ruangLingkupList', 'jenisPihakList'));
    }

    /**
     * Store a newly created kerja sama
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'kode_kerjasama'       => 'required|string|max:100|unique:kerja_sama,kode_kerjasama',
            'balai'                => 'required|string|max:255',
            'judul_perjanjian'     => 'required|string',
            'para_pihak'           => 'nullable|string|max:255',
            'jenis_pihak'          => 'nullable|string|max:100',
            'negara_mitra'         => 'nullable|string|max:100',
            'ruang_lingkup'        => 'nullable|string|max:255',
            'ruang_lingkup_umum'   => 'nullable|string|max:255',
            'tanggal_penandatangan'=> 'nullable|date',
            'durasi_perjanjian'    => 'nullable|string|max:100',
            'durasi_bulan'         => 'nullable|integer',
            'tanggal_akhir'        => 'nullable|date',
            'proses_pelaksanaan'   => 'nullable|string|max:255',
            'status'               => 'nullable|string|max:100',
            'kendala'              => 'nullable|string',
            'link'                 => 'nullable|string',
            'catatan_pengaju'      => 'nullable|string',
        ]);

        // Simpan ke antrian pengajuan, BUKAN langsung ke kerja_sama
        PengajuanKerjaSama::create([
            'user_id'          => Auth::id(),
            'balai'            => $validated['balai'],
            'judul_perjanjian' => $validated['judul_perjanjian'],
            'para_pihak'       => $validated['para_pihak'] ?? null,
            'jenis_pihak'      => $validated['jenis_pihak'] ?? null,
            'negara_mitra'     => $validated['negara_mitra'] ?? 'Indonesia',
            'ruang_lingkup'    => $validated['ruang_lingkup'] ?? null,
            'ruang_lingkup_umum'        => $validated['ruang_lingkup_umum'] ?? null,
            'tanggal_penandatangan'     => $validated['tanggal_penandatangan'] ?? null,
            'durasi_perjanjian'         => $validated['durasi_perjanjian'] ?? null,
            'durasi_bulan'     => $validated['durasi_bulan'] ?? null,
            'tanggal_akhir'    => $validated['tanggal_akhir'] ?? null,
            'proses_pelaksanaan'=> $validated['proses_pelaksanaan'] ?? null,
            'status'           => $validated['status'] ?? null,
            'kendala'          => $validated['kendala'] ?? null,
            'link'             => $validated['link'] ?? null,
            'catatan_pengaju'  => $validated['catatan_pengaju'] ?? null,
            'status_pengajuan' => 'pending',
        ]);

        return redirect()->route('pengajuan-ks.index')
            ->with('success', 'Laporan kerja sama berhasil dikirim! Menunggu persetujuan admin.');
    }

    /**
     * Show detail of a kerja sama
     */
    public function show(string $kode)
    {
        $kerjaSama = KerjaSama::where('kode_kerjasama', $kode)->firstOrFail();
        return view('show', compact('kerjaSama'));
    }

    /**
     * Show the form for editing a kerja sama
     */
    public function edit(string $kode)
    {
        $kerjaSama = KerjaSama::where('kode_kerjasama', $kode)->firstOrFail();
        $balaiList = KerjaSama::select('balai')->distinct()->orderBy('balai')->pluck('balai');
        $ruangLingkupList = KerjaSama::select('ruang_lingkup_umum')->distinct()->orderBy('ruang_lingkup_umum')->pluck('ruang_lingkup_umum')->filter();
        $jenisPihakList = KerjaSama::select('jenis_pihak')->distinct()->orderBy('jenis_pihak')->pluck('jenis_pihak')->filter();

        return view('edit', compact('kerjaSama', 'balaiList', 'ruangLingkupList', 'jenisPihakList'));
    }

    /**
     * Update the specified kerja sama
     */
    public function update(Request $request, string $kode)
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
            'link' => 'nullable|string',
        ]);

        $kerjaSama->update($validated);

        return redirect()->route('kerja-sama.show', $kode)->with('success', 'Data kerja sama berhasil diperbarui!');
    }

    /**
     * Remove the specified kerja sama
     */
    public function destroy(string $kode)
    {
        $kerjaSama = KerjaSama::where('kode_kerjasama', $kode)->firstOrFail();
        $kerjaSama->delete();
        return redirect()->route('dashboard')->with('success', 'Data kerja sama berhasil dihapus!');
    }

    /**
     * Export to Excel
     */
    public function export()
    {
        return Excel::download(new KerjaSamaExport, 'kerja-sama-bskji.xlsx');
    }

    /**
 * Analytics page
 */
public function analytics(Request $request)
{
    // --- Ambil opsi filter ---
    $balaiList       = KerjaSama::select('balai')->distinct()->orderBy('balai')->pluck('balai')->filter();
    $ruangLingkupList= KerjaSama::select('ruang_lingkup_umum')->distinct()->orderBy('ruang_lingkup_umum')->pluck('ruang_lingkup_umum')->filter();
    $negaraList      = KerjaSama::select('negara_mitra')->distinct()->orderBy('negara_mitra')->pluck('negara_mitra')->filter();

    // --- Bangun base query dengan filter ---
    $base = KerjaSama::query();

    if ($request->filled('balai')) {
        $base->where('balai', $request->balai);
    }
    if ($request->filled('ruang_lingkup')) {
        $base->where('ruang_lingkup_umum', $request->ruang_lingkup);
    }
    if ($request->filled('negara')) {
        $base->where('negara_mitra', $request->negara);
    }
    if ($request->filled('tahun_dari')) {
        $base->whereYear('tanggal_penandatangan', '>=', $request->tahun_dari);
    }
    if ($request->filled('tahun_sampai')) {
        $base->whereYear('tanggal_penandatangan', '<=', $request->tahun_sampai);
    }

    // --- Stats ---
    $totalKerjaSama = (clone $base)->count();
    $totalActive    = (clone $base)->where('status', 'AKTIF')->count();
    $totalNonActive = (clone $base)->where(function ($q) {
        $q->whereNull('status')->orWhere('status', '!=', 'AKTIF');
    })->count();
    $totalExpired   = (clone $base)->whereNotNull('tanggal_akhir')
        ->where('tanggal_akhir', '<', now())->count();

    // --- Charts ---
    $statusData = (clone $base)
        ->selectRaw("COALESCE(status, 'Tidak Diketahui') as label, count(*) as total")
        ->groupBy('status')->get();

    $unitKerjaData = (clone $base)
        ->selectRaw('balai, count(*) as total')
        ->groupBy('balai')->orderByDesc('total')->get();

    $ruangLingkupData = (clone $base)
        ->selectRaw("COALESCE(ruang_lingkup_umum, 'lain-lain') as ruang_lingkup_umum, count(*) as total")
        ->groupBy('ruang_lingkup_umum')->orderByDesc('total')->get();

    $periodeData = (clone $base)
        ->selectRaw('YEAR(tanggal_penandatangan) as tahun, count(*) as total')
        ->whereNotNull('tanggal_penandatangan')
        ->groupBy('tahun')->orderBy('tahun')->get();

    $jenisPihakData = (clone $base)
        ->selectRaw("COALESCE(jenis_pihak, 'lain-lain') as jenis_pihak, count(*) as total")
        ->groupBy('jenis_pihak')->orderByDesc('total')->get();

    return view('analytics', compact(
        'totalKerjaSama', 'totalActive', 'totalNonActive', 'totalExpired',
        'statusData', 'unitKerjaData', 'ruangLingkupData', 'periodeData', 'jenisPihakData',
        'balaiList', 'ruangLingkupList', 'negaraList'
    ));
}
}
