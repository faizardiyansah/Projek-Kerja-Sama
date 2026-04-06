<?php

namespace App\Http\Controllers;

use App\Models\KerjaSama;
use App\Models\PengajuanKerjaSama;
use App\Models\Survei;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\KerjaSamaExport;
use Illuminate\Support\Facades\Storage;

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
            if ($request->status === 'INAKTIF') {
                $baseQuery->where(function($q) {
                    $q->whereIn('status', ['DRAFT', 'Tidak Aktif'])
                      ->orWhereNull('status');
                });
            } else {
                $baseQuery->where('status', $request->status);
            }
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

        // Survey Index
        $totalSurvei = Survei::count();
        $avgDampak = 0;
        $avgEfek = 0;
        $totalIndex = 0;
        if ($totalSurvei > 0) {
            $surveis = Survei::all();
            $dSum = 0;
            $eSum = 0;
            foreach($surveis as $s) {
                $dSum += ($s->dampak_1 + $s->dampak_2 + $s->dampak_3 + $s->dampak_4 + $s->dampak_5 + $s->dampak_6) / 6;
                $eSum += ($s->efektivitas_1 + $s->efektivitas_2 + $s->efektivitas_3 + $s->efektivitas_4) / 4;
            }
            $avgDampak = $dSum / $totalSurvei;
            $avgEfek = $eSum / $totalSurvei;
            $totalIndex = ($avgDampak * 0.6) + ($avgEfek * 0.4);
        }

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
            'isFiltered',
            'totalSurvei',
            'avgDampak',
            'avgEfek',
            'totalIndex'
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
        $tipo = $request->input('tipe_laporan', 'mou');

        if ($tipo === 'rapat') {
            $validated = $request->validate([
                'tanggal_kegiatan' => 'required|date',
                'judul_rapat'      => 'required|string',
                'pj'               => 'required|string|max:255',
                'status_rapat'         => 'required|string',
                'status_rapat_lainnya' => 'nullable|string|max:255',
                'detail_kegiatan'      => 'required|string',
                'file_dokumen'         => 'required|file|mimes:pdf,doc,docx|max:5120',
                'catatan_pengaju'      => 'nullable|string',
            ]);
            
            $statusFinal = $validated['status_rapat'];
            if ($statusFinal === 'Lain-lain' && !empty($validated['status_rapat_lainnya'])) {
                $statusFinal = $validated['status_rapat_lainnya'];
            }
            
            $filePath = null;
            if ($request->hasFile('file_dokumen')) {
                $filePath = $request->file('file_dokumen')->store('dokumen_kerjasama', 'public');
            }

            PengajuanKerjaSama::create([
                'user_id'          => Auth::id(),
                'tipe_laporan'     => 'rapat',
                'tanggal_penandatangan' => $validated['tanggal_kegiatan'],
                'judul_perjanjian' => $validated['judul_rapat'],
                'pj'               => $validated['pj'],
                'status'           => $statusFinal,
                'detail_kegiatan'  => $validated['detail_kegiatan'],
                'file_path'        => $filePath,
                'catatan_pengaju'  => $validated['catatan_pengaju'] ?? null,
                'status_pengajuan' => 'pending',
                // Balai default or optional? Let's use 'BSKJI' or null.
                'balai'            => 'BSKJI (Hasil Rapat)',
            ]);
        } elseif ($request->tipe_laporan === 'survei') {
            $validated = $request->validate([
                'satker'                  => 'required|string',
                'jenis_kerjasama'         => 'required|string',
                'jenis_kerjasama_lainnya' => 'nullable|string|max:255',
                'judul_kerjasama'         => 'required|string|max:255',
                'mitra_kerjasama'         => 'required|string',
                'tanggal_mulai_survei'    => 'required|date',
                'tanggal_akhir_survei'    => 'required|date',
                'file_survei'             => 'required|file|mimes:pdf,doc,docx,jpg,jpeg,png|max:5120',
                // Scores
                'dampak_1' => 'required|integer|min:1|max:5',
                'dampak_2' => 'required|integer|min:1|max:5',
                'dampak_3' => 'required|integer|min:1|max:5',
                'dampak_4' => 'required|integer|min:1|max:5',
                'dampak_5' => 'required|integer|min:1|max:5',
                'dampak_6' => 'required|integer|min:1|max:5',
                'efektivitas_1' => 'required|integer|min:1|max:5',
                'efektivitas_2' => 'required|integer|min:1|max:5',
                'efektivitas_3' => 'required|integer|min:1|max:5',
                'efektivitas_4' => 'required|integer|min:1|max:5',
            ]);

            $jenisFinal = $validated['jenis_kerjasama'];
            if ($jenisFinal === 'Lainnya' && !empty($validated['jenis_kerjasama_lainnya'])) {
                $jenisFinal = $validated['jenis_kerjasama_lainnya'];
            }

            $filePath = null;
            if ($request->hasFile('file_survei')) {
                $file = $request->file('file_survei');
                $filename = time() . '_' . $file->getClientOriginalName();
                $filePath = $file->storeAs('survei_dokumen', $filename, 'public');
            }

            \App\Models\Survei::create([
                'user_id'                 => Auth::id(),
                'satker'                  => $validated['satker'],
                'jenis_kerjasama'         => $jenisFinal,
                'judul_kerjasama'         => $validated['judul_kerjasama'],
                'mitra_kerjasama'         => $validated['mitra_kerjasama'],
                'tanggal_mulai'           => $validated['tanggal_mulai_survei'],
                'tanggal_akhir'           => $validated['tanggal_akhir_survei'],
                'file_path'               => $filePath,
                'status'                  => 'pending',
                // Scores
                'dampak_1' => $validated['dampak_1'],
                'dampak_2' => $validated['dampak_2'],
                'dampak_3' => $validated['dampak_3'],
                'dampak_4' => $validated['dampak_4'],
                'dampak_5' => $validated['dampak_5'],
                'dampak_6' => $validated['dampak_6'],
                'efektivitas_1' => $validated['efektivitas_1'],
                'efektivitas_2' => $validated['efektivitas_2'],
                'efektivitas_3' => $validated['efektivitas_3'],
                'efektivitas_4' => $validated['efektivitas_4'],
            ]);
            
            return redirect()->route('dashboard')
                ->with('success', 'Survei manfaat berhasil dikirim! Terima kasih atas partisipasi Anda.');

        } else {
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
                'file_dokumen'         => 'required|file|mimes:pdf,doc,docx|max:5120',
                'catatan_pengaju'      => 'nullable|string',
            ]);

            $filePath = null;
            if ($request->hasFile('file_dokumen')) {
                $filePath = $request->file('file_dokumen')->store('dokumen_kerjasama', 'public');
            }

            PengajuanKerjaSama::create([
                'user_id'          => Auth::id(),
                'tipe_laporan'     => 'mou',
                'balai'            => $validated['balai'],
                'judul_perjanjian' => $validated['judul_perjanjian'],
                'para_pihak'       => $validated['para_pihak'] ?? null,
                'jenis_pihak'      => $validated['jenis_pihak'] ?? null,
                'negara_mitra'     => $validated['negara_mitra'] ?? 'Indonesia',
                'ruang_lingkup'    => $validated['ruang_lingkup'] ?? null,
                'ruang_lingkup_umum'      => $validated['ruang_lingkup_umum'] ?? null,
                'tanggal_penandatangan'   => $validated['tanggal_penandatangan'] ?? null,
                'durasi_perjanjian'       => $validated['durasi_perjanjian'] ?? null,
                'durasi_bulan'     => $validated['durasi_bulan'] ?? null,
                'tanggal_akhir'    => $validated['tanggal_akhir'] ?? null,
                'proses_pelaksanaan'=> $validated['proses_pelaksanaan'] ?? null,
                'status'           => $validated['status'] ?? null,
                'kendala'          => $validated['kendala'] ?? null,
                'file_path'        => $filePath,
                'catatan_pengaju'  => $validated['catatan_pengaju'] ?? null,
                'status_pengajuan' => 'pending',
            ]);
        }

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
