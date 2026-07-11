<?php

namespace Database\Seeders;

use App\Models\Announcement;
use App\Models\User;
use Illuminate\Database\Seeder;

class AnnouncementSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::where('email', 'admin@e-learning.test')->first();
        $dosen = User::where('email', 'andi@e-learning.test')->first();

        Announcement::create([
            'title' => 'Pemberitahuan Libur Nasional',
            'content' => 'Libur nasional memperingati hari kemerdekaan pada tanggal 17 Agustus 2026. Kegiatan belajar mengajar diliburkan.',
            'type' => 'umum',
            'target_role' => 'all',
            'author_id' => $admin->id,
            'is_pinned' => true,
            'published_at' => now()->subDays(2),
        ]);

        Announcement::create([
            'title' => 'Pendaftaran Semester Baru',
            'content' => 'Pendaftaran semester ganjil 2026/2027 telah dibuka. Silakan lakukan pengisian KRS melalui sistem.',
            'type' => 'akademik',
            'target_role' => 'mahasiswa',
            'author_id' => $admin->id,
            'is_pinned' => false,
            'published_at' => now()->subDays(5),
        ]);

        Announcement::create([
            'title' => 'Pemeliharaan Sistem',
            'content' => 'Akan dilakukan pemeliharaan sistem pada hari Minggu, 12 Juli 2026 pukul 02.00 - 06:00 WIB. Sistem tidak dapat diakses sementara.',
            'type' => 'darurat',
            'target_role' => 'all',
            'author_id' => $admin->id,
            'is_pinned' => false,
            'published_at' => now()->subWeek(),
        ]);

        Announcement::create([
            'title' => 'Jadwal UTS Semester Ganjil',
            'content' => 'Ujian Tengah Semester akan dilaksanakan mulai tanggal 15 Oktober 2026. Silakan cek jadwal masing-masing mata kuliah.',
            'type' => 'akademik',
            'target_role' => 'all',
            'author_id' => $dosen->id,
            'is_pinned' => false,
            'published_at' => now()->subDays(3),
        ]);
    }
}
