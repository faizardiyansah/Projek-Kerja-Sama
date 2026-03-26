import pandas as pd
import re
import os
import sys

# Fix encoding for Windows console
sys.stdout.reconfigure(encoding='utf-8', errors='replace')

# ============================================================
# Script: Konversi Excel data_kerjasama_bskji.xlsx ke SQL
# Output: data_kerjasama_bskji.sql
# ============================================================

EXCEL_FILE = r'E:\Projek Kerja sama\data_kerjasama_bskji.xlsx'
OUTPUT_SQL  = r'E:\Projek Kerja sama\database\data_kerjasama_bskji.sql'

# --- Baca Excel ---
print(f"[READ] Membaca file: {EXCEL_FILE}")
df = pd.read_excel(EXCEL_FILE)
print(f"   Total baris (raw): {len(df)}")

# --- Bersihkan data: buang baris yang semua kolom penting NaN ---
important_cols = ['Judul Perjanjian Kerjasama', 'Para Pihak', 'Ruang Lingkup']
df = df.dropna(subset=important_cols, how='all')
df = df.reset_index(drop=True)
print(f"   Total baris (setelah bersih): {len(df)}")

# --- Buat kolom Primary Key berurut: KS-0001, KS-0002, ... ---
df.insert(0, 'kode_kerjasama', [f'KS-{str(i+1).zfill(4)}' for i in range(len(df))])
print(f"   Primary Key: KS-0001 s/d KS-{str(len(df)).zfill(4)}")
print()

# --- Mapping nama kolom Excel -> nama kolom SQL (snake_case) ---
column_mapping = {
    'kode_kerjasama'                  : 'kode_kerjasama',
    'su'                              : 'nomor_urut',
    'Balai'                           : 'balai',
    'Judul Perjanjian Kerjasama'      : 'judul_perjanjian',
    'Para Pihak'                      : 'para_pihak',
    'Jenis Pihak'                     : 'jenis_pihak',
    'Ruang Lingkup'                   : 'ruang_lingkup',
    'Ruang Lingkup Umum'              : 'ruang_lingkup_umum',
    'coba Tanggal Penandatangan'      : 'tanggal_penandatangan_raw',
    'Tanggal Penandatangan'           : 'tanggal_penandatangan',
    'Durasi Perjanjian Kerjasama Asli' : 'durasi_asli',
    'Durasi Perjanjian Kerjasama'     : 'durasi_perjanjian',
    'Durasi Perjanjian Kerjasama Bulan': 'durasi_bulan',
    'Tanggal Akhir Kerjasama'         : 'tanggal_akhir',
    'Proses Pelaksanaan'              : 'proses_pelaksanaan',
    'Status Per 2021'                 : 'status',
    'Kendala'                         : 'kendala',
    'Link'                            : 'link',
}

df = df.rename(columns=column_mapping)

# --- Fungsi escape string untuk SQL ---
def sql_escape(val):
    if pd.isna(val) or val is None:
        return 'NULL'
    val = str(val).strip()
    if val == '' or val.lower() == 'nan':
        return 'NULL'
    # Escape single quotes
    val = val.replace("'", "''")
    return f"'{val}'"

def sql_number(val):
    if pd.isna(val) or val is None:
        return 'NULL'
    try:
        n = float(val)
        if n == int(n):
            return str(int(n))
        return str(n)
    except (ValueError, TypeError):
        return 'NULL'

def sql_date(val):
    if pd.isna(val) or val is None:
        return 'NULL'
    val_str = str(val).strip()
    if val_str == '' or val_str.lower() == 'nan' or val_str.lower() == 'nat':
        return 'NULL'
    # Coba parse tanggal
    try:
        dt = pd.to_datetime(val, errors='coerce')
        if pd.isna(dt):
            return sql_escape(val_str)  # Simpan sebagai string jika gagal parse
        return f"'{dt.strftime('%Y-%m-%d')}'"
    except:
        return sql_escape(val_str)

# --- Buat SQL ---
print(f"[BUILD] Membuat file SQL...")

sql_columns = list(column_mapping.values())

lines = []
lines.append("-- ============================================================")
lines.append("-- Data Kerjasama BSKJI")
lines.append(f"-- Total Records: {len(df)}")
lines.append(f"-- Generated at: {pd.Timestamp.now().strftime('%Y-%m-%d %H:%M:%S')}")
lines.append("-- ============================================================")
lines.append("")
lines.append("-- Drop table jika sudah ada")
lines.append("DROP TABLE IF EXISTS `kerja_sama`;")
lines.append("")
lines.append("-- Buat tabel")
lines.append("CREATE TABLE `kerja_sama` (")
lines.append("    `kode_kerjasama`          VARCHAR(10)   NOT NULL PRIMARY KEY,")
lines.append("    `nomor_urut`              INT           NULL,")
lines.append("    `balai`                   VARCHAR(255)  NULL,")
lines.append("    `judul_perjanjian`        TEXT          NULL,")
lines.append("    `para_pihak`              VARCHAR(255)  NULL,")
lines.append("    `jenis_pihak`             VARCHAR(100)  NULL,")
lines.append("    `ruang_lingkup`           VARCHAR(255)  NULL,")
lines.append("    `ruang_lingkup_umum`      VARCHAR(255)  NULL,")
lines.append("    `tanggal_penandatangan_raw` VARCHAR(255) NULL,")
lines.append("    `tanggal_penandatangan`   DATE          NULL,")
lines.append("    `durasi_asli`             VARCHAR(100)  NULL,")
lines.append("    `durasi_perjanjian`       VARCHAR(100)  NULL,")
lines.append("    `durasi_bulan`            INT           NULL,")
lines.append("    `tanggal_akhir`           DATE          NULL,")
lines.append("    `proses_pelaksanaan`      VARCHAR(255)  NULL,")
lines.append("    `status`                  VARCHAR(100)  NULL,")
lines.append("    `kendala`                 TEXT          NULL,")
lines.append("    `link`                    TEXT          NULL,")
lines.append("    `created_at`             TIMESTAMP     DEFAULT CURRENT_TIMESTAMP,")
lines.append("    `updated_at`             TIMESTAMP     DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP")
lines.append(") ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;")
lines.append("")
lines.append("")
lines.append("-- ============================================================")
lines.append("-- INSERT DATA")
lines.append("-- ============================================================")
lines.append("")

# --- Generate INSERT statements (batch per 50 rows) ---
batch_size = 50
insert_cols = [
    'kode_kerjasama', 'nomor_urut', 'balai', 'judul_perjanjian',
    'para_pihak', 'jenis_pihak', 'ruang_lingkup', 'ruang_lingkup_umum',
    'tanggal_penandatangan_raw', 'tanggal_penandatangan',
    'durasi_asli', 'durasi_perjanjian', 'durasi_bulan',
    'tanggal_akhir', 'proses_pelaksanaan', 'status', 'kendala', 'link'
]

col_names_str = ', '.join([f'`{c}`' for c in insert_cols])

for batch_start in range(0, len(df), batch_size):
    batch_end = min(batch_start + batch_size, len(df))
    batch = df.iloc[batch_start:batch_end]
    
    lines.append(f"INSERT INTO `kerja_sama` ({col_names_str}) VALUES")
    
    value_rows = []
    for idx, row in batch.iterrows():
        values = []
        for col in insert_cols:
            val = row[col]
            if col == 'kode_kerjasama':
                values.append(sql_escape(val))
            elif col in ('nomor_urut', 'durasi_bulan'):
                values.append(sql_number(val))
            elif col in ('tanggal_penandatangan', 'tanggal_akhir'):
                values.append(sql_date(val))
            else:
                values.append(sql_escape(val))
        
        value_rows.append(f"({', '.join(values)})")
    
    lines.append(',\n'.join(value_rows) + ';')
    lines.append("")

lines.append("")
lines.append("-- ============================================================")
lines.append(f"-- Selesai. Total {len(df)} records berhasil di-generate.")
lines.append("-- ============================================================")

# --- Tulis file SQL ---
os.makedirs(os.path.dirname(OUTPUT_SQL), exist_ok=True)
with open(OUTPUT_SQL, 'w', encoding='utf-8') as f:
    f.write('\n'.join(lines))

file_size = os.path.getsize(OUTPUT_SQL)
print(f"[DONE] File SQL berhasil dibuat: {OUTPUT_SQL}")
print(f"   Ukuran file: {file_size / 1024:.1f} KB")
print(f"   Total records: {len(df)}")
print(f"   Primary Key: kode_kerjasama (KS-0001 s/d KS-{str(len(df)).zfill(4)})")
print(f"")
print(f"[PREVIEW] Contoh kode:")
print(f"   {df['kode_kerjasama'].iloc[0]} | {df['balai'].iloc[0]} | {str(df['judul_perjanjian'].iloc[0])[:50]}...")
print(f"   {df['kode_kerjasama'].iloc[1]} | {df['balai'].iloc[1]} | {str(df['judul_perjanjian'].iloc[1])[:50]}...")
print(f"   {df['kode_kerjasama'].iloc[2]} | {df['balai'].iloc[2]} | {str(df['judul_perjanjian'].iloc[2])[:50]}...")
print(f"   ...")
print(f"   {df['kode_kerjasama'].iloc[-1]} | {df['balai'].iloc[-1]} | {str(df['judul_perjanjian'].iloc[-1])[:50]}")
