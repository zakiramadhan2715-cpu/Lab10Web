-- Migrasi Praktikum 11: tabel users dari Praktikum 10 (id, nama, email) -> + password_hash, role
-- Jalankan di phpMyAdmin (pilih database latihan_oop dulu) SATU KALI.

-- Tabel masih KOSONG: cukup dua baris ini.
ALTER TABLE users
    ADD COLUMN password_hash VARCHAR(255) NOT NULL,
    ADD COLUMN role VARCHAR(20) NOT NULL DEFAULT 'user';

-- Tabel SUDAH BERISI data: gunakan langkah bertahap berikut (ganti blok di atas).
-- 1) ALTER TABLE users
--        ADD COLUMN password_hash VARCHAR(255) NULL,
--        ADD COLUMN role VARCHAR(20) NOT NULL DEFAULT 'user';
-- 2) Isi hash untuk akun lama. Jangan isi password teks biasa. Buat hash lewat PHP:
--        php -r "echo password_hash('PasswordBaru123', PASSWORD_DEFAULT);"
--    lalu: UPDATE users SET password_hash = '<hash>' WHERE password_hash IS NULL;
-- 3) ALTER TABLE users MODIFY password_hash VARCHAR(255) NOT NULL;

-- Pastikan email unik (lewati jika sudah ada indeks UNIQUE dari Praktikum 10):
-- ALTER TABLE users ADD UNIQUE KEY uq_users_email (email);

-- Menjadikan akun tertentu admin (setelah akun itu mendaftar):
-- UPDATE users SET role = 'admin' WHERE email = 'admin@example.com';
