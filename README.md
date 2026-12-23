# Lab13Web — Praktikum 13: Testing, Debugging, Performa, dan Usability

| | |
|---|---|
| Nama | Gina Mutmainah |
| NIM | 312510490 |
| Kelas | I252A |
| Mata Kuliah | Pemrograman Web |
| Dosen Pengampu | Agung Nugroho, S.Kom., M.Kom. |
| Program Studi | Teknik Informatika, Universitas Pelita Bangsa |

Lanjutan project Lab10Web (Praktikum 10–12): CRUD artikel dan kategori, login dengan role, dan REST API.

## Perubahan pada Praktikum 13
- Pagination (10 data per halaman) dan pencarian judul dengan Fetch API dan debounce 350 ms.
- Menghapus artikel lewat web sekarang khusus admin, sama seperti API.
- Tombol Tambah, Ubah, dan Hapus disesuaikan dengan status login dan role.
- Tata letak layar sempit diperbaiki.

| File | Status |
|---|---|
| `api/artikel-list.php` | Baru |
| `assets/js/artikel-list.js` | Baru |
| `module/artikel/index.php` | Diubah |
| `index.php` | Diubah |
| `assets/style.css` | Diubah |

## Cara Menjalankan (XAMPP)
1. Salin folder `lab10_php_oop` ke `C:\xampp\htdocs\`. Jangan ganti nama folder, atau sesuaikan `RewriteBase` di `.htaccess`.
2. Jalankan Apache dan MySQL.
3. Database sama dengan Praktikum 12. Jika belum ada, import `sql/database.sql` lewat phpMyAdmin. **Perhatian:** file ini menghapus tabel `users`, `kategori`, dan `artikel` yang sudah ada.
4. Cek koneksi database di `config.php`.
5. Buka `http://localhost/lab10_php_oop/`.
6. Registrasi akun. Untuk admin, jalankan lalu login ulang:

```sql
UPDATE users SET role = 'admin' WHERE email = 'emailkamu@example.com';
```

## Endpoint Daftar Artikel
`GET /api/artikel-list.php?q=kata&page=1` (publik)

Respons berisi `success`, `data`, dan `pagination` (`current_page`, `per_page`, `total`, `total_pages`). Nomor halaman di luar rentang dibatasi ke halaman terakhir. Karakter `%` dan `_` dicari sebagai teks biasa. Endpoint API Praktikum 12 (`api/artikel.php`) tetap ada.

## Ringkasan Pengujian
Diuji dengan bantuan asisten AI di Ubuntu, Apache 2.4, PHP 8.3, MariaDB 10.11.

| Pengujian | Hasil |
|---|---|
| 13 test case | Awal 11 PASS, 2 FAIL; keduanya PASS setelah diperbaiki |
| 11 skenario pagination dan pencarian | PASS |
| Elemen DOM daftar (203 artikel) | 2665 menjadi 115; transfer dan LCP sedikit naik |
| Usability | Belum diuji responden manusia; hanya penelusuran oleh AI |

## Screenshot
Diambil di lingkungan uji asisten AI.

### Login valid
![Login valid](screenshots/tc01.png)

### Password salah
![Password salah](screenshots/tc02.png)

### Akses dashboard tanpa login
![Akses dashboard tanpa login](screenshots/tc03.png)

### Tombol Back setelah logout
![Tombol Back setelah logout](screenshots/tc04.png)

### Validasi form kosong
![Validasi form kosong](screenshots/tc05.png)

### Tambah artikel
![Tambah artikel](screenshots/tc06.png)

### Ubah artikel
![Ubah artikel](screenshots/tc07.png)

### Hapus artikel
![Hapus artikel](screenshots/tc08.png)

### API berhasil (200)
![API berhasil (200)](screenshots/tc09.png)

### API data tidak ditemukan (404)
![API data tidak ditemukan (404)](screenshots/tc10.png)

### API ID tidak valid (400)
![API ID tidak valid (400)](screenshots/tc10b.png)

### Sebelum perbaikan: akun user bisa menghapus
![Sebelum perbaikan: akun user bisa menghapus](screenshots/tc11_before.png)

### Sesudah perbaikan: tombol Hapus hilang untuk akun user
![Sesudah perbaikan: tombol Hapus hilang untuk akun user](screenshots/tc11_after.png)

### Sebelum perbaikan: tamu melihat tombol aksi
![Sebelum perbaikan: tamu melihat tombol aksi](screenshots/tc13_before.png)

### Sesudah perbaikan: tamu tanpa tombol aksi
![Sesudah perbaikan: tamu tanpa tombol aksi](screenshots/tc13_after.png)

### AJ-01 Halaman pertama
![AJ-01 Halaman pertama](screenshots/aj01.png)

### AJ-02 Halaman berikutnya
![AJ-02 Halaman berikutnya](screenshots/aj02.png)

### AJ-03 Halaman sebelumnya
![AJ-03 Halaman sebelumnya](screenshots/aj03.png)

### AJ-04 Pencarian cocok
![AJ-04 Pencarian cocok](screenshots/aj04.png)

### AJ-05 Pencarian tidak cocok
![AJ-05 Pencarian tidak cocok](screenshots/aj05.png)

### AJ-06 Cari dari halaman akhir
![AJ-06 Cari dari halaman akhir](screenshots/aj06.png)

### AJ-07 Pencarian dikosongkan
![AJ-07 Pencarian dikosongkan](screenshots/aj07.png)

### AJ-08 Request gagal
![AJ-08 Request gagal](screenshots/aj08.png)

### AJ-09 Karakter wildcard
![AJ-09 Karakter wildcard](screenshots/aj09.png)

### AJ-10 Halaman di luar rentang
![AJ-10 Halaman di luar rentang](screenshots/aj10.png)

### AJ-11 Tag HTML tampil sebagai teks
![AJ-11 Tag HTML tampil sebagai teks](screenshots/aj11.png)

### Tab Network: request Fetch
![Tab Network: request Fetch](screenshots/net2.png)

### Tab Network: respons JSON
![Tab Network: respons JSON](screenshots/net3.png)

### Daftar sebelum optimasi
![Daftar sebelum optimasi](screenshots/perf_before_daftar.png)

### Daftar sesudah optimasi
![Daftar sesudah optimasi](screenshots/perf_after_daftar.png)

### Layar 390 px sebelum perbaikan
<img src="screenshots/mobile_before.png" alt="Layar 390 px sebelum perbaikan" width="300">

### Layar 390 px sesudah perbaikan
<img src="screenshots/mobile_after.png" alt="Layar 390 px sesudah perbaikan" width="300">

## Keterbatasan
- Kategori masih bisa diubah dan dihapus oleh semua pengguna yang login (temuan dari kode, belum diuji).
- Artikel draft masih terlihat publik.
