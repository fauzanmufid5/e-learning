# E-Learning Platform

Platform e-learning berbasis web untuk perguruan tinggi, dibangun dengan Laravel 12 dan Livewire 4.

## Tech Stack

| Layer | Teknologi |
|-------|-----------|
| Backend | Laravel 12 + PHP 8.2 |
| Frontend | Livewire 4.3 + Tailwind CSS + Alpine.js |
| Build Tool | Vite 7.x |
| Auth | Laravel Breeze |
| Database | SQLite (default) / MySQL / PostgreSQL |
| Backup | Spatie Laravel Backup |
| Testing | Pest PHP |

## Fitur Utama

### Tiga Role Pengguna
- **Admin** - Kelola user, semester, jadwal, backup, statistik, pengumuman
- **Dosen** - Kelola mata kuliah, tugas, kuis, materi, bank soal, forum, nilai mahasiswa
- **Mahasiswa** - Enroll mata kuliah, kumpulkan tugas, kerjakan kuis, lihat nilai, forum diskusi

### Modul Aplikasi
| Modul | Deskripsi |
|-------|-----------|
| Dashboard | Ringkasan data berdasarkan role pengguna |
| Manajemen Mata Kuliah | CRUD mata kuliah, enrol/unenroll mahasiswa |
| Modul & Materi | Struktur materi per mata kuliah dengan upload file |
| Tugas & Pengumpulan | Pembuatan tugas, pengumpulan, penilaian (individu & bulk), export CSV |
| Kuis & Soal | Kuis berbatas waktu, auto-grading, review jawaban, bank soal |
| Forum Diskusi | Thread dan balasan per mata kuliah |
| Pengumuman | Pengumuman berdasarkan tipe dan target role |
| Kalender | Kalender interaktif dengan deadline tugas dan jadwal kuis |
| Jadwal Kuliah | Jadwal mingguan untuk mahasiswa dan dosen |
| Nilai & Progress | Transkrip nilai, progress per mata kuliah, monitoring dosen |
| Notifikasi | Notifikasi berbasis database (4 tipe) |
| Manajemen User | CRUD user dengan filter role |
| Backup & Restore | Backup database dengan Spatie Laravel Backup |
| Pengaturan | Konfigurasi aplikasi (nama, URL, session) |
| Statistik | Analitik sistem untuk admin |
| Activity Log | Log aktivitas pengguna |

## Instalasi

### Prasyarat
- PHP >= 8.2
- Composer
- Node.js & NPM
- SQLite / MySQL / PostgreSQL

### Setup

```bash
# Clone repository
git clone <repository-url>
cd e-learning

# Install dependencies PHP
composer install

# Setup environment
cp .env.example .env
php artisan key:generate

# Setup database (SQLite default)
touch database/database.sqlite
php artisan migrate

# Seed data dummy
php artisan db:seed

# Install dependencies JS
npm install
npm run build
```

### Menjalankan Aplikasi

```bash
# Jalankan semua layanan sekaligus (recommended)
composer dev

# Atau jalankan manual
php artisan serve
npm run dev
```

### Data Dummy

Jalankan `php artisan db:seed` untuk membuat data test:

| Role | Email | Password |
|------|-------|----------|
| Admin | admin@example.com | password |
| Dosen | dosen1@example.com | password |
| Mahasiswa | mahasiswa1@example.com | password |

## Testing

```bash
php artisan test
```

## Struktur Database

22 tabel yang mencakup:
- **Users** dengan 3 role (admin, dosen, mahasiswa)
- **Courses** dengan enrollments, modules, materials
- **Assignments** dengan submissions dan rubric grades
- **Quizzes** dengan questions, attempts, dan question bank
- **Forum** dengan threads dan replies
- **Announcements**, **Schedules**, **Semesters**, **Notifications**

## Arsitektur

- **43 Livewire Components** sebagai controller utama
- **RoleMiddleware** untuk otorisasi berbasis role di route level
- **4 Policies** (Course, Assignment, Quiz, Submission) untuk otorisasi model
- **4 Notification types** (GradeReleased, NewAssignment, NewSubmission, QuizReminder)
- **Scheduled Tasks** untuk backup harian dan cleanup session

## License

MIT License
