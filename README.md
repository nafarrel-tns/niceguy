# FundFlow — Platform Transparansi Keuangan Kampus (Laravel 13)

*See Where It Goes. Know What It Builds.* — proyek kelompok SDG 16.6 (Nafarrel, Salomo, Rasyid).

Paket ini berisi **kode aplikasi FundFlow** (model, migrasi, controller, policy, service, view Blade, seeder, CSS/JS, dan tes).
Zip ini **bukan** satu proyek Laravel utuh (folder `vendor/` tidak disertakan). Anda membuat proyek Laravel 13 baru lalu menyalin isi zip ini ke dalamnya. Langkahnya di bawah.

> **Status verifikasi:** kode dijalankan di atas Laravel 13 asli (PHP 8.3, SQLite) dan diuji: **30 tes otomatis lolos (212 assertion)**, ditambah uji browser (Firefox headless) pada semua halaman publik/mahasiswa/staf/admin di lebar desktop 1440px dan mobile 390px: 0 error JavaScript, 0 overflow horizontal, dan semua alur (login 3 peran, unggah dokumen dengan progres, approve/reject, moderasi, CRUD sektor, ulasan, grafik, drawer, dialog) berfungsi. Yang **belum** diuji: MySQL langsung (diuji di SQLite; skema memakai tipe standar Laravel) dan browser selain Firefox. Jika ada error di mesin Anda, kirim pesannya agar langsung diperbaiki.

---

## Prasyarat

| Kebutuhan | Versi |
|---|---|
| PHP | **8.3+** (syarat minimum Laravel 13) dengan ekstensi `pdo_mysql`, `mbstring`, `fileinfo`, `openssl`, `ctype`, `xml` |
| Composer | 2.x |
| MySQL / MariaDB | aktif (XAMPP / Laragon / Docker, bebas) |
| Internet | **Tidak wajib.** Tailwind sudah dikompilasi ke `public/css/app.css`; Alpine, GSAP, Chart.js, font, dan ikon Lucide disertakan lokal di `public/`. Tidak perlu `npm install` |

## Langkah 1 — Ekstrak zip
Ekstrak `fundflow.zip` ke satu folder (misal `C:\proyek\fundflow-paket`). Di dalamnya ada `app/`, `database/`, `resources/`, `routes/`, `public/`, `tests/`, `bootstrap/`, `setup.sh`, dan README ini.

## Langkah 2 — Buat proyek Laravel 13 baru
```bash
composer create-project laravel/laravel fundflow-app "^13.0"
```

## Langkah 3 — Salin file FundFlow ke proyek
Salin folder berikut dari paket ke `fundflow-app`, **timpa jika diminta**: `app`, `bootstrap`, `database`, `public`, `resources`, `routes`, `tests`.

Linux / macOS / Git Bash:
```bash
for d in app bootstrap database public resources routes tests; do cp -R fundflow-paket/$d/. fundflow-app/$d/; done
```
Windows PowerShell:
```powershell
foreach ($d in "app","bootstrap","database","public","resources","routes","tests") { Copy-Item -Recurse -Force "fundflow-paket\$d\*" "fundflow-app\$d\" }
```
*(Jalan pintas Linux/macOS/Git Bash: `bash setup.sh fundflow-app` melakukan Langkah 2–3 dan pengaturan `.env` sekaligus.)*

File bawaan Laravel yang ditimpa: `bootstrap/app.php` (mendaftarkan middleware `role`), `app/Models/User.php`, `app/Providers/AppServiceProvider.php`, `routes/web.php`.

## Langkah 4 — Siapkan database MySQL
Buat database kosong:
```sql
CREATE DATABASE fundflow CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```
Lalu di `fundflow-app/.env` ubah bagian database (Laravel 13 default-nya SQLite):
```env
APP_NAME=FundFlow
APP_LOCALE=id
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=fundflow
DB_USERNAME=root
DB_PASSWORD=
```

## Langkah 5 — Migrasi & data demo
```bash
cd fundflow-app
php artisan migrate:fresh --seed
```
Ini membuat 4 tabel inti (`users`, `facility_sectors`, `expenditure_reports`, `facility_reviews`) beserta data demo: 1 admin, 2 staf, 5 mahasiswa, 4 sektor, 8 laporan, dan 8 ulasan.

## Langkah 6 — Jalankan
```bash
php artisan serve
```
Buka http://127.0.0.1:8000. Tidak perlu `storage:link`: dokumen disimpan **privat** (`storage/app/private/receipts`) dan hanya disajikan lewat route terkontrol `/laporan/{id}/dokumen`.

### Akun demo (kata sandi semua: `password123`)
| Peran | Email |
|---|---|
| Admin / Auditor | `admin@fundflow.test` |
| Staf kampus | `staff1@fundflow.test`, `staff2@fundflow.test` |
| Mahasiswa | `mhs1@fundflow.test` … `mhs5@fundflow.test` |

## Langkah 7 — Jalankan tes otomatis
```bash
php artisan test
```
Cakupan (`AuthTest`, `ReportTest`, `ReviewTest`, `FinancialTest`, `DocumentTest`, `SmokeTest`): login 3 peran + login gagal + pembatasan peran, staf membuat laporan (selalu *pending*, status/user_id palsu diabaikan), staf tidak bisa verifikasi, admin approve/reject (alasan wajib, tidak bisa dua kali), publik hanya melihat *verified*, ulasan (validasi rating 1–5, moderasi, hanya *approved* tampil), perhitungan keuangan (total terverifikasi **Rp867.500.000**, realisasi **21,69%**, pending/rejected dikecualikan, anggaran nol aman), dan akses dokumen (upload tidak valid ditolak, dokumen *pending* privat, dokumen *verified* publik).

## Langkah 8 — Coba alur lengkap (QA manual)
*(Opsional jika ingin mengubah gaya: `npx tailwindcss@3.4.17 -i resources/css/app.css -o public/css/app.css --minify` memakai `tailwind.config.js`.)*

1. Masuk sebagai `staff1` → **Buat Laporan** → unggah PDF/JPG/PNG (drag & drop, progres, pratinjau) → kirim. Status: *pending*.
2. Masuk sebagai `admin` → **Antrean Verifikasi** → tinjau dokumen → **Setujui** (dialog konfirmasi) atau **Tolak** (alasan wajib).
3. Buka beranda / `/transparansi`: angka realisasi dan grafik ikut berubah; laporan *pending/rejected* tidak tampil.
4. Masuk sebagai `mhs1` → buka `/sektor/1#ulasan` → beri bintang + komentar → status *pending*. Admin menyetujui di **Moderasi Ulasan**.
5. Staf dengan laporan *rejected* dapat memilih **Perbaiki & ajukan ulang**.

## Langkah 9 — Kumpulkan ke GitHub Classroom
Jalankan di dalam `fundflow-app` (file `.env` dan `vendor/` sudah di-ignore oleh `.gitignore` bawaan Laravel):
```bash
git init
git add .
git commit -m "FundFlow: implementasi awal"
git remote add origin <URL-repo-GitHub-Classroom-tim>
git push -u origin main
```
Commit kecil dan rutin tiap minggu untuk bukti progres mingguan.

---

## Rute utama
- **Publik:** `/`, `/transparansi`, `/laporan/{id}`, `/sektor`, `/sektor/{id}`, `/tentang`, `/login`, `/register`
- **Mahasiswa:** `/student/dashboard`, `/student/ulasan`, `/student/ulasan/saya`, `/student/profil`
- **Staf:** `/staff/dashboard`, `/staff/laporan`, `/staff/laporan/create`, `/staff/laporan/{id}`, `/staff/laporan/{id}/edit`, `/staff/profil`
- **Admin:** `/admin/dashboard`, `/admin/verifikasi`, `/admin/verifikasi/{id}`, `/admin/ulasan`, `/admin/sektor`, `/admin/pengguna`, `/admin/profil`

## Struktur kode
```
app/Http/Controllers/{Public,Student,Staff,Admin}   Controller per lingkungan
app/Http/Middleware/RoleMiddleware.php               otorisasi berbasis peran
app/Http/Requests/                                   validasi server-side (laporan, ulasan, sektor)
app/Policies/                                        akses dokumen & edit laporan
app/Services/FinancialService.php                    realisasi = verified ÷ alokasi × 100 (aman untuk alokasi 0)
app/Services/ReportWorkflow.php                      approve/reject/moderasi dalam transaksi DB
database/migrations, database/seeders                skema + data demo
resources/views/{layouts,components,partials,...}    Blade (tema "Living Ledger")
resources/css/app.css -> public/css/app.css          sumber & hasil kompilasi Tailwind + token desain
public/js/fundflow.js, public/vendor, public/fonts   motion, komponen Alpine, pustaka lokal
tests/Feature                                        tes otomatis
```

## Desain & animasi
- **Konsep "lengkung kampus":** bentuk arch (jendela/lengkung bangunan) sebagai ciri khas. Hero dan tiap sektor berupa lengkung yang **terisi cairan setinggi realisasi nyata** dari database; garis aliran dana bergerak di atasnya.
- **Palet:** teal tinta `#0F3D3E`, ivory hangat `#F7F1E6`, mist `#E3EEE8`, sand `#EFE4CE`, aksen apricot `#D2683F` / butter `#F4CF8F`. Font: Instrument Serif (judul), Manrope (UI), Inter (angka), semuanya lokal.
- **Animasi:** pembuka bermerek (sekali per sesi), teks hero muncul per baris, ticker catatan terverifikasi, navigasi pil dengan indikator bergeser, count-up, cincin & bar progres, reveal saat scroll bervariasi, tilt kartu, tombol magnetik, peta alokasi dengan aliran bergerak, linimasa proses bergambar, transisi antar halaman, toast bergeser, stempel dokumen "dicap". Semua dimatikan/disederhanakan saat `prefers-reduced-motion`, dan konten tetap terbaca tanpa JavaScript.

## Catatan keamanan & desain
- `role`, `status`, `user_id`, `verified_by` **tidak** mass-assignable; selalu ditentukan server. Registrasi publik selalu `student`.
- Perubahan status hanya `pending → verified/rejected` (dikunci `lockForUpdate` dalam transaksi). Laporan *verified* tidak bisa diedit.
- Unggahan divalidasi ekstensi **dan** MIME (PDF/JPG/PNG, maks. 5 MB), disimpan privat; path penyimpanan tidak pernah dikirim ke browser.
- Sektor yang punya laporan/ulasan **tidak bisa dihapus** (strategi pembatasan penghapusan).
- Animasi (GSAP, count-up, loader) menghormati `prefers-reduced-motion`; semua informasi tetap terbaca tanpa JS.
- Warna status selalu disertai teks/ikon pada stempel (VERIFIED / PENDING REVIEW / REJECTED).

## Yang perlu Anda sesuaikan
- **8 ulasan awal:** brief meminta ulasan asli dari laporan kemajuan, tetapi datanya tidak ada pada saya. `DatabaseSeeder.php` berisi 8 ulasan **placeholder** (5 approved, 2 pending, 1 rejected). Ganti isinya dengan data asli tim.
- **Dokumen demo:** laporan seed belum punya berkas (tidak ada kuitansi palsu). Beranda menampilkan *placeholder* berlabel sampai staf mengunggah dokumen asli.
- **Nama peran:** di kode peran admin memakai nilai `admin` (tampil sebagai "Admin / Auditor"), sesuai brief.
- Data demo hanyalah demonstrasi, bukan pengungkapan keuangan resmi kampus.
