<!-- ============================================================
     PILAR REPUTASI V2 — Community Service, Instagram, Certificates
     AetherOS v2.0 (High-End Dynamic Design System)
     ============================================================ -->

<!-- Page Header -->
<div class="d-flex align-items-center justify-content-between mb-4 flex-wrap gap-2">
    <div>
        <h2 style="font-family:var(--font-display);font-weight:800;font-size:1.8rem;margin:0;color:var(--text-primary);letter-spacing:-0.02em;">
            🌟 Pilar Reputasi
        </h2>
        <p style="color:var(--text-muted);margin:.35rem 0 0;font-size:.9rem;">
            Community Service Analytics, Instagram Content Engagement & Impact, dan Certificate Tracking.
        </p>
    </div>
    <div class="d-flex gap-2">
        <button class="btn btn-sm d-flex align-items-center gap-1"
                data-bs-toggle="modal" data-bs-target="#modalAddReputationLog"
                id="btn-open-add-reputation-log"
                style="background:var(--pillar-reputation-gradient);color:#fff;border:none;font-weight:700;padding:.55rem 1.1rem;border-radius:var(--radius-md);box-shadow:0 4px 14px var(--pillar-reputation-glow);">
            <i class="bi bi-plus-lg"></i> Tambah Log
        </button>
        <button class="btn btn-sm d-flex align-items-center gap-1"
                data-bs-toggle="modal" data-bs-target="#modalAddRepCertificate"
                id="btn-open-add-rep-cert"
                style="background:linear-gradient(135deg,#a855f7,#7e22ce);color:#fff;border:none;font-weight:700;padding:.55rem 1.1rem;border-radius:var(--radius-md);box-shadow:0 4px 14px rgba(168,85,247,.3);">
            <i class="bi bi-award-fill"></i> Tambah Sertifikat
        </button>
    </div>
</div>

<!-- ============================================================
     OVERVIEW STAT CARDS (4 columns)
     ============================================================ -->
<div class="row g-3 mb-4">

    <!-- Total Jam Reputasi -->
    <div class="col-6 col-lg-3">
        <div class="athena-card h-100" style="border-left:4px solid var(--pillar-reputation);">
            <div class="d-flex align-items-center justify-content-between mb-2">
                <span style="font-size:.76rem;font-weight:700;color:var(--text-muted);text-transform:uppercase;letter-spacing:.5px;">Total Jam Reputasi</span>
                <span class="icon-badge icon-badge-reputation"><i class="bi bi-clock-history"></i></span>
            </div>
            <div class="stat-number-gradient stat-number-reputation" style="font-size:2rem;">
                <?php echo number_format($summary['total_hours'], 1); ?>
                <span style="font-size:1rem;color:var(--text-muted);">jam</span>
            </div>
            <div class="stat-label">Kontribusi ke Alignment Index</div>
        </div>
    </div>

    <!-- Community Impact -->
    <div class="col-6 col-lg-3">
        <div class="athena-card h-100">
            <div class="d-flex align-items-center justify-content-between mb-2">
                <span style="font-size:.76rem;font-weight:700;color:var(--text-muted);text-transform:uppercase;letter-spacing:.5px;">Dampak Masyarakat</span>
                <span class="icon-badge icon-badge-reputation"><i class="bi bi-people-fill"></i></span>
            </div>
            <div class="stat-number-gradient stat-number-reputation" style="font-size:2rem;">
                <?php echo number_format($summary['total_beneficiaries']); ?>
                <span style="font-size:.85rem;color:var(--text-muted);">peserta</span>
            </div>
            <div class="stat-label"><?php echo $summary['community_count']; ?> Kegiatan Pengabdian</div>
        </div>
    </div>

    <!-- Instagram Reach -->
    <div class="col-6 col-lg-3">
        <div class="athena-card h-100">
            <div class="d-flex align-items-center justify-content-between mb-2">
                <span style="font-size:.76rem;font-weight:700;color:var(--text-muted);text-transform:uppercase;letter-spacing:.5px;">Instagram Reach</span>
                <span class="icon-badge icon-badge-reputation"><i class="bi bi-instagram"></i></span>
            </div>
            <div class="stat-number-gradient stat-number-reputation" style="font-size:2rem;">
                <?php echo number_format($summary['total_reach']); ?>
                <span style="font-size:.85rem;color:#ec4899;font-weight:600;">(<?php echo number_format($summary['total_likes']); ?> Likes)</span>
            </div>
            <div class="stat-label"><?php echo $summary['instagram_count']; ?> Post Konten</div>
        </div>
    </div>

    <!-- Sertifikat Reputasi -->
    <div class="col-6 col-lg-3">
        <div class="athena-card h-100">
            <div class="d-flex align-items-center justify-content-between mb-2">
                <span style="font-size:.76rem;font-weight:700;color:var(--text-muted);text-transform:uppercase;letter-spacing:.5px;">Sertifikat & Award</span>
                <span class="icon-badge icon-badge-reputation"><i class="bi bi-award-fill"></i></span>
            </div>
            <div class="stat-number-gradient stat-number-reputation" style="font-size:2rem;">
                <?php echo $summary['total_certs']; ?>
            </div>
            <div class="stat-label">Volunteer, Speaker & Panitia</div>
        </div>
    </div>

</div>

<!-- ============================================================
     TAB NAVIGATION
     ============================================================ -->
<ul class="nav nav-pills mb-4 gap-2 flex-wrap" id="reputationTabs" role="tablist">
    <li class="nav-item" role="presentation">
        <button class="nav-link active" id="tab-community" data-bs-toggle="pill" data-bs-target="#pane-community" type="button" role="tab"
                style="font-weight:700;font-size:.85rem;border-radius:var(--radius-md);padding:.5rem 1rem;background:var(--bg-input);color:var(--text-primary);border:1px solid var(--border-color);">
            🤝 Community Service Analytics
        </button>
    </li>
    <li class="nav-item" role="presentation">
        <button class="nav-link" id="tab-instagram" data-bs-toggle="pill" data-bs-target="#pane-instagram" type="button" role="tab"
                style="font-weight:700;font-size:.85rem;border-radius:var(--radius-md);padding:.5rem 1rem;background:var(--bg-input);color:var(--text-primary);border:1px solid var(--border-color);">
            📸 Instagram Content Analytics
        </button>
    </li>
    <li class="nav-item" role="presentation">
        <button class="nav-link" id="tab-certificates" data-bs-toggle="pill" data-bs-target="#pane-certificates" type="button" role="tab"
                style="font-weight:700;font-size:.85rem;border-radius:var(--radius-md);padding:.5rem 1rem;background:var(--bg-input);color:var(--text-primary);border:1px solid var(--border-color);">
            🏅 Certificate Tracking
        </button>
    </li>
</ul>

<!-- ============================================================
     TAB CONTENT
     ============================================================ -->
<div class="tab-content" id="reputationTabContent">

<!-- ============================================================
     TAB 1: COMMUNITY SERVICE ANALYTICS
     ============================================================ -->
<div class="tab-pane fade show active" id="pane-community" role="tabpanel">

    <!-- Charts Row -->
    <div class="row g-3 mb-4">
        <!-- Role Breakdown Chart -->
        <div class="col-md-5">
            <div class="athena-card h-100">
                <h6 style="font-family:var(--font-display);font-weight:700;color:var(--text-primary);margin-bottom:1rem;">
                    <i class="bi bi-pie-chart-fill me-2" style="color:var(--pillar-reputation);"></i>Distribusi Peran (Role)
                </h6>
                <?php if ($community_analytics['total_events'] > 0): ?>
                <div style="position:relative;height:210px;display:flex;align-items:center;justify-content:center;">
                    <canvas id="chartRoles"></canvas>
                </div>
                <div class="d-flex flex-wrap gap-2 mt-3 justify-content-center">
                    <?php
                    $role_colors = ['Pemateri' => '#a855f7', 'Panitia' => '#3b82f6', 'Relawan' => '#10b981', 'Lainnya' => '#64748b'];
                    foreach ($community_analytics['role_counts'] as $role => $cnt):
                    ?>
                    <span class="badge font-mono" style="background:<?php echo $role_colors[$role]; ?>20;color:<?php echo $role_colors[$role]; ?>;border:1px solid <?php echo $role_colors[$role]; ?>40;font-size:.72rem;padding:.3rem .6rem;">
                        <?php echo $role; ?>: <?php echo $cnt; ?>
                    </span>
                    <?php endforeach; ?>
                </div>
                <?php else: ?>
                <div class="text-center py-4" style="color:var(--text-muted);font-size:.85rem;">
                    <i class="bi bi-people" style="font-size:2rem;opacity:.4;"></i>
                    <p class="mt-2 mb-0">Belum ada data Community Service</p>
                </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- Monthly Service & Beneficiaries Trend Bar Chart -->
        <div class="col-md-7">
            <div class="athena-card h-100">
                <h6 style="font-family:var(--font-display);font-weight:700;color:var(--text-primary);margin-bottom:1rem;">
                    <i class="bi bi-bar-chart-line-fill me-2" style="color:var(--pillar-reputation);"></i>Tren Pengabdian & Dampak Peserta (6 Bulan)
                </h6>
                <div style="position:relative;height:210px;">
                    <canvas id="chartCommunityTrend"></canvas>
                </div>
                <div class="d-flex justify-content-between mt-2" style="font-size:.75rem;color:var(--text-muted);">
                    <span>Total Kegiatan: <strong style="color:var(--pillar-reputation);"><?php echo $community_analytics['total_events']; ?> event</strong></span>
                    <span>Total Jam: <strong><?php echo $community_analytics['total_hours']; ?> jam</strong></span>
                </div>
            </div>
        </div>
    </div>

    <!-- Community Service Log Table -->
    <?php
    $comm_logs = array_filter((array) $logs, function($l) { return $l->log_type === 'community_service'; });
    ?>
    <div class="athena-card">
        <h6 style="font-family:var(--font-display);font-weight:700;color:var(--text-primary);margin-bottom:1rem;">
            <i class="bi bi-journal-text me-2" style="color:var(--pillar-reputation);"></i>Histori Community Service & Volunteer
        </h6>
        <?php if (!empty($comm_logs)): ?>
        <div class="table-responsive">
            <table class="table align-middle" style="color:var(--text-primary);font-size:.875rem;">
                <thead>
                    <tr style="color:var(--text-muted);font-size:.73rem;text-transform:uppercase;">
                        <th>Tanggal</th>
                        <th>Judul & Deskripsi</th>
                        <th class="text-center">Peran (Role)</th>
                        <th class="text-center">Dampak Peserta</th>
                        <th class="text-center">Durasi</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($comm_logs as $cl): ?>
                    <tr>
                        <td class="font-mono" style="font-size:.82rem;white-space:nowrap;"><?php echo date('d M Y', strtotime($cl->log_date)); ?></td>
                        <td>
                            <div class="fw-bold" style="color:var(--text-primary);"><?php echo htmlspecialchars($cl->title); ?></div>
                            <?php if ($cl->description): ?>
                            <div style="font-size:.78rem;color:var(--text-muted);margin-top:.1rem;max-width:400px;"><?php echo htmlspecialchars($cl->description); ?></div>
                            <?php endif; ?>
                            <?php if (!empty($cl->post_url)): ?>
                            <div style="font-size:.72rem;margin-top:.15rem;">
                                <a href="<?php echo htmlspecialchars($cl->post_url); ?>" target="_blank" rel="noopener" style="color:var(--pillar-reputation);text-decoration:none;">
                                    <i class="bi bi-link-45deg"></i> Dokumentasi Event
                                </a>
                            </div>
                            <?php endif; ?>
                        </td>
                        <td class="text-center">
                            <?php if (!empty($cl->role)): ?>
                            <span class="badge font-mono" style="background:rgba(168,85,247,.15);color:#a855f7;border:1px solid rgba(168,85,247,.3);font-size:.72rem;">
                                👤 <?php echo htmlspecialchars($cl->role); ?>
                            </span>
                            <?php else: ?>
                            <span style="color:var(--text-muted);font-size:.8rem;">&mdash;</span>
                            <?php endif; ?>
                        </td>
                        <td class="text-center font-mono fw-bold" style="color:#10b981;">
                            <?php echo number_format((int)($cl->beneficiaries_count ?? 0)); ?> peserta
                        </td>
                        <td class="text-center font-mono fw-bold" style="color:var(--pillar-reputation);"><?php echo number_format($cl->duration_hours, 1); ?>j</td>
                        <td class="text-end">
                            <button class="btn btn-sm p-0 me-2" style="color:var(--text-muted);"
                                    onclick='openEditReputationLog(<?php echo json_encode($cl); ?>)' title="Edit">
                                <i class="bi bi-pencil-square"></i>
                            </button>
                            <button class="btn btn-sm p-0" style="color:var(--pillar-energy);"
                                    onclick="confirmDeleteReputationLog(<?php echo $cl->id; ?>, '<?php echo addslashes($cl->title); ?>')" title="Hapus">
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
            <div style="font-size:3rem;opacity:.4;">🤝</div>
            <h6 style="color:var(--text-primary);font-weight:700;margin-top:.5rem;">Belum ada log pengabdian masyarakat</h6>
            <p style="color:var(--text-muted);font-size:.85rem;">Klik "Tambah Log" dan pilih "Community Service" untuk mencatat aktivitas volunteer.</p>
        </div>
        <?php endif; ?>
    </div>
</div>

<!-- ============================================================
     TAB 2: INSTAGRAM CONTENT ANALYTICS
     ============================================================ -->
<div class="tab-pane fade" id="pane-instagram" role="tabpanel">

    <!-- Top Post Highlight Card & Stats -->
    <div class="row g-3 mb-4">
        <!-- Top Performing Post -->
        <div class="col-md-5">
            <div class="athena-card h-100" style="border:1px solid rgba(236,72,153,.3);background:rgba(236,72,153,.04);">
                <div class="d-flex align-items-center justify-content-between mb-2">
                    <span style="font-size:.72rem;font-weight:700;color:#ec4899;text-transform:uppercase;letter-spacing:.5px;">
                        <i class="bi bi-trophy-fill me-1"></i>Top Performing Post
                    </span>
                    <i class="bi bi-instagram" style="color:#ec4899;font-size:1.2rem;"></i>
                </div>
                <?php if ($instagram_analytics['top_post']):
                    $tp = $instagram_analytics['top_post'];
                ?>
                <h6 class="fw-bold mb-1" style="color:var(--text-primary);font-size:.95rem;line-height:1.3;"><?php echo htmlspecialchars($tp->title); ?></h6>
                <div class="font-mono" style="font-size:.75rem;color:var(--text-muted);mb-2;"><?php echo date('d M Y', strtotime($tp->log_date)); ?></div>
                <div class="d-flex gap-3 mt-3">
                    <div class="p-2 rounded font-mono text-center flex-fill" style="background:var(--bg-input);border:1px solid var(--border-color);">
                        <div style="font-size:.7rem;color:var(--text-muted);">LIKES</div>
                        <div class="fw-bold" style="color:#ec4899;font-size:1.2rem;"><?php echo number_format((int)$tp->likes_count); ?></div>
                    </div>
                    <div class="p-2 rounded font-mono text-center flex-fill" style="background:var(--bg-input);border:1px solid var(--border-color);">
                        <div style="font-size:.7rem;color:var(--text-muted);">REACH</div>
                        <div class="fw-bold" style="color:#3b82f6;font-size:1.2rem;"><?php echo number_format((int)$tp->reach_count); ?></div>
                    </div>
                </div>
                <?php if (!empty($tp->post_url)): ?>
                <div class="mt-3 text-end">
                    <a href="<?php echo htmlspecialchars($tp->post_url); ?>" target="_blank" rel="noopener" class="btn btn-sm btn-outline-danger" style="font-size:.75rem;">
                        <i class="bi bi-box-arrow-up-right me-1"></i> Lihat Postingan
                    </a>
                </div>
                <?php endif; ?>
                <?php else: ?>
                <div class="text-center py-4" style="color:var(--text-muted);font-size:.85rem;">
                    <i class="bi bi-instagram" style="font-size:2rem;opacity:.3;"></i>
                    <p class="mt-2 mb-0">Belum ada postingan IG</p>
                </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- Instagram Metrics Line Chart -->
        <div class="col-md-7">
            <div class="athena-card h-100">
                <h6 style="font-family:var(--font-display);font-weight:700;color:var(--text-primary);margin-bottom:1rem;">
                    <i class="bi bi-graph-up-arrow me-2" style="color:#ec4899;"></i>Performa Engagement & Reach IG (6 Bulan)
                </h6>
                <div style="position:relative;height:210px;">
                    <canvas id="chartInstagramTrend"></canvas>
                </div>
                <div class="d-flex justify-content-between mt-2" style="font-size:.75rem;color:var(--text-muted);">
                    <span>Rata-rata Likes/Post: <strong style="color:#ec4899;"><?php echo $instagram_analytics['avg_likes']; ?></strong></span>
                    <span>Rata-rata Reach/Post: <strong style="color:#3b82f6;"><?php echo $instagram_analytics['avg_reach']; ?></strong></span>
                </div>
            </div>
        </div>
    </div>

    <!-- Instagram Content Log Table -->
    <?php
    $ig_logs = array_filter((array) $logs, function($l) { return $l->log_type === 'instagram_content'; });
    ?>
    <div class="athena-card">
        <h6 style="font-family:var(--font-display);font-weight:700;color:var(--text-primary);margin-bottom:1rem;">
            <i class="bi bi-instagram me-2" style="color:#ec4899;"></i>Histori Konten Instagram
        </h6>
        <?php if (!empty($ig_logs)): ?>
        <div class="table-responsive">
            <table class="table align-middle" style="color:var(--text-primary);font-size:.875rem;">
                <thead>
                    <tr style="color:var(--text-muted);font-size:.73rem;text-transform:uppercase;">
                        <th>Tanggal</th>
                        <th>Judul & Link</th>
                        <th class="text-center">Likes</th>
                        <th class="text-center">Reach</th>
                        <th class="text-center">Durasi</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($ig_logs as $il): ?>
                    <tr>
                        <td class="font-mono" style="font-size:.82rem;white-space:nowrap;"><?php echo date('d M Y', strtotime($il->log_date)); ?></td>
                        <td>
                            <div class="fw-bold" style="color:var(--text-primary);"><?php echo htmlspecialchars($il->title); ?></div>
                            <?php if ($il->description): ?>
                            <div style="font-size:.78rem;color:var(--text-muted);margin-top:.1rem;max-width:400px;"><?php echo htmlspecialchars($il->description); ?></div>
                            <?php endif; ?>
                            <?php if (!empty($il->post_url)): ?>
                            <div style="font-size:.72rem;margin-top:.15rem;">
                                <a href="<?php echo htmlspecialchars($il->post_url); ?>" target="_blank" rel="noopener" style="color:#ec4899;text-decoration:none;">
                                    <i class="bi bi-instagram"></i> Buka Post
                                </a>
                            </div>
                            <?php endif; ?>
                        </td>
                        <td class="text-center font-mono fw-bold" style="color:#ec4899;">
                            ❤️ <?php echo number_format((int)($il->likes_count ?? 0)); ?>
                        </td>
                        <td class="text-center font-mono fw-bold" style="color:#3b82f6;">
                            👁️ <?php echo number_format((int)($il->reach_count ?? 0)); ?>
                        </td>
                        <td class="text-center font-mono fw-bold" style="color:var(--pillar-reputation);"><?php echo number_format($il->duration_hours, 1); ?>j</td>
                        <td class="text-end">
                            <button class="btn btn-sm p-0 me-2" style="color:var(--text-muted);"
                                    onclick='openEditReputationLog(<?php echo json_encode($il); ?>)' title="Edit">
                                <i class="bi bi-pencil-square"></i>
                            </button>
                            <button class="btn btn-sm p-0" style="color:var(--pillar-energy);"
                                    onclick="confirmDeleteReputationLog(<?php echo $il->id; ?>, '<?php echo addslashes($il->title); ?>')" title="Hapus">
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
            <div style="font-size:3rem;opacity:.4;">📸</div>
            <h6 style="color:var(--text-primary);font-weight:700;margin-top:.5rem;">Belum ada log konten Instagram</h6>
            <p style="color:var(--text-muted);font-size:.85rem;">Klik "Tambah Log" dan pilih "Instagram Content" untuk mencatat postingan branding.</p>
        </div>
        <?php endif; ?>
    </div>
</div>

<!-- ============================================================
     TAB 3: CERTIFICATE TRACKING
     ============================================================ -->
<div class="tab-pane fade" id="pane-certificates" role="tabpanel">

    <!-- Certificate Summary Cards -->
    <div class="row g-3 mb-4">
        <div class="col-6 col-md">
            <div class="athena-card text-center" style="border-top:3px solid #a855f7;">
                <i class="bi bi-mic-fill" style="font-size:1.4rem;color:#a855f7;"></i>
                <div class="fw-bold font-mono mt-1" style="font-size:1.5rem;color:#a855f7;"><?php echo $certificate_summary['speaker']; ?></div>
                <div style="font-size:.72rem;color:var(--text-muted);text-transform:uppercase;font-weight:700;">Speaker</div>
            </div>
        </div>
        <div class="col-6 col-md">
            <div class="athena-card text-center" style="border-top:3px solid #10b981;">
                <i class="bi bi-heart-fill" style="font-size:1.4rem;color:#10b981;"></i>
                <div class="fw-bold font-mono mt-1" style="font-size:1.5rem;color:#10b981;"><?php echo $certificate_summary['volunteer']; ?></div>
                <div style="font-size:.72rem;color:var(--text-muted);text-transform:uppercase;font-weight:700;">Volunteer</div>
            </div>
        </div>
        <div class="col-6 col-md">
            <div class="athena-card text-center" style="border-top:3px solid #3b82f6;">
                <i class="bi bi-kanban-fill" style="font-size:1.4rem;color:#3b82f6;"></i>
                <div class="fw-bold font-mono mt-1" style="font-size:1.5rem;color:#3b82f6;"><?php echo $certificate_summary['organizer']; ?></div>
                <div style="font-size:.72rem;color:var(--text-muted);text-transform:uppercase;font-weight:700;">Panitia</div>
            </div>
        </div>
        <div class="col-6 col-md">
            <div class="athena-card text-center" style="border-top:3px solid #f59e0b;">
                <i class="bi bi-trophy-fill" style="font-size:1.4rem;color:#f59e0b;"></i>
                <div class="fw-bold font-mono mt-1" style="font-size:1.5rem;color:#f59e0b;"><?php echo $certificate_summary['award']; ?></div>
                <div style="font-size:.72rem;color:var(--text-muted);text-transform:uppercase;font-weight:700;">Penghargaan</div>
            </div>
        </div>
        <div class="col-6 col-md">
            <div class="athena-card text-center" style="border-top:3px solid #ec4899;">
                <i class="bi bi-people-fill" style="font-size:1.4rem;color:#ec4899;"></i>
                <div class="fw-bold font-mono mt-1" style="font-size:1.5rem;color:#ec4899;"><?php echo $certificate_summary['community']; ?></div>
                <div style="font-size:.72rem;color:var(--text-muted);text-transform:uppercase;font-weight:700;">Komunitas</div>
            </div>
        </div>
    </div>

    <!-- Certificate Cards List -->
    <?php if (!empty($certificates)): ?>
    <div class="row g-3">
        <?php foreach ($certificates as $cert):
            $cat_config = match($cert->category) {
                'speaker'   => ['color' => '#a855f7', 'bg' => 'rgba(168,85,247,.12)', 'icon' => 'bi-mic-fill', 'label' => '🎤 Pembicara / Speaker'],
                'volunteer' => ['color' => '#10b981', 'bg' => 'rgba(16,185,129,.12)', 'icon' => 'bi-heart-fill', 'label' => '🤝 Relawan / Volunteer'],
                'organizer' => ['color' => '#3b82f6', 'bg' => 'rgba(59,130,246,.12)', 'icon' => 'bi-kanban-fill', 'label' => '📋 Panitia / Organizer'],
                'award'     => ['color' => '#f59e0b', 'bg' => 'rgba(245,158,11,.12)', 'icon' => 'bi-trophy-fill', 'label' => '🏆 Award / Penghargaan'],
                'community' => ['color' => '#ec4899', 'bg' => 'rgba(236,72,153,.12)', 'icon' => 'bi-people-fill', 'label' => '🌟 Komunitas'],
                default     => ['color' => '#64748b', 'bg' => 'rgba(100,116,139,.12)', 'icon' => 'bi-award-fill', 'label' => $cert->category],
            };
        ?>
        <div class="col-md-6 col-lg-4">
            <div class="athena-card h-100" style="border-left:4px solid <?php echo $cat_config['color']; ?>;">
                <div class="d-flex align-items-start justify-content-between mb-2">
                    <div style="flex:1;min-width:0;">
                        <span class="badge mb-1" style="background:<?php echo $cat_config['bg']; ?>;color:<?php echo $cat_config['color']; ?>;font-size:.68rem;padding:.2rem .5rem;">
                            <i class="bi <?php echo $cat_config['icon']; ?> me-1"></i><?php echo $cat_config['label']; ?>
                        </span>
                        <h6 class="fw-bold mb-0" style="color:var(--text-primary);font-size:.9rem;line-height:1.3;"><?php echo htmlspecialchars($cert->title); ?></h6>
                        <?php if ($cert->issuer): ?>
                        <div style="font-size:.76rem;color:var(--text-muted);"><?php echo htmlspecialchars($cert->issuer); ?></div>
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

                <?php if (!empty($cert->notes)): ?>
                <p style="font-size:.76rem;color:var(--text-muted);margin-bottom:.5rem;"><?php echo htmlspecialchars($cert->notes); ?></p>
                <?php endif; ?>

                <div class="d-flex align-items-center justify-content-between mt-auto pt-2" style="font-size:.72rem;border-top:1px dashed var(--border-color);">
                    <?php if ($cert->issue_date): ?>
                    <span style="color:var(--text-muted);"><i class="bi bi-calendar3 me-1"></i><?php echo date('d M Y', strtotime($cert->issue_date)); ?></span>
                    <?php else: ?>
                    <span></span>
                    <?php endif; ?>

                    <?php if ($cert->credential_url): ?>
                    <a href="<?php echo htmlspecialchars($cert->credential_url); ?>" target="_blank" rel="noopener" style="color:var(--pillar-reputation);text-decoration:none;font-weight:600;">
                        <i class="bi bi-link-45deg me-1"></i>Credential URL
                    </a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
    <?php else: ?>
    <div class="athena-card text-center py-5">
        <div style="font-size:3rem;opacity:.4;">🏅</div>
        <h6 style="color:var(--text-primary);font-weight:700;margin-top:.5rem;">Belum ada sertifikat reputasi</h6>
        <p style="color:var(--text-muted);font-size:.85rem;">Klik "Tambah Sertifikat" untuk mencatat sertifikat pembicara, volunteer, atau penghargaan.</p>
    </div>
    <?php endif; ?>
</div>

</div><!-- /.tab-content -->


<!-- ============================================================
     MODAL: TAMBAH / EDIT LOG REPUTASI (V2)
     ============================================================ -->
<div class="modal fade" id="modalAddReputationLog" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content" style="background:var(--bg-card);border:1px solid var(--border-color);border-radius:var(--radius-lg);">
            <div class="modal-header" style="border-bottom:1px solid var(--border-color);">
                <h5 class="modal-title fw-bold" id="modalReputationTitle" style="color:var(--text-primary);">
                    <i class="bi bi-award-fill me-2" style="color:var(--pillar-reputation);"></i> Tambah Log Reputasi
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="form-reputation-log">
                    <input type="hidden" id="rl-id" name="id" value="">

                    <!-- Jenis Log -->
                    <div class="mb-3">
                        <label class="form-label fw-semibold" style="font-size:.85rem;">Jenis Log Reputasi <span class="text-danger">*</span></label>
                        <select id="rl-type" name="log_type" required class="form-select"
                                onchange="toggleReputationFields()"
                                style="background:var(--bg-input);color:var(--text-primary);border-color:var(--border-color);">
                            <option value="community_service">🤝 Community Service (Pengabdian / Volunteer)</option>
                            <option value="instagram_content">📸 Instagram Content (Edukasi / Branding)</option>
                        </select>
                    </div>

                    <!-- Judul Log -->
                    <div class="mb-3">
                        <label class="form-label fw-semibold" style="font-size:.85rem;">Judul Aktivitas <span class="text-danger">*</span></label>
                        <input type="text" id="rl-title" name="title" placeholder="e.g. Workshop Cybersecurity untuk SMA N 1" required class="form-control"
                               style="background:var(--bg-input);color:var(--text-primary);border-color:var(--border-color);">
                    </div>

                    <!-- Community Service Fields -->
                    <div id="group-community-fields" class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold" style="font-size:.85rem;">Peran (Role)</label>
                            <input type="text" id="rl-role" name="role" placeholder="e.g. Pemateri Utama, Panitia, Relawan" class="form-control"
                                   style="background:var(--bg-input);color:var(--text-primary);border-color:var(--border-color);">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold" style="font-size:.85rem;">Dampak Peserta (Beneficiaries)</label>
                            <input type="number" id="rl-beneficiaries" name="beneficiaries_count" min="0" value="0" class="form-control font-mono"
                                   style="background:var(--bg-input);color:var(--text-primary);border-color:var(--border-color);">
                        </div>
                    </div>

                    <!-- Instagram Content Fields -->
                    <div id="group-instagram-fields" class="row g-3 mb-3" style="display:none;">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold" style="font-size:.85rem;">Jumlah Likes</label>
                            <input type="number" id="rl-likes" name="likes_count" min="0" value="0" class="form-control font-mono"
                                   style="background:var(--bg-input);color:var(--text-primary);border-color:var(--border-color);">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold" style="font-size:.85rem;">Reach / Impressions</label>
                            <input type="number" id="rl-reach" name="reach_count" min="0" value="0" class="form-control font-mono"
                                   style="background:var(--bg-input);color:var(--text-primary);border-color:var(--border-color);">
                        </div>
                    </div>

                    <!-- Post / Dokumentasi URL -->
                    <div class="mb-3">
                        <label class="form-label fw-semibold" style="font-size:.85rem;">Link Dokumentasi / Post URL</label>
                        <input type="url" id="rl-post-url" name="post_url" placeholder="https://instagram.com/p/... atau Drive link" class="form-control"
                               style="background:var(--bg-input);color:var(--text-primary);border-color:var(--border-color);">
                    </div>

                    <!-- Tanggal & Durasi -->
                    <div class="row g-3 mb-3">
                        <div class="col-7">
                            <label class="form-label fw-semibold" style="font-size:.85rem;">Tanggal Log <span class="text-danger">*</span></label>
                            <input type="date" id="rl-date" name="log_date" value="<?php echo date('Y-m-d'); ?>" required class="form-control"
                                   style="background:var(--bg-input);color:var(--text-primary);border-color:var(--border-color);">
                        </div>
                        <div class="col-5">
                            <label class="form-label fw-semibold" style="font-size:.85rem;">Durasi Jam <span class="text-danger">*</span></label>
                            <input type="number" id="rl-duration" name="duration_hours" min="0.1" step="0.5" value="1.0" required class="form-control font-mono"
                                   style="background:var(--bg-input);color:var(--text-primary);border-color:var(--border-color);">
                        </div>
                    </div>

                    <!-- Deskripsi -->
                    <div class="mb-3">
                        <label class="form-label fw-semibold" style="font-size:.85rem;">Deskripsi / Ringkasan Dampak</label>
                        <textarea id="rl-desc" name="description" rows="3" placeholder="Deskripsi aktivitas, peran, atau insight dari postingan..." class="form-control"
                                  style="background:var(--bg-input);color:var(--text-primary);border-color:var(--border-color);"></textarea>
                    </div>

                </form>
            </div>
            <div class="modal-footer" style="border-top:1px solid var(--border-color);">
                <button type="button" class="btn btn-sm btn-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="button" class="btn btn-sm" onclick="submitReputationLog()"
                        style="background:var(--pillar-reputation-gradient);color:#fff;border:none;font-weight:700;">
                    Simpan Log Reputasi
                </button>
            </div>
        </div>
    </div>
</div>


<!-- ============================================================
     MODAL: TAMBAH / EDIT SERTIFIKAT REPUTASI (V2)
     ============================================================ -->
<div class="modal fade" id="modalAddRepCertificate" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content" style="background:var(--bg-card);border:1px solid var(--border-color);border-radius:var(--radius-lg);">
            <div class="modal-header" style="border-bottom:1px solid var(--border-color);">
                <h5 class="modal-title fw-bold" id="modalRepCertTitle" style="color:var(--text-primary);">
                    <i class="bi bi-award-fill me-2" style="color:#a855f7;"></i> Tambah Sertifikat Reputasi
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="form-rep-certificate">
                    <input type="hidden" id="rc-id" name="id" value="">

                    <div class="row g-3 mb-3">
                        <div class="col-md-8">
                            <label class="form-label fw-semibold" style="font-size:.85rem;">Judul Sertifikat / Piagam <span class="text-danger">*</span></label>
                            <input type="text" id="rc-title" name="title" placeholder="e.g. Sertifikat Pemateri Workshop Hacking" required class="form-control"
                                   style="background:var(--bg-input);color:var(--text-primary);border-color:var(--border-color);">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold" style="font-size:.85rem;">Kategori <span class="text-danger">*</span></label>
                            <select id="rc-category" name="category" required class="form-select"
                                    style="background:var(--bg-input);color:var(--text-primary);border-color:var(--border-color);">
                                <option value="speaker">🎤 Speaker / Pemateri</option>
                                <option value="volunteer">🤝 Volunteer / Relawan</option>
                                <option value="organizer">📋 Panitia / Organizer</option>
                                <option value="award">🏆 Award / Penghargaan</option>
                                <option value="community">🌟 Komunitas / Komitmen</option>
                            </select>
                        </div>
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-md-7">
                            <label class="form-label fw-semibold" style="font-size:.85rem;">Penerbit / Penyelenggara</label>
                            <input type="text" id="rc-issuer" name="issuer" placeholder="e.g. Universitas X, Komunitas Hacker" class="form-control"
                                   style="background:var(--bg-input);color:var(--text-primary);border-color:var(--border-color);">
                        </div>
                        <div class="col-md-5">
                            <label class="form-label fw-semibold" style="font-size:.85rem;">Tanggal Diterbitkan</label>
                            <input type="date" id="rc-date" name="issue_date" class="form-control"
                                   style="background:var(--bg-input);color:var(--text-primary);border-color:var(--border-color);">
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold" style="font-size:.85rem;">Credential URL / Drive Link</label>
                        <input type="url" id="rc-url" name="credential_url" placeholder="https://..." class="form-control"
                               style="background:var(--bg-input);color:var(--text-primary);border-color:var(--border-color);">
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold" style="font-size:.85rem;">Catatan</label>
                        <textarea id="rc-notes" name="notes" rows="2" placeholder="Catatan tambahan peran atau prestasi..." class="form-control"
                                  style="background:var(--bg-input);color:var(--text-primary);border-color:var(--border-color);"></textarea>
                    </div>

                </form>
            </div>
            <div class="modal-footer" style="border-top:1px solid var(--border-color);">
                <button type="button" class="btn btn-sm btn-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="button" class="btn btn-sm" onclick="submitRepCertificate()"
                        style="background:linear-gradient(135deg,#a855f7,#7e22ce);color:#fff;border:none;font-weight:700;">
                    Simpan Sertifikat
                </button>
            </div>
        </div>
    </div>
</div>


<!-- ============================================================
     JAVASCRIPT (V2)
     ============================================================ -->
<script>
const baseUrl = document.querySelector('meta[name="base-url"]').getAttribute('content');

// ====== Tab pill active style management ======
document.querySelectorAll('#reputationTabs .nav-link').forEach(btn => {
    btn.addEventListener('shown.bs.tab', () => {
        document.querySelectorAll('#reputationTabs .nav-link').forEach(b => {
            b.style.background = 'var(--bg-input)';
            b.style.color = 'var(--text-primary)';
        });
        btn.style.background = 'var(--pillar-reputation-gradient)';
        btn.style.color = '#fff';
    });
});
// Set initial active tab style
document.getElementById('tab-community').style.background = 'var(--pillar-reputation-gradient)';
document.getElementById('tab-community').style.color = '#fff';

// ====== Reputation Log Modal ======
document.getElementById('modalAddReputationLog').addEventListener('show.bs.modal', () => {
    const id = document.getElementById('rl-id').value;
    if (!id) {
        document.getElementById('modalReputationTitle').innerHTML = '<i class="bi bi-award-fill me-2" style="color:var(--pillar-reputation);"></i> Tambah Log Reputasi';
        document.getElementById('form-reputation-log').reset();
        document.getElementById('rl-date').value = new Date().toISOString().split('T')[0];
        toggleReputationFields();
    }
});

document.getElementById('modalAddReputationLog').addEventListener('hidden.bs.modal', () => {
    document.getElementById('rl-id').value = '';
    document.getElementById('form-reputation-log').reset();
    toggleReputationFields();
});

function toggleReputationFields() {
    const type = document.getElementById('rl-type').value;
    const commGroup = document.getElementById('group-community-fields');
    const igGroup   = document.getElementById('group-instagram-fields');

    if (type === 'community_service') {
        commGroup.style.display = 'flex';
        igGroup.style.display   = 'none';
    } else {
        commGroup.style.display = 'none';
        igGroup.style.display   = 'flex';
    }
}

function openEditReputationLog(log) {
    document.getElementById('rl-id').value            = log.id;
    document.getElementById('rl-type').value          = log.log_type;
    document.getElementById('rl-title').value         = log.title;
    document.getElementById('rl-role').value          = log.role || '';
    document.getElementById('rl-beneficiaries').value = log.beneficiaries_count || 0;
    document.getElementById('rl-likes').value         = log.likes_count || 0;
    document.getElementById('rl-reach').value         = log.reach_count || 0;
    document.getElementById('rl-post-url').value      = log.post_url || '';
    document.getElementById('rl-date').value          = log.log_date;
    document.getElementById('rl-duration').value      = log.duration_hours;
    document.getElementById('rl-desc').value          = log.description || '';

    toggleReputationFields();
    document.getElementById('modalReputationTitle').innerHTML = '<i class="bi bi-pencil-square me-2" style="color:var(--pillar-reputation);"></i> Edit Log Reputasi';
    new bootstrap.Modal(document.getElementById('modalAddReputationLog')).show();
}

function submitReputationLog() {
    const id = document.getElementById('rl-id').value;
    const url = id ? `${baseUrl}reputation/edit_log` : `${baseUrl}reputation/add_log`;

    const data = {
        id:                  id,
        log_type:            document.getElementById('rl-type').value,
        title:               document.getElementById('rl-title').value.trim(),
        role:                document.getElementById('rl-role').value.trim(),
        beneficiaries_count: document.getElementById('rl-beneficiaries').value,
        likes_count:         document.getElementById('rl-likes').value,
        reach_count:         document.getElementById('rl-reach').value,
        post_url:            document.getElementById('rl-post-url').value.trim(),
        log_date:            document.getElementById('rl-date').value,
        duration_hours:      document.getElementById('rl-duration').value,
        description:         document.getElementById('rl-desc').value.trim(),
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
            AthenaOS.toast(res.message || 'Gagal menyimpan log reputasi.', 'error');
        }
    });
}

function confirmDeleteReputationLog(id, title) {
    AthenaOS.confirmDelete(
        'Hapus Log Reputasi?',
        `"${title}" akan dihapus permanen dari histori reputasi.`,
        () => {
            AthenaOS.formPost(`${baseUrl}reputation/delete_log`, { id: id }, (res) => {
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

// ====== Certificate Modal ======
document.getElementById('modalAddRepCertificate').addEventListener('show.bs.modal', () => {
    const id = document.getElementById('rc-id').value;
    if (!id) {
        document.getElementById('modalRepCertTitle').innerHTML = '<i class="bi bi-award-fill me-2" style="color:#a855f7;"></i> Tambah Sertifikat Reputasi';
        document.getElementById('form-rep-certificate').reset();
    }
});

document.getElementById('modalAddRepCertificate').addEventListener('hidden.bs.modal', () => {
    document.getElementById('rc-id').value = '';
    document.getElementById('form-rep-certificate').reset();
});

function openEditCert(cert) {
    document.getElementById('rc-id').value       = cert.id;
    document.getElementById('rc-title').value    = cert.title;
    document.getElementById('rc-issuer').value   = cert.issuer || '';
    document.getElementById('rc-category').value = cert.category;
    document.getElementById('rc-date').value     = cert.issue_date || '';
    document.getElementById('rc-url').value      = cert.credential_url || '';
    document.getElementById('rc-notes').value    = cert.notes || '';

    document.getElementById('modalRepCertTitle').innerHTML = '<i class="bi bi-pencil-square me-2" style="color:#a855f7;"></i> Edit Sertifikat Reputasi';
    new bootstrap.Modal(document.getElementById('modalAddRepCertificate')).show();
}

function submitRepCertificate() {
    const id = document.getElementById('rc-id').value;
    const url = id ? `${baseUrl}reputation/edit_certificate` : `${baseUrl}reputation/add_certificate`;

    const data = {
        id:             id,
        title:          document.getElementById('rc-title').value.trim(),
        issuer:         document.getElementById('rc-issuer').value.trim(),
        category:       document.getElementById('rc-category').value,
        issue_date:     document.getElementById('rc-date').value,
        credential_url: document.getElementById('rc-url').value.trim(),
        notes:          document.getElementById('rc-notes').value.trim(),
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
            AthenaOS.toast(res.message || 'Gagal menyimpan sertifikat.', 'error');
        }
    });
}

function confirmDeleteCert(id, title) {
    AthenaOS.confirmDelete(
        'Hapus Sertifikat?',
        `"${title}" akan dihapus permanen.`,
        () => {
            AthenaOS.formPost(`${baseUrl}reputation/delete_certificate`, { id: id }, (res) => {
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
</script>

<!-- ============================================================
     CHART.JS: COMMUNITY ROLES & TRENDS + INSTAGRAM TREND
     ============================================================ -->
<script>
document.addEventListener('DOMContentLoaded', () => {
    // ====== Roles Doughnut Chart ======
    const rolesCtx = document.getElementById('chartRoles');
    if (rolesCtx) {
        const roleData = <?php echo json_encode($community_analytics['role_counts']); ?>;
        const totalRoles = Object.values(roleData).reduce((a, b) => a + b, 0);

        if (totalRoles > 0) {
            new Chart(rolesCtx.getContext('2d'), {
                type: 'doughnut',
                data: {
                    labels: ['Pemateri', 'Panitia', 'Relawan', 'Lainnya'],
                    datasets: [{
                        data: [roleData.Pemateri, roleData.Panitia, roleData.Relawan, roleData.Lainnya],
                        backgroundColor: [
                            'rgba(168,85,247,.8)',
                            'rgba(59,130,246,.8)',
                            'rgba(16,185,129,.8)',
                            'rgba(100,116,139,.8)'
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

    // ====== Community Service Trend Chart ======
    const commCtx = document.getElementById('chartCommunityTrend');
    if (commCtx) {
        const commData = <?php echo json_encode($community_analytics['monthly_trend']); ?>;

        new Chart(commCtx.getContext('2d'), {
            type: 'bar',
            data: {
                labels: commData.labels,
                datasets: [{
                    label: 'Kegiatan Pengabdian',
                    data: commData.events,
                    backgroundColor: 'rgba(168,85,247,.6)',
                    borderColor: '#a855f7',
                    borderWidth: 1,
                    borderRadius: 6,
                    barPercentage: 0.6,
                }, {
                    label: 'Peserta / Beneficiaries',
                    data: commData.beneficiaries,
                    backgroundColor: 'rgba(16,185,129,.4)',
                    borderColor: '#10b981',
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

    // ====== Instagram Reach & Likes Trend Line Chart ======
    const igCtx = document.getElementById('chartInstagramTrend');
    if (igCtx) {
        const igData = <?php echo json_encode($instagram_analytics['monthly_trend']); ?>;

        new Chart(igCtx.getContext('2d'), {
            type: 'line',
            data: {
                labels: igData.labels,
                datasets: [{
                    label: 'Likes',
                    data: igData.likes,
                    borderColor: '#ec4899',
                    backgroundColor: 'rgba(236,72,153,.15)',
                    fill: true,
                    tension: 0.3,
                    pointRadius: 4,
                }, {
                    label: 'Reach / Impressions',
                    data: igData.reach,
                    borderColor: '#3b82f6',
                    backgroundColor: 'rgba(59,130,246,.15)',
                    fill: true,
                    tension: 0.3,
                    pointRadius: 4,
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
                            font: { family: 'JetBrains Mono, monospace', size: 10 }
                        },
                        grid: { color: 'rgba(255,255,255,0.06)' }
                    }
                }
            }
        });
    }
});
</script>
