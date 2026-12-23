# Project UAS Pemrograman Web: Aplikasi Manajemen Artikel

| | |
|---|---|
| **Nama** | Jezen Dwiki Erlangga |
| **NIM** | 312510106 |
| **Kelas** | I252A |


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
<img width="1920" height="1080" alt="Screenshot (429)" src="https://github.com/user-attachments/assets/3cba0f6b-f919-4040-8d94-b31c396e519f" />


**Login**
<img width="1920" height="1080" alt="Screenshot (400)" src="https://github.com/user-attachments/assets/e4241386-4e1f-4715-8d6b-cd05e1683b5d" />


**Login gagal**
<img width="1920" height="1080" alt="Screenshot (401)" src="https://github.com/user-attachments/assets/755b22d9-43ed-431d-9a17-613eafa01903" />


**Dashboard**
<img width="1920" height="1080" alt="Screenshot (402)" src="https://github.com/user-attachments/assets/8aa4c169-e979-428d-89ca-65a3ce33e810" />


**Profil**
<img width="1920" height="1080" alt="Screenshot (403)" src="https://github.com/user-attachments/assets/f6d4bae9-65ea-4d8b-bf02-e083d8555d0f" />


**Logout**
<img width="1920" height="1080" alt="Screenshot (404)" src="https://github.com/user-attachments/assets/9bf11f24-8353-4edf-afb4-52d4b2f8d89b" />


### 2. Artikel
**Daftar artikel**
<img width="1920" height="1080" alt="Screenshot (405)" src="https://github.com/user-attachments/assets/7f275cb1-b60f-4a5d-acea-5ed14ea1aa1a" />


**Tambah artikel**
<img width="1920" height="1080" alt="Screenshot (408)" src="https://github.com/user-attachments/assets/a35a76ed-e103-420e-be55-e3aa2ee686e9" />


**Ubah artikel**
<img width="1920" height="1080" alt="Screenshot (410)" src="https://github.com/user-attachments/assets/76f84fb5-8bf8-44ab-9e65-fb64198588e2" />


**Hapus artikel**
<img width="1920" height="1080" alt="Screenshot (412)" src="https://github.com/user-attachments/assets/e9e3f7de-745a-4c57-8d12-fbd6f9b5686b" />


**Pencarian dan filter**
<img width="1920" height="1080" alt="Screenshot (413)" src="https://github.com/user-attachments/assets/c9e4591f-50c8-480c-9605-356be428e650" />


**Pagination**
<img width="1920" height="1080" alt="Screenshot (414)" src="https://github.com/user-attachments/assets/999f4bd5-327a-43bb-bbc6-130c9a718bda" />


### 3. Kategori
**Daftar kategori**
<img width="1920" height="1080" alt="Screenshot (415)" src="https://github.com/user-attachments/assets/ba1e6ee6-2e7f-4bec-963f-5d09d5ea62f0" />


**Tambah kategori**
<img width="1920" height="1080" alt="Screenshot (416)" src="https://github.com/user-attachments/assets/6a877042-8a80-430b-bb48-afd459a27362" />


**Ubah kategori**
<img width="1920" height="1080" alt="Screenshot (417)" src="https://github.com/user-attachments/assets/cb70f6e0-5693-4550-aaad-83be71c3c1c9" />


**Hapus kategori**
<img width="1920" height="1080" alt="Screenshot (418)" src="https://github.com/user-attachments/assets/4a1ed290-a34e-49e1-9e38-ac065e8f7f67" />


### 4. Pengguna (Admin)
**Data pengguna**
<img width="1920" height="1080" alt="Screenshot (419)" src="https://github.com/user-attachments/assets/d17aeee1-51b8-4e21-bdea-70fdccf4d66b" />


**Tambah pengguna**
<img width="1920" height="1080" alt="Screenshot (420)" src="https://github.com/user-attachments/assets/17d17ea5-6685-4dc4-87b5-5d79a984d183" />


**Ubah pengguna**
<img width="1920" height="1080" alt="Screenshot (421)" src="https://github.com/user-attachments/assets/7eb1b1c2-5525-432d-99a7-70c082857f43" />


**Hapus pengguna**
<img width="1920" height="1080" alt="Screenshot (422)" src="https://github.com/user-attachments/assets/7191ddca-b39b-4646-816b-d011c67ea4a9" />


**Halaman Kelola (Admin)**
<img width="1920" height="1080" alt="Screenshot (423)" src="https://github.com/user-attachments/assets/5323cb30-b3f9-4863-9016-03dcf0551faf" />


### 5. Hak Akses dan Error
**Tampilan role user**
<img width="1920" height="1080" alt="Screenshot (424)" src="https://github.com/user-attachments/assets/e1b62754-4486-4826-8567-11f9b2fa8770" />


**403 Akses ditolak**
<img width="1920" height="1080" alt="Screenshot (425)" src="https://github.com/user-attachments/assets/1e1079a4-f1f3-4641-9674-d00bb3793be7" />


**404 Halaman tidak ditemukan**
<img width="1920" height="1080" alt="Screenshot (426)" src="https://github.com/user-attachments/assets/c3ccfe83-09f2-4ccc-b620-b7b656840cfb" />


### 6. Tampilan Mobile
<img width="1920" height="1080" alt="Screenshot (427)" src="https://github.com/user-attachments/assets/044fdc71-7daa-4474-bd26-f40010d54b08" />

<img width="1920" height="1080" alt="Screenshot (428)" src="https://github.com/user-attachments/assets/4b5d385a-75b7-44cc-9baf-49ac98bbed70" />

