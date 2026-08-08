<!-- ============================================================
     INTELLIGENCE CENTER — Streaks, Achievements, Insights & Notifications
     AetherOS v2.0 Rule-Based Engine
     ============================================================ -->

<div class="d-flex align-items-center justify-content-between mb-4">
    <div>
        <h3 style="font-family:var(--font-display);font-weight:800;color:var(--text-primary);letter-spacing:-0.03em;margin:0;">
            🧠 Intelligence & Growth Engine
        </h3>
        <p style="color:var(--text-muted);font-size:.88rem;margin:.2rem 0 0;">
            Analisis terpadu lintas pilar: Streaks, Achievements, AI Recommendations, & Center Notifications.
        </p>
    </div>
    <button class="btn btn-sm btn-outline-warning d-flex align-items-center gap-2" onclick="refreshIntelligence()">
        <i class="bi bi-arrow-repeat"></i> Refresh Engine
    </button>
</div>

<!-- ============================================================
     STREAKS OVERVIEW (5 CARDS)
     ============================================================ -->
<div class="row g-3 mb-4">
    <?php
    $streak_labels = [
        'academic'     => ['title' => 'Belajar', 'icon' => '📘', 'color' => 'var(--pillar-academic)'],
        'gym'          => ['title' => 'Gym / Latihan', 'icon' => '💪', 'color' => 'var(--pillar-energy)'],
        'bug_bounty'   => ['title' => 'Bug Bounty', 'icon' => '🐛', 'color' => 'var(--pillar-career)'],
        'github'       => ['title' => 'GitHub Commits', 'icon' => '💻', 'color' => '#10b981'],
        'quality_time' => ['title' => 'Quality Time', 'icon' => '❤️', 'color' => 'var(--pillar-reputation)'],
    ];

    foreach ($streak_labels as $cat_key => $meta):
        $st = $intel['streaks'][$cat_key] ?? ['current_count' => 0, 'longest_count' => 0];
        $is_active = (int)$st['current_count'] > 0;
    ?>
    <div class="col-6 col-md">
        <div class="athena-card text-center h-100 py-3" style="border-top:3px solid <?php echo $meta['color']; ?>;">
            <div style="font-size:1.5rem;" class="mb-1"><?php echo $meta['icon']; ?></div>
            <div style="font-size:.72rem;font-weight:700;color:var(--text-muted);text-transform:uppercase;letter-spacing:.5px;">
                <?php echo $meta['title']; ?>
            </div>
            <div class="fw-bold font-mono my-1" style="font-size:1.8rem;color:<?php echo $is_active ? $meta['color'] : 'var(--text-muted)'; ?>;">
                <?php echo $st['current_count']; ?> <span style="font-size:.8rem;font-weight:400;color:var(--text-muted);">hari</span>
            </div>
            <div style="font-size:.7rem;color:var(--text-muted);">
                🏆 Rekor: <strong><?php echo $st['longest_count']; ?></strong> hari
            </div>
        </div>
    </div>
    <?php endforeach; ?>
</div>

<!-- ============================================================
     BENTO SECTION: AI INSIGHTS & NOTIFICATION CENTER
     ============================================================ -->
<div class="row g-4 mb-4">

    <!-- AI Recommendation & Insight Engine -->
    <div class="col-lg-7">
        <div class="athena-card h-100">
            <div class="d-flex align-items-center justify-content-between mb-3 pb-2" style="border-bottom:1px solid var(--border-color);">
                <h5 style="margin:0;font-family:var(--font-display);font-weight:700;color:var(--text-primary);">
                    💡 AI Growth Insights & Recommendations
                </h5>
                <span class="badge" style="background:rgba(245,158,11,.15);color:var(--accent-gold);border:1px solid rgba(245,158,11,.3);">Rule-Engine (Native)</span>
            </div>

            <?php if (!empty($intel['insights'])): ?>
            <div class="d-flex flex-column gap-3">
                <?php foreach ($intel['insights'] as $ins): ?>
                <?php
                $bg_color = match($ins['type'] ?? 'info') {
                    'positive' => 'rgba(16,185,129,.08)',
                    'warning'  => 'rgba(239,68,68,.08)',
                    default    => 'rgba(59,130,246,.08)',
                };
                $border_color = match($ins['type'] ?? 'info') {
                    'positive' => 'rgba(16,185,129,.3)',
                    'warning'  => 'rgba(239,68,68,.3)',
                    default    => 'rgba(59,130,246,.3)',
                };
                ?>
                <div class="p-3" style="background:<?php echo $bg_color; ?>;border:1px solid <?php echo $border_color; ?>;border-radius:var(--radius-md);">
                    <div class="d-flex align-items-center gap-2 mb-1">
                        <span style="font-size:1.2rem;"><?php echo $ins['icon']; ?></span>
                        <h6 style="margin:0;font-weight:700;font-size:.9rem;color:var(--text-primary);"><?php echo htmlspecialchars($ins['title']); ?></h6>
                    </div>
                    <p style="font-size:.82rem;color:var(--text-muted);margin:0;line-height:1.5;">
                        <?php echo htmlspecialchars($ins['body']); ?>
                    </p>
                </div>
                <?php endforeach; ?>
            </div>
            <?php else: ?>
            <div class="text-center py-4" style="color:var(--text-muted);">
                <i class="bi bi-cpu" style="font-size:2rem;opacity:.5;"></i>
                <p style="font-size:.85rem;margin-top:.5rem;">Belum ada insight yang dihasilkan. Catat aktivitas di modul lain untuk mengaktifkan analisis.</p>
            </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- Notification Center -->
    <div class="col-lg-5">
        <div class="athena-card h-100">
            <div class="d-flex align-items-center justify-content-between mb-3 pb-2" style="border-bottom:1px solid var(--border-color);">
                <div class="d-flex align-items-center gap-2">
                    <h5 style="margin:0;font-family:var(--font-display);font-weight:700;color:var(--text-primary);">
                        🔔 Notification Center
                    </h5>
                    <?php if ($intel['unread_count'] > 0): ?>
                    <span class="badge bg-danger rounded-pill"><?php echo $intel['unread_count']; ?> baru</span>
                    <?php endif; ?>
                </div>
                <?php if ($intel['unread_count'] > 0): ?>
                <button class="btn btn-sm text-muted p-0" onclick="markAllRead()" style="font-size:.78rem;">
                    Tandai Semua Dibaca
                </button>
                <?php endif; ?>
            </div>

            <?php if (!empty($intel['notifications'])): ?>
            <div class="d-flex flex-column gap-2" style="max-height:360px;overflow-y:auto;">
                <?php foreach ($intel['notifications'] as $notif): ?>
                <div class="p-2.5 px-3 d-flex align-items-start gap-2" style="background:<?php echo $notif->is_read ? 'transparent' : 'var(--bg-input)'; ?>;border:1px solid var(--border-color);border-radius:var(--radius-sm);opacity:<?php echo $notif->is_read ? '.65' : '1'; ?>;">
                    <div style="font-size:1.1rem;margin-top:2px;">
                        <?php
                        echo match($notif->type) {
                            'deadline'    => '⏳',
                            'streak'      => '🔥',
                            'alignment'   => '⚖️',
                            'achievement' => '🏆',
                            default       => '📢',
                        };
                        ?>
                    </div>
                    <div style="flex:1;">
                        <div class="d-flex align-items-center justify-content-between">
                            <strong style="font-size:.83rem;color:var(--text-primary);"><?php echo htmlspecialchars($notif->title); ?></strong>
                            <span style="font-size:.68rem;color:var(--text-muted);"><?php echo date('d M H:i', strtotime($notif->created_at)); ?></span>
                        </div>
                        <p style="font-size:.78rem;color:var(--text-muted);margin:.1rem 0 0;line-height:1.4;">
                            <?php echo htmlspecialchars($notif->message); ?>
                        </p>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
            <?php else: ?>
            <div class="text-center py-4" style="color:var(--text-muted);">
                <i class="bi bi-bell-slash" style="font-size:2rem;opacity:.5;"></i>
                <p style="font-size:.85rem;margin-top:.5rem;">Tidak ada notifikasi saat ini.</p>
            </div>
            <?php endif; ?>
        </div>
    </div>

</div>

<!-- ============================================================
     ACHIEVEMENTS SYSTEM (UNLOCKED BADGES GALLERY)
     ============================================================ -->
<div class="athena-card mb-4">
    <div class="d-flex align-items-center justify-content-between mb-3 pb-2" style="border-bottom:1px solid var(--border-color);">
        <div>
            <h5 style="margin:0;font-family:var(--font-display);font-weight:700;color:var(--text-primary);">
                🏆 Achievement Badges (Unlocking System)
            </h5>
            <p style="color:var(--text-muted);font-size:.82rem;margin:.1rem 0 0;">
                Pencapaian dan lencana yang berhasil Anda raih melalui konsistensi aktivitas.
            </p>
        </div>
        <span class="badge bg-warning text-dark font-mono fw-bold">
            <?php echo count($intel['achievements']); ?> Unlocked
        </span>
    </div>

    <?php if (!empty($intel['achievements'])): ?>
    <div class="row g-3">
        <?php foreach ($intel['achievements'] as $ach): ?>
        <?php
        $level_border = match($ach->level) {
            'diamond'  => '#38bdf8',
            'platinum' => '#94a3b8',
            'gold'     => '#f59e0b',
            'silver'   => '#94a3b8',
            default    => '#cd7f32',
        };
        ?>
        <div class="col-6 col-md-4 col-lg-3">
            <div class="p-3 text-center h-100" style="background:var(--bg-input);border:1px solid <?php echo $level_border; ?>;border-radius:var(--radius-md);position:relative;">
                <span class="badge" style="position:absolute;top:6px;right:6px;font-size:.6rem;text-transform:uppercase;background:var(--bg-card);color:<?php echo $level_border; ?>;border:1px solid <?php echo $level_border; ?>;">
                    <?php echo $ach->level; ?>
                </span>
                <div style="font-size:2.2rem;" class="my-1"><?php echo $ach->icon ?: '🏆'; ?></div>
                <h6 style="font-weight:700;font-size:.88rem;color:var(--text-primary);margin-bottom:.2rem;">
                    <?php echo htmlspecialchars($ach->name); ?>
                </h6>
                <p style="font-size:.74rem;color:var(--text-muted);margin-bottom:.4rem;line-height:1.3;">
                    <?php echo htmlspecialchars($ach->description); ?>
                </p>
                <div style="font-size:.65rem;color:var(--text-muted);opacity:.7;">
                    Raih pada: <?php echo date('d M Y', strtotime($ach->achieved_at)); ?>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
    <?php else: ?>
    <div class="text-center py-4" style="color:var(--text-muted);">
        <i class="bi bi-trophy" style="font-size:2.5rem;opacity:.4;"></i>
        <p style="font-size:.85rem;margin-top:.5rem;">Belum ada lencana yang diraih. Teruskan progres kerja dan olahraga Anda!</p>
    </div>
    <?php endif; ?>
</div>

<script>
function refreshIntelligence() {
    AthenaOS.formPost(`${baseUrl}intelligence/refresh`, {}, (res) => {
        Toastify({ text: res.message || 'Intelligence refreshed!', duration: 2500 }).showToast();
        setTimeout(() => location.reload(), 800);
    });
}

function markAllRead() {
    AthenaOS.formPost(`${baseUrl}intelligence/mark_read`, {}, (res) => {
        Toastify({ text: 'Semua notifikasi ditandai dibaca.', duration: 2000 }).showToast();
        setTimeout(() => location.reload(), 500);
    });
}
</script>
