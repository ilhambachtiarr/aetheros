# PRODUCT REQUIREMENT DOCUMENT (PRD)
## Project Name: AthenaOS (Personal Growth Operating System)
**Version:** 1.1.0
**Author:** Ilham Bachtiar
**Target Environment:** Laragon (Localhost)

---

## 0. Changelog v1.0.0 → v1.1.0

| # | Area | Perubahan |
|---|------|-----------|
| 1 | Pilar Akademik | Dari hardcoded "Semester 3 / 24 SKS" menjadi struktur **dinamis 8 semester, total 144 SKS**, dengan tabel `semesters` baru dan tracking IPK kumulatif + progres CPL lintas semester. |
| 2 | Pilar Energi (Gym) | Ditambahkan **Body Metrics** (tinggi badan tetap, berat badan yang bisa diedit kapan saja terlepas dari sesi gym), **Program Latihan Mingguan**, **upload foto progress** per sesi latihan, dan **grafik progress** berat badan/visual. |
| 3 | Tema & Desain | Dari "Dark Theme First" menjadi **dual-theme (Light Mode & Night Mode)** dengan identitas visual khas ("Growth Compass") agar tidak terlihat generik/template AI. |

> **Asumsi yang diambil** (mohon dikoreksi jika salah): Semester 1–2 berstatus `completed`, Semester 3 adalah `active` (24 SKS sesuai data KRS yang sudah ada), Semester 4–8 berstatus `planned`. Angka IPK semester 1–2 di seed data adalah placeholder yang wajib diganti dengan nilai riil Anda.

---

## 1. System Overview & Objectives
AthenaOS adalah sebuah "Personal Growth Operating System" berbasis web dengan arsitektur HMVC yang dirancang khusus untuk menyelaraskan, memantau, dan mengontrol aktivitas harian agar tetap berada dalam jalur (*on-track*) dengan target jangka panjang.

Aplikasi ini bertindak sebagai mesin penyeimbang (*equilibrium engine*) yang membagi seluruh aspek kehidupan ke dalam **3 Pilar Sasaran Utama** dan **1 Pilar Energi (Penyangga)**:

1. **Pilar Akademik (Academic Excellence)**: Mengelola perjalanan studi **penuh 8 semester (144 SKS total)**, menjaga IPK kumulatif >= 3.90, serta mendongkrak pencapaian CPL KK1 (pemrograman web/mobile) agar melampaui target prodi yaitu 85.00 (saat ini berada di angka 84.29). Semester berjalan saat ini adalah **Semester 3 (24 SKS)**.
2. **Pilar Karier (Career & Technical)**: Memantau konsistensi aktivitas keamanan siber (bug bounty pasca NASA Hall of Fame), progres rintisan edtech *Insight.ID*, mentoring HackClass, dan kontribusi kode di GitHub.
3. **Pilar Reputasi (Reputation & Network)**: Mengawal progres proyek pengabdian masyarakat bersama Bu Fersellia (untuk konversi SKS) dan mengelola antrean draf konten Instagram program studi.
4. **Pilar Energi (Energy Buffer & Defense Shield)**: Menjamin stabilitas fisik (gym/cardio dengan program latihan terjadwal untuk menaikkan berat badan, lengkap dengan tracking berat badan & foto progress) dan emosional (quality time bersama pasangan "Kunti Nafi'ah" dan Ibu) guna mencegah risiko *burnout*.

---

## 2. Core Features & Guardrails
* **Weighted Alignment Index**: Skor visual di dashboard utama untuk menilai keselarasan aktivitas berdasarkan bobot waktu pilar, divisualisasikan sebagai **Growth Compass** (radar/spider chart 4 arah pilar).
* **Dynamic Academic Progress**: Progres SKS (X/144) dan IPK kumulatif dihitung otomatis lintas seluruh semester yang sudah diinput, bukan hanya semester aktif.
* **Body Metrics & Progress Tracking**: Tinggi badan diinput sekali (bisa dikoreksi lewat Settings), berat badan dicatat sebagai log time-series terpisah yang bisa ditambah kapan saja (tidak harus dari sesi gym), dilengkapi grafik tren dan galeri foto progress.
* **Burnout Risk Assessment**: Memberikan peringatan dini via Toastify jika akumulasi jam kerja terlalu tinggi tanpa diimbangi pilar energi.
* **Data Integrity & Safe Delete**: Menghapus data mata kuliah (*courses*) tidak boleh menghapus data tugas (*tasks*), melainkan mengatur `course_id` menjadi `NULL`.
* **Simple Audit Trail**: Setiap aksi manipulasi data (Create, Update, Delete) wajib tercatat secara otomatis di sistem *logging* internal untuk pelacakan.
* **Dual Theme Engine**: Light Mode & Night Mode, tersimpan sebagai preferensi user, dengan identitas visual khas (lihat Bagian 3 & Modul 1).
* **Strictly No Over-Engineering (direvisi)**: Fokus penuh pada stabilitas fungsi PHP 8.1 dan fungsionalitas murni CI3 HMVC. Hindari penggunaan library pihak ketiga di luar kebutuhan fungsional — **kecuali dua pengecualian yang sudah disetujui**: (1) **Chart.js** khusus untuk grafik progress berat badan dan Growth Compass, dan (2) **Google Fonts** untuk tipografi tema. Di luar itu, tidak ada penambahan library tanpa persetujuan eksplisit.
* **Modular Isolation**: Setiap modul (Dashboard, Academic, Career, Reputation, Energy, Settings) dikembangkan secara terisolasi menggunakan extension HMVC.

---

## 3. Technology Stack & Environment
* **Web Server**: Laragon with Apache httpd-2.4.54
* **Programming Language**: PHP 8.1 (Strict types & null safety)
* **Backend Framework**: CodeIgniter 3.1.13 with Wiredesignz HMVC Extension
* **Database**: MySQL 8.0 (Managed via Navicat)
* **Frontend CSS**: Bootstrap 5, dikustomisasi dengan CSS variables untuk **dual theme (Light Mode / Night Mode)** — lihat token desain di Modul 1.
* **Typography**: Google Fonts — display face (heading) & body face dipasangkan secara sengaja, bukan default Bootstrap (lihat Modul 1).
* **Notification Libraries**:
    * SweetAlert2 (Untuk dialog konfirmasi hapus data)
    * Toastify JS (Untuk notifikasi instan sukses/error di sudut layar)
* **Charting Library (baru)**: Chart.js — dipakai secara terbatas untuk (a) grafik tren berat badan di modul Energy, dan (b) radar chart "Growth Compass" di dashboard. Tidak dipakai untuk hal lain agar tetap sesuai prinsip *no over-engineering*.
* **File Upload**: Native PHP `move_uploaded_file()` untuk foto progress, disimpan di `writable/uploads/progress_photos/` (di luar `assets/` agar tidak ter-commit ke repo publik), dengan validasi MIME type gambar & batas ukuran file di sisi server.

---

## 4. Directory Structure (HMVC)
```text
athenaos/
├── application/
│   ├── core/                 # Core extensions (MY_Controller, MY_Model)
│   └── modules/
│       ├── dashboard/        # Core dashboard, Alignment Index (Growth Compass), Quick Capture
│       ├── academic/         # Manajemen 8 semester / 144 SKS & Tracking CPL KK1
│       ├── career/           # Bug Bounty, Insight.ID, Github Log
│       ├── reputation/       # Progres Pengabdian & Queue IG Prodi
│       ├── energy/           # Gym Logger, Body Metrics, Weekly Program, Progress Photo, Quality Time
│       └── settings/         # Theme preference, profile (tinggi badan awal, dsb)
├── assets/                   # Custom CSS (theme tokens), JS (SweetAlert2, Toastify JS, Chart.js)
├── writable/
│   └── uploads/
│       └── progress_photos/  # Foto progress gym (tidak di-commit ke repo)
├── system/                   # CI3 Core Files
└── index.php                 # Entry Point
```

---

## 5. Database Schema (MySQL 8.0)

```sql
CREATE DATABASE IF NOT EXISTS athenaos_db;
USE athenaos_db;

-- ========================================================
-- PILAR AKADEMIK (REVISI: dinamis untuk 8 semester / 144 SKS)
-- ========================================================

-- 1. Tabel Semesters (BARU)
CREATE TABLE semesters (
    id INT AUTO_INCREMENT PRIMARY KEY,
    semester_number TINYINT NOT NULL UNIQUE,        -- 1 s/d 8
    academic_year VARCHAR(9) NOT NULL,               -- contoh: '2025/2026'
    sks_target INT NOT NULL DEFAULT 0,               -- total SKS yang diambil semester ini
    ipk_semester DECIMAL(3,2) NULL,                  -- IP semester ini (diisi setelah selesai)
    status ENUM('completed', 'active', 'planned') NOT NULL DEFAULT 'planned',
    start_date DATE NULL,
    end_date DATE NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Seed 8 semester (asumsi: sem 1-2 selesai, sem 3 aktif, sem 4-8 direncanakan)
-- Ganti nilai ipk_semester placeholder di bawah dengan IP riil Anda.
INSERT INTO semesters (semester_number, academic_year, sks_target, ipk_semester, status, start_date, end_date) VALUES
(1, '2024/2025', 20, 3.85, 'completed', '2024-09-01', '2025-01-15'),
(2, '2024/2025', 21, 3.88, 'completed', '2025-02-01', '2025-06-15'),
(3, '2025/2026', 24, NULL, 'active',    '2025-09-01', '2026-01-15'),
(4, '2025/2026', 20, NULL, 'planned',   '2026-02-01', '2026-06-15'),
(5, '2026/2027', 20, NULL, 'planned',   NULL, NULL),
(6, '2026/2027', 20, NULL, 'planned',   NULL, NULL),
(7, '2027/2028', 18, NULL, 'planned',   NULL, NULL),
(8, '2027/2028', 15, NULL, 'planned',   NULL, NULL);
-- Total target: 20+21+24+20+20+20+18+15 = 158 -> sesuaikan angka per semester
-- di aplikasi (via CRUD Settings/Academic) agar total pas 144 SKS sesuai kurikulum riil.

-- 2. Tabel Courses (direvisi: terhubung ke semester, tidak lagi hardcode "Semester 3")
CREATE TABLE courses (
    id INT AUTO_INCREMENT PRIMARY KEY,
    semester_id INT NOT NULL,
    course_code VARCHAR(20) NOT NULL UNIQUE,
    course_name VARCHAR(100) NOT NULL,
    sks INT NOT NULL,
    lecturer VARCHAR(100) NOT NULL,
    target_grade VARCHAR(2) DEFAULT 'A',
    final_grade VARCHAR(2) NULL,                      -- diisi setelah nilai keluar
    cpl_target VARCHAR(50) DEFAULT 'KK1',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (semester_id) REFERENCES semesters(id) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Seeding data riil KRS Semester 3 Ilham Bachtiar (semester_id = 3, sesuai seed di atas)
INSERT INTO courses (semester_id, course_code, course_name, sks, lecturer, target_grade, cpl_target) VALUES
(3, 'MKKKTI37', 'Arsitektur dan Organisasi Komputer', 2, 'FAHMI FACHRI, S.M., M.Kom., M.Kom.', 'A', 'KU1'),
(3, 'MKKUTI07', 'Basis Data', 3, 'GHUFRON ZAIDA MUFLIH, M.Kom', 'A', 'KK3'),
(3, 'MKKKTI14', 'Elektronika', 3, 'AHMAD AFTAH SYUKRON, S.Si., M.Si.', 'A', 'P1'),
(3, 'MKKKTI38', 'Interaksi Manusia dan Komputer', 2, 'ANISA LUTFIYANI, S.Kom, M.Pd.', 'A', 'KK1'),
(3, 'MKKKTI28', 'Jaringan Komputer dan Komunikasi Data', 3, 'FERSELLIA, S.Kom, M.Kom', 'A', 'KK4'),
(3, 'MKKUTI10', 'Metode Numerik', 3, 'ATHIYA MAHMUD HANNA, S.Si., M.Si.', 'A', 'P1'),
(3, 'MKKUTI06', 'Matematika Diskrit', 3, 'ENDANG WAHYUNINGSIH, M.Pd.', 'A', 'P1'),
(3, 'MKKKTI27', 'Pemrograman Berorientasi Objek', 3, 'DANNY DECZI NASDAL', 'A', 'KK1'),
(3, 'MKKTI09', 'Sistem Operasi', 2, 'AHMAD SAEKHU, M.Pd, M.Kom', 'A', 'KU1');

-- 3. Tabel CPL Tracking (BARU: progres CPL lintas semester, mis. KK1: 84.29 -> target 85.00)
CREATE TABLE cpl_tracking (
    id INT AUTO_INCREMENT PRIMARY KEY,
    cpl_code VARCHAR(20) NOT NULL UNIQUE,             -- contoh: 'KK1'
    description VARCHAR(150) NULL,
    target_score DECIMAL(5,2) NOT NULL,                -- contoh: 85.00
    current_score DECIMAL(5,2) NOT NULL DEFAULT 0.00,  -- contoh: 84.29, diupdate manual/berkala
    last_updated TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO cpl_tracking (cpl_code, description, target_score, current_score) VALUES
('KK1', 'Pemrograman Web/Mobile', 85.00, 84.29);

-- 4. Tabel Tasks (Checklist Tugas Utama) - tidak berubah struktur intinya
CREATE TABLE tasks (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(150) NOT NULL,
    pillar_category ENUM('academic', 'career', 'reputation', 'energy') NOT NULL,
    course_id INT NULL,
    duration_hours DECIMAL(4,2) DEFAULT 1.00,
    status ENUM('todo', 'doing', 'done') DEFAULT 'todo',
    due_date DATE NOT NULL,
    completed_at DATETIME NULL,
    FOREIGN KEY (course_id) REFERENCES courses(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 5. Tabel Career Logs - tidak berubah
CREATE TABLE career_logs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(150) NOT NULL,
    log_type ENUM('bug_bounty', 'insight_id', 'github_commit') NOT NULL,
    description TEXT,
    status_vulnerability ENUM('none', 'submitted', 'triaged', 'resolved', 'duplicated') DEFAULT 'none',
    duration_hours DECIMAL(4,2) DEFAULT 1.00,
    log_date DATE NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 6. Tabel Reputation Logs - tidak berubah
CREATE TABLE reputation_logs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(150) NOT NULL,
    log_type ENUM('community_service', 'instagram_content') NOT NULL,
    description TEXT,
    duration_hours DECIMAL(4,2) DEFAULT 1.00,
    log_date DATE NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ========================================================
-- PILAR ENERGI (REVISI: Body Metrics, Program Mingguan, Foto Progress)
-- ========================================================

-- 7. Tabel Energy Logs - ditambah relasi ke program latihan
CREATE TABLE energy_logs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(150) NOT NULL,
    log_type ENUM('gym', 'quality_time') NOT NULL,
    workout_program_id INT NULL,                      -- diisi jika log_type = 'gym' dan mengikuti program terjadwal
    duration_hours DECIMAL(4,2) DEFAULT 1.00,
    intensity ENUM('low', 'medium', 'high') DEFAULT 'medium',
    log_date DATE NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (workout_program_id) REFERENCES workout_programs(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 8. Tabel Body Profile (BARU: data yang jarang berubah - tinggi badan, target berat)
CREATE TABLE body_profile (
    id INT AUTO_INCREMENT PRIMARY KEY,
    height_cm DECIMAL(5,2) NOT NULL,                  -- diinput sekali di awal, bisa dikoreksi via Settings
    initial_weight_kg DECIMAL(5,2) NOT NULL,          -- snapshot berat badan awal saat setup
    target_weight_kg DECIMAL(5,2) NULL,               -- target berat badan (naik BB)
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 9. Tabel Weight Logs (BARU: time-series berat badan, TERPISAH dari energy_logs
--    supaya bisa diedit/ditambah kapan saja, tidak harus sehabis gym -
--    karena berat badan juga dipengaruhi faktor lain di luar latihan)
CREATE TABLE weight_logs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    weight_kg DECIMAL(5,2) NOT NULL,
    log_date DATE NOT NULL,
    note VARCHAR(255) NULL,                           -- contoh: "abis makan berat", "puasa", dll
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 10. Tabel Workout Programs (BARU: program latihan mingguan terjadwal)
CREATE TABLE workout_programs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    day_of_week ENUM('senin','selasa','rabu','kamis','jumat','sabtu','minggu') NOT NULL,
    focus_area VARCHAR(100) NOT NULL,                 -- contoh: 'Push Day', 'Leg Day', 'Cardio'
    target_description TEXT NULL,                     -- rincian target set/reps/durasi
    is_active BOOLEAN NOT NULL DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 11. Tabel Progress Photos (BARU: foto progress badan per sesi latihan)
CREATE TABLE progress_photos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    energy_log_id INT NULL,                           -- terhubung ke sesi gym tertentu (boleh NULL utk foto bebas)
    weight_at_time DECIMAL(5,2) NULL,                 -- berat badan saat foto diambil (opsional, untuk konteks grafik)
    photo_path VARCHAR(255) NOT NULL,                 -- path relatif di writable/uploads/progress_photos/
    taken_at DATE NOT NULL,
    notes TEXT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (energy_log_id) REFERENCES energy_logs(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ========================================================
-- SETTINGS (BARU: preferensi tema)
-- ========================================================

-- 12. Tabel User Settings (BARU: single-row config, karena aplikasi single-user)
CREATE TABLE user_settings (
    id INT AUTO_INCREMENT PRIMARY KEY,
    theme_preference ENUM('light', 'night') NOT NULL DEFAULT 'night',
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO user_settings (theme_preference) VALUES ('night');

-- 13. Tabel System Logs (Audit Trail) - tidak berubah
CREATE TABLE system_logs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    action_message TEXT NOT NULL,
    log_time TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
```

> **Catatan implementasi**: karena MySQL tidak mengizinkan forward reference antar `CREATE TABLE` dalam urutan di atas (`energy_logs` mereferensikan `workout_programs` yang didefinisikan sesudahnya), saat eksekusi riil buat dulu `workout_programs` **sebelum** `energy_logs`, atau tambahkan FK `workout_program_id` lewat `ALTER TABLE energy_logs ADD FOREIGN KEY ...` setelah kedua tabel ada. Urutan di atas sengaja disusun sesuai alur baca dokumen, bukan urutan eksekusi.

---

## 6. Detailed Functional Specifications

### Modul 1: Base Layout, Theme Engine & Asset Integration *(direvisi)*
* Desain sidebar layout menggunakan Bootstrap 5 dengan **dua tema: Light Mode & Night Mode**, di-toggle lewat switch di navbar dan disimpan ke tabel `user_settings`.
* **Identitas visual ("Growth Compass" design system)** — agar tidak terlihat generik/template AI, gunakan token berikut sebagai basis, bukan default Bootstrap:
    * **Warna**: Night Mode berbasis navy-charcoal gelap (bukan hitam pekat generik) dengan aksen emas hangat (terinspirasi laurel/owl Athena, simbol kebijaksanaan) sebagai warna identitas utama. Light Mode berbasis off-white hangat dengan aksen navy yang sama, sehingga kedua tema tetap terasa satu keluarga. Setiap pilar punya warna aksen sendiri yang konsisten di seluruh aplikasi (Akademik, Karier, Reputasi, Energi masing-masing punya hue berbeda) — ini bukan dekorasi, tapi cara pengguna mengenali pilar mana yang sedang dilihat sekilas mata.
    * **Tipografi**: pasangkan display face berkarakter (untuk judul/angka besar seperti skor Alignment Index) dengan body face yang netral dan mudah dibaca, plus satu monospace face khusus untuk angka/statistik (SKS, jam, IPK) supaya data terasa presisi seperti dashboard, bukan blog.
    * **Signature element**: **Growth Compass** — sebuah radar/spider chart 4 arah (Akademik, Karier, Reputasi, Energi) yang jadi elemen visual utama dashboard, menggantikan pola umum "kartu skor + gradient" yang generik. Skor Alignment Index ditampilkan di tengah compass.
    * **Layout**: hindari grid kartu seragam simetris; gunakan komposisi bento-grid asimetris di mana Growth Compass jadi elemen terbesar/tersorot, dikelilingi kartu-kartu pilar dengan ukuran bervariasi sesuai kepentingan data.
    * Hindari klise desain "AI-generated" yang umum: jangan pakai kombinasi krem+terracotta, jangan pakai near-black+neon-accent tunggal tanpa variasi, jangan pakai layout ala koran dengan garis tipis serba lurus tanpa alasan konten.
* **Notifications**: Integrasi global untuk CDN SweetAlert2 dan Toastify JS. Setiap aksi sukses (simpan/hapus) wajib memicu Toastify, sedangkan aksi konfirmasi (hapus data) wajib memicu SweetAlert2. Warna notifikasi tetap mengikuti token tema aktif.
* **Footer**: Menampilkan versi aplikasi, nama pengembang, dan tautan ke dokumentasi internal.
* **Aturan Khusus**: Setiap modul wajib mematuhi standar desain dan token tema global. Tidak diperbolehkan menambahkan library eksternal di luar yang sudah disetujui (SweetAlert2, Toastify, Chart.js, Google Fonts) tanpa persetujuan.

### Modul 2: Academic Tracker *(direvisi — dinamis 8 semester)*
* **Semester Switcher**: Dropdown/tab untuk memilih semester yang sedang dilihat (1–8). Hanya satu semester berstatus `active` pada satu waktu; perpindahan status (`planned` → `active` → `completed`) dilakukan manual oleh pengguna di akhir/awal semester.
* **SKS & IPK Progress (BARU)**: Kartu ringkasan menampilkan total SKS yang sudah ditempuh dari seluruh semester `completed` + `active` dibanding target 144 SKS, serta IPK kumulatif berjalan (rata-rata tertimbang dari `ipk_semester` yang sudah terisi).
* **Visualisasi Progres CPL KK1**: Menampilkan persentase pencapaian `cpl_tracking.current_score` terhadap `target_score`, dikombinasikan dengan tugas-tugas yang selesai pada mata kuliah bertag `cpl_target = 'KK1'` (semester aktif maupun historis).
* **Task Board**: Sistem Kanban mini (Todo, Doing, Done) khusus untuk mata kuliah pada semester yang sedang dipilih.
* **CRUD Semester & Course**: Pengguna dapat menambah semester baru beserta daftar mata kuliahnya (semester 4–8 saat ini masih placeholder dan wajib diisi manual ketika KRS riil tersedia).
* **Aturan Khusus**: Setiap tugas akademik yang diselesaikan wajib mencatat estimasi `duration_hours` untuk kalkulasi Alignment Index. Setiap course wajib terhubung ke `semester_id` yang valid — tidak boleh ada course tanpa semester induk.

### Modul 3: Career Log (Pilar 2) *(tidak berubah)*
* **Bug Bounty Tracker**: Logger sederhana untuk mencatat celah keamanan yang ditemukan (terutama tingkat kerentanan: Low, Medium, High, Critical).
* **Freelance Project Tracker**: Modul untuk mencatat progres Insight.ID, Mentoring di Bootcamp HackClass, dan kontribusi kode di GitHub.
* **Aturan Khusus**: Setiap log karier yang dicatat wajib mencatat estimasi `duration_hours` untuk kalkulasi Alignment Index.

### Modul 4: Reputation Tracker (Pilar 3) *(tidak berubah, dipisah dari Energy untuk kejelasan)*
* Modul untuk mencatat progres pengabdian masyarakat bersama Bu Fersellia dan antrean konten Instagram program studi.
* **Aturan Khusus**: Setiap aktivitas reputasi yang dicatat wajib mencatat estimasi `duration_hours` untuk kalkulasi Alignment Index.

### Modul 5: Energy Tracker — Body Metrics & Training (Pilar 4) *(direvisi total)*
* **Onboarding Body Profile**: Saat pertama kali dipakai, pengguna mengisi tinggi badan dan berat badan awal (tersimpan di `body_profile`). Tinggi badan dianggap tetap, hanya bisa dikoreksi manual lewat Settings jika ada kesalahan input.
* **Weight Log (terpisah dari sesi gym)**: Pengguna bisa menambah catatan berat badan kapan saja lewat halaman "Body Metrics", tidak terikat pada sesi latihan — karena berat badan dipengaruhi banyak faktor selain olahraga (makan, tidur, dll). Setiap entri weight log opsional diberi catatan singkat.
* **Program Latihan Mingguan**: Pengguna mengatur jadwal latihan per hari (Senin–Minggu) dengan fokus area dan target (`workout_programs`). Program ini yang tampil sebagai checklist/reminder harian di dashboard.
* **Sesi Latihan & Foto Progress**: Setiap kali mencatat sesi gym di `energy_logs` (log_type = 'gym'), pengguna bisa opsional upload foto progress tubuh, yang tersimpan di `progress_photos` beserta berat badan saat itu untuk konteks. Foto divalidasi tipe file gambar dan ukuran maksimum di sisi server sebelum disimpan ke `writable/uploads/progress_photos/`.
* **Grafik Progress**: Halaman Body Metrics menampilkan grafik tren berat badan (line chart, Chart.js) dari `weight_logs`, serta galeri foto progress yang diurutkan berdasarkan tanggal supaya perubahan bentuk badan terlihat berjalannya waktu.
* **Quality Time Tracker**: Modul untuk mencatat aktivitas *quality time* bersama pasangan (Kunti Nafi'ah) dan keluarga, dengan durasi dan intensitas, tetap tersimpan di `energy_logs` (log_type = 'quality_time').
* **Aturan Khusus**: Setiap aktivitas energi (gym maupun quality time) wajib mencatat estimasi `duration_hours` untuk kalkulasi Alignment Index. Berat badan TIDAK dihitung sebagai bagian Alignment Index — hanya dipakai untuk grafik progress pribadi.

### Modul 6: Unified Dashboard — The Brain *(direvisi visual & formula akademik)*
* **Alignment Index**: Ditampilkan sebagai **Growth Compass** (radar chart 4 arah). Skor dihitung berdasarkan bobot yang telah ditentukan untuk setiap pilar:

  `Alignment Index = (0.4 × Academic Score) + (0.3 × Career Score) + (0.2 × Reputation Score) + (0.1 × Energy Score)`

  Dengan revisi untuk **Academic Score** agar konsisten dengan struktur multi-semester:

  `Academic Score = (60% × Task Completion Rate Semester Aktif) + (40% × min(1, CPL KK1 current_score ÷ target_score))`

  *(Career Score, Reputation Score, dan Energy Score mengikuti pola task/log completion rate yang sudah berjalan di v1.0.0 — tidak berubah.)*
* **Burnout Risk Assessment**: Menampilkan risiko burnout berdasarkan frekuensi aktivitas, durasi, dan intensitas. Jika dalam 7 hari terakhir akumulasi jam kerja Akademik + Karier > 40 jam, namun jam pilar Energi (Gym + Quality Time) < 5 jam, dashboard akan memicu peringatan Toastify merah berbunyi: "Warning: High Burnout Risk. Ambil jeda dan jadwalkan quality time bersama Kunti Nafi'ah / Keluarga / Teman."
* **SKS & IPK Overview (BARU)**: Ringkasan kecil di dashboard menampilkan progres total SKS (X/144) dan IPK kumulatif, sebagai konteks jangka panjang di luar Growth Compass.
* **Quick Capture**: Tombol di sudut kanan atas untuk menambahkan tugas/aktivitas secara instan tanpa harus berpindah modul. Input minimal: `title`, `pillar_category`, `due_date`. Input opsional: `course_id` (jika akademik, otomatis difilter ke semester aktif), `duration_hours`.

---

## 7. Execution Flow & Guardrails for Claude Sonnet
* **Modular Development**: Setiap modul dikembangkan secara terisolasi. Claude Sonnet harus memastikan bahwa perubahan pada satu modul tidak memengaruhi modul lainnya — termasuk memastikan penambahan modul `settings` tidak mengubah logika modul lain di luar pemanggilan `theme_preference`.
* **Code Review**: Setiap commit harus melalui proses review otomatis untuk memastikan tidak ada *breaking changes* pada modul lain.
* **Testing**: Setiap modul harus memiliki unit test dan integrasi test, termasuk test migrasi skema baru (`semesters`, `body_profile`, `weight_logs`, `workout_programs`, `progress_photos`, `user_settings`). Claude Sonnet wajib menjalankan semua test sebelum melakukan commit.
* **Documentation**: Setiap modul harus memiliki dokumentasi yang jelas, termasuk diagram alur, contoh penggunaan, dan catatan pengembangan.
* **Deployment**: Setelah semua modul selesai dan diuji, Claude Sonnet harus menggabungkan modul-modul tersebut ke dalam branch utama dan melakukan deployment ke server Laragon untuk pengujian akhir.
* **Continuous Improvement**: Setelah deployment, Claude Sonnet harus memantau kinerja aplikasi dan mengumpulkan umpan balik dari pengguna untuk iterasi berikutnya.
* **Security**: Semua input pengguna divalidasi dan disanitasi untuk mencegah SQL injection, XSS, dan CSRF. Upload foto progress wajib divalidasi MIME type dan ekstensi gambar (jpg/jpeg/png/webp), disimpan dengan nama file ter-hash (bukan nama asli), dan disajikan lewat controller (bukan akses direct path) agar tidak bisa dieksekusi sebagai script.
* **Backup & Recovery**: Mekanisme backup otomatis untuk database dan file penting (termasuk folder `writable/uploads/progress_photos/`). Rencana pemulihan bencana harus diuji secara berkala.
* **Scalability**: Arsitektur dirancang agar dapat menangani peningkatan jumlah data (144 SKS lintas 8 semester, ratusan foto progress) tanpa perlu over-engineering — cukup index yang tepat di kolom FK dan tanggal.
* **User Experience**: Antarmuka intuitif dan responsif di kedua tema (Light & Night Mode), termasuk kontras warna yang tetap memenuhi standar keterbacaan (WCAG AA) di kedua mode.
* **Logging & Monitoring**: Sistem logging untuk melacak kesalahan dan aktivitas pengguna, termasuk upload foto progress dan perubahan status semester.
* **Compliance**: Aplikasi mematuhi perlindungan data pribadi, khususnya untuk foto progress tubuh yang bersifat sensitif — akses hanya untuk pengguna yang sudah login.
* **Maintenance**: Jadwal pemeliharaan rutin untuk memperbarui dependensi (termasuk Chart.js versi terbaru), memperbaiki bug, dan meningkatkan fitur.
* **Frictionless Input**: Halaman dashboard wajib menyediakan tombol "Quick Capture" di sudut kanan atas untuk menginputkan tugas secara instan tanpa harus berpindah modul.
* **Data Integrity**: Setiap perubahan data harus dicatat dalam log untuk audit trail. Menghapus data mata kuliah (courses) tidak boleh menghapus data tugas (tasks), melainkan menetapkan `course_id` menjadi `NULL`. Menghapus `workout_programs` tidak boleh menghapus riwayat `energy_logs` yang sudah tercatat, melainkan menetapkan `workout_program_id` menjadi `NULL`.
* **No Over-Engineering**: Hindari penulisan kode JavaScript yang terlalu rumit di luar dua pengecualian yang sudah disetujui (Chart.js, Google Fonts). Utamakan stabilitas fungsi PHP 8.1 dan fungsionalitas murni CI3 HMVC.
