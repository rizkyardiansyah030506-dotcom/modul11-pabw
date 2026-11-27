# SiPustaka API (707012500040)

REST API perpustakaan kampus: buku, peminjaman, login token Sanctum, validasi, dan upload sampul.

## Cara menjalankan (Laragon)
1. Ekstrak ke `C:\laragon\www`.
2. Klik **Start All** di Laragon, lalu buka **Terminal** Laragon.
3. Jalankan:
   ```
   cd C:\laragon\www\sipustaka_api_707012500040
   PASANG.bat
   ```
   Jika ditanya membuat database `db_sipustaka`, pilih **Yes**.
4. Import `postman/SiPustaka.postman_collection.json` ke Postman.
5. Pilih file `cover` dari `contoh-file`: request 13 `sampul1.jpg`, 14 `terlalu_besar.jpg`, 15 `format_salah.txt`, 22 `sampul2.png`.
6. Kirim request 01 sampai 40 secara berurutan.

Menjalankan lagi di lain waktu: `php artisan serve`.
Mengulang pengujian dari awal (data terhapus): `php artisan migrate:fresh`.
"# modul11-pabw" 
