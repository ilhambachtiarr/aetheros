<!-- ============================================================
     PILAR KARIER V2 — Bug Bounty Analytics, Certifications, GitHub
     AetherOS v2.0 (High-End Dynamic Design System)
     ============================================================ -->

<!-- Page Header -->
<div class="d-flex align-items-center justify-content-between mb-4 flex-wrap gap-2">
    <div>
        <h2 style="font-family:var(--font-display);font-weight:800;font-size:1.8rem;margin:0;color:var(--text-primary);letter-spacing:-0.02em;">
            💼 Pilar Karier
        </h2>
        <p style="color:var(--text-muted);margin:.35rem 0 0;font-size:.9rem;">
            Bug Bounty Analytics, Sertifikasi & Learning, dan GitHub Activity Tracker.
        </p>
    </div>
    <div class="d-flex gap-2">
        <button class="btn btn-sm d-flex align-items-center gap-1"
                data-bs-toggle="modal" data-bs-target="#modalAddCareerLog"
                id="btn-open-add-career-log"
                style="background:var(--pillar-career-gradient);color:#fff;border:none;font-weight:700;padding:.55rem 1.1rem;border-radius:var(--radius-md);box-shadow:0 4px 14px var(--pillar-career-glow);">
            <i class="bi bi-plus-lg"></i> Tambah Log
        </button>
        <button class="btn btn-sm d-flex align-items-center gap-1"
                data-bs-toggle="modal" data-bs-target="#modalAddCertification"
                id="btn-open-add-cert"
                style="background:linear-gradient(135deg,#f59e0b,#d97706);color:#fff;border:none;font-weight:700;padding:.55rem 1.1rem;border-radius:var(--radius-md);box-shadow:0 4px 14px rgba(245,158,11,.3);">
            <i class="bi bi-award-fill"></i> Tambah Sertifikasi
        </button>
    </div>
</div>

<!-- ============================================================
     OVERVIEW STAT CARDS (4 columns)
     ============================================================ -->
<div class="row g-3 mb-4">

    <!-- Total Jam Karier -->
    <div class="col-6 col-lg-3">
        <div class="athena-card h-100" style="border-left:4px solid var(--pillar-career);">
            <div class="d-flex align-items-center justify-content-between mb-2">
                <span style="font-size:.76rem;font-weight:700;color:var(--text-muted);text-transform:uppercase;letter-spacing:.5px;">Total Jam Kerja</span>
                <span class="icon-badge icon-badge-career"><i class="bi bi-clock-history"></i></span>
            </div>
            <div class="stat-number-gradient stat-number-career" style="font-size:2rem;">
                <?php echo number_format($summary['total_hours'], 1); ?>
                <span style="font-size:1rem;color:var(--text-muted);">jam</span>
            </div>
            <div class="stat-label">Kontribusi ke Alignment Index</div>
        </div>
    </div>

    <!-- Bug Bounty -->
    <div class="col-6 col-lg-3">
        <div class="athena-card h-100">
            <div class="d-flex align-items-center justify-content-between mb-2">
                <span style="font-size:.76rem;font-weight:700;color:var(--text-muted);text-transform:uppercase;letter-spacing:.5px;">Bug Bounty</span>
                <span class="icon-badge icon-badge-career"><i class="bi bi-bug-fill"></i></span>
            </div>
            <div class="stat-number-gradient stat-number-career" style="font-size:2rem;">
                <?php echo $summary['bug_bounty_count']; ?>
                <span style="font-size:.9rem;color:var(--accent-gold);font-weight:600;">(<?php echo $summary['resolved_bugs']; ?> Resolved)</span>
            </div>
            <div class="stat-label">Laporan Vulnerability</div>
        </div>
    </div>

    <!-- Certifications -->
    <div class="col-6 col-lg-3">
        <div class="athena-card h-100">
            <div class="d-flex align-items-center justify-content-between mb-2">
                <span style="font-size:.76rem;font-weight:700;color:var(--text-muted);text-transform:uppercase;letter-spacing:.5px;">Sertifikasi</span>
                <span class="icon-badge icon-badge-career"><i class="bi bi-award-fill"></i></span>
            </div>
            <div class="stat-number-gradient stat-number-career" style="font-size:2rem;">
                <?php echo $certification_summary['completed']; ?>
                <span style="font-size:.85rem;color:var(--text-muted);">/ <?php echo $certification_summary['total']; ?></span>
            </div>
            <div class="stat-label"><?php echo $certification_summary['in_progress']; ?> sedang berjalan</div>
        </div>
    </div>

    <!-- GitHub Commits -->
    <div class="col-6 col-lg-3">
        <div class="athena-card h-100">
            <div class="d-flex align-items-center justify-content-between mb-2">
                <span style="font-size:.76rem;font-weight:700;color:var(--text-muted);text-transform:uppercase;letter-spacing:.5px;">GitHub Activity</span>
                <span class="icon-badge icon-badge-career"><i class="bi bi-github"></i></span>
            </div>
            <div class="stat-number-gradient stat-number-career" style="font-size:2rem;">
                <?php echo $summary['github_count']; ?>
            </div>
            <div class="stat-label"><?php echo $github_summary['unique_repos']; ?> Repo · <?php echo $github_summary['total_hours']; ?> jam</div>
        </div>
    </div>

</div>

<!-- ============================================================
     TAB NAVIGATION
     ============================================================ -->
<ul class="nav nav-pills mb-4 gap-2 flex-wrap" id="careerTabs" role="tablist">
    <li class="nav-item" role="presentation">
        <button class="nav-link active" id="tab-bugbounty" data-bs-toggle="pill" data-bs-target="#pane-bugbounty" type="button" role="tab"
                style="font-weight:700;font-size:.85rem;border-radius:var(--radius-md);padding:.5rem 1rem;background:var(--bg-input);color:var(--text-primary);border:1px solid var(--border-color);">
            🐛 Bug Bounty Analytics
        </button>
    </li>
    <li class="nav-item" role="presentation">
        <button class="nav-link" id="tab-certs" data-bs-toggle="pill" data-bs-target="#pane-certs" type="button" role="tab"
                style="font-weight:700;font-size:.85rem;border-radius:var(--radius-md);padding:.5rem 1rem;background:var(--bg-input);color:var(--text-primary);border:1px solid var(--border-color);">
            📜 Sertifikasi & Learning
        </button>
    </li>
    <li class="nav-item" role="presentation">
        <button class="nav-link" id="tab-github" data-bs-toggle="pill" data-bs-target="#pane-github" type="button" role="tab"
                style="font-weight:700;font-size:.85rem;border-radius:var(--radius-md);padding:.5rem 1rem;background:var(--bg-input);color:var(--text-primary);border:1px solid var(--border-color);">
            💻 GitHub Activity
        </button>
    </li>
</ul>

<!-- ============================================================
     TAB CONTENT
     ============================================================ -->
<div class="tab-content" id="careerTabContent">

<!-- ============================================================
     TAB 1: BUG BOUNTY ANALYTICS & FRAMEWORK
     ============================================================ -->
<div class="tab-pane fade show active" id="pane-bugbounty" role="tabpanel">

    <!-- KPI Cards Row (AGENTS_V2_ADDENDUM: On-The-Fly Calculated Metrics) -->
    <div class="row g-3 mb-4">
        <!-- Acceptance Rate -->
        <div class="col-6 col-lg">
            <div class="athena-card text-center h-100" style="border-top:3px solid #10b981;">
                <div style="font-size:.72rem;font-weight:700;color:var(--text-muted);text-transform:uppercase;letter-spacing:.5px;">Acceptance Rate</div>
                <div class="fw-bold font-mono mt-1" style="font-size:1.6rem;color:#10b981;">
                    <?php echo $bug_bounty_kpi['has_sufficient_data'] ? $bug_bounty_kpi['acceptance_rate'] . '%' : '&mdash;'; ?>
                </div>
                <div style="font-size:.7rem;color:var(--text-muted);">
                    <?php echo $bug_bounty_kpi['accepted_count']; ?> / <?php echo $bug_bounty_kpi['total_submitted']; ?> Diterima
                </div>
            </div>
        </div>
        <!-- Duplicate Rate -->
        <div class="col-6 col-lg">
            <div class="athena-card text-center h-100" style="border-top:3px solid #f59e0b;">
                <div style="font-size:.72rem;font-weight:700;color:var(--text-muted);text-transform:uppercase;letter-spacing:.5px;">Duplicate Rate</div>
                <div class="fw-bold font-mono mt-1" style="font-size:1.6rem;color:#f59e0b;">
                    <?php echo $bug_bounty_kpi['has_sufficient_data'] ? $bug_bounty_kpi['duplicate_rate'] . '%' : '&mdash;'; ?>
                </div>
                <div style="font-size:.7rem;color:var(--text-muted);">
                    <?php echo $bug_bounty_kpi['duplicate_count']; ?> Duplikat
                </div>
            </div>
        </div>
        <!-- Bounty Rate -->
        <div class="col-6 col-lg">
            <div class="athena-card text-center h-100" style="border-top:3px solid #3b82f6;">
                <div style="font-size:.72rem;font-weight:700;color:var(--text-muted);text-transform:uppercase;letter-spacing:.5px;">Bounty Rate</div>
                <div class="fw-bold font-mono mt-1" style="font-size:1.6rem;color:#3b82f6;">
                    <?php echo $bug_bounty_kpi['has_sufficient_data'] ? $bug_bounty_kpi['bounty_rate'] . '%' : '&mdash;'; ?>
                </div>
                <div style="font-size:.7rem;color:var(--text-muted);">
                    <?php echo $bug_bounty_kpi['paid_count']; ?> / <?php echo $bug_bounty_kpi['accepted_count']; ?> Dibayar
                </div>
            </div>
        </div>
        <!-- Time per Target -->
        <div class="col-6 col-lg">
            <div class="athena-card text-center h-100" style="border-top:3px solid #a855f7;">
                <div style="font-size:.72rem;font-weight:700;color:var(--text-muted);text-transform:uppercase;letter-spacing:.5px;">Time / Target</div>
                <div class="fw-bold font-mono mt-1" style="font-size:1.6rem;color:#a855f7;">
                    <?php echo $bug_bounty_kpi['has_sufficient_data'] ? number_format($bug_bounty_kpi['time_per_target'], 1) . 'j' : '&mdash;'; ?>
                </div>
                <div style="font-size:.7rem;color:var(--text-muted);">
                    <?php echo $bug_bounty_kpi['active_programs']; ?> Target Aktif
                </div>
            </div>
        </div>
        <!-- ROI -->
        <div class="col-12 col-lg">
            <div class="athena-card text-center h-100" style="border-top:3px solid var(--pillar-career);">
                <div style="font-size:.72rem;font-weight:700;color:var(--text-muted);text-transform:uppercase;letter-spacing:.5px;">
                    ROI ($/Jam)
                    <?php if (!empty($exchange_rate_cache_info)): ?>
                        <span title="Kurs real-time dari open.er-api.com — diperbarui: <?php echo date('d M Y H:i', strtotime($exchange_rate_cache_info->fetched_at)); ?>"
                              style="cursor:help;margin-left:4px;background:#28a745;color:#fff;font-size:.6rem;font-weight:700;padding:1px 5px;border-radius:20px;letter-spacing:.4px;vertical-align:middle;">
                            &#x26A1; LIVE
                        </span>
                    <?php else: ?>
                        <span style="margin-left:4px;background:#6c757d;color:#fff;font-size:.6rem;font-weight:700;padding:1px 5px;border-radius:20px;letter-spacing:.4px;vertical-align:middle;">
                            ESTIMASI
                        </span>
                    <?php endif; ?>
                </div>
                <div class="fw-bold font-mono mt-1" style="font-size:1.6rem;color:var(--pillar-career);">
                    <?php echo $bug_bounty_kpi['has_sufficient_data'] ? '$' . number_format($bug_bounty_kpi['roi'], 2) : '&mdash;'; ?>
                </div>
                <div style="font-size:.7rem;color:var(--text-muted);">
                    Total Reward: $<?php echo number_format($bug_bounty_kpi['total_reward'], 2); ?>
                    <?php if (!empty($exchange_rate_cache_info)): ?>
                    <br><span style="font-size:.65rem;opacity:.7;">
                        Kurs: <?php echo date('d M H:i', strtotime($exchange_rate_cache_info->fetched_at)); ?> WIB
                    </span>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <!-- Empty State Notice if data is insufficient -->
    <?php if (!$bug_bounty_kpi['has_sufficient_data']): ?>
    <div class="alert alert-dark d-flex align-items-center mb-4 gap-3" style="background:var(--bg-input);border:1px solid var(--border-color);border-radius:var(--radius-md);color:var(--text-muted);">
        <i class="bi bi-info-circle-fill text-warning" style="font-size:1.4rem;"></i>
        <div style="font-size:.82rem;">
            <strong>Belum Cukup Data KPI Bug Bounty:</strong> Kartu KPI di atas dihitung secara dinamis (*on-the-fly*). Catat laporan Bug Bounty pertama Anda melalui tombol <strong>Tambah Log</strong> untuk mulai mengaktifkan kalkulasi otomatis.
        </div>
    </div>
    <?php endif; ?>

    <!-- Charts Row -->
    <?php $sev_colors = ['info' => '#64748b', 'low' => '#3b82f6', 'medium' => '#f59e0b', 'high' => '#ef4444', 'critical' => '#dc2626']; ?>
    <div class="row g-3 mb-4">
        <!-- Severity Doughnut Chart -->
        <div class="col-md-5">
            <div class="athena-card h-100">
                <h6 style="font-family:var(--font-display);font-weight:700;color:var(--text-primary);margin-bottom:1rem;">
                    <i class="bi bi-pie-chart-fill me-2" style="color:var(--pillar-career);"></i>Distribusi Severity
                </h6>
                <?php if ($bug_bounty_analytics['total'] > 0): ?>
                <div style="position:relative;height:220px;display:flex;align-items:center;justify-content:center;">
                    <canvas id="chartSeverity"></canvas>
                </div>
                <div class="d-flex flex-wrap gap-2 mt-3 justify-content-center">
                    <?php
                    foreach ($bug_bounty_analytics['severity_counts'] as $sev => $cnt):
                    $c = $sev_colors[$sev] ?? '#64748b';
                    ?>
                    <span class="badge font-mono" style="background:<?php echo $c; ?>20;color:<?php echo $c; ?>;border:1px solid <?php echo $c; ?>40;font-size:.72rem;padding:.3rem .6rem;">
                        <?php echo strtoupper($sev); ?>: <?php echo $cnt; ?>
                    </span>
                    <?php endforeach; ?>
                </div>
                <?php else: ?>
                <div class="text-center py-4" style="color:var(--text-muted);font-size:.85rem;">
                    <i class="bi bi-pie-chart" style="font-size:2rem;opacity:.4;"></i>
                    <p class="mt-2 mb-0">Belum ada data Bug Bounty</p>
                </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- Monthly Trend Bar Chart -->
        <div class="col-md-7">
            <div class="athena-card h-100">
                <h6 style="font-family:var(--font-display);font-weight:700;color:var(--text-primary);margin-bottom:1rem;">
                    <i class="bi bi-bar-chart-line-fill me-2" style="color:var(--pillar-career);"></i>Tren Bug Bounty (6 Bulan)
                </h6>
                <div style="position:relative;height:220px;">
                    <canvas id="chartBugTrend"></canvas>
                </div>
                <div class="d-flex justify-content-between mt-2" style="font-size:.75rem;color:var(--text-muted);">
                    <span>Resolution Rate: <strong style="color:var(--pillar-career);"><?php echo $bug_bounty_analytics['resolution_rate']; ?>%</strong></span>
                    <span>Total: <strong><?php echo $bug_bounty_analytics['total_hours']; ?> jam</strong></span>
                </div>
            </div>
        </div>
    </div>

    <!-- Severity Breakdown Stats Cards -->
    <div class="row g-3 mb-4">
        <?php
        $sev_labels = ['info' => 'Info', 'low' => 'Low', 'medium' => 'Medium', 'high' => 'High', 'critical' => 'Critical'];
        $sev_icons  = ['info' => 'bi-info-circle', 'low' => 'bi-shield-check', 'medium' => 'bi-exclamation-triangle', 'high' => 'bi-exclamation-diamond-fill', 'critical' => 'bi-fire'];
        foreach ($bug_bounty_analytics['severity_counts'] as $sev => $cnt):
        $color = $sev_colors[$sev] ?? '#64748b';
        ?>
        <div class="col-6 col-md">
            <div class="athena-card text-center" style="border-top:3px solid <?php echo $color; ?>;">
                <i class="bi <?php echo $sev_icons[$sev]; ?>" style="font-size:1.4rem;color:<?php echo $color; ?>;"></i>
                <div class="fw-bold font-mono mt-1" style="font-size:1.5rem;color:<?php echo $color; ?>;"><?php echo $cnt; ?></div>
                <div style="font-size:.72rem;color:var(--text-muted);text-transform:uppercase;font-weight:700;"><?php echo $sev_labels[$sev]; ?></div>
                <div class="font-mono" style="font-size:.7rem;color:var(--text-muted);"><?php echo $bug_bounty_analytics['severity_hours'][$sev]; ?>j</div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>

    <!-- ============================================================
         PROGRAM TRACKER & MASTER SOP CHECKLIST (Roadmap §7)
         ============================================================ -->
    <div class="athena-card mb-4">
        <div class="d-flex align-items-center justify-content-between mb-3 flex-wrap gap-2">
            <div>
                <h5 style="margin:0;font-family:var(--font-display);font-weight:700;color:var(--text-primary);">
                    🎯 Program Tracker & Master SOP Checklist
                </h5>
                <p style="color:var(--text-muted);font-size:.82rem;margin:.2rem 0 0;">
                    Kelola target program/aplikasi dan centang checklist SOP testing (Roadmap §7).
                </p>
            </div>
            <button class="btn btn-sm btn-quick-capture" data-bs-toggle="modal" data-bs-target="#modalAddProgram">
                <i class="bi bi-plus-lg me-1"></i>Tambah Target Program
            </button>
        </div>

        <?php if (!empty($bug_bounty_programs)): ?>
        <div class="row g-3">
            <?php foreach ($bug_bounty_programs as $prog):
                $type_badge = match($prog->program_type) {
                    'public'  => 'background:rgba(59,130,246,.15);color:#3b82f6;border:1px solid rgba(59,130,246,.3);',
                    'private' => 'background:rgba(168,85,247,.15);color:#a855f7;border:1px solid rgba(168,85,247,.3);',
                    'vdp'     => 'background:rgba(245,158,11,.15);color:#f59e0b;border:1px solid rgba(245,158,11,.3);',
                    default   => 'background:var(--bg-input);color:var(--text-muted);',
                };
                $status_badge = match($prog->status) {
                    'active'    => 'background:rgba(16,185,129,.15);color:#10b981;border:1px solid rgba(16,185,129,.3);',
                    'paused'    => 'background:rgba(245,158,11,.15);color:#f59e0b;border:1px solid rgba(245,158,11,.3);',
                    'completed' => 'background:rgba(107,114,128,.15);color:#9ca3af;border:1px solid rgba(107,114,128,.3);',
                    default     => 'background:var(--bg-input);color:var(--text-muted);',
                };
            ?>
            <div class="col-md-6 col-lg-4">
                <div class="p-3 rounded h-100 d-flex flex-column justify-content-between" style="background:var(--bg-input);border:1px solid var(--border-color);">
                    <div>
                        <div class="d-flex align-items-center justify-content-between mb-2">
                            <span class="badge" style="<?php echo $type_badge; ?>font-size:.7rem;padding:.2rem .5rem;">
                                <?php echo strtoupper($prog->program_type); ?>
                            </span>
                            <span class="badge" style="<?php echo $status_badge; ?>font-size:.7rem;padding:.2rem .5rem;">
                                <?php echo ucfirst($prog->status); ?>
                            </span>
                        </div>

                        <h6 class="fw-bold mb-1" style="color:var(--text-primary);font-size:.95rem;">
                            <?php echo htmlspecialchars($prog->name); ?>
                        </h6>

                        <?php if ($prog->scope_notes): ?>
                        <p style="font-size:.78rem;color:var(--text-muted);margin-bottom:.5rem;display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical;overflow:hidden;">
                            <?php echo htmlspecialchars($prog->scope_notes); ?>
                        </p>
                        <?php endif; ?>

                        <div class="d-flex justify-content-between align-items-center mb-2" style="font-size:.74rem;color:var(--text-muted);">
                            <span>Kompetisi: <strong class="text-uppercase" style="color:var(--accent-gold);"><?php echo $prog->competition_level; ?></strong></span>
                            <span>Log: <strong style="color:var(--pillar-career);"><?php echo $prog->log_count; ?> entries</strong></span>
                        </div>

                        <!-- Progress SOP Checklist -->
                        <div class="mb-3">
                            <div class="d-flex justify-content-between mb-1" style="font-size:.72rem;color:var(--text-muted);">
                                <span>Checklist SOP</span>
                                <span class="font-mono fw-bold" id="prog-card-count-<?php echo $prog->id; ?>" style="color:var(--pillar-career);"><?php echo $prog->checked_count; ?>/<?php echo $prog->total_templates; ?> (<?php echo $prog->progress_percent; ?>%)</span>
                            </div>
                            <div style="height:6px;background:var(--bg-card);border-radius:10px;overflow:hidden;">
                                <div id="prog-card-bar-<?php echo $prog->id; ?>" style="height:100%;width:<?php echo $prog->progress_percent; ?>%;background:var(--pillar-career-gradient);border-radius:10px;transition:width .3s ease;"></div>
                            </div>
                        </div>
                    </div>

                    <div class="d-flex align-items-center justify-content-between pt-2 mt-1" style="border-top:1px dashed var(--border-color);">
                        <button class="btn btn-sm p-0 fw-bold" style="color:var(--pillar-career);font-size:.8rem;"
                                onclick='openProgramChecklist(<?php echo $prog->id; ?>, "<?php echo addslashes($prog->name); ?>")'>
                            <i class="bi bi-check2-square me-1"></i>SOP Checklist
                        </button>
                        <div>
                            <button class="btn btn-sm p-0 me-2" style="color:var(--text-muted);"
                                    onclick='openEditProgram(<?php echo json_encode($prog); ?>)' title="Edit Program">
                                <i class="bi bi-pencil-square"></i>
                            </button>
                            <button class="btn btn-sm p-0" style="color:var(--pillar-energy);"
                                    onclick='confirmDeleteProgram(<?php echo $prog->id; ?>, "<?php echo addslashes($prog->name); ?>")' title="Safe Delete Program">
                                <i class="bi bi-trash-fill"></i>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        <?php else: ?>
        <div class="text-center py-4" style="color:var(--text-muted);font-size:.85rem;">
            <i class="bi bi-bullseye" style="font-size:2rem;opacity:.4;"></i>
            <p class="mt-2 mb-0">Belum ada target program Bug Bounty diset. Klik "Tambah Target Program" untuk memulai.</p>
        </div>
        <?php endif; ?>
    </div>

    <!-- ============================================================
         LEARNING ROADMAP PROGRESS (Roadmap §15 & §20)
         ============================================================ -->
    <div class="athena-card mb-4">
        <div class="d-flex align-items-center justify-content-between mb-3 flex-wrap gap-2">
            <div>
                <h5 style="margin:0;font-family:var(--font-display);font-weight:700;color:var(--text-primary);">
                    🗺️ Learning Roadmap & Target Harian (YesWeHack Framework)
                </h5>
                <p style="color:var(--text-muted);font-size:.82rem;margin:.2rem 0 0;">
                    Lacak progress target 12 minggu & roadmap 6 bulan (Roadmap §15 & §20).
                </p>
            </div>
            <ul class="nav nav-pills gap-1" id="milestonePills" role="tablist">
                <li class="nav-item">
                    <button class="nav-link active btn-sm" id="pill-weeks-tab" data-bs-toggle="pill" data-bs-target="#pane-milestone-weeks" type="button"
                            style="font-size:.78rem;font-weight:700;padding:.3rem .8rem;border-radius:var(--radius-md);">
                        📅 12-Minggu Target Harian
                    </button>
                </li>
                <li class="nav-item">
                    <button class="nav-link btn-sm" id="pill-months-tab" data-bs-toggle="pill" data-bs-target="#pane-milestone-months" type="button"
                            style="font-size:.78rem;font-weight:700;padding:.3rem .8rem;border-radius:var(--radius-md);">
                        🚀 6-Bulan Roadmap
                    </button>
                </li>
            </ul>
        </div>

        <div class="tab-content" id="milestoneTabContent">
            <!-- Weeks Pane -->
            <div class="tab-pane fade show active" id="pane-milestone-weeks" role="tabpanel">
                <div class="row g-2">
                    <?php
                    $weeks = array_filter($learning_milestones, fn($m) => $m->period_type === 'week');
                    foreach ($weeks as $ms):
                        $checked = (bool) $ms->completed;
                    ?>
                    <div class="col-md-6 col-lg-4">
                        <div class="p-2.5 rounded d-flex align-items-start gap-2" style="background:var(--bg-input);border:1px solid <?php echo $checked ? 'var(--pillar-career)' : 'var(--border-color)'; ?>;">
                            <input type="checkbox" class="form-check-input mt-1" id="ms-check-<?php echo $ms->id; ?>"
                                   <?php echo $checked ? 'checked' : ''; ?>
                                   onchange="toggleMilestone(<?php echo $ms->id; ?>, this.checked)">
                            <div style="flex:1;">
                                <div class="fw-bold d-flex align-items-center justify-content-between" style="font-size:.82rem;color:<?php echo $checked ? 'var(--pillar-career)' : 'var(--text-primary)'; ?>;">
                                    <span><?php echo htmlspecialchars($ms->title); ?></span>
                                    <?php if ($checked): ?>
                                    <span class="badge bg-success font-mono" style="font-size:.65rem;">Done</span>
                                    <?php endif; ?>
                                </div>
                                <div style="font-size:.76rem;color:var(--text-muted);margin-top:.15rem;">
                                    <?php echo htmlspecialchars($ms->focus_text); ?>
                                </div>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>

            <!-- Months Pane -->
            <div class="tab-pane fade" id="pane-milestone-months" role="tabpanel">
                <div class="row g-2">
                    <?php
                    $months = array_filter($learning_milestones, fn($m) => $m->period_type === 'month');
                    foreach ($months as $ms):
                        $checked = (bool) $ms->completed;
                    ?>
                    <div class="col-md-6">
                        <div class="p-3 rounded d-flex align-items-start gap-3" style="background:var(--bg-input);border:1px solid <?php echo $checked ? 'var(--pillar-career)' : 'var(--border-color)'; ?>;">
                            <input type="checkbox" class="form-check-input mt-1" id="ms-check-<?php echo $ms->id; ?>"
                                   <?php echo $checked ? 'checked' : ''; ?>
                                   onchange="toggleMilestone(<?php echo $ms->id; ?>, this.checked)">
                            <div style="flex:1;">
                                <div class="fw-bold d-flex align-items-center justify-content-between" style="font-size:.88rem;color:<?php echo $checked ? 'var(--pillar-career)' : 'var(--text-primary)'; ?>;">
                                    <span><?php echo htmlspecialchars($ms->title); ?></span>
                                    <?php if ($checked): ?>
                                    <span class="badge bg-success font-mono" style="font-size:.68rem;">Selesai</span>
                                    <?php endif; ?>
                                </div>
                                <div style="font-size:.8rem;color:var(--text-muted);margin-top:.2rem;">
                                    <?php echo htmlspecialchars($ms->focus_text); ?>
                                </div>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>

    <!-- Bug Bounty Log Table -->
    <div class="athena-card">
        <div class="d-flex align-items-center justify-content-between mb-3 flex-wrap gap-2">
            <div>
                <h5 style="margin:0;font-family:var(--font-display);font-weight:700;color:var(--text-primary);">
                    <i class="bi bi-journal-text me-2" style="color:var(--pillar-career);"></i>Log Aktivitas Karier
                </h5>
                <p style="color:var(--text-muted);font-size:.82rem;margin:.2rem 0 0;">Semua histori bug bounty, Insight ID, dan GitHub commit.</p>
            </div>
            <div class="d-flex gap-2">
                <select class="form-select form-select-sm" id="filter-type" onchange="filterCareerLogs()"
                        style="background:var(--bg-input);color:var(--text-primary);border-color:var(--border-color);width:auto;border-radius:var(--radius-sm);">
                    <option value="all">🔍 Semua Jenis</option>
                    <option value="bug_bounty">🐛 Bug Bounty</option>
                    <option value="insight_id">📜 Insight ID</option>
                    <option value="github_commit">💻 GitHub</option>
                </select>
            </div>
        </div>

        <?php if (!empty($logs)): ?>
        <div class="table-responsive">
            <table class="table align-middle" id="table-career-logs" style="color:var(--text-primary);font-size:.875rem;">
                <thead>
                    <tr style="color:var(--text-muted);font-size:.73rem;text-transform:uppercase;">
                        <th>Tanggal</th>
                        <th>Jenis</th>
                        <th>Judul & Deskripsi</th>
                        <th class="text-center">Severity</th>
                        <th class="text-center">Outcome / Status</th>
                        <th class="text-center">Reward</th>
                        <th class="text-center">Durasi</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($logs as $log): ?>
                    <tr class="career-log-row" data-type="<?php echo $log->log_type; ?>">
                        <td class="font-mono" style="font-size:.82rem;white-space:nowrap;">
                            <?php echo date('d M Y', strtotime($log->log_date)); ?>
                        </td>
                        <td>
                            <?php
                            $badge_class = match($log->log_type) {
                                'bug_bounty'    => 'background:rgba(239,68,68,.15);color:#ef4444;border:1px solid rgba(239,68,68,.3);',
                                'insight_id'    => 'background:rgba(245,158,11,.15);color:#f59e0b;border:1px solid rgba(245,158,11,.3);',
                                'github_commit' => 'background:rgba(59,130,246,.15);color:#3b82f6;border:1px solid rgba(59,130,246,.3);',
                                default         => 'background:var(--bg-input);color:var(--text-muted);',
                            };
                            $label = match($log->log_type) {
                                'bug_bounty'    => '🐛 Bug Bounty',
                                'insight_id'    => '📜 Insight ID',
                                'github_commit' => '💻 GitHub',
                                default         => $log->log_type,
                            };
                            ?>
                            <span class="badge" style="<?php echo $badge_class; ?>font-size:.72rem;padding:.25rem .5rem;">
                                <?php echo $label; ?>
                            </span>
                        </td>
                        <td>
                            <div class="fw-bold" style="color:var(--text-primary);"><?php echo htmlspecialchars($log->title); ?></div>
                            <?php if ($log->description): ?>
                            <div style="font-size:.78rem;color:var(--text-muted);margin-top:.1rem;max-width:300px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;">
                                <?php echo htmlspecialchars($log->description); ?>
                            </div>
                            <?php endif; ?>
                            <?php if ($log->log_type === 'github_commit' && !empty($log->github_repo)): ?>
                            <div style="font-size:.72rem;color:var(--pillar-career);margin-top:.1rem;">
                                <i class="bi bi-folder2-open"></i> <?php echo htmlspecialchars($log->github_repo); ?>
                            </div>
                            <?php endif; ?>
                        </td>
                        <td class="text-center">
                            <?php if ($log->log_type === 'bug_bounty'):
                                $sev = $log->severity ?: 'low';
                                $sev_color = $sev_colors[$sev] ?? '#64748b';
                            ?>
                                <span class="badge font-mono" style="background:<?php echo $sev_color; ?>20;color:<?php echo $sev_color; ?>;border:1px solid <?php echo $sev_color; ?>40;font-size:.68rem;">
                                    <?php echo strtoupper($sev); ?>
                                </span>
                            <?php else: ?>
                                <span style="color:var(--text-muted);font-size:.8rem;">&mdash;</span>
                            <?php endif; ?>
                        </td>
                        <td class="text-center">
                            <?php if ($log->log_type === 'bug_bounty'):
                                $oc = $log->outcome ?: 'pending';
                                $oc_badge = match($oc) {
                                    'accepted'    => 'background:rgba(16,185,129,.2);color:#34d399;border:1px solid #10b981;',
                                    'pending'     => 'background:rgba(245,158,11,.2);color:#fbbf24;border:1px solid #f59e0b;',
                                    'duplicate'   => 'background:rgba(148,163,184,.2);color:#94a3b8;border:1px solid #64748b;',
                                    'informative' => 'background:rgba(59,130,246,.2);color:#60a5fa;border:1px solid #3b82f6;',
                                    'rejected'    => 'background:rgba(239,68,68,.2);color:#f87171;border:1px solid #ef4444;',
                                    default       => 'background:var(--bg-input);color:var(--text-muted);',
                                };
                                $oc_label = match($oc) {
                                    'accepted'    => '✅ Accepted',
                                    'pending'     => '⏳ Pending',
                                    'duplicate'   => '👯 Duplicate',
                                    'informative' => 'ℹ️ Informative',
                                    'rejected'    => '❌ Rejected',
                                    default       => strtoupper($oc),
                                };
                            ?>
                                <span class="badge font-mono" style="<?php echo $oc_badge; ?>font-size:.68rem;" title="<?php echo htmlspecialchars($log->rejection_reason ?: ''); ?>">
                                    <?php echo $oc_label; ?>
                                </span>
                            <?php else: ?>
                                <span style="color:var(--text-muted);font-size:.8rem;">&mdash;</span>
                            <?php endif; ?>
                        </td>
                        <td class="text-center font-mono">
                            <?php if ($log->log_type === 'bug_bounty'):
                                $rw_type = $log->reward_type ?: 'bounty';
                                $rw_amt  = (float) $log->reward_amount;
                                $rw_curr = strtoupper($log->reward_currency ?: 'USD');
                                $curr_sym = match($rw_curr) {
                                    'IDR'   => 'Rp',
                                    'EUR'   => '€',
                                    'GBP'   => '£',
                                    default => '$',
                                };

                                if ($rw_type === 'swag'):
                            ?>
                                <span class="badge" style="background:rgba(168,85,247,.2);color:#c084fc;border:1px solid #a855f7;font-size:.7rem;" title="<?php echo htmlspecialchars($log->reward_notes ?: 'Swag'); ?>">
                                    🎁 Swag
                                </span>
                            <?php elseif ($rw_type === 'hall_of_fame'): ?>
                                <span class="badge" style="background:rgba(245,158,11,.2);color:#fbbf24;border:1px solid #f59e0b;font-size:.7rem;" title="<?php echo htmlspecialchars($log->reward_notes ?: 'Hall of Fame'); ?>">
                                    🏆 HoF
                                </span>
                            <?php elseif ($rw_type === 'points'): ?>
                                <span class="badge" style="background:rgba(59,130,246,.2);color:#60a5fa;border:1px solid #3b82f6;font-size:.7rem;" title="<?php echo htmlspecialchars($log->reward_notes ?: 'Points'); ?>">
                                    💎 Points
                                </span>
                            <?php elseif ($rw_amt > 0): ?>
                                <span class="fw-bold" style="<?php echo ($log->outcome === 'accepted') ? 'color:#10b981;' : 'color:var(--text-muted);'; ?>font-size:.8rem;">
                                    <?php echo $curr_sym . ' ' . number_format($rw_amt, $rw_curr === 'IDR' ? 0 : 2); ?>
                                </span>
                            <?php else: ?>
                                <span style="color:var(--text-muted);font-size:.8rem;">&mdash;</span>
                            <?php endif; ?>
                            <?php else: ?>
                                <span style="color:var(--text-muted);font-size:.8rem;">&mdash;</span>
                            <?php endif; ?>
                        </td>
                        <td class="text-center font-mono fw-bold" style="color:var(--pillar-career);">
                            <?php echo number_format($log->duration_hours, 1); ?>j
                        </td>
                        <td class="text-end">
                            <button class="btn btn-sm p-0 me-2" style="color:var(--text-muted);"
                                    onclick='openEditCareerLog(<?php echo json_encode($log); ?>)'
                                    title="Edit Log">
                                <i class="bi bi-pencil-square"></i>
                            </button>
                            <button class="btn btn-sm p-0" style="color:var(--pillar-energy);"
                                    onclick="confirmDeleteCareerLog(<?php echo $log->id; ?>, '<?php echo addslashes($log->title); ?>')"
                                    title="Hapus Log">
                                <i class="bi bi-trash-fill"></i>
                            </button>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <?php else: ?>
        <div class="text-center py-5">
            <div style="font-size:3rem;opacity:.4;">💼</div>
            <h6 style="color:var(--text-primary);font-weight:700;margin-top:.5rem;">Belum ada log aktivitas karier</h6>
            <p style="color:var(--text-muted);font-size:.85rem;">Klik tombol "Tambah Log" untuk mencatat pencapaian profesionalmu.</p>
        </div>
        <?php endif; ?>
    </div>
</div>

<!-- ============================================================
     TAB 2: CERTIFICATIONS & LEARNING
     ============================================================ -->
<div class="tab-pane fade" id="pane-certs" role="tabpanel">

    <!-- Cert Summary Cards -->
    <div class="row g-3 mb-4">
        <div class="col-6 col-md-3">
            <div class="athena-card text-center" style="border-top:3px solid #10b981;">
                <i class="bi bi-patch-check-fill" style="font-size:1.5rem;color:#10b981;"></i>
                <div class="fw-bold font-mono mt-1" style="font-size:1.8rem;color:#10b981;"><?php echo $certification_summary['completed']; ?></div>
                <div style="font-size:.75rem;color:var(--text-muted);text-transform:uppercase;font-weight:700;">Selesai</div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="athena-card text-center" style="border-top:3px solid #3b82f6;">
                <i class="bi bi-hourglass-split" style="font-size:1.5rem;color:#3b82f6;"></i>
                <div class="fw-bold font-mono mt-1" style="font-size:1.8rem;color:#3b82f6;"><?php echo $certification_summary['in_progress']; ?></div>
                <div style="font-size:.75rem;color:var(--text-muted);text-transform:uppercase;font-weight:700;">Sedang Berjalan</div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="athena-card text-center" style="border-top:3px solid #f59e0b;">
                <i class="bi bi-calendar-event" style="font-size:1.5rem;color:#f59e0b;"></i>
                <div class="fw-bold font-mono mt-1" style="font-size:1.8rem;color:#f59e0b;"><?php echo $certification_summary['planned']; ?></div>
                <div style="font-size:.75rem;color:var(--text-muted);text-transform:uppercase;font-weight:700;">Direncanakan</div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="athena-card text-center" style="border-top:3px solid var(--pillar-career);">
                <i class="bi bi-clock-history" style="font-size:1.5rem;color:var(--pillar-career);"></i>
                <div class="fw-bold font-mono mt-1" style="font-size:1.8rem;color:var(--pillar-career);"><?php echo $certification_summary['total_hours']; ?></div>
                <div style="font-size:.75rem;color:var(--text-muted);text-transform:uppercase;font-weight:700;">Total Jam</div>
            </div>
        </div>
    </div>

    <!-- Certification Cards List -->
    <?php if (!empty($certifications)): ?>
    <div class="row g-3">
        <?php foreach ($certifications as $cert):
            $status_config = match($cert->status) {
                'completed'   => ['color' => '#10b981', 'bg' => 'rgba(16,185,129,.12)', 'icon' => 'bi-patch-check-fill', 'label' => 'Selesai'],
                'in_progress' => ['color' => '#3b82f6', 'bg' => 'rgba(59,130,246,.12)', 'icon' => 'bi-hourglass-split', 'label' => 'Sedang Berjalan'],
                'planned'     => ['color' => '#f59e0b', 'bg' => 'rgba(245,158,11,.12)', 'icon' => 'bi-calendar-event', 'label' => 'Direncanakan'],
                'expired'     => ['color' => '#6b7280', 'bg' => 'rgba(107,114,128,.12)', 'icon' => 'bi-x-circle', 'label' => 'Kadaluarsa'],
                default       => ['color' => '#64748b', 'bg' => 'rgba(100,116,139,.12)', 'icon' => 'bi-question-circle', 'label' => $cert->status],
            };
            $cat_label = match($cert->category) {
                'certification' => '🏅 Sertifikasi',
                'course'        => '📚 Course',
                'training'      => '🎯 Training',
                'bootcamp'      => '🚀 Bootcamp',
                default         => $cert->category,
            };
        ?>
        <div class="col-md-6 col-lg-4">
            <div class="athena-card h-100" style="border-left:4px solid <?php echo $status_config['color']; ?>;">
                <div class="d-flex align-items-start justify-content-between mb-2">
                    <div style="flex:1;min-width:0;">
                        <span class="badge mb-1" style="background:<?php echo $status_config['bg']; ?>;color:<?php echo $status_config['color']; ?>;font-size:.68rem;padding:.2rem .5rem;">
                            <i class="bi <?php echo $status_config['icon']; ?> me-1"></i><?php echo $status_config['label']; ?>
                        </span>
                        <h6 class="fw-bold mb-0" style="color:var(--text-primary);font-size:.9rem;line-height:1.3;"><?php echo htmlspecialchars($cert->title); ?></h6>
                        <?php if ($cert->provider): ?>
                        <div style="font-size:.76rem;color:var(--text-muted);"><?php echo htmlspecialchars($cert->provider); ?></div>
                        <?php endif; ?>
                    </div>
                    <div class="d-flex gap-1">
                        <button class="btn btn-sm p-0" style="color:var(--text-muted);"
                                onclick='openEditCert(<?php echo json_encode($cert); ?>)' title="Edit">
                            <i class="bi bi-pencil-square"></i>
                        </button>
                        <button class="btn btn-sm p-0" style="color:var(--pillar-energy);"
                                onclick="confirmDeleteCert(<?php echo $cert->id; ?>, '<?php echo addslashes($cert->title); ?>')" title="Hapus">
                            <i class="bi bi-trash-fill"></i>
                        </button>
                    </div>
                </div>

                <!-- Category & Duration -->
                <div class="d-flex gap-2 mb-2" style="font-size:.72rem;">
                    <span style="color:var(--text-muted);"><?php echo $cat_label; ?></span>
                    <?php if ($cert->duration_hours > 0): ?>
                    <span class="font-mono" style="color:var(--pillar-career);"><?php echo number_format($cert->duration_hours, 1); ?>j</span>
                    <?php endif; ?>
                </div>

                <!-- Progress Bar -->
                <div class="mb-2">
                    <div class="d-flex justify-content-between mb-1" style="font-size:.72rem;color:var(--text-muted);">
                        <span>Progress</span>
                        <span class="font-mono fw-bold" style="color:<?php echo $status_config['color']; ?>;"><?php echo $cert->progress_percent; ?>%</span>
                    </div>
                    <div style="height:6px;background:var(--bg-input);border-radius:20px;overflow:hidden;">
                        <div style="height:100%;width:<?php echo $cert->progress_percent; ?>%;background:<?php echo $status_config['color']; ?>;border-radius:20px;transition:width .4s ease;"></div>
                    </div>
                </div>

                <!-- Dates -->
                <div class="d-flex flex-wrap gap-2" style="font-size:.7rem;color:var(--text-muted);">
                    <?php if ($cert->start_date): ?>
                    <span><i class="bi bi-calendar3 me-1"></i>Mulai: <?php echo date('d M Y', strtotime($cert->start_date)); ?></span>
                    <?php endif; ?>
                    <?php if ($cert->completion_date): ?>
                    <span><i class="bi bi-check-circle me-1"></i>Selesai: <?php echo date('d M Y', strtotime($cert->completion_date)); ?></span>
                    <?php endif; ?>
                    <?php if ($cert->credential_url): ?>
                    <a href="<?php echo htmlspecialchars($cert->credential_url); ?>" target="_blank" rel="noopener" style="color:var(--pillar-career);text-decoration:none;">
                        <i class="bi bi-link-45deg me-1"></i>Credential
                    </a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
    <?php else: ?>
    <div class="athena-card text-center py-5">
        <div style="font-size:3rem;opacity:.4;">📜</div>
        <h6 style="color:var(--text-primary);font-weight:700;margin-top:.5rem;">Belum ada sertifikasi</h6>
        <p style="color:var(--text-muted);font-size:.85rem;">Klik "Tambah Sertifikasi" untuk mulai melacak progress belajar dan sertifikasimu.</p>
    </div>
    <?php endif; ?>
</div>

<!-- ============================================================
     TAB 3: GITHUB ACTIVITY
     ============================================================ -->
<div class="tab-pane fade" id="pane-github" role="tabpanel">

    <!-- GitHub API Ready Banner -->
    <div class="athena-card mb-4" style="border:1px solid rgba(59,130,246,.3);background:rgba(59,130,246,.05);">
        <div class="d-flex align-items-center gap-3">
            <i class="bi bi-github" style="font-size:2rem;color:#3b82f6;"></i>
            <div>
                <h6 class="mb-0 fw-bold" style="color:var(--text-primary);font-size:.9rem;">🔗 GitHub API Integration — API Ready</h6>
                <p class="mb-0" style="color:var(--text-muted);font-size:.8rem;">
                    Kolom <code class="font-mono" style="color:var(--pillar-career);">github_repo</code>, <code class="font-mono" style="color:var(--pillar-career);">github_url</code>, dan <code class="font-mono" style="color:var(--pillar-career);">commit_sha</code> sudah siap diisi otomatis via GitHub API.
                    Saat ini data diinput manual melalui form.
                </p>
            </div>
        </div>
    </div>

    <!-- GitHub Summary Cards -->
    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="athena-card text-center" style="border-top:3px solid #3b82f6;">
                <i class="bi bi-git" style="font-size:1.5rem;color:#3b82f6;"></i>
                <div class="fw-bold font-mono mt-1" style="font-size:1.8rem;color:#3b82f6;"><?php echo $github_summary['total_commits']; ?></div>
                <div style="font-size:.75rem;color:var(--text-muted);text-transform:uppercase;font-weight:700;">Total Commits</div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="athena-card text-center" style="border-top:3px solid #a855f7;">
                <i class="bi bi-folder2-open" style="font-size:1.5rem;color:#a855f7;"></i>
                <div class="fw-bold font-mono mt-1" style="font-size:1.8rem;color:#a855f7;"><?php echo $github_summary['unique_repos']; ?></div>
                <div style="font-size:.75rem;color:var(--text-muted);text-transform:uppercase;font-weight:700;">Repository</div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="athena-card text-center" style="border-top:3px solid var(--pillar-career);">
                <i class="bi bi-clock-history" style="font-size:1.5rem;color:var(--pillar-career);"></i>
                <div class="fw-bold font-mono mt-1" style="font-size:1.8rem;color:var(--pillar-career);"><?php echo $github_summary['total_hours']; ?></div>
                <div style="font-size:.75rem;color:var(--text-muted);text-transform:uppercase;font-weight:700;">Total Jam</div>
            </div>
        </div>
    </div>

    <!-- GitHub Commit List -->
    <?php
    $github_logs = array_filter((array) $logs, function($l) { return $l->log_type === 'github_commit'; });
    ?>
    <?php if (!empty($github_logs)): ?>
    <div class="athena-card">
        <h6 style="font-family:var(--font-display);font-weight:700;color:var(--text-primary);margin-bottom:1rem;">
            <i class="bi bi-terminal-fill me-2" style="color:#3b82f6;"></i>GitHub Commit History
        </h6>
        <div class="table-responsive">
            <table class="table align-middle" style="color:var(--text-primary);font-size:.875rem;">
                <thead>
                    <tr style="color:var(--text-muted);font-size:.73rem;text-transform:uppercase;">
                        <th>Tanggal</th>
                        <th>Judul</th>
                        <th>Repository</th>
                        <th>SHA</th>
                        <th class="text-center">Durasi</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($github_logs as $gl): ?>
                    <tr>
                        <td class="font-mono" style="font-size:.82rem;white-space:nowrap;"><?php echo date('d M Y', strtotime($gl->log_date)); ?></td>
                        <td>
                            <div class="fw-bold" style="color:var(--text-primary);"><?php echo htmlspecialchars($gl->title); ?></div>
                            <?php if ($gl->description): ?>
                            <div style="font-size:.76rem;color:var(--text-muted);max-width:300px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;"><?php echo htmlspecialchars($gl->description); ?></div>
                            <?php endif; ?>
                        </td>
                        <td>
                            <?php if (!empty($gl->github_repo)): ?>
                            <span class="font-mono" style="font-size:.8rem;color:var(--pillar-career);"><?php echo htmlspecialchars($gl->github_repo); ?></span>
                            <?php else: ?>
                            <span style="color:var(--text-muted);font-size:.8rem;">&mdash;</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <?php if (!empty($gl->commit_sha)): ?>
                            <?php if (!empty($gl->github_url)): ?>
                            <a href="<?php echo htmlspecialchars($gl->github_url); ?>" target="_blank" rel="noopener" class="font-mono" style="font-size:.75rem;color:#3b82f6;text-decoration:none;">
                                <?php echo substr($gl->commit_sha, 0, 7); ?>
                            </a>
                            <?php else: ?>
                            <span class="font-mono" style="font-size:.75rem;color:var(--text-muted);"><?php echo substr($gl->commit_sha, 0, 7); ?></span>
                            <?php endif; ?>
                            <?php else: ?>
                            <span style="color:var(--text-muted);font-size:.8rem;">&mdash;</span>
                            <?php endif; ?>
                        </td>
                        <td class="text-center font-mono fw-bold" style="color:var(--pillar-career);"><?php echo number_format($gl->duration_hours, 1); ?>j</td>
                        <td class="text-end">
                            <button class="btn btn-sm p-0 me-2" style="color:var(--text-muted);"
                                    onclick='openEditCareerLog(<?php echo json_encode($gl); ?>)' title="Edit">
                                <i class="bi bi-pencil-square"></i>
                            </button>
                            <button class="btn btn-sm p-0" style="color:var(--pillar-energy);"
                                    onclick="confirmDeleteCareerLog(<?php echo $gl->id; ?>, '<?php echo addslashes($gl->title); ?>')" title="Hapus">
                                <i class="bi bi-trash-fill"></i>
                            </button>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
    <?php else: ?>
    <div class="athena-card text-center py-5">
        <div style="font-size:3rem;opacity:.4;">💻</div>
        <h6 style="color:var(--text-primary);font-weight:700;margin-top:.5rem;">Belum ada commit GitHub</h6>
        <p style="color:var(--text-muted);font-size:.85rem;">Klik "Tambah Log" dan pilih jenis "GitHub Commit" untuk mencatat kontribusi kode.</p>
    </div>
    <?php endif; ?>
</div>

</div><!-- /.tab-content -->


<!-- ============================================================
     MODAL: TAMBAH / EDIT LOG KARIER (V2)
     ============================================================ -->
<div class="modal fade" id="modalAddCareerLog" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content" style="background:var(--bg-card);border:1px solid var(--border-color);border-radius:var(--radius-lg);">
            <div class="modal-header" style="border-bottom:1px solid var(--border-color);">
                <h5 class="modal-title fw-bold" id="modalCareerTitle" style="color:var(--text-primary);">
                    <i class="bi bi-briefcase-fill me-2" style="color:var(--pillar-career);"></i> Tambah Log Karier
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="form-career-log">
                    <input type="hidden" id="cl-id" name="id" value="">

                    <!-- Jenis Log -->
                    <div class="mb-3">
                        <label class="form-label fw-semibold" style="font-size:.85rem;">Jenis Log Karier <span class="text-danger">*</span></label>
                        <select id="cl-type" name="log_type" required class="form-select"
                                onchange="toggleCareerFields()"
                                style="background:var(--bg-input);color:var(--text-primary);border-color:var(--border-color);">
                            <option value="bug_bounty">🐛 Bug Bounty Vulnerability</option>
                            <option value="insight_id">📜 Insight ID (Sertifikasi/Event)</option>
                            <option value="github_commit">💻 GitHub Commit / Project Contribution</option>
                        </select>
                    </div>

                    <!-- Judul -->
                    <div class="mb-3">
                        <label class="form-label fw-semibold" style="font-size:.85rem;">Judul Aktivitas <span class="text-danger">*</span></label>
                        <input type="text" id="cl-title" name="title" placeholder="e.g. IDOR Vulnerability pada Target X" required class="form-control"
                               style="background:var(--bg-input);color:var(--text-primary);border-color:var(--border-color);">
                    </div>

                    <div class="row g-3" id="group-bb-fields">
                        <!-- Bug Bounty Fields -->
                        <div class="col-md-6" id="group-bb-program">
                            <label class="form-label fw-semibold" style="font-size:.85rem;">Target Program</label>
                            <select id="cl-bb-program" name="bug_bounty_program_id" class="form-select"
                                    style="background:var(--bg-input);color:var(--text-primary);border-color:var(--border-color);">
                                <option value="">— Pilih Program —</option>
                                <?php foreach ($bug_bounty_programs as $p): ?>
                                <option value="<?php echo $p->id; ?>"><?php echo htmlspecialchars($p->name); ?> (<?php echo strtoupper($p->program_type); ?>)</option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-6" id="group-vuln-cat">
                            <label class="form-label fw-semibold" style="font-size:.85rem;">Kategori Vulnerability Taxonomy</label>
                            <select id="cl-vuln-cat" name="vulnerability_category_id" class="form-select"
                                    style="background:var(--bg-input);color:var(--text-primary);border-color:var(--border-color);">
                                <option value="">— Pilih Kategori Taxonomy —</option>
                                <?php foreach ($vulnerability_categories as $vc): ?>
                                <option value="<?php echo $vc->id; ?>"><?php echo htmlspecialchars($vc->category_name); ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="col-md-6" id="group-vuln-status">
                            <label class="form-label fw-semibold" style="font-size:.85rem;">Status Vulnerability</label>
                            <select id="cl-vuln-status" name="status_vulnerability" class="form-select font-mono"
                                    style="background:var(--bg-input);color:var(--text-primary);border-color:var(--border-color);">
                                <option value="submitted">🔵 Submitted</option>
                                <option value="triaged">🟡 Triaged</option>
                                <option value="resolved">🟢 Resolved (Fixed)</option>
                                <option value="duplicated">⚪ Duplicated</option>
                                <option value="none">❌ None</option>
                            </select>
                        </div>
                        <div class="col-md-6" id="group-severity">
                            <label class="form-label fw-semibold" style="font-size:.85rem;">Severity Level</label>
                            <select id="cl-severity" name="severity" class="form-select font-mono"
                                    style="background:var(--bg-input);color:var(--text-primary);border-color:var(--border-color);">
                                <option value="info">ℹ️ Info</option>
                                <option value="low" selected>🔵 Low</option>
                                <option value="medium">🟡 Medium</option>
                                <option value="high">🔴 High</option>
                                <option value="critical">🔥 Critical</option>
                            </select>
                        </div>

                        <div class="col-md-4" id="group-cwe">
                            <label class="form-label fw-semibold" style="font-size:.85rem;">CWE ID</label>
                            <input type="text" id="cl-cwe" name="cwe_id" placeholder="e.g. CWE-639" class="form-control font-mono"
                                   style="background:var(--bg-input);color:var(--text-primary);border-color:var(--border-color);">
                        </div>
                        <div class="col-md-4" id="group-cvss-score">
                            <label class="form-label fw-semibold" style="font-size:.85rem;">CVSS Score (0.0 - 10.0)</label>
                            <input type="number" id="cl-cvss-score" name="cvss_score" min="0" max="10" step="0.1" placeholder="8.1" class="form-control font-mono"
                                   style="background:var(--bg-input);color:var(--text-primary);border-color:var(--border-color);">
                        </div>
                        <div class="col-md-4" id="group-outcome">
                            <label class="form-label fw-semibold" style="font-size:.85rem;">Outcome Laporan</label>
                            <select id="cl-outcome" name="outcome" class="form-select font-mono" onchange="toggleRejectionReason()"
                                    style="background:var(--bg-input);color:var(--text-primary);border-color:var(--border-color);">
                                <option value="pending">⏳ Pending (Triaging)</option>
                                <option value="accepted">✅ Accepted (Valid)</option>
                                <option value="duplicate">👯 Duplicate</option>
                                <option value="informative">ℹ️ Informative</option>
                                <option value="rejected">❌ Rejected</option>
                                <option value="n_a">⚠️ N/A</option>
                            </select>
                        </div>

                        <div class="col-md-6" id="group-rejection-reason" style="display:none;">
                            <label class="form-label fw-semibold" style="font-size:.85rem;">Alasan Penolakan (Roadmap §13)</label>
                            <select id="cl-rejection-reason" name="rejection_reason" class="form-select"
                                    style="background:var(--bg-input);color:var(--text-primary);border-color:var(--border-color);">
                                <option value="">— Pilih Alasan —</option>
                                <option value="Duplicate">Duplicate</option>
                                <option value="N-A">N/A (Not Applicable)</option>
                                <option value="Informative">Informative</option>
                                <option value="Out of Scope">Out of Scope</option>
                                <option value="Known Issue">Known Issue</option>
                                <option value="Risk Accepted">Risk Accepted</option>
                                <option value="Expected Behavior">Expected Behavior</option>
                                <option value="False Positive">False Positive</option>
                                <option value="Insufficient Impact">Insufficient Impact</option>
                                <option value="Low Quality">Low Quality</option>
                                <option value="Kurang PoC">Kurang PoC</option>
                                <option value="Kurang Reproducible">Kurang Reproducible</option>
                            </select>
                        </div>

                        <!-- Reward Section (Bounty Cash, Swag, HoF, Points, Currency) -->
                        <div class="col-md-4" id="group-reward-type">
                            <label class="form-label fw-semibold" style="font-size:.85rem;">Tipe Reward</label>
                            <select id="cl-reward-type" name="reward_type" class="form-select" onchange="toggleRewardFields()"
                                    style="background:var(--bg-input);color:var(--text-primary);border-color:var(--border-color);">
                                <option value="bounty" selected>💵 Cash Bounty</option>
                                <option value="swag">🎁 Swag / Merchandise</option>
                                <option value="hall_of_fame">🏆 Hall of Fame</option>
                                <option value="points">💎 Reputation Points</option>
                                <option value="none">⚪ Tidak Ada</option>
                            </select>
                        </div>
                        <div class="col-md-4" id="group-reward-curr">
                            <label class="form-label fw-semibold" style="font-size:.85rem;">Mata Uang</label>
                            <select id="cl-reward-curr" name="reward_currency" class="form-select font-mono"
                                    style="background:var(--bg-input);color:var(--text-primary);border-color:var(--border-color);">
                                <option value="USD" selected>USD ($)</option>
                                <option value="IDR">IDR (Rp)</option>
                                <option value="EUR">EUR (€)</option>
                                <option value="GBP">GBP (£)</option>
                            </select>
                        </div>
                        <div class="col-md-4" id="group-reward">
                            <label class="form-label fw-semibold" style="font-size:.85rem;">Nominal Reward</label>
                            <input type="number" id="cl-reward" name="reward_amount" min="0" step="10" placeholder="e.g. 500" class="form-control font-mono"
                                   style="background:var(--bg-input);color:var(--text-primary);border-color:var(--border-color);">
                        </div>
                        <div class="col-12" id="group-reward-notes">
                            <label class="form-label fw-semibold" style="font-size:.85rem;">Detail Reward / Swag / Point</label>
                            <input type="text" id="cl-reward-notes" name="reward_notes" placeholder="e.g. Hoodie YesWeHack + Sticker Pack atau 50 Points YesWeHack" class="form-control"
                                   style="background:var(--bg-input);color:var(--text-primary);border-color:var(--border-color);">
                        </div>

                        <div class="col-12" id="group-cvss-vector">
                            <label class="form-label fw-semibold" style="font-size:.85rem;">CVSS Vector String</label>
                            <input type="text" id="cl-cvss-vector" name="cvss_vector" placeholder="CVSS:3.1/AV:N/AC:L/PR:L/UI:N/S:U/C:H/I:N/A:N" class="form-control font-mono" style="font-size:.78rem;background:var(--bg-input);color:var(--text-primary);border-color:var(--border-color);">
                        </div>
                    </div>

                    <!-- GitHub Fields -->
                    <div id="group-github-fields" class="mt-3" style="display:none;">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label fw-semibold" style="font-size:.85rem;">Repository</label>
                                <input type="text" id="cl-github-repo" name="github_repo" placeholder="e.g. user/repo-name" class="form-control font-mono"
                                       style="background:var(--bg-input);color:var(--text-primary);border-color:var(--border-color);">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold" style="font-size:.85rem;">Commit SHA</label>
                                <input type="text" id="cl-commit-sha" name="commit_sha" placeholder="e.g. a1b2c3d" class="form-control font-mono"
                                       style="background:var(--bg-input);color:var(--text-primary);border-color:var(--border-color);">
                            </div>
                            <div class="col-12">
                                <label class="form-label fw-semibold" style="font-size:.85rem;">GitHub URL</label>
                                <input type="url" id="cl-github-url" name="github_url" placeholder="https://github.com/..." class="form-control"
                                       style="background:var(--bg-input);color:var(--text-primary);border-color:var(--border-color);">
                            </div>
                        </div>
                    </div>

                    <!-- Tanggal & Durasi -->
                    <div class="row g-3 mt-1 mb-3">
                        <div class="col-7">
                            <label class="form-label fw-semibold" style="font-size:.85rem;">Tanggal Log <span class="text-danger">*</span></label>
                            <input type="date" id="cl-date" name="log_date" value="<?php echo date('Y-m-d'); ?>" required class="form-control"
                                   style="background:var(--bg-input);color:var(--text-primary);border-color:var(--border-color);">
                        </div>
                        <div class="col-5">
                            <label class="form-label fw-semibold" style="font-size:.85rem;">Durasi Jam <span class="text-danger">*</span></label>
                            <input type="number" id="cl-duration" name="duration_hours" min="0.1" step="0.5" value="1.0" required class="form-control font-mono"
                                   style="background:var(--bg-input);color:var(--text-primary);border-color:var(--border-color);">
                        </div>
                    </div>

                    <!-- Deskripsi -->
                    <div class="mb-3">
                        <label class="form-label fw-semibold" style="font-size:.85rem;">Deskripsi / Catatan Detail</label>
                        <textarea id="cl-desc" name="description" rows="3" placeholder="Penjelasan temuan, link PR GitHub, atau catatan sertifikasi..." class="form-control"
                                  style="background:var(--bg-input);color:var(--text-primary);border-color:var(--border-color);"></textarea>
                    </div>

                </form>
            </div>
            <div class="modal-footer" style="border-top:1px solid var(--border-color);gap:.6rem;">
                <button type="button" class="btn btn-sm btn-secondary" data-bs-dismiss="modal">
                    <i class="bi bi-x-lg me-1"></i> Batal
                </button>
                <button type="button" class="btn btn-sm btn-success" onclick="submitCareerLog()"
                        style="background:var(--pillar-career-gradient) !important;color:#fff !important;border:none !important;font-weight:700 !important;box-shadow:0 4px 14px var(--pillar-career-glow) !important;">
                    <i class="bi bi-check2-circle me-1"></i> Simpan Log Karier
                </button>
            </div>
        </div>
    </div>
</div>


<!-- ============================================================
     MODAL: TAMBAH / EDIT SERTIFIKASI (V2)
     ============================================================ -->
<div class="modal fade" id="modalAddCertification" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content" style="background:var(--bg-card);border:1px solid var(--border-color);border-radius:var(--radius-lg);">
            <div class="modal-header" style="border-bottom:1px solid var(--border-color);">
                <h5 class="modal-title fw-bold" id="modalCertTitle" style="color:var(--text-primary);">
                    <i class="bi bi-award-fill me-2" style="color:#f59e0b;"></i> Tambah Sertifikasi
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="form-certification">
                    <input type="hidden" id="cert-id" name="id" value="">

                    <div class="row g-3">
                        <div class="col-md-8">
                            <label class="form-label fw-semibold" style="font-size:.85rem;">Judul Sertifikasi <span class="text-danger">*</span></label>
                            <input type="text" id="cert-title" name="title" placeholder="e.g. Google Cybersecurity Certificate" required class="form-control"
                                   style="background:var(--bg-input);color:var(--text-primary);border-color:var(--border-color);">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold" style="font-size:.85rem;">Kategori <span class="text-danger">*</span></label>
                            <select id="cert-category" name="category" required class="form-select"
                                    style="background:var(--bg-input);color:var(--text-primary);border-color:var(--border-color);">
                                <option value="certification">🏅 Sertifikasi</option>
                                <option value="course">📚 Course</option>
                                <option value="training">🎯 Training</option>
                                <option value="bootcamp">🚀 Bootcamp</option>
                            </select>
                        </div>
                    </div>

                    <div class="row g-3 mt-1">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold" style="font-size:.85rem;">Provider / Platform</label>
                            <input type="text" id="cert-provider" name="provider" placeholder="e.g. Coursera, HackerOne, Udemy" class="form-control"
                                   style="background:var(--bg-input);color:var(--text-primary);border-color:var(--border-color);">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label fw-semibold" style="font-size:.85rem;">Status</label>
                            <select id="cert-status" name="status" class="form-select"
                                    style="background:var(--bg-input);color:var(--text-primary);border-color:var(--border-color);">
                                <option value="planned">📋 Direncanakan</option>
                                <option value="in_progress">🔄 Sedang Berjalan</option>
                                <option value="completed">✅ Selesai</option>
                                <option value="expired">⛔ Kadaluarsa</option>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label fw-semibold" style="font-size:.85rem;">Progress %</label>
                            <input type="number" id="cert-progress" name="progress_percent" min="0" max="100" step="5" value="0" class="form-control font-mono"
                                   style="background:var(--bg-input);color:var(--text-primary);border-color:var(--border-color);">
                        </div>
                    </div>

                    <div class="row g-3 mt-1">
                        <div class="col-md-4">
                            <label class="form-label fw-semibold" style="font-size:.85rem;">Tanggal Mulai</label>
                            <input type="date" id="cert-start" name="start_date" class="form-control"
                                   style="background:var(--bg-input);color:var(--text-primary);border-color:var(--border-color);">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold" style="font-size:.85rem;">Tanggal Selesai</label>
                            <input type="date" id="cert-complete" name="completion_date" class="form-control"
                                   style="background:var(--bg-input);color:var(--text-primary);border-color:var(--border-color);">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold" style="font-size:.85rem;">Berlaku Sampai</label>
                            <input type="date" id="cert-expiry" name="expiry_date" class="form-control"
                                   style="background:var(--bg-input);color:var(--text-primary);border-color:var(--border-color);">
                        </div>
                    </div>

                    <div class="row g-3 mt-1">
                        <div class="col-md-8">
                            <label class="form-label fw-semibold" style="font-size:.85rem;">Credential URL</label>
                            <input type="url" id="cert-url" name="credential_url" placeholder="https://..." class="form-control"
                                   style="background:var(--bg-input);color:var(--text-primary);border-color:var(--border-color);">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold" style="font-size:.85rem;">Total Jam Belajar</label>
                            <input type="number" id="cert-hours" name="duration_hours" min="0" step="0.5" value="0" class="form-control font-mono"
                                   style="background:var(--bg-input);color:var(--text-primary);border-color:var(--border-color);">
                        </div>
                    </div>

                    <div class="mt-3">
                        <label class="form-label fw-semibold" style="font-size:.85rem;">Catatan</label>
                        <textarea id="cert-notes" name="notes" rows="2" placeholder="Catatan tambahan..." class="form-control"
                                  style="background:var(--bg-input);color:var(--text-primary);border-color:var(--border-color);"></textarea>
                    </div>

                </form>
            </div>
            <div class="modal-footer" style="border-top:1px solid var(--border-color);gap:.6rem;">
                <button type="button" class="btn btn-sm btn-secondary" data-bs-dismiss="modal">
                    <i class="bi bi-x-lg me-1"></i> Batal
                </button>
                <button type="button" class="btn btn-sm btn-warning" onclick="submitCertification()"
                        style="background:linear-gradient(135deg,#f59e0b,#d97706) !important;color:#fff !important;border:none !important;font-weight:700 !important;box-shadow:0 4px 14px var(--accent-gold-glow) !important;">
                    <i class="bi bi-check2-circle me-1"></i> Simpan Sertifikasi
                </button>
            </div>
        </div>
    </div>
</div>


<!-- ============================================================
     MODAL: TAMBAH / EDIT BUG BOUNTY PROGRAM
     ============================================================ -->
<div class="modal fade" id="modalAddProgram" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content" style="background:var(--bg-card);border:1px solid var(--border-color);border-radius:var(--radius-lg);">
            <div class="modal-header" style="border-bottom:1px solid var(--border-color);">
                <h5 class="modal-title fw-bold" id="modalProgramTitle" style="color:var(--text-primary);">
                    <i class="bi bi-bullseye me-2" style="color:var(--pillar-career);"></i> Target Program Bug Bounty
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="form-program">
                    <input type="hidden" id="prog-id" name="id" value="">

                    <div class="mb-3">
                        <label class="form-label fw-semibold" style="font-size:.85rem;">Nama Target Program / Perusahaan <span class="text-danger">*</span></label>
                        <input type="text" id="prog-name" name="name" placeholder="e.g. YesWeHack - Program X" required class="form-control"
                               style="background:var(--bg-input);color:var(--text-primary);border-color:var(--border-color);">
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-6">
                            <label class="form-label fw-semibold" style="font-size:.85rem;">Tipe Program</label>
                            <select id="prog-type" name="program_type" class="form-select"
                                    style="background:var(--bg-input);color:var(--text-primary);border-color:var(--border-color);">
                                <option value="public">🌐 Public (Bounty)</option>
                                <option value="private">🔒 Private (Invite Only)</option>
                                <option value="vdp">📜 VDP (Swag/Hall of Fame)</option>
                            </select>
                        </div>
                        <div class="col-6">
                            <label class="form-label fw-semibold" style="font-size:.85rem;">Tingkat Kompetisi</label>
                            <select id="prog-comp" name="competition_level" class="form-select"
                                    style="background:var(--bg-input);color:var(--text-primary);border-color:var(--border-color);">
                                <option value="low">🟢 Low (Rendah)</option>
                                <option value="medium" selected>🟡 Medium (Sedang)</option>
                                <option value="high">🔴 High (Tinggi / Ramai)</option>
                            </select>
                        </div>
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-6">
                            <label class="form-label fw-semibold" style="font-size:.85rem;">Status Program</label>
                            <select id="prog-status" name="status" class="form-select"
                                    style="background:var(--bg-input);color:var(--text-primary);border-color:var(--border-color);">
                                <option value="active" selected>🟢 Active</option>
                                <option value="paused">🟡 Paused</option>
                                <option value="completed">⚪ Completed</option>
                            </select>
                        </div>
                        <div class="col-6">
                            <label class="form-label fw-semibold" style="font-size:.85rem;">Tanggal Mulai</label>
                            <input type="date" id="prog-start" name="started_at" value="<?php echo date('Y-m-d'); ?>" class="form-control"
                                   style="background:var(--bg-input);color:var(--text-primary);border-color:var(--border-color);">
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold" style="font-size:.85rem;">Catatan Scope / Asset</label>
                        <textarea id="prog-scope" name="scope_notes" rows="3" placeholder="e.g. In-scope: *.target.com, mobile app API. Exclusions: missing headers, self-XSS." class="form-control"
                                  style="background:var(--bg-input);color:var(--text-primary);border-color:var(--border-color);"></textarea>
                    </div>
                </form>
            </div>
            <div class="modal-footer" style="border-top:1px solid var(--border-color);gap:.6rem;">
                <button type="button" class="btn btn-sm btn-secondary" data-bs-dismiss="modal">
                    <i class="bi bi-x-lg me-1"></i> Batal
                </button>
                <button type="button" class="btn btn-sm btn-success" onclick="submitProgram()"
                        style="background:var(--pillar-career-gradient) !important;color:#fff !important;border:none !important;font-weight:700 !important;box-shadow:0 4px 14px var(--pillar-career-glow) !important;">
                    <i class="bi bi-check2-circle me-1"></i> Simpan Program
                </button>
            </div>
        </div>
    </div>
</div>


<!-- ============================================================
     MODAL: INTERAKTIF PROGRAM SOP CHECKLIST (Roadmap §7)
     ============================================================ -->
<div class="modal fade" id="modalProgramChecklist" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content" style="background:var(--bg-card);border:1px solid var(--border-color);border-radius:var(--radius-lg);">
            <div class="modal-header" style="border-bottom:1px solid var(--border-color);">
                <div>
                    <h5 class="modal-title fw-bold" style="color:var(--text-primary);">
                        <i class="bi bi-check2-square me-2" style="color:var(--pillar-career);"></i> SOP Checklist Testing
                    </h5>
                    <div style="font-size:.8rem;color:var(--text-muted);" id="checklist-program-name">Program Target</div>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body" style="max-height:70vh;overflow-y:auto;">
                <input type="hidden" id="checklist-active-prog-id" value="">
                
                <div id="checklist-loading" class="text-center py-4" style="color:var(--text-muted);">
                    <div class="spinner-border spinner-border-sm me-2" style="color:var(--pillar-career);"></div> Memuat checklist SOP...
                </div>

                <div id="checklist-content" style="display:none;">
                    <!-- Dynamically populated checklist categories -->
                </div>
            </div>
            <div class="modal-footer" style="border-top:1px solid var(--border-color);">
                <button type="button" class="btn btn-sm btn-secondary" data-bs-dismiss="modal">Selesai</button>
            </div>
        </div>
    </div>
</div>


<!-- ============================================================
     JAVASCRIPT (V2 — Bug Bounty Framework & Career Expansion)
     ============================================================ -->
<script>
const baseUrl = document.querySelector('meta[name="base-url"]').getAttribute('content');

// ====== Tab pill active style management ======
document.querySelectorAll('#careerTabs .nav-link').forEach(btn => {
    btn.addEventListener('shown.bs.tab', () => {
        document.querySelectorAll('#careerTabs .nav-link').forEach(b => {
            b.style.background = 'var(--bg-input)';
            b.style.color = 'var(--text-primary)';
        });
        btn.style.background = 'var(--pillar-career-gradient)';
        btn.style.color = '#fff';
    });
});
// Set initial active tab style
document.getElementById('tab-bugbounty').style.background = 'var(--pillar-career-gradient)';
document.getElementById('tab-bugbounty').style.color = '#fff';

// ====== Career Log Modal ======
document.getElementById('modalAddCareerLog').addEventListener('show.bs.modal', () => {
    const id = document.getElementById('cl-id').value;
    if (!id) {
        document.getElementById('modalCareerTitle').innerHTML = '<i class="bi bi-briefcase-fill me-2" style="color:var(--pillar-career);"></i> Tambah Log Karier';
        document.getElementById('form-career-log').reset();
        document.getElementById('cl-date').value = new Date().toISOString().split('T')[0];
        toggleCareerFields();
    }
});

document.getElementById('modalAddCareerLog').addEventListener('hidden.bs.modal', () => {
    document.getElementById('cl-id').value = '';
    document.getElementById('form-career-log').reset();
    toggleCareerFields();
});

function toggleCareerFields() {
    const type = document.getElementById('cl-type').value;
    const bbGroup = document.getElementById('group-bb-fields');
    const ghGroup = document.getElementById('group-github-fields');

    if (type === 'bug_bounty') {
        bbGroup.style.display = 'flex';
        ghGroup.style.display = 'none';
        toggleRejectionReason();
        toggleRewardFields();
    } else if (type === 'github_commit') {
        bbGroup.style.display = 'none';
        ghGroup.style.display = 'block';
    } else {
        bbGroup.style.display = 'none';
        ghGroup.style.display = 'none';
    }
}

function toggleRejectionReason() {
    const outcome = document.getElementById('cl-outcome').value;
    const rejGroup = document.getElementById('group-rejection-reason');
    if (outcome && outcome !== 'accepted' && outcome !== 'pending') {
        rejGroup.style.display = 'block';
    } else {
        rejGroup.style.display = 'none';
    }
}

function toggleRewardFields() {
    const rwType = document.getElementById('cl-reward-type').value;
    const currGroup  = document.getElementById('group-reward-curr');
    const amtGroup   = document.getElementById('group-reward');
    const notesGroup = document.getElementById('group-reward-notes');

    if (rwType === 'bounty') {
        currGroup.style.display  = 'block';
        amtGroup.style.display   = 'block';
        notesGroup.style.display = 'block';
    } else if (rwType === 'swag' || rwType === 'hall_of_fame' || rwType === 'points') {
        currGroup.style.display  = 'none';
        amtGroup.style.display   = 'none';
        notesGroup.style.display = 'block';
    } else {
        currGroup.style.display  = 'none';
        amtGroup.style.display   = 'none';
        notesGroup.style.display = 'none';
    }
}

function openEditCareerLog(log) {
    document.getElementById('cl-id').value                   = log.id;
    document.getElementById('cl-type').value                 = log.log_type;
    document.getElementById('cl-title').value                = log.title;
    document.getElementById('cl-vuln-status').value          = log.status_vulnerability || 'none';
    document.getElementById('cl-severity').value             = log.severity || 'low';
    document.getElementById('cl-date').value                 = log.log_date;
    document.getElementById('cl-duration').value             = log.duration_hours;
    document.getElementById('cl-desc').value                 = log.description || '';

    // Bug Bounty fields
    document.getElementById('cl-bb-program').value          = log.bug_bounty_program_id || '';
    document.getElementById('cl-vuln-cat').value             = log.vulnerability_category_id || '';
    document.getElementById('cl-cwe').value                  = log.cwe_id || '';
    document.getElementById('cl-cvss-score').value           = log.cvss_score !== null ? log.cvss_score : '';
    document.getElementById('cl-cvss-vector').value          = log.cvss_vector || '';
    document.getElementById('cl-outcome').value              = log.outcome || 'pending';
    document.getElementById('cl-rejection-reason').value     = log.rejection_reason || '';
    document.getElementById('cl-reward').value               = log.reward_amount !== null ? log.reward_amount : '';
    document.getElementById('cl-reward-type').value          = log.reward_type || 'bounty';
    document.getElementById('cl-reward-curr').value          = log.reward_currency || 'USD';
    document.getElementById('cl-reward-notes').value         = log.reward_notes || '';

    // GitHub fields
    document.getElementById('cl-github-repo').value          = log.github_repo || '';
    document.getElementById('cl-github-url').value           = log.github_url || '';
    document.getElementById('cl-commit-sha').value           = log.commit_sha || '';

    toggleCareerFields();
    document.getElementById('modalCareerTitle').innerHTML = '<i class="bi bi-pencil-square me-2" style="color:var(--pillar-career);"></i> Edit Log Karier';
    new bootstrap.Modal(document.getElementById('modalAddCareerLog')).show();
}

function submitCareerLog() {
    const id = document.getElementById('cl-id').value;
    const url = id ? `${baseUrl}career/edit_log` : `${baseUrl}career/add_log`;

    const data = {
        id:                        id,
        log_type:                  document.getElementById('cl-type').value,
        title:                     document.getElementById('cl-title').value.trim(),
        status_vulnerability:      document.getElementById('cl-vuln-status').value,
        severity:                  document.getElementById('cl-severity').value,
        log_date:                  document.getElementById('cl-date').value,
        duration_hours:            document.getElementById('cl-duration').value,
        description:               document.getElementById('cl-desc').value.trim(),

        // Bug Bounty fields
        bug_bounty_program_id:     document.getElementById('cl-bb-program').value,
        vulnerability_category_id: document.getElementById('cl-vuln-cat').value,
        cwe_id:                    document.getElementById('cl-cwe').value.trim(),
        cvss_score:                document.getElementById('cl-cvss-score').value,
        cvss_vector:               document.getElementById('cl-cvss-vector').value.trim(),
        outcome:                   document.getElementById('cl-outcome').value,
        rejection_reason:          document.getElementById('cl-rejection-reason').value,
        reward_amount:             document.getElementById('cl-reward').value,
        reward_type:               document.getElementById('cl-reward-type').value,
        reward_currency:           document.getElementById('cl-reward-curr').value,
        reward_notes:              document.getElementById('cl-reward-notes').value.trim(),

        // GitHub fields
        github_repo:               document.getElementById('cl-github-repo').value.trim(),
        github_url:                document.getElementById('cl-github-url').value.trim(),
        commit_sha:                document.getElementById('cl-commit-sha').value.trim(),
    };

    if (!data.title || !data.log_date || !data.duration_hours || data.duration_hours <= 0) {
        AthenaOS.toast('Judul, Tanggal, dan Durasi Jam (min 0.1) wajib diisi.', 'warning');
        return;
    }

    AthenaOS.formPost(url, data, (res) => {
        if (res.status) {
            AthenaOS.toast(res.message, 'success');
            setTimeout(() => location.reload(), 600);
        } else {
            AthenaOS.toast(res.message || 'Gagal menyimpan log karier.', 'error');
        }
    });
}

function confirmDeleteCareerLog(id, title) {
    AthenaOS.confirmDelete(
        'Hapus Log Karier?',
        `"${title}" akan dihapus permanen dari histori karier.`,
        () => {
            AthenaOS.formPost(`${baseUrl}career/delete_log`, { id: id }, (res) => {
                if (res.status) {
                    AthenaOS.toast(res.message, 'success');
                    setTimeout(() => location.reload(), 600);
                } else {
                    AthenaOS.toast(res.message || 'Gagal menghapus.', 'error');
                }
            });
        }
    );
}

function filterCareerLogs() {
    const filter = document.getElementById('filter-type').value;
    const rows = document.querySelectorAll('.career-log-row');

    rows.forEach(row => {
        if (filter === 'all' || row.getAttribute('data-type') === filter) {
            row.style.display = '';
        } else {
            row.style.display = 'none';
        }
    });
}

// ====== Certification Modal ======
document.getElementById('modalAddCertification').addEventListener('show.bs.modal', () => {
    const id = document.getElementById('cert-id').value;
    if (!id) {
        document.getElementById('modalCertTitle').innerHTML = '<i class="bi bi-award-fill me-2" style="color:#f59e0b;"></i> Tambah Sertifikasi';
        document.getElementById('form-certification').reset();
    }
});

document.getElementById('modalAddCertification').addEventListener('hidden.bs.modal', () => {
    document.getElementById('cert-id').value = '';
    document.getElementById('form-certification').reset();
});

function openEditCert(cert) {
    document.getElementById('cert-id').value       = cert.id;
    document.getElementById('cert-title').value    = cert.title;
    document.getElementById('cert-provider').value = cert.provider || '';
    document.getElementById('cert-category').value = cert.category;
    document.getElementById('cert-status').value   = cert.status;
    document.getElementById('cert-progress').value = cert.progress_percent;
    document.getElementById('cert-start').value    = cert.start_date || '';
    document.getElementById('cert-complete').value = cert.completion_date || '';
    document.getElementById('cert-expiry').value   = cert.expiry_date || '';
    document.getElementById('cert-url').value      = cert.credential_url || '';
    document.getElementById('cert-hours').value    = cert.duration_hours || 0;
    document.getElementById('cert-notes').value    = cert.notes || '';

    document.getElementById('modalCertTitle').innerHTML = '<i class="bi bi-pencil-square me-2" style="color:#f59e0b;"></i> Edit Sertifikasi';
    new bootstrap.Modal(document.getElementById('modalAddCertification')).show();
}

function submitCertification() {
    const id = document.getElementById('cert-id').value;
    const url = id ? `${baseUrl}career/edit_certification` : `${baseUrl}career/add_certification`;

    const data = {
        id:               id,
        title:            document.getElementById('cert-title').value.trim(),
        provider:         document.getElementById('cert-provider').value.trim(),
        category:         document.getElementById('cert-category').value,
        status:           document.getElementById('cert-status').value,
        progress_percent: document.getElementById('cert-progress').value,
        start_date:       document.getElementById('cert-start').value,
        completion_date:  document.getElementById('cert-complete').value,
        expiry_date:      document.getElementById('cert-expiry').value,
        credential_url:   document.getElementById('cert-url').value.trim(),
        duration_hours:   document.getElementById('cert-hours').value,
        notes:            document.getElementById('cert-notes').value.trim(),
    };

    if (!data.title || !data.category) {
        AthenaOS.toast('Judul dan Kategori wajib diisi.', 'warning');
        return;
    }

    AthenaOS.formPost(url, data, (res) => {
        if (res.status) {
            AthenaOS.toast(res.message, 'success');
            setTimeout(() => location.reload(), 600);
        } else {
            AthenaOS.toast(res.message || 'Gagal menyimpan sertifikasi.', 'error');
        }
    });
}

function confirmDeleteCert(id, title) {
    AthenaOS.confirmDelete(
        'Hapus Sertifikasi?',
        `"${title}" akan dihapus permanen.`,
        () => {
            AthenaOS.formPost(`${baseUrl}career/delete_certification`, { id: id }, (res) => {
                if (res.status) {
                    AthenaOS.toast(res.message, 'success');
                    setTimeout(() => location.reload(), 600);
                } else {
                    AthenaOS.toast(res.message || 'Gagal menghapus.', 'error');
                }
            });
        }
    );
}

/* ====== Bug Bounty Program Handlers ====== */
if (document.getElementById('modalAddProgram')) {
    document.getElementById('modalAddProgram').addEventListener('show.bs.modal', () => {
        const id = document.getElementById('prog-id').value;
        if (!id) {
            document.getElementById('modalProgramTitle').innerHTML = '<i class="bi bi-bullseye me-2" style="color:var(--pillar-career);"></i> Target Program Bug Bounty';
            document.getElementById('form-program').reset();
            document.getElementById('prog-start').value = new Date().toISOString().split('T')[0];
        }
    });

    document.getElementById('modalAddProgram').addEventListener('hidden.bs.modal', () => {
        document.getElementById('prog-id').value = '';
        document.getElementById('form-program').reset();
    });
}

function openEditProgram(prog) {
    document.getElementById('prog-id').value     = prog.id;
    document.getElementById('prog-name').value   = prog.name;
    document.getElementById('prog-type').value   = prog.program_type || 'public';
    document.getElementById('prog-comp').value   = prog.competition_level || 'medium';
    document.getElementById('prog-status').value = prog.status || 'active';
    document.getElementById('prog-start').value  = prog.started_at || '';
    document.getElementById('prog-scope').value  = prog.scope_notes || '';

    document.getElementById('modalProgramTitle').innerHTML = '<i class="bi bi-pencil-square me-2" style="color:var(--pillar-career);"></i> Edit Target Program';
    new bootstrap.Modal(document.getElementById('modalAddProgram')).show();
}

function submitProgram() {
    const data = {
        id:                document.getElementById('prog-id').value,
        name:              document.getElementById('prog-name').value.trim(),
        program_type:      document.getElementById('prog-type').value,
        competition_level: document.getElementById('prog-comp').value,
        status:            document.getElementById('prog-status').value,
        started_at:        document.getElementById('prog-start').value,
        scope_notes:       document.getElementById('prog-scope').value.trim(),
    };

    if (!data.name) {
        AthenaOS.toast('Nama program wajib diisi.', 'warning');
        return;
    }

    AthenaOS.formPost(`${baseUrl}career/save_program`, data, (res) => {
        if (res.status) {
            AthenaOS.toast(res.message, 'success');
            setTimeout(() => location.reload(), 600);
        } else {
            AthenaOS.toast(res.message || 'Gagal menyimpan program.', 'error');
        }
    });
}

function confirmDeleteProgram(id, name) {
    AthenaOS.confirmDelete(
        'Safe Delete Program?',
        `Program "${name}" akan dihapus. Log aktivitas karier terkait TETAP AMAN (bug_bounty_program_id diset ke NULL).`,
        () => {
            AthenaOS.formPost(`${baseUrl}career/delete_program`, { id: id }, (res) => {
                if (res.status) {
                    AthenaOS.toast(res.message, 'success');
                    setTimeout(() => location.reload(), 600);
                } else {
                    AthenaOS.toast(res.message || 'Gagal menghapus program.', 'error');
                }
            });
        }
    );
}

/* ====== Program SOP Checklist Handlers ====== */
function openProgramChecklist(progId, progName) {
    document.getElementById('checklist-active-prog-id').value = progId;
    document.getElementById('checklist-program-name').textContent = `SOP Checklist — ${progName}`;
    
    const loading = document.getElementById('checklist-loading');
    const content = document.getElementById('checklist-content');
    loading.style.display = 'block';
    content.style.display = 'none';

    new bootstrap.Modal(document.getElementById('modalProgramChecklist')).show();

    fetch(`${baseUrl}career/get_program_checklist?bug_bounty_program_id=${progId}`, {
        headers: { 'X-Requested-With': 'XMLHttpRequest' }
    })
    .then(r => r.json())
    .then(res => {
        loading.style.display = 'none';
        content.style.display = 'block';

        if (!res.status || !res.items) {
            content.innerHTML = '<div class="alert alert-danger">Gagal memuat checklist.</div>';
            return;
        }

        const catNames = {
            'pre-testing': '1. Pre-Testing & Scope Baseline',
            'id-endpoint': '2. ID & Endpoint Otorisasi (IDOR)',
            'money-quota': '3. Fitur Keuangan, Kuota & Race Condition',
            'xss-input'  : '4. Input Display & XSS Verification',
            'upload'     : '5. Fitur Upload & File Management',
            'pre-submit' : '6. Pre-Submit Verification'
        };

        const grouped = {};
        res.items.forEach(item => {
            if (!grouped[item.category]) grouped[item.category] = [];
            grouped[item.category].push(item);
        });

        let html = '';
        Object.keys(catNames).forEach(cat => {
            if (!grouped[cat]) return;
            html += `<div class="mb-3">
                <h6 class="fw-bold mb-2 pb-1" style="font-size:.85rem;color:var(--pillar-career);border-bottom:1px solid var(--border-color);">${catNames[cat]}</h6>
                <div class="row g-2">`;
            grouped[cat].forEach(t => {
                const checked = t.is_checked ? 'checked' : '';
                const style = t.is_checked ? 'color:var(--text-primary);' : 'color:var(--text-muted);';
                html += `
                    <div class="col-12">
                        <div class="p-2 rounded d-flex align-items-start gap-2" style="background:var(--bg-input);">
                            <input type="checkbox" class="form-check-input mt-1" id="chk-t-${t.id}" ${checked}
                                   onchange="toggleChecklistProgress(${progId}, ${t.id}, this.checked)">
                            <label for="chk-t-${t.id}" style="font-size:.82rem;${style}cursor:pointer;flex:1;">
                                ${t.item_text}
                            </label>
                        </div>
                    </div>`;
            });
            html += `</div></div>`;
        });

        content.innerHTML = html;
    });
}

function toggleChecklistProgress(progId, templateId, isChecked) {
    AthenaOS.formPost(`${baseUrl}career/toggle_checklist`, {
        bug_bounty_program_id: progId,
        checklist_template_id: templateId,
        is_checked: isChecked ? 1 : 0
    }, (res) => {
        if (res.status) {
            AthenaOS.toast('SOP Checklist disimpan.', 'success');

            // Realtime DOM update for program card background
            const countEl = document.getElementById(`prog-card-count-${progId}`);
            const barEl   = document.getElementById(`prog-card-bar-${progId}`);
            if (countEl && res.checked_count !== undefined) {
                countEl.textContent = `${res.checked_count}/${res.total_templates} (${res.progress_percent}%)`;
            }
            if (barEl && res.progress_percent !== undefined) {
                barEl.style.width = `${res.progress_percent}%`;
            }

            // Realtime label style update inside modal
            const labelEl = document.querySelector(`label[for="chk-t-${templateId}"]`);
            if (labelEl) {
                labelEl.style.color = isChecked ? 'var(--text-primary)' : 'var(--text-muted)';
            }
        } else {
            AthenaOS.toast(res.message || 'Gagal menyimpan.', 'error');
        }
    });
}

function toggleMilestone(id, completed) {
    AthenaOS.formPost(`${baseUrl}career/toggle_milestone`, {
        id: id,
        completed: completed ? 1 : 0
    }, (res) => {
        if (res.status) {
            AthenaOS.toast('Milestone belajar diperbarui.', 'success');

            // Realtime DOM update for milestone card
            const chk = document.getElementById(`ms-check-${id}`);
            if (chk) {
                const parentCard = chk.closest('.p-2.5') || chk.closest('.p-3');
                const titleDiv   = chk.nextElementSibling ? chk.nextElementSibling.querySelector('.fw-bold') : null;
                
                if (parentCard) {
                    parentCard.style.borderColor = completed ? 'var(--pillar-career)' : 'var(--border-color)';
                }
                if (titleDiv) {
                    titleDiv.style.color = completed ? 'var(--pillar-career)' : 'var(--text-primary)';
                    let badge = titleDiv.querySelector('.badge');
                    if (completed) {
                        if (!badge) {
                            badge = document.createElement('span');
                            badge.className = 'badge bg-success font-mono';
                            badge.style.fontSize = '0.65rem';
                            badge.textContent = 'Done';
                            titleDiv.appendChild(badge);
                        }
                    } else if (badge) {
                        badge.remove();
                    }
                }
            }
        } else {
            AthenaOS.toast(res.message || 'Gagal menyimpan milestone.', 'error');
        }
    });
}
</script>

<!-- ============================================================
     CHART.JS: SEVERITY DOUGHNUT + BUG TREND BAR
     ============================================================ -->
<script>
document.addEventListener('DOMContentLoaded', () => {
    // ====== Severity Doughnut Chart ======
    const sevCtx = document.getElementById('chartSeverity');
    if (sevCtx) {
        const sevData = <?php echo json_encode($bug_bounty_analytics['severity_counts']); ?>;
        const sevTotal = Object.values(sevData).reduce((a, b) => a + b, 0);

        if (sevTotal > 0) {
            new Chart(sevCtx.getContext('2d'), {
                type: 'doughnut',
                data: {
                    labels: ['Info', 'Low', 'Medium', 'High', 'Critical'],
                    datasets: [{
                        data: [sevData.info, sevData.low, sevData.medium, sevData.high, sevData.critical],
                        backgroundColor: [
                            'rgba(100,116,139,.7)',
                            'rgba(59,130,246,.7)',
                            'rgba(245,158,11,.7)',
                            'rgba(239,68,68,.7)',
                            'rgba(220,38,38,.9)'
                        ],
                        borderColor: 'transparent',
                        borderWidth: 2,
                        hoverOffset: 8,
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    cutout: '60%',
                    plugins: {
                        legend: {
                            display: true,
                            position: 'bottom',
                            labels: {
                                color: getComputedStyle(document.documentElement).getPropertyValue('--text-primary').trim() || '#f8fafc',
                                font: { family: 'Outfit, sans-serif', size: 11 },
                                padding: 12,
                                usePointStyle: true,
                                pointStyleWidth: 8,
                            }
                        }
                    }
                }
            });
        }
    }

    // ====== Monthly Bug Bounty Trend Bar Chart ======
    const trendCtx = document.getElementById('chartBugTrend');
    if (trendCtx) {
        const trendData = <?php echo json_encode($bug_bounty_trend); ?>;

        new Chart(trendCtx.getContext('2d'), {
            type: 'bar',
            data: {
                labels: trendData.labels,
                datasets: [{
                    label: 'Bug Reports',
                    data: trendData.counts,
                    backgroundColor: 'rgba(16,185,129,.6)',
                    borderColor: '#10b981',
                    borderWidth: 1,
                    borderRadius: 6,
                    barPercentage: 0.6,
                }, {
                    label: 'Jam Kerja',
                    data: trendData.hours,
                    backgroundColor: 'rgba(245,158,11,.4)',
                    borderColor: '#f59e0b',
                    borderWidth: 1,
                    borderRadius: 6,
                    barPercentage: 0.6,
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: true,
                        position: 'top',
                        labels: {
                            color: getComputedStyle(document.documentElement).getPropertyValue('--text-primary').trim() || '#f8fafc',
                            font: { family: 'Outfit, sans-serif', size: 11 },
                            usePointStyle: true,
                            pointStyleWidth: 8,
                            padding: 16,
                        }
                    }
                },
                scales: {
                    x: {
                        ticks: {
                            color: getComputedStyle(document.documentElement).getPropertyValue('--text-muted').trim() || '#94a3b8',
                            font: { family: 'JetBrains Mono, monospace', size: 10 }
                        },
                        grid: { display: false }
                    },
                    y: {
                        beginAtZero: true,
                        ticks: {
                            color: getComputedStyle(document.documentElement).getPropertyValue('--text-muted').trim() || '#94a3b8',
                            font: { family: 'JetBrains Mono, monospace', size: 10 },
                            stepSize: 1,
                        },
                        grid: { color: 'rgba(255,255,255,0.06)' }
                    }
                }
            }
        });
    }
});
</script>
