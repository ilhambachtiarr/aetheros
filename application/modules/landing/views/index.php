<!DOCTYPE html>
<html lang="id" data-theme="night">
<head>
    <script>
    (function() {
        try {
            var saved = localStorage.getItem('athena_theme');
            if (saved && (saved === 'night' || saved === 'light')) {
                document.documentElement.setAttribute('data-theme', saved);
            }
        } catch(e) {}
    })();
    </script>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="AetherOS — Personal Growth Operating System berbasis 4 Pilar (Akademik, Karier, Reputasi, Energi) dengan Alignment Index & Intelligence Engine.">
    <title>AetherOS — Personal Growth Operating System</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Inter:wght@400;500;600&family=JetBrains+Mono:wght@400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="<?php echo base_url('assets/css/theme.css'); ?>?v=<?php echo filemtime(FCPATH.'assets/css/theme.css'); ?>">
</head>
<body>

<!-- Landing Navbar -->
<nav class="landing-nav navbar navbar-expand-lg sticky-top">
    <div class="container px-3 px-lg-4">
        <a class="navbar-brand sidebar-brand" href="<?php echo base_url(); ?>">
            <span class="logo-icon"><i class="bi bi-compass"></i></span>
            <span>AetherOS</span>
        </a>
        <div class="d-flex align-items-center gap-2 ms-auto">
            <?php if ($is_logged_in): ?>
                <a href="<?php echo base_url('dashboard'); ?>" class="btn btn-warning fw-bold px-3">
                    <i class="bi bi-speedometer2 me-1"></i> Buka Dashboard
                </a>
            <?php else: ?>
                <a href="<?php echo base_url('auth/login'); ?>" class="btn btn-secondary px-3">
                    <i class="bi bi-box-arrow-in-right me-1"></i> Masuk
                </a>
                <a href="<?php echo base_url('auth/register'); ?>" class="btn btn-warning fw-bold px-3" style="background:var(--accent-gold-gradient);color:#fff;border:none;">
                    <i class="bi bi-person-plus me-1"></i> Daftar Gratis
                </a>
            <?php endif; ?>
        </div>
    </div>
</nav>

<!-- Hero Section -->
<section class="hero-section">
    <div class="hero-glow"></div>
    <div class="container text-center position-relative" style="z-index:1;">
        <div class="d-inline-flex align-items-center gap-2 mb-3 px-3 py-1.5"
             style="background:var(--accent-gold-soft);color:var(--accent-gold);border:1px solid var(--accent-gold-glow);border-radius:30px;font-size:.82rem;font-weight:700;">
            <span>🚀 AETHER OS v2.0</span>
            <span style="opacity:.6;">|</span>
            <span>Personal Growth Operating System</span>
        </div>

        <h1 class="display-4 fw-extrabold mb-3" style="font-family:var(--font-display);letter-spacing:-0.04em;max-width:850px;margin:0 auto;line-height:1.15;">
            Kendalikan & Kembangkan <span class="text-gradient-gold">4 Pilar Kehidupan</span> Anda Secara Real-Time
        </h1>

        <p class="lead text-muted mb-4" style="max-width:680px;margin:1rem auto 2rem;font-size:1.05rem;line-height:1.65;">
            AetherOS membantu Anda melacak pilar <strong>Akademik, Karier, Reputasi, dan Energi</strong> dengan indikator <strong>Alignment Index</strong> untuk mencapai keseimbangan hidup yang optimal.
        </p>

        <div class="d-flex align-items-center justify-content-center gap-3 flex-wrap">
            <?php if ($is_logged_in): ?>
                <a href="<?php echo base_url('dashboard'); ?>" class="btn btn-lg btn-warning px-4 py-3 fw-bold" style="background:var(--accent-gold-gradient);color:#fff;border:none;border-radius:14px;box-shadow:0 8px 24px var(--accent-gold-glow);">
                    <i class="bi bi-grid-1x2-fill me-2"></i> Buka Dashboard Saya
                </a>
            <?php else: ?>
                <a href="<?php echo base_url('auth/register'); ?>" class="btn btn-lg btn-warning px-4 py-3 fw-bold" style="background:var(--accent-gold-gradient);color:#fff;border:none;border-radius:14px;box-shadow:0 8px 24px var(--accent-gold-glow);">
                    <i class="bi bi-rocket-takeoff-fill me-2"></i> Mulai Sekarang (Gratis)
                </a>
                <a href="<?php echo base_url('auth/login'); ?>" class="btn btn-lg btn-secondary px-4 py-3 fw-semibold" style="border-radius:14px;">
                    <i class="bi bi-box-arrow-in-right me-2"></i> Masuk ke Akun
                </a>
            <?php endif; ?>
        </div>
    </div>
</section>

<!-- 4 Pillars Section -->
<section class="py-5" style="border-top:1px solid var(--border-color);background:var(--bg-surface);">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="fw-bold" style="font-family:var(--font-display);">4 Pilar Utama Pertumbuhan</h2>
            <p class="text-muted" style="font-size:.92rem;">Dilengkapi skor Alignment Index terintegrasi untuk mencegah burnout.</p>
        </div>

        <div class="row g-4">
            <!-- Akademik -->
            <div class="col-md-6 col-lg-3">
                <div class="feature-card" style="border-top:3px solid var(--pillar-academic);">
                    <div class="d-flex align-items-center gap-3 mb-3">
                        <span class="icon-badge icon-badge-academic fs-4"><i class="bi bi-mortarboard-fill"></i></span>
                        <div>
                            <h5 class="m-0 fw-bold">Akademik</h5>
                            <span class="text-muted" style="font-size:.75rem;">IPK & KRS 8 Sem.</span>
                        </div>
                    </div>
                    <p class="text-muted" style="font-size:.82rem;line-height:1.6;">
                        Kelola mata kuliah per semester, hitung proyeksi IPK kumulatif, countdown UTS/UAS, dan pantau capaian CPL KK1.
                    </p>
                </div>
            </div>

            <!-- Karier -->
            <div class="col-md-6 col-lg-3">
                <div class="feature-card" style="border-top:3px solid var(--pillar-career);">
                    <div class="d-flex align-items-center gap-3 mb-3">
                        <span class="icon-badge icon-badge-career fs-4"><i class="bi bi-briefcase-fill"></i></span>
                        <div>
                            <h5 class="m-0 fw-bold">Karier</h5>
                            <span class="text-muted" style="font-size:.75rem;">Bug Bounty & GitHub</span>
                        </div>
                    </div>
                    <p class="text-muted" style="font-size:.82rem;line-height:1.6;">
                        Catat laporan temuan vulnerability (Bug Bounty), statistik Insight ID, commit GitHub, serta sertifikasi profesional.
                    </p>
                </div>
            </div>

            <!-- Reputasi -->
            <div class="col-md-6 col-lg-3">
                <div class="feature-card" style="border-top:3px solid var(--pillar-reputation);">
                    <div class="d-flex align-items-center gap-3 mb-3">
                        <span class="icon-badge icon-badge-reputation fs-4"><i class="bi bi-award-fill"></i></span>
                        <div>
                            <h5 class="m-0 fw-bold">Reputasi</h5>
                            <span class="text-muted" style="font-size:.75rem;">Social & Content</span>
                        </div>
                    </div>
                    <p class="text-muted" style="font-size:.82rem;line-height:1.6;">
                        Dokumentasikan pengabdian masyarakat, kontribusi komunitas teknis, dan statistik engagement konten Instagram.
                    </p>
                </div>
            </div>

            <!-- Energi -->
            <div class="col-md-6 col-lg-3">
                <div class="feature-card" style="border-top:3px solid var(--pillar-energy);">
                    <div class="d-flex align-items-center gap-3 mb-3">
                        <span class="icon-badge icon-badge-energy fs-4"><i class="bi bi-lightning-charge-fill"></i></span>
                        <div>
                            <h5 class="m-0 fw-bold">Energi</h5>
                            <span class="text-muted" style="font-size:.75rem;">Gym & Quality Time</span>
                        </div>
                    </div>
                    <p class="text-muted" style="font-size:.82rem;line-height:1.6;">
                        Pantau grafik berat badan, sesi gym, waktu berkualitas dengan orang terdekat, serta simpan galeri foto progress.
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- System Features Section -->
<section class="py-5">
    <div class="container">
        <div class="row align-items-center g-5">
            <div class="col-lg-6">
                <div class="d-inline-block px-3 py-1 mb-3" style="background:var(--pillar-academic-soft);color:var(--pillar-academic);border-radius:20px;font-size:.8rem;font-weight:700;">
                    🧠 Athena Intelligence Engine
                </div>
                <h2 class="fw-bold mb-3" style="font-family:var(--font-display);">Rule-Based Engine, Streaks, & Gamifikasi Badges</h2>
                <p class="text-muted mb-4" style="line-height:1.7;font-size:.92rem;">
                    Sistem otomatis tanpa dependency AI eksternal yang menghitung streak konsistensi belajar, gym, dan bug bounty, serta memberikan lencana pencapaian secara real-time.
                </p>
                <div class="d-flex flex-column gap-2.5">
                    <div class="d-flex align-items-center gap-2" style="font-size:.88rem;">
                        <i class="bi bi-check-circle-fill text-warning"></i>
                        <span><strong>Alignment Index:</strong> Skor keseimbangan 0–100 terintegrasi.</span>
                    </div>
                    <div class="d-flex align-items-center gap-2" style="font-size:.88rem;">
                        <i class="bi bi-check-circle-fill text-warning"></i>
                        <span><strong>Burnout Guard:</strong> Peringatan awal rasio jam kerja vs jam energi.</span>
                    </div>
                    <div class="d-flex align-items-center gap-2" style="font-size:.88rem;">
                        <i class="bi bi-check-circle-fill text-warning"></i>
                        <span><strong>Global Smart Search:</strong> Pencarian lintas pilar dengan kata kunci.</span>
                    </div>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="athena-card p-4 text-center" style="background:var(--card-gradient-dark);">
                    <div class="stat-number-gradient mb-2" style="font-size:3.5rem;">98.5</div>
                    <div class="text-warning fw-bold mb-3"><i class="bi bi-shield-check me-1"></i> Skor Alignment Index Optimal</div>
                    <p class="text-muted" style="font-size:.82rem;margin:0 auto;max-width:380px;">
                        Semua aktivitas terhubung secara otomatis untuk mendukung pertumbuhan pribadi yang terstruktur dan terukur.
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Footer -->
<footer class="app-footer text-center py-4" style="border-top:1px solid var(--border-color);">
    <div class="container d-flex flex-column flex-md-row align-items-center justify-content-between gap-2">
        <div>
            <strong style="font-family:var(--font-display);color:var(--text-primary);">AetherOS v2.0</strong>
            <span class="text-muted mx-2">&mdash;</span>
            <span class="text-muted">Personal Growth Operating System</span>
        </div>
        <div class="text-muted" style="font-size:.8rem;">
            Powered by CodeIgniter 3 HMVC & MySQL
        </div>
    </div>
</footer>

</body>
</html>
