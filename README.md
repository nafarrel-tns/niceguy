# FundFlow — Checkpoint Pengembangan

FundFlow adalah prototipe sistem informasi transparansi penggunaan anggaran fasilitas kampus. ZIP ini merupakan **checkpoint pengembangan setelah tahap mockup**, bukan versi final.

## Posisi pengerjaan

Pada tahap mockup, fokus utama masih pada rancangan tampilan, struktur halaman, dan gambaran alur pengguna. Pada checkpoint ini, rancangan tersebut mulai dihubungkan dengan fondasi aplikasi Laravel dan database.

Estimasi progres keseluruhan: **sekitar 40%**. Angka ini merupakan estimasi untuk kebutuhan presentasi tim, bukan metrik otomatis.

## Yang sudah ditambahkan setelah mockup

- Proyek Laravel dan struktur backend dasar.
- Database untuk pengguna, sektor fasilitas, laporan pengeluaran, dan ulasan.
- Login, registrasi, logout, serta pembatasan halaman berdasarkan role.
- Data sektor dan laporan mulai dibaca dari database, bukan hanya elemen mockup.
- Halaman publik beranda, transparansi, daftar sektor, dan detail sektor.
- Dashboard awal untuk mahasiswa, staf kampus, dan admin.
- Staf dapat mengirim laporan pengeluaran dasar beserta dokumen pendukung.
- Data laporan yang dikirim disimpan dengan status awal `pending`.
- Admin dapat melihat daftar dan detail laporan masuk.
- Mahasiswa dapat mengirim ulasan yang tersimpan sebagai `pending`.
- Data contoh untuk membantu demonstrasi alur.

## Yang masih berupa tahap awal / belum selesai

1. **Verifikasi laporan** — admin baru dapat melihat antrean dan detail laporan. Tombol persetujuan dan penolakan belum diaktifkan.
2. **Moderasi ulasan** — ulasan dapat dikirim dan dilihat admin, tetapi belum dapat disetujui atau ditolak.
3. **Pengelolaan sektor** — halaman publik sudah membaca data sektor, tetapi fitur tambah, ubah, dan hapus dari panel admin belum dibuka.
4. **Manajemen pengguna** — autentikasi dan role dasar tersedia, tetapi pengelolaan role oleh admin belum tersedia.
5. **Penyempurnaan laporan staf** — pengajuan dasar sudah berjalan; edit, perbaikan, dan pengajuan ulang masih dikerjakan.
6. **Analitik dashboard** — ringkasan dasar sudah ada, visualisasi dan validasi angka lanjutan belum menjadi fokus checkpoint ini.
7. **QA dan UI/UX** — pengujian lintas kondisi, responsivitas, aksesibilitas, dan penanganan error masih perlu dilanjutkan.

## Kebutuhan

- PHP 8.3+
- Composer 2
- MySQL / MariaDB (Laragon dapat digunakan)
- Node.js tidak wajib untuk menjalankan aset hasil build yang sudah tersedia

## Instalasi lokal (Windows / Laragon)

1. Ekstrak ZIP ke folder kerja, misalnya `C:\laragon\www\fundflow-app`.
2. Buka terminal pada folder tersebut.
3. Pastikan folder runtime tersedia. ZIP ini sudah menyertakan placeholder folder `storage/framework/views`, `storage/framework/cache/data`, `storage/framework/sessions`, `storage/logs`, dan `bootstrap/cache`.
4. Install dependency:

   ```bash
   composer install
   ```

5. Buat file `.env` dari `.env.example`:

   ```powershell
   Copy-Item .env.example .env
   ```

6. Atur koneksi MySQL pada `.env`:

   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=fundflow
   DB_USERNAME=root
   DB_PASSWORD=
   ```

7. Buat database `fundflow` melalui HeidiSQL / phpMyAdmin / MySQL:

   ```sql
   CREATE DATABASE fundflow CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
   ```

8. Generate key dan bersihkan cache:

   ```bash
   php artisan key:generate
   php artisan optimize:clear
   ```

9. Buat tabel dan data demo:

   ```bash
   php artisan migrate:fresh --seed
   ```

10. Jalankan server:

    ```bash
    php artisan serve
    ```

11. Buka `http://127.0.0.1:8000`.

> `migrate:fresh` menghapus tabel lama pada database yang dipilih. Gunakan hanya pada database pengembangan/demo.

## Akun demo

Password semua akun: `password123`

| Role | Email |
|---|---|
| Admin / Auditor | `admin@fundflow.test` |
| Staf kampus | `staff1@fundflow.test` |
| Staf kampus | `staff2@fundflow.test` |
| Mahasiswa | `mhs1@fundflow.test` sampai `mhs5@fundflow.test` |

## Alur yang bisa didemonstrasikan

1. Login sebagai staf kampus.
2. Buka menu **Buat Laporan**, isi informasi pengeluaran, dan unggah dokumen.
3. Kirim laporan. Data tersimpan dengan status menunggu.
4. Login sebagai admin.
5. Buka **Laporan Masuk**, lalu lihat daftar dan detail laporan.
6. Login sebagai mahasiswa.
7. Buka detail sektor dan kirim ulasan.
8. Login sebagai admin untuk melihat ulasan masuk. Moderasi belum tersedia pada checkpoint ini.

## Catatan

- Data di seeder merupakan data demonstrasi, bukan data keuangan resmi.
- Dokumen bukti yang diunggah disimpan pada storage privat.
- Jangan gunakan checkpoint ini sebagai rilis produksi.
- Sebelum presentasi, jalankan dan uji alur lokal pada laptop yang akan digunakan.
