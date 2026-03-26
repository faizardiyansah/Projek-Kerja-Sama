<?php

namespace Database\Seeders;

use App\Models\KerjaSama;
use Illuminate\Database\Seeder;

class KerjaSamaSeeder extends Seeder
{
    public function run(): void
    {
        // Create specific data matching the mockup
        $specificData = [
            [
                'unit_kerja' => 'BBSPJI Selulosa',
                'judul_perjanjian' => 'Sertifikasi Produk Pengujian Tanda SNI',
                'jenis_kerja_sama' => 'Sertifikasi',
                'nama_mitra' => 'PT. Tjiwi Kimia',
                'negara_mitra' => 'Indonesia',
                'kategori_mitra' => 'INDUSTRY',
                'nama_pic' => 'Ir. H. Sudirman',
                'jabatan_pic' => 'Manager Teknis',
                'email_pic' => 'sudirman@tjiwikimia.co.id',
                'telepon_pic' => '021-5551234',
                'periode_mulai' => '2023',
                'periode_selesai' => '2026',
                'status' => 'ACTIVE',
            ],
            [
                'unit_kerja' => 'BSPJI Ambon',
                'judul_perjanjian' => 'Pembuatan Alat Penyulingan Minyak',
                'jenis_kerja_sama' => 'Litbang',
                'nama_mitra' => 'UKM Bintang Seram Barat',
                'negara_mitra' => 'Indonesia',
                'kategori_mitra' => 'INDUSTRY',
                'nama_pic' => 'Siti Aminah, M.T.',
                'jabatan_pic' => 'Kepala Laboratorium',
                'email_pic' => 'siti.aminah@bspji-ambon.go.id',
                'telepon_pic' => '0911-123456',
                'periode_mulai' => '2022',
                'periode_selesai' => '2023',
                'status' => 'EXPIRED',
            ],
            [
                'unit_kerja' => 'BBSPJI Selulosa',
                'judul_perjanjian' => 'Pengembangan IPTEK Serta Peningkatan Mutu',
                'jenis_kerja_sama' => 'Litbang',
                'nama_mitra' => 'ITENAS',
                'negara_mitra' => 'Indonesia',
                'kategori_mitra' => 'UNIVERSITY',
                'nama_pic' => 'Dr. Bambang Wijaya',
                'jabatan_pic' => 'Koordinator Penelitian',
                'email_pic' => 'bambang@itenas.ac.id',
                'telepon_pic' => '022-7654321',
                'periode_mulai' => '2021',
                'periode_selesai' => '2024',
                'status' => 'ACTIVE',
            ],
            [
                'unit_kerja' => 'BSPJI Palembang',
                'judul_perjanjian' => 'Pengujian Air Minum Dalam Kemasan',
                'jenis_kerja_sama' => 'Pengujian',
                'nama_mitra' => 'CV. Anugrah',
                'negara_mitra' => 'Indonesia',
                'kategori_mitra' => 'INDUSTRY',
                'nama_pic' => 'Hendri Saputra',
                'jabatan_pic' => 'Manager Teknis',
                'email_pic' => 'hendri@cvanugrah.com',
                'telepon_pic' => '0711-987654',
                'periode_mulai' => '2023',
                'periode_selesai' => '2024',
                'status' => 'ACTIVE',
            ],
            [
                'unit_kerja' => 'BBSPJI Kimia, Farmasi dan Kemasan',
                'judul_perjanjian' => 'Establishment of Measuring/Monitoring System',
                'jenis_kerja_sama' => 'Litbang',
                'nama_mitra' => 'Aerosol Research and Technology Olus Co., Ltd (Art Plus)',
                'negara_mitra' => 'South Korea',
                'kategori_mitra' => 'INDUSTRY',
                'nama_pic' => 'Lina Marlina, M.Sc',
                'jabatan_pic' => 'Kepala Bidang',
                'email_pic' => 'lina.marlina@kemenperin.go.id',
                'telepon_pic' => '021-8765432',
                'periode_mulai' => '2021',
                'periode_selesai' => '2024',
                'status' => 'ACTIVE',
            ],
            [
                'unit_kerja' => 'BBSPJI Kerajinan dan Batik',
                'judul_perjanjian' => 'Penelitian dan Pengembangan Tekstil',
                'jenis_kerja_sama' => 'Litbang',
                'nama_mitra' => 'Institut Teknologi Yogyakarta',
                'negara_mitra' => 'Indonesia',
                'kategori_mitra' => 'UNIVERSITY',
                'nama_pic' => 'Andi Setiawan',
                'jabatan_pic' => 'Direktur Utama',
                'email_pic' => 'andi@ity.ac.id',
                'telepon_pic' => '0274-123456',
                'periode_mulai' => '2022',
                'periode_selesai' => '2023',
                'status' => 'EXPIRED',
            ],
        ];

        foreach ($specificData as $data) {
            KerjaSama::create($data);
        }

        // Create additional random data
        KerjaSama::factory(14)->create();
    }
}
