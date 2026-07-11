<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Module;
use App\Models\Material;
use App\Models\Assignment;
use App\Models\Submission;
use App\Models\Schedule;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DummyDataSeeder extends Seeder
{
    public function run(): void
    {
        // ==================== USERS BARU ====================
        $dosen3 = User::create([
            'name' => 'Prof. Dr. Rudi Hermawan',
            'email' => 'rudi@e-learning.test',
            'password' => Hash::make('password'),
            'role' => 'dosen',
            'nidn' => '0012345680',
            'phone' => '081234567895',
        ]);

        $dosen4 = User::create([
            'name' => 'Dr. Maya Kusuma',
            'email' => 'maya@e-learning.test',
            'password' => Hash::make('password'),
            'role' => 'dosen',
            'nidn' => '0012345681',
            'phone' => '081234567896',
        ]);

        $mhs7 = User::create([
            'name' => 'Dewi Lestari',
            'email' => 'dewi@e-learning.test',
            'password' => Hash::make('password'),
            'role' => 'mahasiswa',
            'nim' => '20241004',
            'phone' => '081234567897',
        ]);

        $mhs8 = User::create([
            'name' => 'Eko Prasetyo',
            'email' => 'eko@e-learning.test',
            'password' => Hash::make('password'),
            'role' => 'mahasiswa',
            'nim' => '20241005',
            'phone' => '081234567898',
        ]);

        $mhs9 = User::create([
            'name' => 'Fajar Nugroho',
            'email' => 'fajar@e-learning.test',
            'password' => Hash::make('password'),
            'role' => 'mahasiswa',
            'nim' => '20241006',
            'phone' => '081234567899',
        ]);

        // ==================== MATA KULIAH BARU ====================
        $course3 = Course::create([
            'code' => 'IF301',
            'name' => 'Struktur Data & Algoritma',
            'description' => 'Mata kuliah ini membahas struktur data (array, linked list, tree, graph) dan algoritma pengurusan, pencarian, dan kompleksitas.',
            'credits' => 3,
            'semester' => 'Ganjil 2025/2026',
            'dosen_id' => $dosen3->id,
        ]);

        $course4 = Course::create([
            'code' => 'IF401',
            'name' => 'Rekayasa Perangkat Lunak',
            'description' => 'Mata kuliah ini membahas metodologi pengembangan perangkat lunak, UML, testing, dan manajemen proyek.',
            'credits' => 3,
            'semester' => 'Ganjil 2025/2026',
            'dosen_id' => $dosen4->id,
        ]);

        $course5 = Course::create([
            'code' => 'IF501',
            'name' => 'Jaringan Komputer',
            'description' => 'Mata kuliah ini membahas konsep jaringan komputer, protokol TCP/IP, model OSI, dan administrasi jaringan.',
            'credits' => 3,
            'semester' => 'Ganjil 2025/2026',
            'dosen_id' => $dosen3->id,
        ]);

        $course6 = Course::create([
            'code' => 'IF601',
            'name' => 'Kecerdasan Buatan',
            'description' => 'Mata kuliah ini membahas konsep AI, machine learning, neural network, dan implementasi praktis.',
            'credits' => 3,
            'semester' => 'Ganjil 2025/2026',
            'dosen_id' => $dosen4->id,
        ]);

        // ==================== ENROLLMENT BARU ====================
        // Struktur Data (IF301) — semua mahasiswa
        Enrollment::create(['user_id' => 4, 'course_id' => $course3->id]);
        Enrollment::create(['user_id' => 5, 'course_id' => $course3->id]);
        Enrollment::create(['user_id' => 6, 'course_id' => $course3->id]);
        Enrollment::create(['user_id' => $mhs7->id, 'course_id' => $course3->id]);
        Enrollment::create(['user_id' => $mhs8->id, 'course_id' => $course3->id]);
        Enrollment::create(['user_id' => $mhs9->id, 'course_id' => $course3->id]);

        // Rekayasa Perangkat Lunak (IF401) — 3 mahasiswa
        Enrollment::create(['user_id' => 4, 'course_id' => $course4->id]);
        Enrollment::create(['user_id' => 5, 'course_id' => $course4->id]);
        Enrollment::create(['user_id' => $mhs7->id, 'course_id' => $course4->id]);

        // Jaringan Komputer (IF501) — 4 mahasiswa
        Enrollment::create(['user_id' => 6, 'course_id' => $course5->id]);
        Enrollment::create(['user_id' => $mhs8->id, 'course_id' => $course5->id]);
        Enrollment::create(['user_id' => $mhs9->id, 'course_id' => $course5->id]);
        Enrollment::create(['user_id' => $mhs7->id, 'course_id' => $course5->id]);

        // Kecerdasan Buatan (IF601) — 2 mahasiswa
        Enrollment::create(['user_id' => 4, 'course_id' => $course6->id]);
        Enrollment::create(['user_id' => 6, 'course_id' => $course6->id]);

        // Enroll IF201 (Basis Data) — tambah 1 mahasiswa
        Enrollment::create(['user_id' => 6, 'course_id' => 2]);
        Enrollment::create(['user_id' => $mhs8->id, 'course_id' => 2]);

        // ==================== MODULE & MATERIAL ====================
        // IF301 — Struktur Data
        $modSD1 = Module::create([
            'course_id' => $course3->id,
            'title' => 'Array & Linked List',
            'description' => 'Pengenalan array, linked list single dan double',
            'order' => 1,
        ]);
        Module::create([
            'course_id' => $course3->id,
            'title' => 'Stack & Queue',
            'description' => 'Implementasi stack dan queue',
            'order' => 2,
        ]);
        Module::create([
            'course_id' => $course3->id,
            'title' => 'Tree & Graph',
            'description' => 'Binary tree, BST, dan graf',
            'order' => 3,
        ]);

        Material::create([
            'module_id' => $modSD1->id,
            'title' => 'Modul Array dan Linked List',
            'description' => 'Materi lengkap array dan linked list',
            'type' => 'document',
            'file_type' => 'pdf',
            'url' => null,
            'order' => 1,
        ]);

        // IF401 — Rekayasa Perangkat Lunak
        $modRPL1 = Module::create([
            'course_id' => $course4->id,
            'title' => 'Pengantar Rekayasa Perangkat Lunak',
            'description' => 'Konsep dasar dan siklus hidup pengembangan',
            'order' => 1,
        ]);

        Material::create([
            'module_id' => $modRPL1->id,
            'title' => 'Slide Pengantar RPL',
            'description' => 'Presentasi pengantar RPL',
            'type' => 'document',
            'file_type' => 'pptx',
            'url' => null,
            'order' => 1,
        ]);

        // IF501 — Jaringan Komputer
        $modJarkom1 = Module::create([
            'course_id' => $course5->id,
            'title' => 'Model OSI & TCP/IP',
            'description' => 'Pengenalan model layer OSI dan TCP/IP',
            'order' => 1,
        ]);

        Material::create([
            'module_id' => $modJarkom1->id,
            'title' => 'Modul Model OSI',
            'description' => 'Penjelasan lengkap 7 layer OSI',
            'type' => 'document',
            'file_type' => 'pdf',
            'url' => null,
            'order' => 1,
        ]);

        // ==================== JADWAL MENGAJAR ====================
        // IF301 — Struktur Data
        Schedule::create([
            'course_id' => $course3->id,
            'day' => 'senin',
            'start_time' => '10:00',
            'end_time' => '11:30',
            'room' => 'R202',
            'building' => 'Gedung Teknik',
            'semester' => 'Ganjil 2025/2026',
        ]);
        Schedule::create([
            'course_id' => $course3->id,
            'day' => 'kamis',
            'start_time' => '13:00',
            'end_time' => '14:30',
            'room' => 'Lab Komputer 1',
            'building' => 'Gedung Teknik',
            'semester' => 'Ganjil 2025/2026',
        ]);

        // IF401 — Rekayasa Perangkat Lunak
        Schedule::create([
            'course_id' => $course4->id,
            'day' => 'selasa',
            'start_time' => '10:00',
            'end_time' => '11:30',
            'room' => 'R303',
            'building' => 'Gedung Teknik',
            'semester' => 'Ganjil 2025/2026',
        ]);
        Schedule::create([
            'course_id' => $course4->id,
            'day' => 'jumat',
            'start_time' => '08:00',
            'end_time' => '09:30',
            'room' => 'Lab RPL',
            'building' => 'Gedung Teknik',
            'semester' => 'Ganjil 2025/2026',
        ]);

        // IF501 — Jaringan Komputer
        Schedule::create([
            'course_id' => $course5->id,
            'day' => 'rabu',
            'start_time' => '13:00',
            'end_time' => '14:30',
            'room' => 'R401',
            'building' => 'Gedung Teknik',
            'semester' => 'Ganjil 2025/2026',
        ]);
        Schedule::create([
            'course_id' => $course5->id,
            'day' => 'jumat',
            'start_time' => '10:00',
            'end_time' => '11:30',
            'room' => 'Lab Jaringan',
            'building' => 'Gedung Teknik',
            'semester' => 'Ganjil 2025/2026',
        ]);

        // IF601 — Kecerdasan Buatan
        Schedule::create([
            'course_id' => $course6->id,
            'day' => 'rabu',
            'start_time' => '08:00',
            'end_time' => '09:30',
            'room' => 'R501',
            'building' => 'Gedung Teknik',
            'semester' => 'Ganjil 2025/2026',
        ]);
        Schedule::create([
            'course_id' => $course6->id,
            'day' => 'sabtu',
            'start_time' => '08:00',
            'end_time' => '10:30',
            'room' => 'Lab AI',
            'building' => 'Gedung Teknik',
            'semester' => 'Ganjil 2025/2026',
        ]);

        // Tambahan jadwal sabtu untuk mata kuliah lain
        // IF101 — Pemrograman Web (praktikum sabtu)
        Schedule::create([
            'course_id' => 1,
            'day' => 'sabtu',
            'start_time' => '08:00',
            'end_time' => '10:00',
            'room' => 'Lab 2',
            'building' => 'Gedung Teknik',
            'semester' => 'Ganjil 2025/2026',
        ]);

        // IF201 — Basis Data (praktikum sabtu)
        Schedule::create([
            'course_id' => 2,
            'day' => 'sabtu',
            'start_time' => '10:00',
            'end_time' => '12:00',
            'room' => 'Lab Basis Data',
            'building' => 'Gedung Teknik',
            'semester' => 'Ganjil 2025/2026',
        ]);

        // IF301 — Struktur Data (tambahan sabtu)
        Schedule::create([
            'course_id' => $course3->id,
            'day' => 'sabtu',
            'start_time' => '13:00',
            'end_time' => '15:00',
            'room' => 'Lab Komputer 1',
            'building' => 'Gedung Teknik',
            'semester' => 'Ganjil 2025/2026',
        ]);

        // IF401 — Rekayasa Perangkat Lunak (tambahan kamis)
        Schedule::create([
            'course_id' => $course4->id,
            'day' => 'kamis',
            'start_time' => '13:00',
            'end_time' => '14:30',
            'room' => 'Lab RPL',
            'building' => 'Gedung Teknik',
            'semester' => 'Ganjil 2025/2026',
        ]);

        // IF501 — Jaringan Komputer (tambahan senin)
        Schedule::create([
            'course_id' => $course5->id,
            'day' => 'senin',
            'start_time' => '13:00',
            'end_time' => '14:30',
            'room' => 'Lab Jaringan',
            'building' => 'Gedung Teknik',
            'semester' => 'Ganjil 2025/2026',
        ]);

        // ==================== TUGAS / ASSIGNMENTS ====================

        // --- IF101 (Pemrograman Web) — tambah tugas baru ---
        $tugasPW2 = Assignment::create([
            'course_id' => 1,
            'title' => 'Membuat Form Validasi dengan JavaScript',
            'description' => 'Buat form registrasi dengan validasi input menggunakan JavaScript vanilla. Sertakan validasi email, password, dan konfirmasi password.',
            'deadline' => now()->addDays(7),
            'max_score' => 100,
        ]);
        $tugasPW3 = Assignment::create([
            'course_id' => 1,
            'title' => 'CRUD Sederhana dengan PHP & MySQL',
            'description' => 'Buat aplikasi CRUD sederhana (create, read, update, delete) menggunakan PHP native dan MySQL untuk data mahasiswa.',
            'deadline' => now()->addDays(21),
            'max_score' => 100,
        ]);
        // Tugas yang sudah lewat deadline
        $tugasPW_lalu = Assignment::create([
            'course_id' => 1,
            'title' => 'Latihan HTML Dasar',
            'description' => 'Buat halaman HTML sederhana yang berisi tabel, gambar, dan link.',
            'deadline' => now()->subDays(5),
            'max_score' => 100,
        ]);

        // --- IF201 (Basis Data) ---
        $tugasBD1 = Assignment::create([
            'course_id' => 2,
            'title' => 'ERD Perpustakaan',
            'description' => 'Buat diagram ER (Entity Relationship) untuk sistem perpustakaan yang meliputi buku, anggota, peminjaman, dan pengembalian.',
            'deadline' => now()->addDays(10),
            'max_score' => 100,
        ]);
        $tugasBD2 = Assignment::create([
            'course_id' => 2,
            'title' => 'Normalisasi Database',
            'description' => 'Lakukan normalisasi hingga 3NF untuk tabel transaksi penjualan yang diberikan.',
            'deadline' => now()->subDays(3),
            'max_score' => 100,
        ]);

        // --- IF301 (Struktur Data) ---
        $tugasSD1 = Assignment::create([
            'course_id' => $course3->id,
            'title' => 'Implementasi Linked List',
            'description' => 'Implementasi singly linked list dalam bahasa C++ atau Java dengan operasi insert, delete, dan search.',
            'deadline' => now()->addDays(12),
            'max_score' => 100,
        ]);
        $tugasSD2 = Assignment::create([
            'course_id' => $course3->id,
            'title' => 'Implementasi Binary Search Tree',
            'description' => 'Implementasi BST dengan operasi insert, delete, search, dan traversal (inorder, preorder, postorder).',
            'deadline' => now()->addDays(25),
            'max_score' => 100,
        ]);

        // --- IF401 (Rekayasa Perangkat Lunak) ---
        $tugasRPL1 = Assignment::create([
            'course_id' => $course4->id,
            'title' => 'Use Case Diagram Sistem Akademik',
            'description' => 'Buat use case diagram untuk sistem akademik kampus yang meliputi mahasiswa, dosen, dan admin.',
            'deadline' => now()->addDays(14),
            'max_score' => 100,
        ]);

        // --- IF501 (Jaringan Komputer) ---
        $tugasJarkom1 = Assignment::create([
            'course_id' => $course5->id,
            'title' => 'Konfigurasi Subnetting',
            'description' => 'Diberikan blok IP 192.168.1.0/24, lakukan subnetting untuk 4 departemen dengan jumlah host masing-masing minimal 50.',
            'deadline' => now()->addDays(10),
            'max_score' => 100,
        ]);

        // --- IF601 (Kecerdasan Buatan) ---
        $tugasAI1 = Assignment::create([
            'course_id' => $course6->id,
            'title' => 'Implementasi K-Nearest Neighbor',
            'description' => 'Implementasi algoritma KNN untuk klasifikasi dataset Iris. Gunakan Python dengan library scikit-learn.',
            'deadline' => now()->addDays(18),
            'max_score' => 100,
        ]);

        // ==================== SUBMISSIONS ====================
        // === IF101 — Latihan HTML Dasar (sudah lewat deadline) ===
        Submission::create([
            'assignment_id' => $tugasPW_lalu->id,
            'user_id' => 4,
            'notes' => 'Sudah saya kerjakan pak, mohon dikoreksi.',
            'score' => 85,
            'feedback' => 'Sudah bagus, perbaiki penggunaan semantic HTML.',
            'submitted_at' => now()->subDays(7),
            'graded_at' => now()->subDays(4),
            'graded_by' => 2,
        ]);
        Submission::create([
            'assignment_id' => $tugasPW_lalu->id,
            'user_id' => 5,
            'notes' => 'Ini tugas saya.',
            'score' => 78,
            'feedback' => 'Cukup baik, tapi masih ada broken link.',
            'submitted_at' => now()->subDays(6),
            'graded_at' => now()->subDays(4),
            'graded_by' => 2,
        ]);
        Submission::create([
            'assignment_id' => $tugasPW_lalu->id,
            'user_id' => 6,
            'notes' => 'Tugas HTML saya.',
            'score' => 92,
            'feedback' => 'Sangat baik!',
            'submitted_at' => now()->subDays(8),
            'graded_at' => now()->subDays(4),
            'graded_by' => 2,
        ]);

        // === IF201 — Normalisasi Database (sudah lewat deadline) ===
        Submission::create([
            'assignment_id' => $tugasBD2->id,
            'user_id' => 4,
            'notes' => 'Normalisasi sampai 3NF sudah selesai.',
            'score' => 88,
            'feedback' => 'Normalisasi sudah benar, penjelasan kurang detail.',
            'submitted_at' => now()->subDays(5),
            'graded_at' => now()->subDays(2),
            'graded_by' => 3,
        ]);
        Submission::create([
            'assignment_id' => $tugasBD2->id,
            'user_id' => 5,
            'notes' => 'Berikut hasil normalisasinya.',
            'score' => 70,
            'feedback' => 'NF2 sudah benar, tapi NF3 ada kesalahan.',
            'submitted_at' => now()->subDays(4),
            'graded_at' => now()->subDays(2),
            'graded_by' => 3,
        ]);

        // === IF101 — Landing Page (yang sudah ada) ===
        Submission::create([
            'assignment_id' => 1,
            'user_id' => 4,
            'notes' => 'Landing page dengan tema restoran.',
            'score' => 90,
            'feedback' => 'Desainnya menarik, responsif.',
            'submitted_at' => now()->subDays(10),
            'graded_at' => now()->subDays(8),
            'graded_by' => 2,
        ]);

        // === SUBMISSION YANG BELUM DINILAI ===
        Submission::create([
            'assignment_id' => 1,
            'user_id' => 5,
            'notes' => 'Landing page tema portfolio pribadi.',
            'submitted_at' => now()->subDays(2),
        ]);
        Submission::create([
            'assignment_id' => 1,
            'user_id' => 6,
            'notes' => 'Landing page untuk UMKM.',
            'submitted_at' => now()->subDays(1),
        ]);

        // === SUBMISSION YANG BELUM DIKIRIM (simulasi draft) ===
        // Budi belum submit tugas Form Validasi
        // Ani belum submit tugas ERD
        // Citra belum submit tugas Linked List
    }
}
