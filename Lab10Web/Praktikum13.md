# Ringkasan Laporan Praktikum 13 — Lab10Web

- **Identitas:** NIM `312510106`, GitHub `jezendwikier-max`, proyek `Lab10Web` (`Apache 2.4.58`, `PHP 8.2.12`, `MySQL/MariaDB`, Chrome DevTools).
- **Cakupan:** Pengujian autentikasi & akses (`TC-01`–`TC-04`), CRUD & API (`TC-05`–`TC-10`), Pagination & Pencarian AJAX (`AJ-01`–`AJ-08`), debugging (`Console`/`Network`), audit performa (Lighthouse), dan usability (`U-01`–`U-05`, 3 responden, skala `1–5`).
- **Temuan Awal:** Pada `api-demo.php` terlihat beberapa request `artikel.php` gagal di samping `200 OK`; perlu verifikasi tab `Response/Preview`, *prepared statement* & *whitelist* sort di `api/artikel-list.php`, serta sensor cookie/kredensial.

---

## Lampiran Screenshot (Isi dengan Gambar yang Sudah Disensor)

> Catatan: Pastikan password, token sesi, cookie sensitif, dan data pribadi responden sudah disensor sebelum menempelkan gambar.

### 1. Autentikasi & Sesi
- **Login Valid (`TC-01`)**
  - File: `screenshots/tc-01-login-valid.png`
  - Keterangan: `[Tulis hasil singkat]`
  - `![TC-01 Login Valid](screenshots/tc-01-login-valid.png)`
- **Login Gagal (`TC-02`)**
  - File: `screenshots/tc-02-login-gagal.png`
  - Keterangan: `[Pesan error tampil tanpa detail internal]`
  - `![TC-02 Login Gagal](screenshots/tc-02-login-gagal.png)`
- **Akses Tanpa Sesi (`TC-03`) & Logout + Back (`TC-04`)**
  - File: `screenshots/tc-03-04-sesi.png`
  - Keterangan: `[Redirect login / 401 / 403]`
  - `![TC-03 dan TC-04 Sesi](screenshots/tc-03-04-sesi.png)`

### 2. CRUD & API (`api-demo.php` / `artikel.php`)
- **UI & Network Headers (`TC-06`)**
  - File: `screenshots/Screenshot (377).png`
  - Keterangan: `200 OK`, `application/json`, terlihat pula request gagal untuk di-debug.
  - `![API Demo Headers](screenshots/Screenshot%20(377).png)`
- **Tab Response / Preview JSON & Console**
  - File: `screenshots/api-response-console.png`
  - Keterangan: `[Bukti JSON murni tanpa warning PHP]`
  - `![API Response dan Console](screenshots/api-response-console.png)`

### 3. Pagination & Pencarian AJAX (`AJ-01`–`AJ-08`)
- **Halaman 1 & Halaman 2**
  - File: `screenshots/aj-01-02-pagination.png`
  - Keterangan: `[Jumlah data per halaman & tombol navigasi]`
  - `![Pagination Halaman 1 dan 2](screenshots/aj-01-02-pagination.png)`
- **Pencarian Cocok, Kosong & Reset ke Halaman 1**
  - File: `screenshots/aj-04-06-search.png`
  - Keterangan: `[Parameter q dan page=1 di Network]`
  - `![Pencarian AJAX](screenshots/aj-04-06-search.png)`
- **Request Gagal (`AJ-08`)**
  - File: `screenshots/aj-08-error.png`
  - Keterangan: `[Pesan gagal memuat tanpa crash]`
  - `![Fallback Error AJAX](screenshots/aj-08-error.png)`

### 4. Audit Performa (Sebelum vs Sesudah)
- **Lighthouse — Halaman Login**
  - File: `screenshots/lighthouse-login.png`
  - Keterangan: `Skor: [..], Requests: [..], Size: [..]`
  - `![Lighthouse Login](screenshots/lighthouse-login.png)`
- **Lighthouse — Halaman Artikel (Sebelum Optimasi)**
  - File: `screenshots/lighthouse-artikel-before.png`
  - Keterangan: `Skor: [..], Requests: [..], Size: [..]`
  - `![Lighthouse Artikel Sebelum](screenshots/lighthouse-artikel-before.png)`
- **Lighthouse — Halaman Artikel (Sesudah Optimasi)**
  - File: `screenshots/lighthouse-artikel-after.png`
  - Keterangan: `Skor: [..], Requests: [..], Size: [..]`
  - `![Lighthouse Artikel Sesudah](screenshots/lighthouse-artikel-after.png)`

### 5. Evaluasi Usability (`R1`, `R2`, `R3`)
- **Rekap Observasi & Kuesioner**
  - File: `screenshots/usability-rekap.png`
  - Keterangan: `[Rata-rata waktu & nilai 1-5]`
  - `![Rekap Usability](screenshots/usability-rekap.png)`
