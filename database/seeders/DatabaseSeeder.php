<?php

namespace Database\Seeders;

use App\Models\ExpenditureReport;
use App\Models\FacilityReview;
use App\Models\FacilitySector;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    private function user(string $name, string $email, string $role): User
    {
        $u = new User(['name' => $name, 'email' => $email, 'password' => 'password123']); // di-hash oleh cast
        $u->role = $role;
        $u->save();
        return $u;
    }

    public function run(): void
    {
        $admin = $this->user('Auditor FundFlow', 'admin@fundflow.test', 'admin');
        $staff1 = $this->user('Rina Kusuma', 'staff1@fundflow.test', 'campus_staff');
        $staff2 = $this->user('Bagas Wibowo', 'staff2@fundflow.test', 'campus_staff');
        $students = [];
        foreach (['Andi Pratama', 'Sinta Maharani', 'Dimas Saputra', 'Laila Nurhaliza', 'Fajar Ramadhan'] as $i => $n) {
            $students[] = $this->user($n, 'mhs'.($i + 1).'@fundflow.test', 'student');
        }

        $sectors = [];
        foreach ([
            ['Laboratorium', 'Peralatan dan perangkat laboratorium komputer serta praktikum.', 1500000000],
            ['Infrastruktur Wi-Fi', 'Jaringan nirkabel, access point, dan langganan bandwidth kampus.', 800000000],
            ['Gedung Kuliah', 'Ruang kuliah, atap, plafon, dan perabot pembelajaran.', 1200000000],
            ['Perpustakaan', 'Koleksi buku dan jurnal serta ruang baca.', 500000000],
        ] as [$n, $d, $b]) {
            $sectors[$n] = FacilitySector::create(['sector_name' => $n, 'description' => $d, 'total_allocated_budget' => $b]);
        }

        // [sektor, judul, vendor, nominal, status, staf, tanggal]
        $rows = [
            ['Laboratorium', 'Pengadaan 30 unit komputer laboratorium', 'PT Nusantara Komputindo', 450000000, 'verified', $staff1, '2026-08-12'],
            ['Laboratorium', 'Kalibrasi peralatan praktikum fisika', 'CV Presisi Kalibrasi', 35000000, 'verified', $staff1, '2026-09-03'],
            ['Infrastruktur Wi-Fi', 'Pembelian 25 access point gedung utama', 'PT Jaringan Mandiri', 187500000, 'verified', $staff2, '2026-09-18'],
            ['Infrastruktur Wi-Fi', 'Perpanjangan langganan bandwidth internet', 'PT Telekomunikasi Nusa', 240000000, 'pending', $staff2, '2026-10-20'],
            ['Gedung Kuliah', 'Perbaikan atap dan plafon ruang kuliah A', 'CV Karya Konstruksi', 120000000, 'verified', $staff1, '2026-10-02'],
            ['Gedung Kuliah', 'Pengadaan 200 kursi kuliah', 'UD Mebel Sentosa', 90000000, 'rejected', $staff2, '2026-10-08'],
            ['Perpustakaan', 'Pembelian koleksi buku dan jurnal baru', 'PT Pustaka Ilmu', 75000000, 'verified', $staff1, '2026-10-15'],
            ['Perpustakaan', 'Renovasi ruang baca lantai 2', 'CV Bangun Interior', 150000000, 'pending', $staff2, '2026-10-25'],
        ];
        foreach ($rows as [$sec, $title, $vendor, $amount, $status, $staff, $date]) {
            $r = new ExpenditureReport([
                'facility_sector_id' => $sectors[$sec]->id, 'title' => $title, 'vendor_name' => $vendor, 'amount' => $amount,
            ]);
            $r->user_id = $staff->id;
            $r->status = $status;
            $r->created_at = $date.' 09:00:00';
            if ($status === 'verified') {
                $r->verified_by = $admin->id;
                $r->verified_at = date('Y-m-d H:i:s', strtotime($date.' 09:00:00 +3 days'));
            }
            if ($status === 'rejected') {
                $r->verified_by = $admin->id;
                $r->rejection_reason = 'Dokumen pendukung belum memuat rincian harga satuan. Mohon unggah ulang.';
            }
            $r->save();
        }

        // CATATAN: ganti 8 ulasan ini dengan data asli dari laporan kemajuan (progress report) Anda.
        // [sektor, mahasiswa, rating, komentar, status, alasan]
        $reviews = [
            ['Laboratorium', 0, 5, 'Komputer baru sangat membantu praktikum, tidak lagi antre.', 'approved', null],
            ['Laboratorium', 1, 4, 'Perangkat cukup baik, hanya AC ruangan perlu dicek.', 'approved', null],
            ['Infrastruktur Wi-Fi', 2, 3, 'Sinyal di gedung utama membaik, di kantin masih lemah.', 'approved', null],
            ['Gedung Kuliah', 3, 2, 'Plafon sudah diperbaiki tetapi kursi masih banyak yang rusak.', 'approved', null],
            ['Perpustakaan', 4, 5, 'Koleksi jurnal bertambah, ruang baca nyaman.', 'approved', null],
            ['Perpustakaan', 0, 4, 'Ruang baca lantai 2 semoga cepat selesai direnovasi.', 'pending', null],
            ['Infrastruktur Wi-Fi', 1, 1, 'Komentar uji yang tidak relevan dengan fasilitas.', 'rejected', 'Tidak relevan dengan fasilitas.'],
            ['Gedung Kuliah', 2, 3, 'Ruang kuliah A lebih nyaman setelah perbaikan atap.', 'pending', null],
        ];
        foreach ($reviews as [$sec, $si, $rating, $comment, $status, $reason]) {
            $rv = new FacilityReview(['facility_sector_id' => $sectors[$sec]->id, 'rating' => $rating, 'review_comment' => $comment]);
            $rv->user_id = $students[$si]->id;
            $rv->status = $status;
            if ($status !== 'pending') {
                $rv->moderated_by = $admin->id;
                $rv->moderation_reason = $reason;
            }
            $rv->save();
        }
    }
}
