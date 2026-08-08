<?php $current_theme = isset($current_theme) ? $current_theme : 'night'; ?>

<!-- ============================================================
     MAIN CONTAINER & TOP NAVBAR
     ============================================================ -->
<div class="main-container">

<nav class="app-navbar" id="app-navbar">

    <!-- Left: Page Title / Sidebar Toggle for Mobile -->
    <div class="d-flex align-items-center gap-2 gap-md-3">
        <button class="mobile-sidebar-toggle d-lg-none"
                id="mobile-sidebar-toggle"
                onclick="AetherOS.toggleSidebar()"
                title="Buka Menu Navigation">
            <i class="bi bi-list fs-3"></i>
        </button>
        <h1 class="navbar-page-title">
            <?php echo isset($page_title) ? htmlspecialchars($page_title) : 'Dashboard'; ?>
        </h1>
    </div>

    <!-- Right: Actions -->
    <div class="navbar-actions">

        <!-- Theme Toggle Button -->
        <button class="theme-toggle-btn"
                id="theme-toggle-btn"
                title="Toggle Theme (Night / Light)"
                onclick="AetherOS.toggleTheme()">
            <?php if ($current_theme === 'night'): ?>
                <i class="bi bi-moon-stars-fill"></i>
            <?php else: ?>
                <i class="bi bi-sun-fill"></i>
            <?php endif; ?>
        </button>

        <!-- Quick Capture Button -->
        <button class="btn btn-quick-capture"
                id="btn-quick-capture"
                data-bs-toggle="modal"
                data-bs-target="#modalQuickCapture"
                title="Tambah tugas atau aktivitas cepat">
            <i class="bi bi-plus-lg"></i>
            Quick Capture
        </button>

        <!-- User Profile Dropdown & Logout -->
        <div class="dropdown ms-1">
            <button class="btn btn-sm d-flex align-items-center gap-2"
                    type="button"
                    data-bs-toggle="dropdown"
                    aria-expanded="false"
                    style="background:var(--bg-input);border:1px solid var(--border-color);color:var(--text-primary);border-radius:var(--radius-md);padding:.45rem .75rem !important;">
                <div style="width:26px;height:26px;background:var(--accent-gold-soft);color:var(--accent-gold);border:1px solid var(--accent-gold-glow);border-radius:50%;display:flex;align-items:center;justify-content:center;font-weight:700;font-size:.78rem;">
                    <?php echo strtoupper(substr($user_name ?? 'U', 0, 1)); ?>
                </div>
                <span class="d-none d-md-inline-block" style="font-size:.82rem;font-weight:600;">
                    <?php echo htmlspecialchars($user_name ?? 'User'); ?>
                </span>
                <i class="bi bi-chevron-down" style="font-size:.7rem;color:var(--text-muted);"></i>
            </button>
            <ul class="dropdown-menu dropdown-menu-end p-2" style="background:var(--bg-surface);backdrop-filter:blur(20px);border:1px solid var(--border-color);border-radius:var(--radius-lg);box-shadow:var(--shadow-lg);min-width:200px;">
                <li class="px-2 py-1.5 mb-1" style="border-bottom:1px solid var(--border-color);">
                    <div style="font-weight:700;font-size:.84rem;color:var(--text-primary);"><?php echo htmlspecialchars($user_name ?? 'User'); ?></div>
                    <div style="font-size:.73rem;color:var(--text-muted);"><?php echo htmlspecialchars($user_email ?? 'user@athenaos.com'); ?></div>
                </li>
                <li>
                    <a class="dropdown-item d-flex align-items-center gap-2 p-2 rounded-2" href="<?php echo base_url('auth/logout'); ?>" style="font-size:.82rem;font-weight:600;color:#ef4444!important;">
                        <i class="bi bi-box-arrow-right"></i> Keluar (Logout)
                    </a>
                </li>
            </ul>
        </div>

    </div>

</nav><!-- /.app-navbar -->

<!-- ============================================================
     QUICK CAPTURE MODAL
     ============================================================ -->
<div class="modal fade" id="modalQuickCapture" tabindex="-1" aria-labelledby="modalQuickCaptureLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content" style="background: var(--bg-card); border: 1px solid var(--border-color); border-radius: var(--radius-lg); backdrop-filter: blur(20px);">
            <div class="modal-header" style="border-bottom: 1px solid var(--border-color);">
                <h5 class="modal-title" id="modalQuickCaptureLabel"
                    style="font-family: var(--font-display); font-weight: 700; color: var(--text-primary);">
                    <i class="bi bi-lightning-charge-fill me-2" style="color: var(--accent-gold);"></i>
                    Quick Capture
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <p style="color: var(--text-muted); font-size: 0.875rem; margin-bottom: 1.25rem;">
                    Tambah tugas atau aktivitas baru ke pilar yang sesuai.
                </p>
                <form id="form-quick-capture">
                    <!-- Title -->
                    <div class="mb-3">
                        <label for="qc-title" style="font-weight: 600; font-size: 0.85rem; color: var(--text-secondary); margin-bottom: 0.35rem; display:block;">
                            Judul Tugas / Aktivitas <span style="color: var(--pillar-energy);">*</span>
                        </label>
                        <input type="text"
                               id="qc-title"
                               name="title"
                               placeholder="e.g. Buat laporan PBO, Cek bug bounty..."
                               required
                               class="form-control"
                               style="background: var(--bg-input); border: 1px solid var(--border-color); color: var(--text-primary); border-radius: var(--radius-sm); padding: 0.65rem 1rem;">
                    </div>

                    <!-- Pillar Category -->
                    <div class="mb-3">
                        <label for="qc-pillar" style="font-weight: 600; font-size: 0.85rem; color: var(--text-secondary); margin-bottom: 0.35rem; display:block;">
                            Pilar <span style="color: var(--pillar-energy);">*</span>
                        </label>
                        <select id="qc-pillar"
                                name="pillar_category"
                                required
                                class="form-select"
                                style="background: var(--bg-input); border: 1px solid var(--border-color); color: var(--text-primary); border-radius: var(--radius-sm);">
                            <option value="" disabled selected>Pilih pilar...</option>
                            <option value="academic">📘 Akademik</option>
                            <option value="career">💼 Karier</option>
                            <option value="reputation">⭐ Reputasi</option>
                            <option value="energy">⚡ Energi</option>
                        </select>
                    </div>

                    <!-- Due Date & Duration (row) -->
                    <div class="row g-3 mb-3">
                        <div class="col-7">
                            <label for="qc-due-date" style="font-weight: 600; font-size: 0.85rem; color: var(--text-secondary); margin-bottom: 0.35rem; display:block;">
                                Deadline <span style="color: var(--pillar-energy);">*</span>
                            </label>
                            <input type="date"
                                   id="qc-due-date"
                                   name="due_date"
                                   required
                                   class="form-control"
                                   style="background: var(--bg-input); border: 1px solid var(--border-color); color: var(--text-primary); border-radius: var(--radius-sm);">
                        </div>
                        <div class="col-5">
                            <label for="qc-duration" style="font-weight: 600; font-size: 0.85rem; color: var(--text-secondary); margin-bottom: 0.35rem; display:block;">
                                Est. Jam
                            </label>
                            <input type="number"
                                   id="qc-duration"
                                   name="duration_hours"
                                   min="0.5"
                                   step="0.5"
                                   value="1"
                                   class="form-control"
                                   style="background: var(--bg-input); border: 1px solid var(--border-color); color: var(--text-primary); border-radius: var(--radius-sm); font-family: var(--font-mono);">
                        </div>
                    </div>

                </form>
            </div>
            <div class="modal-footer" style="border-top: 1px solid var(--border-color); gap: 0.6rem;">
                <button type="button"
                        class="btn btn-sm btn-secondary"
                        data-bs-dismiss="modal">
                    <i class="bi bi-x-lg me-1"></i> Batal
                </button>
                <button type="button"
                        class="btn btn-sm btn-quick-capture"
                        id="btn-qc-submit"
                        onclick="submitQuickCapture()">
                    <i class="bi bi-check2-circle me-1"></i> Simpan Tugas
                </button>
            </div>
        </div>
    </div>
</div>

<script>
function submitQuickCapture() {
    const form = document.getElementById('form-quick-capture');
    const title = document.getElementById('qc-title').value.trim();
    const pillar = document.getElementById('qc-pillar').value;
    const dueDate = document.getElementById('qc-due-date').value;
    const duration = document.getElementById('qc-duration').value || 1;

    if (!title || !pillar || !dueDate) {
        AetherOS.toast('Lengkapi semua field yang wajib diisi.', 'warning');
        return;
    }

    const baseUrl = document.querySelector('meta[name="base-url"]').getAttribute('content');
    AetherOS.formPost(
        `${baseUrl}dashboard/quick_capture`,
        { title, pillar_category: pillar, due_date: dueDate, duration_hours: duration },
        (data) => {
            if (data.status) {
                bootstrap.Modal.getInstance(document.getElementById('modalQuickCapture')).hide();
                form.reset();
                AetherOS.toast('Tugas berhasil ditambahkan!', 'success');
            } else {
                AetherOS.toast(data.message || 'Gagal menyimpan tugas.', 'error');
            }
        },
        () => { AetherOS.toast('Terjadi kesalahan jaringan.', 'error'); }
    );
}
</script>

<!-- START MAIN APP CONTENT AREA -->
<main class="app-content">
