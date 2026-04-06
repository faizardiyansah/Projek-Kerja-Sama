<?php

namespace App\Http\Controllers;

use App\Models\PengajuanKerjaSama;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PengajuanKerjaSamaController extends Controller
{
    /**
     * Daftar pengajuan kerja sama milik member yg login.
     */
    public function index(Request $request)
    {
        $query = PengajuanKerjaSama::where('user_id', Auth::id());

        if ($request->status) {
            $query->where('status_pengajuan', $request->status);
        }

        $pengajuans = $query->orderByDesc('created_at')->paginate(10)->withQueryString();

        return view('pengajuan-ks.index', compact('pengajuans'));
    }

    /**
     * Detail pengajuan (hanya milik sendiri).
     */
    public function show(PengajuanKerjaSama $pengajuanKs)
    {
        abort_if($pengajuanKs->user_id !== Auth::id(), 403);
        $pengajuanKs->load('reviewer');
        return view('pengajuan-ks.show', compact('pengajuanKs'));
    }

    /**
     * Batalkan pengajuan yang masih pending.
     */
    public function destroy(PengajuanKerjaSama $pengajuanKs)
    {
        abort_if($pengajuanKs->user_id !== Auth::id(), 403);
        abort_if($pengajuanKs->status_pengajuan !== 'pending', 403, 'Pengajuan yang sudah diproses tidak dapat dibatalkan.');

        $pengajuanKs->delete();

        return redirect()->route('pengajuan-ks.index')
            ->with('success', 'Pengajuan berhasil dibatalkan.');
    }
}
