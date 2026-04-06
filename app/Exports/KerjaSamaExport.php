<?php

namespace App\Exports;

use App\Models\KerjaSama;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class KerjaSamaExport implements FromCollection, WithHeadings, WithMapping, WithStyles, ShouldAutoSize
{
    public function collection()
    {
        return KerjaSama::orderBy('kode_kerjasama')->get();
    }

    public function headings(): array
    {
        return [
            'Kode',
            'No',
            'Balai',
            'Judul Perjanjian',
            'Para Pihak',
            'Jenis Pihak',
            'Ruang Lingkup',
            'Ruang Lingkup Umum',
            'Tanggal Penandatangan',
            'Durasi',
            'Durasi (Bulan)',
            'Tanggal Akhir',
            'Proses Pelaksanaan',
            'Status',
            'Kendala',
            'Link',
        ];
    }

    public function map($kerjaSama): array
    {
        return [
            $kerjaSama->kode_kerjasama,
            $kerjaSama->nomor_urut,
            $kerjaSama->balai,
            $kerjaSama->judul_perjanjian,
            $kerjaSama->para_pihak,
            $kerjaSama->jenis_pihak,
            $kerjaSama->ruang_lingkup,
            $kerjaSama->ruang_lingkup_umum,
            $kerjaSama->tanggal_penandatangan ? $kerjaSama->tanggal_penandatangan->format('d/m/Y') : '',
            $kerjaSama->durasi_perjanjian,
            $kerjaSama->durasi_bulan,
            $kerjaSama->tanggal_akhir ? $kerjaSama->tanggal_akhir->format('d/m/Y') : '',
            $kerjaSama->proses_pelaksanaan,
            $kerjaSama->status,
            $kerjaSama->kendala,
            $kerjaSama->link,
        ];
    }

    public function styles(Worksheet $sheet)
    {
        return [
            1 => [
                'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
                'fill' => [
                    'fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
                    'startColor' => ['rgb' => '1E3A5F'],
                ],
            ],
        ];
    }
}
