# FundFlow — Progress Checkpoint (±40%)

## Konteks checkpoint

Versi awal proyek masih berfokus pada mockup: rancangan antarmuka, halaman, dan alur penggunaan. Checkpoint ini merepresentasikan tahap lanjutan setelah beberapa minggu pengerjaan, ketika rancangan mulai dihubungkan dengan backend dan database.

Persentase ±40% adalah estimasi perkembangan proyek secara keseluruhan, bukan pengukuran otomatis.

## Penambahan sejak tahap mockup

- Struktur proyek Laravel dan konfigurasi dasar.
- Skema database untuk user, sektor fasilitas, laporan pengeluaran, dan ulasan.
- Autentikasi login/register/logout.
- Pembatasan akses berdasarkan role admin, staf kampus, dan mahasiswa.
- Halaman publik mulai menggunakan data dari database.
- Dashboard dasar untuk masing-masing role.
- Form pengajuan laporan pengeluaran staf yang menyimpan data ke database.
- Upload dokumen pendukung pada pengajuan laporan.
- Halaman admin untuk melihat antrean dan detail laporan masuk.
- Form ulasan mahasiswa yang menyimpan ulasan dengan status menunggu.
- Seeder untuk akun dan data demonstrasi.

## Batasan yang sengaja masih ada pada checkpoint

| Modul | Kondisi saat ini | Tahap berikutnya |
|---|---|---|
| Autentikasi | Login, register, role dasar berjalan | Pengujian keamanan dan penyempurnaan |
| Transparansi | Data sektor dan laporan terverifikasi ditampilkan | Filter dan analitik lanjutan |
| Laporan staf | Pengajuan dasar dan upload dokumen | Edit, perbaikan, pengajuan ulang |
| Admin laporan | Daftar dan detail laporan | Approve/reject dan pencatatan keputusan |
| Ulasan | Mahasiswa dapat mengirim, admin dapat melihat | Moderasi approve/reject |
| Sektor | Data dibaca pada halaman publik | CRUD sektor melalui panel admin |
| Pengguna | Role digunakan untuk otorisasi | Manajemen role oleh admin |
| Dashboard | Ringkasan dasar | Grafik, insight, dan validasi angka |
| UI/UX | Mockup telah dihubungkan ke halaman dinamis | Responsivitas, aksesibilitas, dan konsistensi |

## Batasan implementasi yang terlihat

- Route edit/perbaikan laporan staf belum diaktifkan.
- Route keputusan verifikasi laporan belum diaktifkan.
- Route moderasi ulasan belum diaktifkan.
- Menu CRUD sektor dan manajemen pengguna admin belum diaktifkan.
- Admin masih berada pada tahap membaca data dan memeriksa detail.

## Rencana menuju checkpoint berikutnya

1. Menyelesaikan alur verifikasi laporan.
2. Menambahkan fitur edit dan pengajuan ulang laporan staf.
3. Mengaktifkan moderasi ulasan.
4. Menambahkan CRUD sektor dan pengelolaan pengguna.
5. Menyempurnakan dashboard dan visualisasi.
6. Menjalankan pengujian fungsional untuk seluruh role.
7. Memperbaiki responsivitas dan detail UI/UX.

## Catatan demo

Gunakan akun demo dari README. Pada presentasi, tunjukkan bahwa mockup sudah berkembang menjadi aplikasi yang memiliki autentikasi, role, database, dan beberapa proses input nyata. Jelaskan fitur lanjutan sebagai pekerjaan yang sedang berjalan, bukan sebagai fitur yang sudah selesai.
