-- Praktikum 11: migrasi tabel users pada database latihan_oop yang SUDAH berisi data.
-- (Install baru? Cukup import sql/database.sql, tidak perlu file ini.)
USE latihan_oop;

-- 1. Tambah password_hash (boleh NULL dulu karena sudah ada baris lama)
ALTER TABLE users ADD COLUMN password_hash VARCHAR(255) NULL;

-- 2. Akun lama diberi nilai '!' (bukan hash valid -> tidak bisa login, bukan plain text)
UPDATE users SET password_hash = '!' WHERE password_hash IS NULL;

-- 3. Ubah menjadi NOT NULL
ALTER TABLE users MODIFY password_hash VARCHAR(255) NOT NULL;

-- 4. Tambah role. Email sudah UNIQUE dari Praktikum 10.
ALTER TABLE users ADD COLUMN role VARCHAR(20) NOT NULL DEFAULT 'user';

-- 5. Setelah registrasi akun sendiri lewat /auth/register, jadikan admin:
-- UPDATE users SET role = 'admin' WHERE email = 'emailkamu@example.com';
