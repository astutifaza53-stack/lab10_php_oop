# Praktikum 11 - Autentikasi dan Manajemen Sesi PHP

Nama: Astuti | NIM: 312510320 | Kelas: I252A

Melanjutkan project Praktikum 10 (`lab10_php_oop`, database `latihan_oop`).

## Struktur
class/ (Database, Form, Auth, Crud), module/ (artikel, kategori, auth, dashboard, profil, admin), template/ (header, sidebar, footer), index.php (front controller + routing whitelist), config.php, .htaccess.

## Skema users
id (PK), nama, email (UNIQUE), password_hash VARCHAR(255), role VARCHAR(20) default 'user'.

## Route
| Route | Akses |
|---|---|
| /artikel/index, /kategori/index | Publik |
| /artikel/tambah, ubah, hapus; /kategori/tambah, ubah, hapus | Login |
| /auth/register, /auth/login, /auth/logout | Publik |
| /dashboard/index, /profil/index | Login |
| /admin/kelola | Role admin |
| lainnya | 404 |

## Akun uji
Daftar lewat /auth/register (password tidak dicantumkan). Untuk admin:
`UPDATE users SET role='admin' WHERE email='EMAIL_ANDA';`

## Menjalankan
1. Jalankan Apache dan MySQL di XAMPP (Apache memakai port 8080).
2. Pastikan DB `latihan_oop` sudah dimigrasi (sql/migrasi_latihan_oop.sql).
3. Buka http://localhost:8080/lab10_php_oop/

## Kendala dan solusi
1. Port 80 dipakai proses lain: Apache dipindah ke port 8080, akses lewat localhost:8080.
2. Headers already sent saat redirect: ditambahkan ob_start() di index.php.
