# Lab10Web: PHP OOP dan Framework Modular

- Nama : Jezen Dwiki Erlangga
- NIM  : 312510106
- Kelas: I252A

## Deskripsi
Pengembangan project CRUD pengguna + login dari [Lab9Web](https://github.com/jezendwikier-max/Lab9Web),
ditambah CRUD Artikel dan Kategori (pengayaan), dengan class library (Form, Database), struktur modular,
front controller, routing whitelist, dan URL rewrite. Disertai latihan OOP dari modul.

**Praktikum 11** menambahkan autentikasi dan manajemen sesi (registrasi, login, logout, session, hak akses
role) di atas project yang sama: class `Auth`, modul `auth`, `dashboard`, `profil`, `admin`.

## Kebutuhan Perangkat
PHP 7.4+ (disarankan 8.x, ekstensi mysqli dengan mysqlnd), Apache (XAMPP/Laragon),
MySQL/MariaDB, browser, Visual Studio Code.

## Instalasi
1. Buat filder `lab10_php_oop` di `htdocs` (XAMPP) atau `www` (Laragon).
2. Jalankan Apache dan MySQL.
3. Buka phpMyAdmin, menu **Import**:
   - database baru: pilih `database.sql`;
   - `db_latihan` sudah ada (dari Lab9/Lab10): pilih `migrasi_praktikum11.sql` (cukup sekali).
4. Buka `http://localhost/lab10_php_oop/`. Login akun contoh: `admin@example.com` / `admin123`
   (password contoh, ganti setelah login pertama). Pengguna lain dapat mendaftar di `/auth/register`.

## Konfigurasi Database
Atur `config.php`: host `localhost`, username `root`, password kosong (default XAMPP), db `db_latihan`.
Jika nama folder berbeda, ubah `RewriteBase` di `.htaccess`.

## Struktur Folder
```
lab10_php_oop/
├── .htaccess, config.php, index.php
├── database.sql, migrasi_praktikum11.sql
├── class/        Database.php, Form.php, Auth.php [P11]
├── helpers/      functions.php
├── module/
│   ├── auth/       register.php, login.php, logout.php [P11]
│   ├── dashboard/  index.php [P11]
│   ├── profil/     index.php [P11]
│   ├── admin/      kelola.php [P11]
│   ├── user/       index, tambah, ubah, hapus, _form (khusus admin)
│   ├── artikel/    index, tambah, ubah, hapus, _form
│   └── kategori/   index, tambah, ubah, hapus, _form
├── template/     header, sidebar, footer, 404, 403
├── assets/       css/, js/
├── latihan/      latihan1, latihan2, latihan3, pengayaan Produk
└── mobil.php, form_input.php, test_koneksi.php, tambah_user.php
```

## Daftar Route
| URL | Akses | Fungsi |
|---|---|---|
| / atau /artikel/index | publik | Daftar artikel (tombol aksi hanya tampil jika login) |
| /auth/register | publik | Registrasi (role selalu `user`) |
| /auth/login | publik | Login |
| /auth/logout | publik | Logout |
| /dashboard/index | login | Dashboard |
| /profil/index | login | Profil dari session |
| /artikel/tambah, /artikel/ubah?id=1, /artikel/hapus (POST) | login | CRUD artikel |
| /kategori/index, /tambah, /ubah?id=1, /hapus (POST) | login | CRUD kategori |
| /admin/kelola | admin | Ringkasan pengguna |
| /user/index, /tambah, /ubah?id=1, /hapus (POST) | admin | CRUD pengguna dan role |
| lainnya | - | 404 |

Pengguna login dengan role `user` yang membuka route admin mendapat **403**. File latihan (`mobil.php`,
`form_input.php`, dll.) dapat dibuka tanpa login; `tambah_user.php` dan `latihan3_database.php` menulis ke
database, jadi gunakan hanya di lokal. Akun yang dibuat `tambah_user.php` tidak punya password sehingga tidak bisa login.

## Perubahan dari Lab9
| Lab9 | Lab10 |
|---|---|
| PDO di config/database.php | class Database (MySQLi, prepared statement) + config.php |
| HTML form ditulis manual | class Form |
| modules/user/list, add, edit, delete | module/user/index, tambah, ubah, hapus |
| views/ | template/ dan module/dashboard/ |
| index.php?page=user/list | /user/index |

## Langkah Pengujian
| No | Pengujian | Hasil yang diharapkan |
|---|---|---|
| 1 | mobil.php | Warna mobil pertama berubah, mobil kedua tetap |
| 2 | latihan/latihan1_mahasiswa.php | Hanya mahasiswa kedua yang berubah |
| 3 | form_input.php, kirim dengan 2 hobi | Semua data tampil, kedua hobi muncul |
| 4 | test_koneksi.php | Koneksi database berhasil |
| 5 | latihan/latihan3_database.php | Insert, baca, delete berhasil |
| 6 | tambah_user.php | Data muncul di Data Pengguna |
| 7 | Tambah artikel | Data muncul di daftar |
| 8 | Ubah artikel | Data lama terisi, perubahan tersimpan |
| 9 | Hapus artikel | Data hilang setelah konfirmasi |
| 10 | Judul `O'Brien "PHP" <script>alert(1)</script>` | Tersimpan sebagai teks, script tidak jalan |
| 11 | Isi hanya spasi | Pesan error, input lain tidak hilang |
| 12 | CRUD kategori, hapus kategori yang dipakai | Ditolak dengan pesan |
| 13 | /admin/rahasia | Halaman 404 |
| 14 | Akses `/auth/register` | Form registrasi tampil |
| 15 | Registrasi kosong / email tidak valid | Ditolak validasi server |
| 16 | Password kurang dari 8 karakter | Ditolak |
| 17 | Email yang sudah terdaftar | Pesan "Email sudah terdaftar" |
| 18 | Registrasi valid | Data masuk; kolom `password_hash` berisi hash (`$2y$...`), bukan password asli |
| 19 | Login password salah | Pesan umum "Email atau password tidak sesuai" |
| 20 | Login benar | Dashboard terbuka, session dibuat |
| 21 | Akses `/dashboard/index` tanpa login | Dialihkan ke `/auth/login` |
| 22 | Refresh dashboard | Status login tetap |
| 23 | Logout lalu akses dashboard | Dialihkan ke login |
| 24 | Route tak terdaftar (`/admin/rahasia`) | 404 |
| 25 | Role `user` membuka `/admin/kelola` atau `/user/index` | 403 |
| 26 | Login admin, buka `/admin/kelola` | Halaman tampil |
| 27 | Kirim `role=admin` pada form registrasi | Diabaikan, akun tetap `user` |
| 28 | Admin menghapus akunnya sendiri | Ditolak |

## Screenshot
Class Mobil
<img width="1920" height="1080" alt="Screenshot (326)" src="https://github.com/user-attachments/assets/5d420efc-5cac-4733-8442-ab39256cde51" />
Class Form & Penggunaannya
<img width="1920" height="1080" alt="Screenshot (327)" src="https://github.com/user-attachments/assets/596b49ea-056b-4bcb-89e9-4e3067451d10" />
<img width="1920" height="1080" alt="Screenshot (329)" src="https://github.com/user-attachments/assets/0c3d3a8c-6573-442e-8724-88f6ad179d26" />
Test Koneksi Database
<img width="1920" height="1080" alt="Screenshot (330)" src="https://github.com/user-attachments/assets/9470c674-7bd0-42f7-9ef5-68c60ad46282" />
Struktur Direktory
<img width="250" height="885" alt="Screenshot 2026-12-02 142815" src="https://github.com/user-attachments/assets/f01805bb-dc33-4933-9cea-64e98ae135e0" />
Template
<img width="232" height="112" alt="Screenshot 2026-12-02 143701" src="https://github.com/user-attachments/assets/ca6e2072-988b-4260-a0c7-87f0cbe875db" />
Routing & 404
<img width="1920" height="1080" alt="Screenshot (332)" src="https://github.com/user-attachments/assets/ac56d08d-1536-4fe8-a862-3320f57d0267" />
<img width="1920" height="1080" alt="Screenshot (334)" src="https://github.com/user-attachments/assets/826bb04e-20fa-4666-acc4-e9d5ee2cabef" />
<img width="1920" height="1080" alt="Screenshot (354)" src="https://github.com/user-attachments/assets/cf9a00f8-fd1f-4a1f-8463-640248c204b0" />
<img width="1920" height="1080" alt="Screenshot (335)" src="https://github.com/user-attachments/assets/939ce1c2-b697-4948-a20a-4583b8b34f7b" />
<img width="1920" height="1080" alt="Screenshot (336)" src="https://github.com/user-attachments/assets/5a3cd041-778f-4203-880b-b220ae4519ed" />
<img width="1920" height="1080" alt="Screenshot (337)" src="https://github.com/user-attachments/assets/be8d406e-5d1e-4473-83d4-6374426e85e9" />
<img width="1920" height="1080" alt="Screenshot (338)" src="https://github.com/user-attachments/assets/c6752840-6d35-4c83-bcf7-4b422ebf66f0" />
<img width="1920" height="1080" alt="Screenshot (339)" src="https://github.com/user-attachments/assets/699b9d68-10b5-4f7e-892b-8eef35135714" />
<img width="1920" height="1080" alt="Screenshot (340)" src="https://github.com/user-attachments/assets/5725d54f-5978-4f20-866d-b94706a6c0aa" />
<img width="1920" height="1080" alt="Screenshot (341)" src="https://github.com/user-attachments/assets/c22d1920-0be3-47cf-a418-adee855d06b7" />
<img width="1920" height="1080" alt="Screenshot (342)" src="https://github.com/user-attachments/assets/31e2f753-6a04-4dfe-b259-bfff6d287c6e" />
<img width="1920" height="1080" alt="Screenshot (343)" src="https://github.com/user-attachments/assets/c4963607-30aa-4fde-bfc6-0c904cad3c63" />
<img width="1920" height="1080" alt="Screenshot (344)" src="https://github.com/user-attachments/assets/53012cf2-65b3-48e1-a9da-f9930f140a1b" />
<img width="1920" height="1080" alt="Screenshot (345)" src="https://github.com/user-attachments/assets/2cee3740-325a-432c-b8ad-a170438844a1" />
<img width="1920" height="1080" alt="Screenshot (346)" src="https://github.com/user-attachments/assets/7c6b09bb-7ff2-439e-9e50-abd021a86ace" />
<img width="1920" height="1080" alt="Screenshot (348)" src="https://github.com/user-attachments/assets/28a87303-d6c8-466a-8ec7-83d1feae950e" />
<img width="1920" height="1080" alt="Screenshot (349)" src="https://github.com/user-attachments/assets/1e7424a1-6682-4e97-bc65-af07de0c7cd8" />
<img width="1920" height="1080" alt="Screenshot (350)" src="https://github.com/user-attachments/assets/33654d26-1bb3-409b-8829-f9291a0a62da" />
<img width="1920" height="1080" alt="Screenshot (351)" src="https://github.com/user-attachments/assets/42ac5380-1d45-409a-819f-9ef28c228ff9" />
<img width="1920" height="1080" alt="Screenshot (352)" src="https://github.com/user-attachments/assets/286fa1a0-b929-4d56-a22f-263d04413d42" />
<img width="1920" height="1080" alt="Screenshot (357)" src="https://github.com/user-attachments/assets/948e8ff5-1b9e-4dd8-9853-f078abadccdc" />
404
<img width="1920" height="1080" alt="Screenshot (353)" src="https://github.com/user-attachments/assets/325ca1b7-de3a-4484-b613-40af94efaa20" />

## Praktikum 11: Autentikasi dan Manajemen Sesi

### Skema tabel `users`
| Kolom | Tipe | Keterangan |
|---|---|---|
| id | INT, PK, auto increment | |
| nama | VARCHAR(100) NOT NULL | |
| email | VARCHAR(100) NOT NULL, **UNIQUE** | |
| password_hash | VARCHAR(255) NOT NULL DEFAULT '' | hasil `password_hash()`; kosong = akun belum bisa login |
| role | VARCHAR(20) NOT NULL DEFAULT 'user' | `user` atau `admin` |
| created_at | TIMESTAMP | |

`DEFAULT ''` dipilih agar baris lama dan insert dari Lab9Web (yang tidak mengenal kolom ini) tidak error.
Nilai kosong tidak pernah lolos `password_verify()`. Untuk database yang sudah berisi data, `migrasi_praktikum11.sql`
menambah kolom, indeks unik email, dan memindahkan akun `admin` dari tabel `admins` menjadi `admin@example.com`
(role `admin`, password lama).

### Perubahan file
| File | Perubahan |
|---|---|
| class/Auth.php | **Baru**: `check()`, `user()`, `isAdmin()`, `requireLogin()`, `requireRole()` |
| class/Database.php | Tambah `findUserByEmail()`, `registerUser()`, `createUser()`; `updateUser()` mendukung role dan password |
| index.php | Session di awal, whitelist route, `$protectedRoutes` dan `$adminRoutes`, halaman 403 |
| module/auth/ | **Baru**: register, login, logout |
| module/dashboard/, profil/, admin/ | **Baru** |
| module/user/ | Disesuaikan ke email, password, role; khusus admin |
| template/sidebar.php | Menu sesuai status login dan role |

### Keamanan yang diterapkan
- `password_hash()` / `password_verify()`; password tidak disimpan di session.
- `session_regenerate_id(true)` setelah login; cookie `HttpOnly` dan `SameSite=Lax`.
- Pemeriksaan akses di router (sisi server), bukan hanya menyembunyikan menu.
- Pesan login gagal bersifat umum; role registrasi publik selalu `user`.
- Token CSRF pada form login, registrasi, dan hapus. Logout lewat route GET sesuai modul (untuk produksi sebaiknya POST + CSRF).

### Catatan teknis penyesuaian
<!-- Tambahkan juga kendala yang Anda alami sendiri saat praktikum. -->
- Lab9Web dan project ini sama-sama berjalan di `localhost` dengan cookie `PHPSESSID`, sehingga session bisa tercampur. Solusi: `session_name('lab10_sid')`.
- Setelah `session_destroy()`, `session_start()` memakai ID lama dan tidak mengirim cookie baru sehingga pesan logout hilang. Solusi: `session_regenerate_id(true)` setelah `session_start()`.
- Contoh modul memakai URL tetap `/Lab10Web/...`. Solusi: semua URL memakai `url()` berbasis `BASE_URL`, sehingga nama folder bebas.
- `exit()` pada penolakan 403 membuang template. Solusi: `requireRole()` melempar `AccessDeniedException` yang ditangkap `index.php` dan ditampilkan dengan template.

### Screenshot Praktikum 11
<!--
Struktur direktori, registrasi, hash password di phpMyAdmin, login, dashboard, logout,
akses tanpa login, pengujian role (403). Unggah gambar lalu tempel di sini.
-->

## Jawaban Pertanyaan Pemahaman
1. **Class dan object.** Class adalah cetak biru, object adalah instance-nya. `Mobil` adalah class; `$mobilA = new Mobil()` adalah object.
2. **Constructor.** Menyiapkan nilai awal object. `__construct()` dijalankan otomatis saat `new` dipanggil.
3. **Visibility.** `public` dapat diakses dari mana saja; `private` hanya dari class yang mendeklarasikannya; `protected` dari class itu dan turunannya.
4. **$this.** Merujuk object yang sedang menjalankan method, misalnya `$this->warna`.
5. **Class library tidak menghasilkan halaman** karena file hanya berisi deklarasi class. Output baru muncul jika object dibuat dan method yang mencetak dipanggil.
6. **Alur Form.** `require_once`, `new Form(action, tombol)`, `addField()` untuk tiap input (disimpan di array `$fields`), lalu `displayForm()` melakukan perulangan dan mencetak HTML.
7. **Tanggung jawab Database.** Membuka dan menutup koneksi serta menjalankan operasi data (baca, tambah, ubah, hapus).
8. **Konfigurasi dipisah** agar pengaturan dapat diganti tanpa mengubah kode class, dan kredensial lebih mudah dijaga agar tidak ikut diunggah.
9. **Module dan template.** Module berisi fitur/konten per halaman; template berisi tata letak bersama (header, sidebar, footer).
10. **Front controller.** `index.php` menjadi satu pintu masuk halaman aplikasi: memuat class, membaca path, memeriksa whitelist, menjalankan modul, dan memasang template.
11. **.htaccess.** Jika URL bukan file (`!-f`) atau folder (`!-d`) yang ada, `RewriteRule` meneruskannya ke `index.php/$1`, sehingga path terbaca di `PATH_INFO`.
12. **Whitelist** membatasi file yang boleh dipanggil. Tanpanya, input URL dapat dipakai untuk memuat file yang tidak direncanakan.
13. **SQL injection** terjadi saat input digabung ke SQL sehingga dapat mengubah makna query (membaca, mengubah, atau menghapus data). Prepared statement mengirim struktur SQL dan nilai secara terpisah, sehingga nilai diperlakukan sebagai data. Nama tabel/kolom tidak bisa menjadi parameter sehingga harus dibatasi.
14. **Alur request.** Browser meminta URL, Apache menerapkan rewrite, `index.php` membaca `PATH_INFO` dan mencocokkan whitelist, modul memakai Form/Database, hasilnya dibungkus template, lalu HTML dikirim ke browser. (Di project ini modul diproses dulu ke buffer, baru header, konten, dan footer dicetak.)

## Jawaban Pertanyaan Pemahaman Praktikum 11
1. **Autentikasi vs otorisasi.** Autentikasi memastikan siapa pengguna (email dan password). Otorisasi menentukan apa yang boleh ia lakukan (misalnya hanya admin membuka `/admin/kelola`).
2. **Password tidak boleh teks biasa.** Jika database bocor, semua password langsung terbaca dan dapat dipakai di layanan lain. Hash satu arah membuat password asli tidak mudah dipulihkan.
3. **`password_hash()` vs `password_verify()`.** `password_hash()` membuat hash (dengan salt acak) untuk disimpan saat registrasi. `password_verify()` membandingkan password yang diketik dengan hash tersimpan saat login.
4. **`session_start()`.** Memulai atau melanjutkan session dan mengirim cookie session ID lewat header HTTP, sehingga harus dipanggil sebelum output apa pun (kalau tidak muncul "headers already sent").
5. **`session_regenerate_id(true)` setelah login.** Mengganti session ID agar ID yang mungkin sudah diketahui penyerang sebelum login tidak berlaku (mencegah session fixation); `true` menghapus session lama.
6. **Data yang layak di session.** Data minimum: id, nama, email, role. Jangan simpan password atau `password_hash`.
7. **Dashboard diperiksa di server.** Pemeriksaan di browser (menyembunyikan menu atau JavaScript) bisa dilewati dengan mengetik URL langsung; hanya pemeriksaan server yang dapat dipercaya.
8. **Menyembunyikan menu vs membatasi route.** Menu hanya tampilan; pengguna tetap bisa membuka URL-nya. Pembatasan route (`$protectedRoutes`, `$adminRoutes`, `Auth::requireRole()`) benar-benar menolak akses.
9. **Role tidak boleh dipilih saat registrasi publik.** Siapa pun bisa mendaftar sebagai admin dan menguasai aplikasi. Role admin diberikan oleh admin atau lewat database.
10. **Alur login sampai dashboard.** Browser mengirim email dan password lewat POST ke `/auth/login`; server memeriksa token CSRF, mencari akun lewat `findUserByEmail()`, memeriksa `password_verify()`, memanggil `session_regenerate_id(true)`, mengisi `$_SESSION['user']`, lalu redirect ke `/dashboard/index`. Router melihat route itu terproteksi, `Auth::requireLogin()` lolos karena session ada, modul dashboard dijalankan, dan template menampilkan halaman.
