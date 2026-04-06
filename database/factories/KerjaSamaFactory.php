<?php

namespace Database\Factories;

use App\Models\KerjaSama;
use Illuminate\Database\Eloquent\Factories\Factory;

class KerjaSamaFactory extends Factory
{
    protected $model = KerjaSama::class;

    public function definition(): array
    {
        $unitKerja = $this->faker->randomElement([
            'BBSPJI Selulosa',
            'BSPJI Ambon',
            'BSPJI Palembang',
            'BBSPJI Kimia, Farmasi dan Kemasan',
            'BBSPJI Kerajinan dan Batik',
            'BSPJI Bandar Lampung',
            'BSPJI Surabaya',
            'BSPJI Pontianak',
            'BSPJI Makassar',
            'BSPJI Medan',
        ]);

        $jenisKerjaSama = $this->faker->randomElement([
            'Sertifikasi',
            'Litbang',
            'Pengujian',
            'Kalibrasi',
            'Pelatihan',
            'Konsultasi',
        ]);

        $judulPerjanjian = $this->faker->randomElement([
            'Sertifikasi Produk Pengujian Tanda SNI',
            'Pembuatan Alat Penyulingan Minyak',
            'Pengembangan IPTEK Serta Peningkatan Mutu',
            'Pengujian Air Minum Dalam Kemasan',
            'Penelitian dan Pengembangan Teknologi',
            'Establishment of Measuring/Monitoring System',
            'Pengembangan Standar Mutu Produk Industri',
            'Kerjasama Pengujian Bahan Baku Industri',
            'Peningkatan Kapasitas Laboratorium',
            'Penelitian Bahan Kemasan Ramah Lingkungan',
        ]);

        $namaMitra = $this->faker->randomElement([
            'PT. Tjiwi Kimia',
            'UKM Bintang Seram Barat',
            'ITENAS',
            'CV. Anugrah',
            'Institut Teknologi Yogyakarta',
            'Aerosol Research and Technology Olus Co., Ltd (Art Plus)',
            'PT. Indofood Sukses Makmur',
            'Universitas Gadjah Mada',
            'PT. Semen Indonesia',
            'Korea Research Institute',
        ]);

        $negaraMitra = $this->faker->randomElement([
            'Indonesia',
            'South Korea',
            'Japan',
            'Germany',
            'Malaysia',
            'Thailand',
        ]);

        $kategoriMitra = $this->faker->randomElement(['INDUSTRY', 'UNIVERSITY', 'GOVERNMENT', 'OTHER']);

        $periodeStart = $this->faker->numberBetween(2019, 2024);
        $periodeEnd = $periodeStart + $this->faker->numberBetween(1, 5);

        $status = $periodeEnd <= 2025 ? 'EXPIRED' : $this->faker->randomElement(['ACTIVE', 'ACTIVE', 'ACTIVE', 'EXPIRED']);

        return [
            'unit_kerja' => $unitKerja,
            'judul_perjanjian' => $judulPerjanjian,
            'jenis_kerja_sama' => $jenisKerjaSama,
            'nama_mitra' => $namaMitra,
            'negara_mitra' => $negaraMitra,
            'kategori_mitra' => $kategoriMitra,
            'nama_pic' => $this->faker->name(),
            'jabatan_pic' => $this->faker->randomElement([
                'Manager Teknis',
                'Kepala Laboratorium',
                'Direktur Utama',
                'Koordinator Penelitian',
                'Kepala Bidang',
            ]),
            'email_pic' => $this->faker->email(),
            'telepon_pic' => $this->faker->phoneNumber(),
            'periode_mulai' => (string) $periodeStart,
            'periode_selesai' => (string) $periodeEnd,
            'status' => $status,
            'keterangan' => $this->faker->optional()->sentence(),
        ];
    }
}
