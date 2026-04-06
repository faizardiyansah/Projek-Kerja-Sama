<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class PengajuanSurat extends Model
{
    use HasFactory;

    protected $table = 'pengajuan_surat';

    protected $fillable = [
        'user_id',
        'nomor_surat',
        'judul',
        'jenis_surat',
        'keperluan',
        'tujuan',
        'tanggal_pengajuan',
        'tanggal_dibutuhkan',
        'status',
        'catatan_admin',
        'approved_by',
        'approved_at',
        'file_lampiran',
    ];

    protected $casts = [
        'tanggal_pengajuan' => 'date',
        'tanggal_dibutuhkan' => 'date',
        'approved_at' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function approvedBy()
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    public function getStatusLabelAttribute(): string
    {
        return match($this->status) {
            'pending'   => 'Menunggu',
            'diproses'  => 'Diproses',
            'disetujui' => 'Disetujui',
            'ditolak'   => 'Ditolak',
            default     => 'Tidak Diketahui',
        };
    }

    public function getStatusColorAttribute(): string
    {
        return match($this->status) {
            'pending'   => 'yellow',
            'diproses'  => 'blue',
            'disetujui' => 'green',
            'ditolak'   => 'red',
            default     => 'gray',
        };
    }

    public function generateNomorSurat(): string
    {
        $count = self::whereYear('created_at', now()->year)->count() + 1;
        return 'SURAT/' . now()->year . '/' . str_pad($count, 4, '0', STR_PAD_LEFT);
    }
}
