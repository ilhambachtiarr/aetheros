<?php
// ── Burnout Risk Bar Color Maps ───────────────────────────────────
$br = $burnout_risk;
$br_map = [
    'high'   => [
        'bg'     => 'rgba(239,68,68,0.1)',
        'border' => '#ef4444',
        'icon'   => 'bi-exclamation-triangle-fill',
        'label'  => '🔴 Risiko Burnout TINGGI',
        'lclass' => 'burnout-label-high',
    ],
    'medium' => [
        'bg'     => 'rgba(245,158,11,0.1)',
        'border' => '#f59e0b',
        'icon'   => 'bi-exclamation-circle-fill',
        'label'  => '🟡 Risiko Burnout SEDANG',
        'lclass' => 'burnout-label-medium',
    ],
    'low'    => [
        'bg'     => 'rgba(16,185,129,0.08)',
        'border' => '#10b981',
        'icon'   => 'bi-check-circle-fill',
        'label'  => '🟢 Kondisi Seimbang',
        'lclass' => 'burnout-label-low',
    ],
];
$bc = $br_map[$br['level']];

$si = $sks_ipk;
?>

<!-- ============================================================
     HERO WELCOME BANNER
     ============================================================ -->
<div class="athena-card hero-welcome-card mb-3">
    <div class="row align-items-center g-3">
        <div class="col-lg-7">
            <div class="d-flex flex-wrap align-items-center gap-2 mb-2">
                <span style="background:var(--accent-gold-soft);color:var(--accent-gold);border:1px solid var(--accent-gold-glow);font-size:.72rem;font-weight:700;padding:.28rem .7rem;border-radius:20px;font-family:var(--font-mono);">
                    AETHER OS
                </span>
                <span style="font-size:.78rem;color:var(--text-muted);">Personal Growth Operating System</span>
                <span title="Bobot Alignment Index aktif — ubah di Settings › Alignment Weight"
                      style="cursor:help;background:var(--pillar-academic-soft);color:var(--pillar-academic);border:1px solid var(--pillar-academic-glow);font-size:.68rem;font-weight:600;padding:.22rem .6rem;border-radius:20px;">
                    ⚖️ <?php echo htmlspecialchars($compass['weights_used']['label'] ?? 'Default'); ?>
                    · A:<?php echo round($compass['weights_used']['academic']*100); ?>%
                    C:<?php echo round($compass['weights_used']['career']*100); ?>%
                    R:<?php echo round($compass['weights_used']['reputation']*100); ?>%
                    E:<?php echo round($compass['weights_used']['energy']*100); ?>%
                </span>
            </div>
            <h1 style="font-size:1.75rem;font-weight:800;letter-spacing:-0.04em;line-height:1.2;margin-bottom:.5rem;">
                Selamat Datang di <span class="text-gradient-gold">AetherOS</span>
            </h1>
            <p style="font-size:.875rem;color:var(--text-muted);line-height:1.65;max-width:520px;">
                Pantau keseimbangan 4 pilar pertumbuhan melalui <strong style="color:var(--text-primary);">Alignment Index</strong> dan radar <strong style="color:var(--text-primary);">Growth Compass</strong> secara real-time.
            </p>
        </div>
        <div class="col-lg-5">
            <div class="d-flex align-items-center justify-content-lg-end gap-4">
                <!-- Alignment Index Score -->
                <div class="text-lg-end">
                    <div style="font-size:.65rem;font-weight:800;color:var(--text-muted);text-transform:uppercase;letter-spacing:1.5px;margin-bottom:.2rem;">Alignment Index</div>
                    <div class="font-mono" style="font-size:3rem;font-weight:900;line-height:1;color:var(--accent-gold);">
                        <?php echo number_format($compass['alignment_index'], 1); ?>
                        <span style="font-size:1rem;color:var(--text-muted);font-weight:400;">/100</span>
                    </div>
                    <div style="font-size:.75rem;color:var(--pillar-career);font-weight:600;margin-top:.2rem;">
                        <i class="bi bi-shield-check me-1"></i>Keseimbangan Optimal
                    </div>
                </div>
                <!-- Mini pillar dots -->
                <div class="d-none d-lg-flex flex-column gap-2">
                    <?php
                    $dot_pillars = [
                        'Akademik'  => [$compass['academic'],    '--pillar-academic'],
                        'Karier'    => [$compass['career'],      '--pillar-career'],
                        'Reputasi'  => [$compass['reputation'],  '--pillar-reputation'],
                        'Energi'    => [$compass['energy'],      '--pillar-energy'],
                    ];
                    foreach ($dot_pillars as $lbl => [$score, $color]):
                    ?>
                    <div class="d-flex align-items-center gap-2" style="font-size:.72rem;">
                        <div style="width:60px;height:4px;background:var(--border-color);border-radius:2px;overflow:hidden;">
                            <div style="width:<?php echo min($score,100); ?>%;height:100%;background:var(<?php echo $color; ?>);border-radius:2px;"></div>
                        </div>
                        <span style="color:var(--text-muted);min-width:42px;"><?php echo $lbl; ?></span>
                        <span class="font-mono" style="color:var(<?php echo $color; ?>);font-weight:700;"><?php echo round($score,1); ?></span>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- ============================================================
     BURNOUT RISK ALERT BAR
     ============================================================ -->
<div class="mb-3 d-flex align-items-center gap-3 px-4 py-2"
     style="background:<?php echo $bc['bg']; ?>;border:1px solid <?php echo $bc['border']; ?>;border-radius:var(--radius-md);">
    <i class="bi <?php echo $bc['icon']; ?>" style="color:<?php echo $bc['border']; ?>;font-size:1rem;flex-shrink:0;"></i>
    <div style="flex:1;min-width:0;">
        <span class="fw-bold <?php echo $bc['lclass']; ?>" style="font-size:.78rem;color:<?php echo $bc['border']; ?>;"><?php echo $bc['label']; ?></span>
        <span style="font-size:.75rem;color:var(--text-muted);margin-left:.5rem;"><?php echo htmlspecialchars($br['message']); ?></span>
    </div>
    <div class="d-flex gap-3 flex-shrink-0" style="font-size:.72rem;color:var(--text-muted);">
        <span>💼 <?php echo $br['work_hours']; ?>j kerja</span>
        <span>⚡ <?php echo $br['energy_hours']; ?>j energi</span>
    </div>
</div>

<!-- ============================================================
     SKS & IPK OVERVIEW (4 MINI CARDS)
     ============================================================ -->
<div class="row g-2 mb-4">
    <?php
    $mini_cards = [
        [
            'label'    => 'SKS Ditempuh',
            'value'    => $si['sks_tempuh'].'<span style="font-size:.85rem;font-weight:400;color:var(--text-muted);">/'.$si['sks_total_target'].'</span>',
            'sub'      => '<div style="height:3px;background:var(--border-color);border-radius:99px;margin:.5rem 0 .2rem;overflow:hidden;"><div style="height:3px;width:'.$si['progress_pct'].'%;background:var(--pillar-academic-gradient);border-radius:99px;"></div></div>'.$si['progress_pct'].'% dari 144 SKS',
            'color'    => 'var(--pillar-academic)',
        ],
        [
            'label' => 'IPK Kumulatif',
            'value' => ($si['ipk_kumulatif'] !== null ? number_format($si['ipk_kumulatif'],2) : '—').'<span style="font-size:.85rem;font-weight:400;color:var(--text-muted);">/4.00</span>',
            'sub'   => 'Rata-rata tertimbang',
            'color' => 'var(--pillar-academic)',
        ],
        [
            'label' => 'Semester Aktif',
            'value' => ($si['active_semester'] ? 'Sem. '.$si['active_semester'] : '—'),
            'sub'   => $si['sks_active'].' SKS berjalan',
            'color' => 'var(--accent-gold)',
        ],
        [
            'label' => 'SKS Selesai',
            'value' => $si['sks_completed'],
            'sub'   => 'Dari semester completed',
            'color' => 'var(--pillar-career)',
        ],
    ];
    foreach ($mini_cards as $mc):
    ?>
    <div class="col-6 col-md-3">
        <div class="athena-card text-center py-3" style="border-top:2px solid <?php echo $mc['color']; ?>;">
            <div style="font-size:.62rem;font-weight:800;color:var(--text-muted);text-transform:uppercase;letter-spacing:.8px;margin-bottom:.3rem;"><?php echo $mc['label']; ?></div>
            <div class="font-mono fw-bold" style="font-size:1.35rem;color:<?php echo $mc['color']; ?>;"><?php echo $mc['value']; ?></div>
            <div style="font-size:.65rem;color:var(--text-muted);margin-top:.25rem;"><?php echo $mc['sub']; ?></div>
        </div>
    </div>
    <?php endforeach; ?>
</div>

<!-- ============================================================
     4 PILAR SUMMARY CARDS
     ============================================================ -->
<div class="row g-3 mb-4">
    <?php
    $pilar_cards = [
        ['label'=>'Akademik',  'url'=>'academic',   'icon'=>'bi-mortarboard-fill', 'pillar'=>'academic',   'score'=>$compass['academic'],   'desc'=>'KRS 8 Semester, SKS, Nilai IPK & CPL'],
        ['label'=>'Karier',    'url'=>'career',     'icon'=>'bi-briefcase-fill',   'pillar'=>'career',     'score'=>$compass['career'],     'desc'=>'Bug Bounty, GitHub & Sertifikasi'],
        ['label'=>'Reputasi',  'url'=>'reputation', 'icon'=>'bi-award-fill',       'pillar'=>'reputation', 'score'=>$compass['reputation'], 'desc'=>'Community Service & Instagram'],
        ['label'=>'Energi',    'url'=>'energy',     'icon'=>'bi-lightning-charge-fill', 'pillar'=>'energy', 'score'=>$compass['energy'],    'desc'=>'Gym, Quality Time & Kesehatan'],
    ];
    foreach ($pilar_cards as $pc):
    ?>
    <div class="col-6 col-lg-3">
        <a href="<?php echo base_url($pc['url']); ?>" class="text-decoration-none">
            <div class="athena-card card-pillar card-pillar-<?php echo $pc['pillar']; ?> h-100">
                <div class="d-flex align-items-start justify-content-between mb-3">
                    <span class="icon-badge icon-badge-<?php echo $pc['pillar']; ?>">
                        <i class="bi <?php echo $pc['icon']; ?>"></i>
                    </span>
                    <span class="font-mono fw-bold" style="font-size:1.5rem;color:var(--pillar-<?php echo $pc['pillar']; ?>);"><?php echo number_format($pc['score'],1); ?></span>
                </div>
                <h5 class="card-title"><?php echo $pc['label']; ?></h5>
                <p class="card-desc"><?php echo $pc['desc']; ?></p>
                <div class="progress mt-3" style="height:5px;">
                    <div class="progress-bar" style="width:<?php echo $pc['score']; ?>%;background:var(--pillar-<?php echo $pc['pillar']; ?>-gradient);"></div>
                </div>
            </div>
        </a>
    </div>
    <?php endforeach; ?>
</div>

<!-- ============================================================
     RADAR CHART + UPCOMING TASKS
     ============================================================ -->
<div class="row g-4 mb-2">

    <!-- Growth Compass Radar -->
    <div class="col-lg-6">
        <div class="athena-card h-100">
            <div class="d-flex align-items-center justify-content-between mb-4">
                <div>
                    <h5 style="margin:0;font-family:var(--font-display);font-weight:700;color:var(--text-primary);">🧭 Growth Compass</h5>
                    <p style="color:var(--text-muted);font-size:.78rem;margin:.2rem 0 0;">Radar 4 pilar kehidupan</p>
                </div>
                <span style="background:var(--accent-gold-soft);color:var(--accent-gold);border:1px solid var(--accent-gold-glow);font-size:.68rem;font-weight:700;padding:.2rem .6rem;border-radius:20px;">
                    Live
                </span>
            </div>
            <div style="position:relative;height:300px;">
                <canvas id="growthCompassChart"></canvas>
            </div>
        </div>
    </div>

    <!-- Upcoming Tasks Feed -->
    <div class="col-lg-6">
        <div class="athena-card h-100">
            <div class="d-flex align-items-center justify-content-between mb-3 pb-2" style="border-bottom:1px solid var(--border-color);">
                <h5 style="margin:0;font-family:var(--font-display);font-weight:700;color:var(--text-primary);">📋 Tugas Mendatang</h5>
                <button class="btn-quick-capture btn" data-bs-toggle="modal" data-bs-target="#modalQuickCapture" style="font-size:.74rem;padding:.35rem .75rem;">
                    <i class="bi bi-plus-lg"></i> Tambah
                </button>
            </div>

            <?php if (!empty($recent_tasks)): ?>
            <div class="d-flex flex-column gap-2">
                <?php foreach ($recent_tasks as $t):
                    $pcolors = [
                        'academic'   => 'var(--pillar-academic)',
                        'career'     => 'var(--pillar-career)',
                        'reputation' => 'var(--pillar-reputation)',
                        'energy'     => 'var(--pillar-energy)',
                    ];
                    $pc = $pcolors[$t->pillar_category] ?? 'var(--accent-gold)';
                ?>
                <div class="d-flex align-items-center justify-content-between px-3 py-2"
                     style="background:var(--bg-input);border:1px solid var(--border-color);border-radius:var(--radius-md);border-left:3px solid <?php echo $pc; ?>;">
                    <div class="d-flex align-items-center gap-2" style="min-width:0;">
                        <span style="font-size:.85rem;flex-shrink:0;">
                            <?php echo ['academic'=>'📘','career'=>'💼','reputation'=>'🌟','energy'=>'⚡'][$t->pillar_category] ?? '📌'; ?>
                        </span>
                        <span style="font-size:.84rem;font-weight:600;color:var(--text-primary);white-space:nowrap;overflow:hidden;text-overflow:ellipsis;"><?php echo htmlspecialchars($t->title); ?></span>
                    </div>
                    <div class="d-flex align-items-center gap-2 flex-shrink-0" style="font-size:.72rem;">
                        <span class="font-mono" style="color:var(--text-muted);"><?php echo date('d M', strtotime($t->due_date)); ?></span>
                        <span style="background:var(--accent-gold-soft);color:var(--accent-gold);padding:.1rem .4rem;border-radius:6px;font-weight:700;"><?php echo number_format($t->duration_hours,1); ?>j</span>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
            <?php else: ?>
            <div class="text-center py-5" style="color:var(--text-muted);">
                <i class="bi bi-check2-circle" style="font-size:2.2rem;opacity:.3;"></i>
                <p style="font-size:.82rem;margin-top:.6rem;color:var(--text-muted);">Tidak ada tugas mendatang. Gunakan Quick Capture untuk menambahkan tugas baru.</p>
            </div>
            <?php endif; ?>
        </div>
    </div>

</div>

<!-- ============================================================
     CHART.JS — GROWTH COMPASS RADAR
     ============================================================ -->
<script>
document.addEventListener('DOMContentLoaded', () => {
    const scores  = <?php echo json_encode($compass); ?>;
    const canvas  = document.getElementById('growthCompassChart');
    if (!canvas) return;

    const getTextColor = () =>
        getComputedStyle(document.documentElement).getPropertyValue('--text-primary').trim() || '#f1f5f9';
    const getGridColor = () =>
        document.documentElement.getAttribute('data-theme') === 'light'
            ? 'rgba(0,0,0,0.08)' : 'rgba(255,255,255,0.08)';
    const getMutedColor = () =>
        getComputedStyle(document.documentElement).getPropertyValue('--text-muted').trim() || '#64748b';

    const compassChart = new Chart(canvas.getContext('2d'), {
        type: 'radar',
        data: {
            labels: ['📘 Akademik', '💼 Karier', '🌟 Reputasi', '⚡ Energi'],
            datasets: [{
                label: 'Skor (0–100)',
                data: [
                    parseFloat(scores.academic),
                    parseFloat(scores.career),
                    parseFloat(scores.reputation),
                    parseFloat(scores.energy)
                ],
                backgroundColor: 'rgba(245,158,11,0.18)',
                borderColor:     '#f59e0b',
                borderWidth: 2,
                pointBackgroundColor: ['#6366f1','#10b981','#a855f7','#f43f5e'],
                pointBorderColor: 'transparent',
                pointRadius: 5,
                pointHoverRadius: 7,
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: { legend: { display: false }, tooltip: { enabled: true } },
            scales: {
                r: {
                    angleLines: { color: getGridColor() },
                    grid:       { color: getGridColor() },
                    pointLabels: {
                        color: getTextColor(),
                        font: { family: 'Plus Jakarta Sans, sans-serif', size: 12, weight: '700' }
                    },
                    ticks: {
                        color:           getMutedColor(),
                        backdropColor:   'transparent',
                        stepSize:        25,
                        suggestedMin:    0,
                        suggestedMax:    100
                    }
                }
            }
        }
    });

    document.addEventListener('themeChanged', () => {
        compassChart.options.scales.r.pointLabels.color = getTextColor();
        compassChart.options.scales.r.angleLines.color  = getGridColor();
        compassChart.options.scales.r.grid.color        = getGridColor();
        compassChart.options.scales.r.ticks.color       = getMutedColor();
        compassChart.update();
    });
});
</script>
