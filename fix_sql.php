<?php
$inputFile = 'data_indeks.sql';
$outputFile = 'data_indeks_fixed.sql';

if (!file_exists($inputFile)) { die("Error: $inputFile not found.\n"); }
$content = file_get_contents($inputFile);
$lines = explode("\n", $content);

$allData = [];
$maxCols = 0;

// Versi 4.0: Karakter per Karakter Scanner (Ultra Robust)
function parseSqlValues($str) {
    $values = [];
    $current = '';
    $inQuote = false;
    $len = strlen($str);
    
    for ($i = 0; $i < $len; $i++) {
        $char = $str[$i];
        if ($char === "'" && ($i === 0 || $str[$i-1] !== "\\")) {
            // Check for escaped quote ''
            if ($inQuote && isset($str[$i+1]) && $str[$i+1] === "'") {
                $current .= "'";
                $i++;
            } else {
                $inQuote = !$inQuote;
            }
            $current .= "'";
        } elseif ($char === "," && !$inQuote) {
            $values[] = trim($current);
            $current = '';
        } else {
            $current .= $char;
        }
    }
    $values[] = trim($current);
    return $values;
}

foreach ($lines as $line) {
    if (strpos($line, 'VALUES') === false) continue;
    if (preg_match('/VALUES \((.*)\);/', $line, $matches)) {
        $vals = parseSqlValues($matches[1]);
        
        $fixedVals = array_map(function($v) {
            $v = trim($v);
            if ($v === '' || $v === 'NULL') return 'NULL';
            // Quote dates if not quoted
            if (preg_match('/^\d{4}/', $v) && $v[0] !== "'") return "'$v'";
            return $v;
        }, $vals);
        
        $allData[] = $fixedVals;
        $maxCols = max($maxCols, count($fixedVals));
    }
}

// Map real column names if possible, else generic
$finalColumns = [];
for ($i = 1; $i <= $maxCols; $i++) $finalColumns[] = "kolom_" . $i;

$mapNames = ['timestamp', 'satker', 'jenis', 'judul', 'mitra', 'tgl_mulai', 'tgl_akhir', 'link'];
foreach ($mapNames as $idx => $name) if (isset($finalColumns[$idx])) $finalColumns[$idx] = $name;

$createTable = "DROP TABLE IF EXISTS `data_indeks`;\nCREATE TABLE `data_indeks` (\n    `id` int(11) NOT NULL AUTO_INCREMENT,\n    ";
$createTable .= implode(" text DEFAULT NULL,\n    ", array_map(fn($c) => "`$c`", $finalColumns)) . " text DEFAULT NULL,\n    PRIMARY KEY (`id`)\n) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;\n\n";

$insertLines = [];
foreach ($allData as $row) {
    while (count($row) < $maxCols) $row[] = 'NULL';
    $row = array_slice($row, 0, $maxCols);
    $insertLines[] = "INSERT INTO data_indeks (`" . implode("`, `", $finalColumns) . "`) VALUES (" . implode(", ", $row) . ");";
}

file_put_contents($outputFile, $createTable . implode("\n", $insertLines));
echo "========================================\n";
echo "SUCCESS: PROCESSED " . count($allData) . " ROWS\n";
echo "TOTAL COLUMNS DETECTED: $maxCols\n";
echo "========================================\n";
