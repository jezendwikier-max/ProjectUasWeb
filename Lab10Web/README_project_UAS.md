# Project UAS Pemrograman Web: Aplikasi Manajemen Artikel

| | |
|---|---|
| **Nama** | Jezen Dwiki Erlangga |
| **NIM** | 312510106 |
| **Kelas** | I252A |

**Video dokumentasi (YouTube):** _isi link_
**Demo aplikasi:** _isi link, atau hapus baris ini_

## Deskripsi

Aplikasi web sederhana untuk mengelola artikel, kategori, dan pengguna. Aplikasi ini dikembangkan dari praktikum PHP OOP dan Modular, menggunakan Routing App dengan `.htaccess`, sistem login dengan role **admin** dan **user**, serta tampilan responsive.

## Fitur

- Registrasi, login, dan logout
- Hak akses berdasarkan role (admin dan user)
- CRUD artikel, kategori, dan pengguna
- Pencarian artikel berdasarkan judul atau isi
- Filter artikel berdasarkan kategori dan status
- Pagination daftar artikel (5 data per halaman)
- Tampilan responsive dengan menu yang dapat dilipat di layar HP

## Teknologi

| Bagian | Teknologi |
|---|---|
| Bahasa | PHP (OOP), HTML, CSS, JavaScript |
| Database | MySQL / MariaDB (MySQLi, prepared statement) |
| Framework CSS | Bootstrap 5.3 (CDN, perlu koneksi internet) |
| Server | Apache (XAMPP) dengan `mod_rewrite` |

## Struktur Direktori

```
Lab10Web/
├── .htaccess          # aturan rewrite untuk routing
├── index.php          # front controller dan router
├── config.php         # konfigurasi database
├── database.sql       # struktur tabel dan data awal
├── api/               # artikel.php (REST API artikel)
├── assets/            # css/ dan js/
├── class/             # Database.php, Form.php, Auth.php
├── helpers/           # functions.php
├── module/
│   ├── admin/         # ringkasan pengguna
│   ├── artikel/       # CRUD, pencarian, filter, pagination
│   ├── auth/          # register, login, logout
│   ├── dashboard/
│   ├── kategori/      # CRUD kategori
│   ├── profil/
│   └── user/          # CRUD pengguna
└── template/          # header, sidebar (navbar), footer, 403, 404
```

## Penjelasan Program

### OOP dan Modular
- `Database` menangani koneksi dan seluruh query.
- `Form` membuat form input secara dinamis.
- `Auth` memeriksa status login dan role.
- Setiap fitur dipisah ke dalam folder di `module/`, sedangkan tata letak bersama ada di `template/`.

### Routing
`.htaccess` meneruskan permintaan yang bukan file atau folder ke `index.php`. Router membaca path (contoh `/artikel/index`), mencocokkannya dengan daftar route yang diizinkan, lalu memuat modul terkait. Route yang tidak terdaftar menampilkan halaman 404.

### Login dan Role
Password disimpan dalam bentuk hash (`password_hash`) dan diperiksa dengan `password_verify`. Pembatasan akses dilakukan di server.

| Fitur | Pengunjung | User | Admin |
|---|:-:|:-:|:-:|
| Lihat, cari, filter artikel | ✅ | ✅ | ✅ |
| Dashboard dan profil | - | ✅ | ✅ |
| Lihat kategori | - | ✅ | ✅ |
| Tambah, ubah, hapus artikel dan kategori | - | - | ✅ |
| Kelola pengguna | - | - | ✅ |

### Keamanan
Prepared statement, token CSRF pada form, escaping output, dan regenerasi session ID setelah login.

## Instalasi

1. Salin atau clone repository, lalu letakkan folder `Lab10Web` di `C:\xampp\htdocs\`.
2. Jalankan **Apache** dan **MySQL** dari XAMPP.
3. Buka phpMyAdmin, pilih **Import**, lalu pilih `database.sql`.
4. Sesuaikan `config.php` bila perlu (bawaan: host `localhost`, user `root`, password kosong, database `db_latihan`).
5. Buka `http://localhost/Lab10Web/`.

## Akun Aplikasi

| Role | Email | Password |
|---|---|---|
| Admin | `admin@example.com` | `admin123` |
| User | daftar melalui menu **Registrasi** | minimal 8 karakter |

## Daftar Route

| URL | Akses | Fungsi |
|---|---|---|
| `/artikel/index` | publik | Daftar, pencarian, filter, pagination |
| `/auth/register`, `/auth/login`, `/auth/logout` | publik | Autentikasi |
| `/dashboard/index`, `/profil/index` | login | Dashboard dan profil |
| `/kategori/index` | login | Daftar kategori |
| `/artikel/tambah`, `/ubah`, `/hapus` | admin | Kelola artikel |
| `/kategori/tambah`, `/ubah`, `/hapus` | admin | Kelola kategori |
| `/user/index`, `/tambah`, `/ubah`, `/hapus` | admin | Kelola pengguna |
| `/admin/kelola` | admin | Ringkasan pengguna |

## Screenshot

### 1. Autentikasi
**Registrasi**
![Registrasi](screenshots/01-registrasi.png)

**Login**
![Login](screenshots/02-login.png)

**Login gagal**
![Login gagal](screenshots/03-login-gagal.png)

**Dashboard**
![Dashboard](screenshots/04-dashboard.png)

**Profil**
![Profil](screenshots/05-profil.png)

**Logout**
![Logout](screenshots/06-logout.png)

### 2. Artikel
**Daftar artikel**
![Daftar artikel](screenshots/07-artikel.png)

**Tambah artikel**
![Tambah artikel](screenshots/08-artikel-tambah.png)

**Ubah artikel**
![Ubah artikel](screenshots/09-artikel-ubah.png)

**Hapus artikel**
![Hapus artikel](screenshots/10-artikel-hapus.png)

**Pencarian dan filter**
![Pencarian dan filter](screenshots/11-pencarian-filter.png)

**Pagination**
![Pagination](screenshots/12-pagination.png)

### 3. Kategori
**Daftar kategori**
![Daftar kategori](screenshots/13-kategori.png)

**Tambah kategori**
![Tambah kategori](screenshots/14-kategori-tambah.png)

**Ubah kategori**
![Ubah kategori](screenshots/15-kategori-ubah.png)

**Hapus kategori**
![Hapus kategori](screenshots/16-kategori-hapus.png)

### 4. Pengguna (Admin)
**Data pengguna**
![Data pengguna](screenshots/17-user.png)

**Tambah pengguna**
![Tambah pengguna](screenshots/18-user-tambah.png)

**Ubah pengguna**
![Ubah pengguna](screenshots/19-user-ubah.png)

**Hapus pengguna**
![Hapus pengguna](screenshots/20-user-hapus.png)

**Halaman Kelola (Admin)**
![Kelola admin](screenshots/21-admin-kelola.png)

### 5. Hak Akses dan Error
**Tampilan role user**
![Role user](screenshots/22-role-user.png)

**403 Akses ditolak**
![403](screenshots/23-403.png)

**404 Halaman tidak ditemukan**
![404](screenshots/24-404.png)

### 6. Tampilan Mobile
![Mobile](screenshots/25-mobile.png)
![Menu mobile](screenshots/26-mobile-menu.png)
