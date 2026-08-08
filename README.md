<div align="center">

# ⚡ AetherOS v2.0 — Personal Growth Operating System

**AetherOS (AthenaOS)** adalah sistem operasi manajemen pertumbuhan pribadi berbasis **CodeIgniter 3 HMVC** yang dirancang untuk melacak dan menyeimbangkan 4 pilar utama kehidupan secara real-time dengan kalkulasi otomatis **Alignment Index**.

[![CodeIgniter](https://img.shields.io/badge/CodeIgniter-3.1.13-dd4814?style=flat-square&logo=codeigniter)](https://codeigniter.com)
[![PHP](https://img.shields.io/badge/PHP-8.1%20%2F%208.2-777bb4?style=flat-square&logo=php)](https://php.net)
[![Bootstrap](https://img.shields.io/badge/Bootstrap-5.3-7952b3?style=flat-square&logo=bootstrap)](https://getbootstrap.com)
[![MySQL](https://img.shields.io/badge/MySQL-8.0-4479a1?style=flat-square&logo=mysql)](https://mysql.com)
[![License](https://img.shields.io/badge/License-MIT-green?style=flat-square)](#license)
[![Deployment](https://img.shields.io/badge/Deployment-GitHub%20Actions%20%2B%20FTP-blue?style=flat-square&logo=githubactions)](https://github.com/features/actions)

[Demo Live App](https://aetheros.infinityfree.io/) &middot; [Dokumentasi PRD](./PRD.md) &middot; [Fitur Utama](#-fitur-utama)

</div>

---

## 🌟 Mengapa AetherOS?

Pertumbuhan pribadi sering kali tidak seimbang ketika seseorang berfokus hanya pada satu bidang (misalnya mengejar karier tetapi mengabaikan kesehatan fisik atau akademik). **AetherOS** memecahkan masalah ini dengan menggabungkan pelacakan 4 pilar dalam satu dashboard terpadu yang dilengkapi dengan **Alignment Index Score (0–100)**.

---

## 🚀 Fitur Utama & 4 Pilar Pertumbuhan

### 1. 🎓 Pilar Akademik
- **IPK & KRS Tracker**: Manajemen mata kuliah per semester (1–8), jumlah SKS, dan nilai target.
- **Kalkulator Proyeksi IPK**: Perhitungan otomatis IPK kumulatif dan proyeksi target kelulusan.
- **Tugas & Assignment**: Daftar tugas akademik dengan estimasi durasi jam, deadline, dan pembaruan status interaktif (`TODO`, `DOING`, `DONE`).
- **CPL Tracking & Countdown**: Pemantauan Capaian Pembelajaran Lulusan & penghitung mundur UTS/UAS.

### 2. 💼 Pilar Karier
- **Bug Bounty & Vulnerability Log**: Dokumentasi laporan temuan celah keamanan (YesWeHack, HackerOne, dll.) beserta keparahan (CVSS/Severity) dan reward.
- **GitHub Insight**: Pelacakan statistik commit dan kontribusi open-source.
- **Sertifikasi Profesional**: Pelacakan lisensi & sertifikasi kompetensi industri.

### 3. 🏅 Pilar Reputasi
- **Pengabdian Masyarakat & Komunitas**: Pencatatan aktivitas kontribusi sosial dan komunitas teknis.
- **Engagement Content Tracker**: Pemantauan statistik interaksi dan konten publikasi (Instagram/LinkedIn).
- **Arsip Sertifikat**: Pengarsipan sertifikat keahlian dan penghargaan.

### 4. ⚡ Pilar Energi (Kesehatan & Kebugaran)
- **Weight Tracking & Chart.js**: Visualisasi grafik progres berat badan interaktif.
- **Gym & Quality Time Log**: Pelacakan aktivitas kebugaran, durasi workout, dan waktu istirahat berkualitas.
- **Galeri Foto Progress**: Upload foto transformasi fisik aman lewat Controller Endpoint, lengkap dengan fitur **Eye Preview Modal Lightbox (Landscape/Portrait)**.

---

## ⚙️ Fitur Sistem & Arsitektur

- **🧠 Alignment Index Engine**: Formula kalkulasi skor keseimbangan hidup real-time berdasarkan proporsi durasi jam aktivitas di 4 pilar.
- **🎯 Intelligence & Gamifikasi Badges**: Pelacakan konsistensi *Streaks* aktivitas dan penghargaan lencana (*Badges*) berbasis aturan (*Rule-Based Engine*).
- **🌓 Dual Theme Engine (Night / Light Mode)**: Peralihan tema instan (*zero-flicker*) yang tersinkronisasi otomatis dengan database preferensi pengguna.
- **🔐 Multi-User Data Isolation**: Keamanan data tingkat baris (*Row-Level User Scoping*) di seluruh modul.
- **📋 Audit Trail Logging**: Pencatatan otomatis setiap aksi Tambah, Edit, dan Hapus ke `system_logs`.
- **🔄 Auto-Preserved Tab Navigation**: Posisi tab aktif tetap terjaga secara otomatis setelah reload/simpan data.

---

## 🛠️ Tech Stack

- **Backend Framework**: CodeIgniter 3.1.13 + Wiredesignz HMVC (Modular Extensions)
- **Language**: PHP 8.1 / 8.2 (Strict Types & Linux Case-Sensitivity Ready)
- **Database**: MySQL 8.0 / MariaDB
- **Frontend & Styling**: Vanilla CSS Variables (Custom Design System) + Bootstrap 5.3
- **Libraries & UI Components**:
  - [Chart.js](https://www.chartjs.org/) — Visualisasi grafik berat badan & Growth Compass
  - [SweetAlert2](https://sweetalert2.github.io/) — Dialog konfirmasi penghapusan data
  - [Toastify JS](https://apvarun.github.io/toastify-js/) — Notifikasi toast real-time
  - [Bootstrap Icons](https://icons.getbootstrap.com/) — Ikonografi sistem

---

## 📂 Struktur Direktori HMVC

```text
AthenaOS/
├── application/
│   ├── core/
│   │   └── MY_Controller.php      # Base Core Controller & Guard Auth
│   ├── modules/
│   │   ├── academic/              # Modul Akademik (KRS, Tugas, CPL)
│   │   ├── auth/                  # Modul Autentikasi (Login, Register)
│   │   ├── career/                # Modul Karier (Bug Bounty, GitHub, Certs)
│   │   ├── dashboard/             # Modul Dashboard (Alignment Index & Radar)
│   │   ├── energy/                # Modul Energi (Berat Badan, Workout, Foto Progress)
│   │   ├── intelligence/          # Modul Intelligence Engine (Streaks & Badges)
│   │   ├── reputation/            # Modul Reputasi (Kontribusi, Instagram)
│   │   ├── search/                # Modul Global Search Engine
│   │   └── settings/              # Modul Pengaturan (Tema & Weight Alignment)
│   └── third_party/
│       └── MX/                    # Modular Extensions (HMVC Engine)
├── assets/
│   ├── css/theme.css              # Design System & Dual Theme Tokens
│   └── js/athenaos.js             # Global Utilities & Tab Persistence Engine
├── database/
│   └── athenaos_db.sql            # Skema Database & Sample Seed Data
└── .github/
    └── workflows/
        └── deploy.yml             # GitHub Actions CI/CD Pipeline
```

---

## 💻 Panduan Instalasi Lokal (Laragon / XAMPP)

1. **Clone Repository**:
   ```bash
   git clone https://github.com/USERNAME_ANDA/AthenaOS.git
   cd AthenaOS
   ```

2. **Setup Database**:
   - Buat database baru bernama `athenaos_db` di MySQL/phpMyAdmin.
   - Import file `database/athenaos_db.sql` ke dalam database tersebut.

3. **Jalankan di Web Server**:
   - Jika menggunakan Laragon, buka `http://localhost/AthenaOS/`.

---

## 🤖 Setup CI/CD Deployment (GitHub Actions → InfinityFree)

AetherOS dilengkapi dengan pipeline CI/CD otomatis via FTP:

1. **Push Kode ke GitHub**:
   ```bash
   git init
   git add .
   git commit -m "feat: initial commit with CI/CD"
   git branch -M main
   git remote add origin https://github.com/USERNAME_ANDA/AthenaOS.git
   git push -u origin main
   ```

2. **Konfigurasi GitHub Secrets**:
   Buka repository di GitHub → **Settings** → **Secrets and variables** → **Actions** → **New repository secret**:

   | Name | Description |
   | :--- | :--- |
   | `FTP_SERVER` | Host FTP InfinityFree (misal: `ftpupload.net`) |
   | `FTP_USERNAME` | Username FTP InfinityFree (misal: `if0_42566160`) |
   | `FTP_PASSWORD` | Password FTP / Akun InfinityFree (`Bachtiar51`) |
   | `DB_HOST` | Host MySQL InfinityFree (`sql201.infinityfree.com`) |
   | `DB_USER` | Username MySQL (`if0_42566160`) |
   | `DB_PASS` | Password MySQL (`Bachtiar51`) |
   | `DB_NAME` | Nama Database MySQL (`if0_42566160_aetheros`) |

3. **Otomatisasi Live**: Setiap kali Anda melakukan `git push origin main`, GitHub Actions akan men-deploy perubahan secara otomatis ke server InfinityFree dalam ~1–2 menit!

---

## 📝 Lisensi

Proyek ini dirilis di bawah lisensi [MIT License](license.txt).

<div align="center">
  <sub>Dikembangkan dengan ❤️ untuk Optimalisasi Pertumbuhan Pribadi Berkelanjutan.</sub>
</div>
