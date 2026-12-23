-- MIGRASI PRAKTIKUM 11 untuk database db_latihan yang SUDAH ADA (dari Lab9/Lab10).
USE db_latihan;

-- 1. Kolom autentikasi.
ALTER TABLE users
    ADD COLUMN password_hash VARCHAR(255) NOT NULL DEFAULT '' AFTER email,
    ADD COLUMN role VARCHAR(20) NOT NULL DEFAULT 'user' AFTER password_hash;

-- 2. Email harus unik.
ALTER TABLE users ADD UNIQUE KEY uq_users_email (email);

-- 3. Akun admin dari tabel admins (login lama Lab9/Lab10) dipindah ke users.
INSERT INTO users (nama, email, password_hash, role)
SELECT 'Administrator', 'admin@example.com', a.password_hash, 'admin'
FROM admins a
WHERE a.username = 'admin'
  AND NOT EXISTS (SELECT 1 FROM users WHERE email = 'admin@example.com');
