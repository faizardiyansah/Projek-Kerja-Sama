<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Survei extends Model
{
    protected $table = 'survei';

    protected $fillable = [
        'user_id',
        'satker',
        'jenis_kerjasama',
        'jenis_kerjasama_lainnya',
        'judul_kerjasama',
        'mitra_kerjasama',
        'tanggal_mulai',
        'tanggal_akhir',
        'file_path',
        'status',
        'dampak_1', 'dampak_2', 'dampak_3', 'dampak_4', 'dampak_5', 'dampak_6',
        'efektivitas_1', 'efektivitas_2', 'efektivitas_3', 'efektivitas_4',
    ];

    protected $casts = [
        'tanggal_mulai' => 'date',
        'tanggal_akhir' => 'date',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
