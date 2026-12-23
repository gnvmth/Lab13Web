-- Praktikum 12: skrip bantu pengujian API (opsional). Tidak ada perubahan skema.
USE latihan_oop;

-- Skenario 2 (GET saat tabel kosong): kosongkan artikel sementara, uji GET, lalu pulihkan data.
-- Cadangkan dulu:
--   CREATE TABLE artikel_backup AS SELECT * FROM artikel;
--   DELETE FROM artikel;
-- Setelah uji (GET harus mengembalikan {"success":true,"data":[]}), pulihkan:
--   INSERT INTO artikel SELECT * FROM artikel_backup;
--   DROP TABLE artikel_backup;

-- Bukti data tersimpan setelah POST / PUT / PATCH / DELETE:
SELECT id, judul, status, kategori_id, created_at FROM artikel ORDER BY id DESC;

-- Menjadikan akun admin (diperlukan untuk DELETE via API):
-- UPDATE users SET role = 'admin' WHERE email = 'emailkamu@example.com';
