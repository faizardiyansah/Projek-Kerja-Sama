<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\KerjaSama;
use Illuminate\Support\Facades\File;

class ImportKerjaSamaSeeder extends Seeder
{
    public function run(): void
    {
        $sqlPath = database_path('data_kerjasama_bskji.sql');
        if (!File::exists($sqlPath)) {
            $this->command->error('File data_kerjasama_bskji.sql not found!');
            return;
        }

        $lines = file($sqlPath);
        $count = 0;
        
        foreach ($lines as $line) {
            $line = trim($line);
            if (empty($line) || !str_starts_with($line, "('")) continue;

            $valuesString = rtrim($line, ',;');
            $valuesString = substr($valuesString, 1, -1);
            
            $values = $this->parseSqlValues($valuesString);
            
            if (count($values) >= 18) {
                try {
                    KerjaSama::create([
                        'kode_kerjasama' => $values[0],
                        'nomor_urut' => $values[1] !== null ? (int)$values[1] : null,
                        'balai' => $values[2],
                        'judul_perjanjian' => $values[3],
                        'para_pihak' => $values[4],
                        'jenis_pihak' => $values[5],
                        'ruang_lingkup' => $values[6],
                        'ruang_lingkup_umum' => $values[7],
                        'tanggal_penandatangan_raw' => $values[8],
                        'tanggal_penandatangan' => $this->parseDate($values[9]),
                        'durasi_asli' => $values[10],
                        'durasi_perjanjian' => $values[11],
                        'durasi_bulan' => $values[12] !== null ? (int)$values[12] : null,
                        'tanggal_akhir' => $this->parseDate($values[13]),
                        'proses_pelaksanaan' => $values[14],
                        'status' => strtoupper($values[15] ?: 'DRAFT'),
                        'kendala' => $values[16],
                        'link' => $values[17],
                    ]);
                    $count++;
                } catch (\Exception $e) {
                    $this->command->error("Line failed ({$values[0]}): " . $e->getMessage());
                }
            }
        }

        $this->command->info("Successfully imported $count records to kerja_sama table.");
    }

    private function parseSqlValues($str) {
        $result = [];
        $current = '';
        $inString = false;
        
        for ($i = 0; $i < strlen($str); $i++) {
            $char = $str[$i];
            if ($char === "'" && ($i === 0 || $str[$i-1] !== "\\")) {
                $inString = !$inString;
            } elseif ($char === "," && !$inString) {
                $val = trim($current, " '");
                $result[] = ($val === 'NULL') ? null : $val;
                $current = '';
            } else {
                $current .= $char;
            }
        }
        $val = trim($current, " '");
        $result[] = ($val === 'NULL') ? null : $val;
        return $result;
    }

    private function parseDate($val) {
        if (!$val || $val === 'NULL' || $val === '#VALUE!') return null;
        try {
            return \Carbon\Carbon::parse($val)->format('Y-m-d');
        } catch (\Exception $e) {
            return null;
        }
    }
}
