# AGENTS.md — AthenaOS

Konteks ini berlaku untuk SEMUA sesi agent di proyek ini. Baca `PRD.md` di root
sebelum mengerjakan apa pun — dokumen ini hanya ringkasan aturan keras, bukan pengganti PRD.

## Apa proyek ini
AthenaOS: Personal Growth Operating System berbasis CodeIgniter 3 HMVC untuk
melacak 4 pilar (Akademik, Karier, Reputasi, Energi) dengan sebuah Alignment
Index sebagai skor keseimbangan. Detail lengkap: `PRD.md` v1.1.0.

## Stack (jangan diganti tanpa persetujuan eksplisit dari user)
- PHP 8.1 (strict types), CodeIgniter 3.1.13 + Wiredesignz HMVC
- MySQL 8.0
- Bootstrap 5 + CSS variables custom untuk dual theme (Light / Night)
- SweetAlert2 (konfirmasi hapus), Toastify JS (notifikasi sukses/error)
- Chart.js — HANYA untuk grafik berat badan (Energy) dan Growth Compass radar chart (Dashboard). Jangan pakai untuk hal lain.
- Google Fonts — HANYA untuk tipografi tema (display + body + mono face)

## Aturan keras (hard constraints)
1. **No over-engineering.** Tidak ada library JS/PHP baru di luar yang disebut di atas tanpa persetujuan eksplisit. Jangan tambahkan framework JS (Vue/React/dll), jangan tambahkan ORM di luar CI3 Active Record.
2. **Modular isolation.** Setiap modul (`dashboard`, `academic`, `career`, `reputation`, `energy`, `settings`) berdiri sendiri di `application/modules/`. Mengerjakan satu modul TIDAK BOLEH mengubah file milik modul lain, kecuali menambah entri menu/sidebar global yang memang shared.
3. **Safe delete.** Hapus `courses` → set `tasks.course_id = NULL`, JANGAN cascade delete tasks. Hapus `workout_programs` → set `energy_logs.workout_program_id = NULL`.
4. **Audit trail wajib.** Setiap create/update/delete pada tabel manapun harus menulis baris ke `system_logs`.
5. **`duration_hours` wajib** untuk setiap task/log yang selesai (academic, career, reputation, energy) — dipakai untuk kalkulasi Alignment Index.
6. **Notifikasi konsisten**: aksi konfirmasi hapus → SweetAlert2; aksi sukses/gagal simpan → Toastify.
7. **Upload file (foto progress)**: validasi MIME type gambar + ukuran di server, simpan dengan nama file ter-hash di `writable/uploads/progress_photos/`, sajikan lewat controller — bukan direct path access.
8. **Jangan sentuh skema tabel modul lain** saat mengerjakan satu modul, kecuali migrasi DB memang mencakup keduanya (jelaskan di plan sebelum eksekusi).

## Definition of done per modul
Sebelum menyatakan modul selesai, agent WAJIB:
- Menjalankan unit test + integration test modul tsb dan melaporkan hasilnya.
- Memverifikasi tidak ada perubahan file di luar modul yang ditugaskan (`git diff --stat`).
- Membuat ringkasan singkat: file yang dibuat/diubah, tabel yang disentuh, dan hal yang butuh review manual dari user.
- TIDAK melakukan commit/merge ke branch utama tanpa persetujuan user.

## Referensi
- Spesifikasi lengkap: `PRD.md` (root proyek)
- Skema database: Bagian 5 PRD
- Spesifikasi fungsional per modul: Bagian 6 PRD
