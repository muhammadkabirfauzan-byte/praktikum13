-- Jalankan sekali pada database lab10web yang sudah dibuat di Praktikum 10.
USE lab10web;

-- Tambahkan kolom autentikasi. password_hash dibuat nullable sementara
-- agar data users lama tidak menyebabkan proses ALTER gagal.
ALTER TABLE users
    ADD COLUMN password_hash VARCHAR(255) NULL,
    ADD COLUMN role VARCHAR(20) NOT NULL DEFAULT 'user';

-- Akun lama yang belum memiliki password hash tidak dapat login.
-- Buat akun baru melalui halaman Registrasi Praktikum 11.
-- Setelah akun lama ditangani/dihapus sesuai kebutuhan, kolom dapat diwajibkan:
-- ALTER TABLE users MODIFY password_hash VARCHAR(255) NOT NULL;
