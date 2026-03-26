---
description: Cara menjalankan proyek Laravel dan Vite secara bersamaan
---

Ikuti langkah-langkah di bawah ini untuk merunning proyek agar tampilan selalu benar (CSS termuat):

1. Pastikan database MySQL (XAMPP/Laragon) sudah aktif.
// turbo
2. Jalankan perintah berikut di terminal untuk memulai server backend dan frontend sekaligus:
```powershell
npm run start-all
```
3. Buka browser di [http://127.0.0.1:8000](http://127.0.0.1:8000).

*Catatan: Perintah ini menggunakan 'concurrently' untuk menjalankan 'serve' dan 'vite' di satu jendela terminal.*
