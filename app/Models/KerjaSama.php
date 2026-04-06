<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class KerjaSama extends Model
{
    use HasFactory;

    protected $table = 'kerja_sama';

    /**
     * Primary key is kode_kerjasama (string, e.g. KS-0001)
     */
    protected $primaryKey = 'kode_kerjasama';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'kode_kerjasama',
        'tipe_laporan',
        'nomor_urut',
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
        'kendala',
        'link',
        'file_path',
    ];

    protected $casts = [
        'tanggal_penandatangan' => 'date',
        'tanggal_akhir' => 'date',
        'durasi_bulan' => 'integer',
        'nomor_urut' => 'integer',
    ];

    /**
     * Scope for active kerja sama
     */
    public function scopeActive($query)
    {
        return $query->where('status', 'AKTIF');
    }

    /**
     * Scope for non-active / expired kerja sama
     */
    public function scopeExpired($query)
    {
        return $query->where(function ($q) {
            $q->whereNull('status')
              ->orWhere('status', '!=', 'AKTIF');
        });
    }

    /**
     * Check if kerjasama is still active based on tanggal_akhir
     */
    public function getIsExpiredAttribute(): bool
    {
        if (!$this->tanggal_akhir) {
            return false;
        }
        return $this->tanggal_akhir->isPast();
    }

    /**
     * Get formatted periode
     */
    public function getPeriodeAttribute(): string
    {
        $mulai = $this->tanggal_penandatangan ? $this->tanggal_penandatangan->format('d/m/Y') : '-';
        $akhir = $this->tanggal_akhir ? $this->tanggal_akhir->format('d/m/Y') : '-';
        return $mulai . ' s/d ' . $akhir;
    }

    /**
     * Get tahun penandatangan
     */
    public function getTahunAttribute(): ?string
    {
        return $this->tanggal_penandatangan ? $this->tanggal_penandatangan->format('Y') : null;
    }
}
