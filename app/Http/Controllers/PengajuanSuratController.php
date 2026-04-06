<?php

namespace App\Http\Controllers;

use App\Models\PengajuanSurat;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PengajuanSuratController extends Controller
{
    /**
     * Daftar pengajuan surat milik user yang sedang login.
     */
    public function index(Request $request)
    {
        $query = PengajuanSurat::where('user_id', Auth::id());

        if ($request->status) {
            $query->where('status', $request->status);
        }

        $pengajuans = $query->orderByDesc('created_at')->paginate(10)->withQueryString();

        return view('pengajuan.index', compact('pengajuans'));
    }

    /**
     * Form buat pengajuan baru.
     */
    public function create()
    {
        return view('pengajuan.create');
    }

    /**
     * Simpan pengajuan baru.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'judul'              => 'required|string|max:255',
            'jenis_surat'        => 'required|string|max:100',
            'keperluan'          => 'required|string',
            'tujuan'             => 'nullable|string|max:255',
            'tanggal_dibutuhkan' => 'nullable|date|after_or_equal:today',
        ]);

        $validated['user_id']           = Auth::id();
        $validated['tanggal_pengajuan'] = now()->toDateString();
        $validated['status']            = 'pending';

        PengajuanSurat::create($validated);

        return redirect()->route('pengajuan.index')
            ->with('success', 'Pengajuan surat berhasil dikirim! Silakan tunggu konfirmasi dari admin.');
    }

    /**
     * Detail pengajuan.
     */
    public function show(PengajuanSurat $pengajuan)
    {
        // Pastikan hanya pemilik yang bisa melihat
        abort_if($pengajuan->user_id !== Auth::id(), 403);

        $pengajuan->load('approvedBy');

        return view('pengajuan.show', compact('pengajuan'));
    }

    /**
     * Form edit pengajuan (hanya kalau masih pending).
     */
    public function edit(PengajuanSurat $pengajuan)
    {
        abort_if($pengajuan->user_id !== Auth::id(), 403);
        abort_if($pengajuan->status !== 'pending', 403, 'Pengajuan yang sudah diproses tidak dapat diedit.');

        return view('pengajuan.edit', compact('pengajuan'));
    }

    /**
     * Update pengajuan (hanya kalau masih pending).
     */
    public function update(Request $request, PengajuanSurat $pengajuan)
    {
        abort_if($pengajuan->user_id !== Auth::id(), 403);
        abort_if($pengajuan->status !== 'pending', 403, 'Pengajuan yang sudah diproses tidak dapat diedit.');

        $validated = $request->validate([
            'judul'              => 'required|string|max:255',
            'jenis_surat'        => 'required|string|max:100',
            'keperluan'          => 'required|string',
            'tujuan'             => 'nullable|string|max:255',
            'tanggal_dibutuhkan' => 'nullable|date',
        ]);

        $pengajuan->update($validated);

        return redirect()->route('pengajuan.show', $pengajuan->id)
            ->with('success', 'Pengajuan berhasil diperbarui!');
    }

    /**
     * Hapus pengajuan (hanya kalau masih pending).
     */
    public function destroy(PengajuanSurat $pengajuan)
    {
        abort_if($pengajuan->user_id !== Auth::id(), 403);
        abort_if($pengajuan->status !== 'pending', 403, 'Pengajuan yang sudah diproses tidak dapat dihapus.');

        $pengajuan->delete();

        return redirect()->route('pengajuan.index')
            ->with('success', 'Pengajuan berhasil dibatalkan.');
    }
}
