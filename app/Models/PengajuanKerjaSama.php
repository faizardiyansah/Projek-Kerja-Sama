<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class PengajuanKerjaSama extends Model
{
    use HasFactory;

    protected $table = 'pengajuan_kerja_sama';

    protected $fillable = [
        'user_id',
        'tipe_laporan',
        'balai',
        'judul_perjanjian',
        'pj',
        'detail_kegiatan',
        'para_pihak',
        'jenis_pihak',
        'negara_mitra',
        'ruang_lingkup',
        'ruang_lingkup_umum',
        'tanggal_penandatangan_raw',
        'tanggal_penandatangan',
        'durasi_asli',
        'durasi_perjanjian',
        'durasi_bulan',
        'tanggal_akhir',
        'proses_pelaksanaan',
        'status',
        'status_in_progress',
        'kendala',
        'link',
        'file_path',
        'catatan_pengaju',
        'status_pengajuan',
        'catatan_admin',
        'reviewed_by',
        'reviewed_at',
    ];

    protected $casts = [
        'tanggal_penandatangan' => 'date',
        'tanggal_akhir'         => 'date',
        'durasi_bulan'          => 'integer',
        'reviewed_at'           => 'datetime',
    ];

    /** Pengirim */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /** Admin yang mereview */
    public function reviewer()
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }

    /** Label status pengajuan */
    public function getStatusLabelAttribute(): string
    {
        return match($this->status_pengajuan) {
            'pending'   => 'Menunggu Review',
            'disetujui' => 'Disetujui',
            'ditolak'   => 'Ditolak',
            default     => 'Tidak Diketahui',
        };
    }

    /** CSS class badge */
    public function getStatusBadgeClassAttribute(): string
    {
        return match($this->status_pengajuan) {
            'pending'   => 'badge-pending',
            'disetujui' => 'badge-disetujui',
            'ditolak'   => 'badge-ditolak',
            default     => '',
        };
    }
}
