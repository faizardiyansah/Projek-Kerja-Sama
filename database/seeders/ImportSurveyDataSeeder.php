<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Survei;
use App\Models\User;
use Illuminate\Support\Facades\File;
use Carbon\Carbon;

class ImportSurveyDataSeeder extends Seeder
{
    public function run(): void
    {
        $sqlPath = base_path('data_indeks.sql');
        if (!File::exists($sqlPath)) {
            $this->command->error('File data_indeks.sql not found!');
            return;
        }

        $admin = User::where('role', 'admin')->first();
        if (!$admin) {
            $this->command->error('No admin user found to assign surveys!');
            return;
        }

        $lines = file($sqlPath);
        $count = 0;

        foreach ($lines as $index => $line) {
            if (empty(trim($line))) continue;

            if (preg_match('/VALUES \((.*)\);/i', $line, $matches)) {
                $valuesString = $matches[1];
                $values = $this->parseSqlValues($valuesString);

                if (count($values) >= 18) {
                    try {
                        Survei::create([
                            'user_id' => $admin->id,
                            'satker' => $values[1],
                            'jenis_kerjasama' => $values[2],
                            'judul_kerjasama' => $values[3],
                            'mitra_kerjasama' => $values[4],
                            'tanggal_mulai' => $this->parseDate($values[5]),
                            'tanggal_akhir' => $this->parseDate($values[6]),
                            'file_path' => $values[7],
                            'dampak_1' => (int)$values[8],
                            'dampak_2' => (int)$values[9],
                            'dampak_3' => (int)$values[10],
                            'dampak_4' => (int)$values[11],
                            'dampak_5' => (int)$values[12],
                            'dampak_6' => (int)$values[13],
                            'efektivitas_1' => (int)$values[14],
                            'efektivitas_2' => (int)$values[15],
                            'efektivitas_3' => (int)$values[16],
                            'efektivitas_4' => (int)$values[17],
                            'status' => 'approved',
                            'created_at' => $this->parseDate($values[0]),
                            'updated_at' => $this->parseDate($values[0]),
                        ]);
                        $count++;
                    } catch (\Exception $e) {
                        $this->command->error("Error at line $index: " . $e->getMessage());
                    }
                }
            }
        }

        $this->command->info("Successfully imported $count surveys.");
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
                $result[] = trim($current, " '");
                $current = '';
            } else {
                $current .= $char;
            }
        }
        $result[] = trim($current, " '");
        return $result;
    }

    private function parseDate($str) {
        try {
            $str = trim($str, "'");
            if ($str === 'NULL' || empty($str)) return null;
            return Carbon::parse($str);
        } catch (\Exception $e) {
            return null;
        }
    }
}
