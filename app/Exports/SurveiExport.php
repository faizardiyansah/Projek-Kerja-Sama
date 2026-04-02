<?php

namespace App\Exports;

use App\Models\Survei;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class SurveiExport implements FromCollection, WithHeadings, WithMapping, ShouldAutoSize, WithStyles
{
    /**
    * @return \Illuminate\Support\Collection
    */
    public function collection()
    {
        return Survei::with('user')->get();
    }

    public function headings(): array
    {
        return [
            'Pilih Satker Anda',
            'Jenis kerja sama yang dilaksanakan pada Satker Anda:',
            'Sebutkan judul kerja sama:',
            'Sebutkan mitra kerja sama',
            'Tanggal mulai kerja sama',
            'Tanggal berakhir kerja sama',
            'uk mengunggah dokumen perjanjian kerja sama',
            'Kerja sama yang dilakukan sesuai dengan kebutuhan satker saudara/i',
            'Kerja sama yang dilakukan telah meningkatkan kompetensi SDM',
            'Kerja sama yang dilakukan telah meningkatkan produktivitas SDM',
            'Kerja sama yang dilakukan meningkatkan kualitas sarana/prasarana',
            'Kerja sama yang dilakukan telah meningkatkan kualitas pelayanan/output bagi masyarakat',
            'Kerja sama yang dilakukan meningkatkan kinerja satker anda',
            'Perwakilan dari pihak satker anda yang terlibat memiliki kompetensi yang sesuai',
            'Perwakilan dari mitra kerja sama yang terlibat memiliki kompetensi yang sesuai',
            'Pelaksanaan kerja sama sesuai dengan jadwal dan kegiatan yang disepakati',
            'Adanya komunikasi dan koordinasi yang baik dalam pelaksanaan kerja sama',
            'User Pengisi',
            'Waktu Submit'
        ];
    }

    /**
    * @var Survei $survei
    */
    public function map($survei): array
    {
        return [
            $survei->satker,
            $survei->jenis_kerjasama,
            $survei->judul_kerjasama,
            $survei->mitra_kerjasama,
            $survei->tanggal_mulai,
            $survei->tanggal_akhir,
            $survei->file_path ? url('storage/' . $survei->file_path) : '-',
            $survei->dampak_1,
            $survei->dampak_2,
            $survei->dampak_3,
            $survei->dampak_4,
            $survei->dampak_5,
            $survei->dampak_6,
            $survei->efektivitas_1,
            $survei->efektivitas_2,
            $survei->efektivitas_3,
            $survei->efektivitas_4,
            $survei->user->name ?? 'User dihapus',
            $survei->created_at->format('d/m/Y H:i')
        ];
    }

    public function styles(Worksheet $sheet)
    {
        return [
            1    => [
                'font' => ['bold' => true, 'color' => ['rgb' => '000000']],
                'fill' => [
                    'fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
                    'startColor' => ['rgb' => 'FFE599']
                ]
            ],
        ];
    }
}
