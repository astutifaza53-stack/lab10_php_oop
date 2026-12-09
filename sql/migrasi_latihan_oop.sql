-- Sudah Anda jalankan di phpMyAdmin (database latihan_oop). Jangan diulang.
ALTER TABLE users
  ADD COLUMN password_hash VARCHAR(255) NULL,
  ADD COLUMN role VARCHAR(20) NOT NULL DEFAULT 'user';

-- Menjadikan akun admin (setelah registrasi lewat form):
-- UPDATE users SET role = 'admin' WHERE email = 'EMAIL_ANDA';
