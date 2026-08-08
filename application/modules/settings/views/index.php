<!-- ============================================================
     PENGATURAN & AUDIT TRAIL
     AetherOS v2.0 (V2 Foundation)
     ============================================================ -->

<!-- Page Header -->
<div class="d-flex align-items-center justify-content-between mb-4">
    <div>
        <h2 style="font-family:var(--font-display);font-weight:800;font-size:1.8rem;margin:0;color:var(--text-primary);letter-spacing:-0.02em;">
            ⚙️ Pengaturan & Audit Trail
        </h2>
        <p style="color:var(--text-muted);margin:.35rem 0 0;font-size:.9rem;">
            Atur preferensi tampilan dan pantau log aktivitas sistem secara transparan.
        </p>
    </div>
</div>

<div class="row g-4">

    <!-- V2 Quick Nav Cards -->
    <div class="col-12">
        <div class="row g-3">
            <!-- Alignment Weight -->
            <div class="col-sm-6 col-lg-3">
                <a href="<?php echo base_url('settings/alignment_weights'); ?>" class="text-decoration-none">
                    <div class="athena-card d-flex align-items-center gap-3 h-100"
                         style="border-left:3px solid var(--accent-gold);transition:transform .2s ease;"
                         onmouseenter="this.style.transform='translateY(-2px)'" onmouseleave="this.style.transform=''">
                        <div style="font-size:2rem;">⚖️</div>
                        <div>
                            <div style="font-weight:700;color:var(--text-primary);font-size:.92rem;">Alignment Weight</div>
                            <div style="font-size:.78rem;color:var(--text-muted);">Konfigurasi bobot tiap pilar</div>
                        </div>
                        <i class="bi bi-chevron-right ms-auto" style="color:var(--text-muted);"></i>
                    </div>
                </a>
            </div>
            <!-- Goals & Target -->
            <div class="col-sm-6 col-lg-3">
                <a href="<?php echo base_url('settings/goals'); ?>" class="text-decoration-none">
                    <div class="athena-card d-flex align-items-center gap-3 h-100"
                         style="border-left:3px solid var(--pillar-academic);transition:transform .2s ease;"
                         onmouseenter="this.style.transform='translateY(-2px)'" onmouseleave="this.style.transform=''">
                        <div style="font-size:2rem;">🎯</div>
                        <div>
                            <div style="font-weight:700;color:var(--text-primary);font-size:.92rem;">Goals & Target</div>
                            <div style="font-size:.78rem;color:var(--text-muted);">Target kuantitatif per pilar</div>
                        </div>
                        <i class="bi bi-chevron-right ms-auto" style="color:var(--text-muted);"></i>
                    </div>
                </a>
            </div>
        </div>
    </div>

    <!-- Preferensi Tampilan -->
    <div class="col-lg-4">
        <div class="athena-card">
            <h5 style="margin:0 0 1rem;font-family:var(--font-display);font-weight:700;color:var(--text-primary);">
                🎨 Preferensi Tampilan
            </h5>

            <div class="p-3" style="background:var(--bg-input);border:1px solid var(--border-color);border-radius:var(--radius-md);">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <div class="fw-bold" style="color:var(--text-primary);font-size:.9rem;">Mode Tema</div>
                        <div style="font-size:.78rem;color:var(--text-muted);">
                            Saat ini: <strong id="current-theme-label" style="color:var(--accent-gold);"><?php echo strtoupper($settings->theme_preference); ?> MODE</strong>
                        </div>
                    </div>
                    <button class="btn btn-sm btn-theme-toggle d-flex align-items-center gap-1" onclick="AthenaOS.toggleTheme()" style="background:var(--accent-gold-soft);color:var(--accent-gold);border:1px solid var(--accent-gold-glow);font-weight:600;">
                        <i class="bi bi-moon-stars-fill"></i> Toggle Tema
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- System Audit Logs Table (PRD Mandatory Requirement) -->
    <div class="col-lg-8">
        <div class="athena-card">
            <div class="d-flex align-items-center justify-content-between mb-4">
                <div>
                    <h5 style="margin:0;font-family:var(--font-display);font-weight:700;color:var(--text-primary);">
                        📋 System Audit Trail (`system_logs`)
                    </h5>
                    <p style="color:var(--text-muted);font-size:.82rem;margin:.2rem 0 0;">Catatan riwayat semua aksi create, update, dan delete di seluruh modul.</p>
                </div>
                <?php if (!empty($system_logs)): ?>
                <button class="btn btn-sm" onclick="confirmClearLogs()" style="background:var(--pillar-energy-soft);color:var(--pillar-energy);border:1px solid var(--pillar-energy);">
                    <i class="bi bi-trash-fill me-1"></i> Bersihkan Log
                </button>
                <?php endif; ?>
            </div>

            <?php if (!empty($system_logs)): ?>
            <div style="max-height:450px;overflow-y:auto;">
                <table class="table align-middle" style="color:var(--text-primary);font-size:.85rem;">
                    <thead>
                        <tr style="color:var(--text-muted);font-size:.72rem;text-transform:uppercase;position:sticky;top:0;background:var(--bg-card);">
                            <th style="width:180px;">Waktu</th>
                            <th>Aktivitas Sistem</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($system_logs as $log): ?>
                        <tr>
                            <td class="font-mono" style="font-size:.78rem;color:var(--text-muted);white-space:nowrap;">
                                <?php echo date('d M Y, H:i:s', strtotime($log->log_time)); ?>
                            </td>
                            <td>
                                <div style="color:var(--text-primary);line-height:1.4;">
                                    <?php echo htmlspecialchars($log->action_message); ?>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            <?php else: ?>
            <div class="text-center py-5">
                <div style="font-size:3rem;opacity:.4;">📋</div>
                <h6 style="color:var(--text-primary);font-weight:700;margin-top:.5rem;">Belum ada log audit sistem</h6>
                <p style="color:var(--text-muted);font-size:.85rem;">Setiap aksi penambahan, perubahan, atau penghapusan data akan otomatis tercatat di sini.</p>
            </div>
            <?php endif; ?>

        </div>
    </div>

</div>

<script>
const baseUrl = document.querySelector('meta[name="base-url"]').getAttribute('content');

function confirmClearLogs() {
    AthenaOS.confirmDelete(
        'Bersihkan Audit Trail?',
        'Semua riwayat system_logs akan dihapus permanen.',
        () => {
            AthenaOS.formPost(`${baseUrl}settings/clear_logs`, {}, (res) => {
                if (res.status) {
                    AthenaOS.toast(res.message, 'success');
                    setTimeout(() => location.reload(), 600);
                } else {
                    AthenaOS.toast(res.message || 'Gagal.', 'error');
                }
            });
        }
    );
}
</script>
