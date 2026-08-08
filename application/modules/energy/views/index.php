<!-- ============================================================
     PILAR ENERGI V2 — Workout Calendar, BMI & Body Fat, Mood/Sleep/Recovery, Gallery Timeline
     AetherOS v2.0 (Bespoke Dynamic Design Engine)
     ============================================================ -->

<!-- Page Header -->
<div class="d-flex align-items-center justify-content-between mb-4 flex-wrap gap-2">
    <div>
        <h2 style="font-family:var(--font-display);font-weight:800;font-size:1.8rem;margin:0;color:var(--text-primary);letter-spacing:-0.02em;">
            ⚡ Pilar Energi
        </h2>
        <p style="color:var(--text-muted);margin:.35rem 0 0;font-size:.9rem;">
            Weight & Body Fat Dual-Axis Tracking, Workout Calendar, Mood/Sleep/Recovery, dan Gallery Timeline.
        </p>
    </div>
    <div class="d-flex gap-2 flex-wrap">
        <button class="btn btn-sm d-flex align-items-center gap-1"
                data-bs-toggle="modal" data-bs-target="#modalAddEnergyLog"
                style="background:var(--pillar-energy-gradient);color:#fff;border:none;font-weight:700;padding:.55rem 1.1rem;border-radius:var(--radius-md);box-shadow:0 4px 14px var(--pillar-energy-glow);">
            <i class="bi bi-plus-lg"></i> Tambah Log Energi
        </button>
        <button class="btn btn-sm btn-quick-capture d-flex align-items-center gap-1"
                data-bs-toggle="modal" data-bs-target="#modalUploadPhoto">
            <i class="bi bi-camera-fill"></i> Upload Foto Progress
        </button>
    </div>
</div>

<!-- ============================================================
     OVERVIEW STAT CARDS (4 columns)
     ============================================================ -->
<div class="row g-3 mb-4">

    <!-- Berat Badan & BMI -->
    <div class="col-6 col-lg-3">
        <div class="athena-card h-100" style="border-left:4px solid var(--pillar-energy);">
            <div class="d-flex align-items-center justify-content-between mb-2">
                <span style="font-size:.76rem;font-weight:700;color:var(--text-muted);text-transform:uppercase;letter-spacing:.5px;">Berat & BMI</span>
                <span class="icon-badge icon-badge-energy"><i class="bi bi-speedometer2"></i></span>
            </div>
            <div class="stat-number-gradient stat-number-energy" style="font-size:2rem;">
                <?php echo number_format($summary['latest_weight_kg'], 1); ?>
                <span style="font-size:1rem;color:var(--text-muted);">kg</span>
            </div>
            <div class="d-flex align-items-center justify-content-between mt-2" style="font-size:.78rem;">
                <span style="color:var(--text-muted);">BMI: <strong style="color:var(--accent-gold);"><?php echo $summary['bmi']; ?></strong></span>
                <span style="color:var(--text-muted);">Target: <strong><?php echo number_format($summary['target_weight_kg'], 1); ?> kg</strong></span>
            </div>
        </div>
    </div>

    <!-- Body Fat % -->
    <div class="col-6 col-lg-3">
        <div class="athena-card h-100">
            <div class="d-flex align-items-center justify-content-between mb-2">
                <span style="font-size:.76rem;font-weight:700;color:var(--text-muted);text-transform:uppercase;letter-spacing:.5px;">Body Fat %</span>
                <span class="icon-badge icon-badge-energy"><i class="bi bi-percent"></i></span>
            </div>
            <div class="stat-number-gradient stat-number-energy" style="font-size:2rem;">
                <?php echo $summary['latest_body_fat_percent'] !== null ? number_format($summary['latest_body_fat_percent'], 1) . '%' : '&mdash;'; ?>
            </div>
            <div class="stat-label">
                Target: <?php echo $summary['target_body_fat_percent'] !== null ? number_format($summary['target_body_fat_percent'], 1) . '%' : 'Belum diset'; ?>
            </div>
        </div>
    </div>

    <!-- Sleep & Recovery (7d Avg) -->
    <div class="col-6 col-lg-3">
        <div class="athena-card h-100">
            <div class="d-flex align-items-center justify-content-between mb-2">
                <span style="font-size:.76rem;font-weight:700;color:var(--text-muted);text-transform:uppercase;letter-spacing:.5px;">Recovery & Tidur</span>
                <span class="icon-badge icon-badge-energy"><i class="bi bi-moon-stars-fill"></i></span>
            </div>
            <div class="stat-number-gradient stat-number-energy" style="font-size:2rem;">
                <?php echo $summary['avg_recovery_7d'] > 0 ? $summary['avg_recovery_7d'] . '%' : '&mdash;'; ?>
            </div>
            <div class="stat-label">
                Rata-rata Tidur: <?php echo $summary['avg_sleep_7d'] > 0 ? $summary['avg_sleep_7d'] . ' jam/hari' : 'Belum dicatat'; ?>
            </div>
        </div>
    </div>

    <!-- Gym & Quality Time Hours -->
    <div class="col-6 col-lg-3">
        <div class="athena-card h-100">
            <div class="d-flex align-items-center justify-content-between mb-2">
                <span style="font-size:.76rem;font-weight:700;color:var(--text-muted);text-transform:uppercase;letter-spacing:.5px;">Total Jam Energi</span>
                <span class="icon-badge icon-badge-energy"><i class="bi bi-activity"></i></span>
            </div>
            <div class="stat-number-gradient stat-number-energy" style="font-size:2rem;">
                <?php echo number_format($summary['total_hours'], 1); ?>
                <span style="font-size:1rem;color:var(--text-muted);">jam</span>
            </div>
            <div class="stat-label">Gym: <?php echo $summary['gym_hours']; ?>j · Quality Time: <?php echo $summary['qt_hours']; ?>j</div>
        </div>
    </div>

</div>

<!-- ============================================================
     TAB NAVIGATION
     ============================================================ -->
<ul class="nav nav-pills mb-4 gap-2 flex-wrap" id="energyTabs" role="tablist">
    <li class="nav-item" role="presentation">
        <button class="nav-link active" id="tab-weight-btn" data-bs-toggle="pill" data-bs-target="#pane-weight" type="button" role="tab"
                style="font-weight:700;font-size:.85rem;border-radius:var(--radius-md);padding:.5rem 1rem;background:var(--bg-input);color:var(--text-primary);border:1px solid var(--border-color);">
            📈 Berat Badan & Body Fat
        </button>
    </li>
    <li class="nav-item" role="presentation">
        <button class="nav-link" id="tab-calendar-btn" data-bs-toggle="pill" data-bs-target="#pane-calendar" type="button" role="tab"
                style="font-weight:700;font-size:.85rem;border-radius:var(--radius-md);padding:.5rem 1rem;background:var(--bg-input);color:var(--text-primary);border:1px solid var(--border-color);">
            📅 Workout Calendar
        </button>
    </li>
    <li class="nav-item" role="presentation">
        <button class="nav-link" id="tab-recovery-btn" data-bs-toggle="pill" data-bs-target="#pane-recovery" type="button" role="tab"
                style="font-weight:700;font-size:.85rem;border-radius:var(--radius-md);padding:.5rem 1rem;background:var(--bg-input);color:var(--text-primary);border:1px solid var(--border-color);">
            🛌 Mood, Sleep & Recovery
        </button>
    </li>
    <li class="nav-item" role="presentation">
        <button class="nav-link" id="tab-workout-btn" data-bs-toggle="pill" data-bs-target="#pane-workout" type="button" role="tab"
                style="font-weight:700;font-size:.85rem;border-radius:var(--radius-md);padding:.5rem 1rem;background:var(--bg-input);color:var(--text-primary);border:1px solid var(--border-color);">
            🏋️ Program & Log Energi
        </button>
    </li>
    <li class="nav-item" role="presentation">
        <button class="nav-link" id="tab-gallery-btn" data-bs-toggle="pill" data-bs-target="#pane-gallery" type="button" role="tab"
                style="font-weight:700;font-size:.85rem;border-radius:var(--radius-md);padding:.5rem 1rem;background:var(--bg-input);color:var(--text-primary);border:1px solid var(--border-color);">
            🖼️ Gallery Timeline (<?php echo count($photos); ?>)
        </button>
    </li>
</ul>

<!-- ============================================================
     TAB CONTENT
     ============================================================ -->
<div class="tab-content" id="energyTabContent">

<!-- ============================================================
     TAB 1: BERAT BADAN, BMI & BODY FAT
     ============================================================ -->
<div class="tab-pane fade show active" id="pane-weight" role="tabpanel">
    <div class="row g-4">

        <!-- Chart Card (Dual Axis) -->
        <div class="col-lg-8">
            <div class="athena-card h-100">
                <div class="d-flex align-items-center justify-content-between mb-3 flex-wrap gap-2">
                    <div>
                        <h5 style="margin:0;font-family:var(--font-display);font-weight:700;color:var(--text-primary);">
                            📈 Progres Berat Badan & Body Fat %
                        </h5>
                        <p style="color:var(--text-muted);font-size:.82rem;margin:.2rem 0 0;">Grafik dual-axis perbandingan berat badan (kg) dan persentase body fat (%).</p>
                    </div>
                    <button class="btn btn-sm btn-quick-capture" data-bs-toggle="modal" data-bs-target="#modalAddWeightLog">
                        <i class="bi bi-plus-lg"></i> Catat Berat & Body Fat
                    </button>
                </div>

                <div style="position:relative;height:320px;width:100%;">
                    <canvas id="weightChart"></canvas>
                </div>
            </div>
        </div>

        <!-- Profile & Recent Weight Logs -->
        <div class="col-lg-4">

            <!-- Body Profile Summary Card -->
            <div class="athena-card mb-3">
                <div class="d-flex align-items-center justify-content-between mb-3 pb-2" style="border-bottom:1px solid var(--border-color);">
                    <h6 style="margin:0;font-weight:700;color:var(--text-primary);">Profil Tubuh & Target</h6>
                    <button class="btn btn-sm p-0" style="color:var(--pillar-energy);" data-bs-toggle="modal" data-bs-target="#modalEditProfile" title="Edit Profil">
                        <i class="bi bi-pencil-square"></i>
                    </button>
                </div>

                <div class="d-flex justify-content-between mb-2" style="font-size:.85rem;">
                    <span style="color:var(--text-muted);">Tinggi Badan:</span>
                    <strong class="font-mono" style="color:var(--text-primary);"><?php echo $body_profile->height_cm; ?> cm</strong>
                </div>
                <div class="d-flex justify-content-between mb-2" style="font-size:.85rem;">
                    <span style="color:var(--text-muted);">Berat Awal:</span>
                    <strong class="font-mono" style="color:var(--text-primary);"><?php echo $body_profile->initial_weight_kg; ?> kg</strong>
                </div>
                <div class="d-flex justify-content-between mb-2" style="font-size:.85rem;">
                    <span style="color:var(--text-muted);">Target Berat:</span>
                    <strong class="font-mono" style="color:var(--accent-gold);"><?php echo $body_profile->target_weight_kg; ?> kg</strong>
                </div>
                <div class="d-flex justify-content-between mb-2" style="font-size:.85rem;">
                    <span style="color:var(--text-muted);">Target Body Fat:</span>
                    <strong class="font-mono" style="color:#f97316;">
                        <?php echo $body_profile->target_body_fat_percent !== null ? number_format($body_profile->target_body_fat_percent, 1) . '%' : 'Belum diset'; ?>
                    </strong>
                </div>
                <div class="d-flex justify-content-between align-items-center pt-2" style="border-top:1px dashed var(--border-color);font-size:.85rem;">
                    <span style="color:var(--text-muted);">BMI Status:</span>
                    <span class="badge" style="background:var(--pillar-energy-soft);color:var(--pillar-energy);font-size:.75rem;">
                        <?php
                        $b = $summary['bmi'];
                        if ($b < 18.5) echo 'Underweight';
                        elseif ($b < 25.0) echo 'Normal (Ideal)';
                        elseif ($b < 30.0) echo 'Overweight';
                        else echo 'Obese';
                        ?> (<?php echo $b; ?>)
                    </span>
                </div>
            </div>

            <!-- Weight Log Table -->
            <div class="athena-card">
                <h6 style="margin:0 0 .75rem;font-weight:700;color:var(--text-primary);">Histori Catatan Berat & Fat</h6>
                <?php if (!empty($weight_logs)): ?>
                <div style="max-height:220px;overflow-y:auto;">
                    <table class="table table-sm align-middle" style="color:var(--text-primary);font-size:.8rem;">
                        <thead>
                            <tr style="color:var(--text-muted);font-size:.7rem;text-transform:uppercase;">
                                <th>Tanggal</th>
                                <th>Berat</th>
                                <th>Body Fat</th>
                                <th class="text-end">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach (array_reverse($weight_logs) as $wl): ?>
                            <tr>
                                <td class="font-mono"><?php echo date('d M', strtotime($wl->log_date)); ?></td>
                                <td class="font-mono fw-bold" style="color:var(--pillar-energy);"><?php echo number_format($wl->weight_kg, 1); ?> kg</td>
                                <td class="font-mono" style="color:#f97316;"><?php echo $wl->body_fat_percent !== null ? number_format($wl->body_fat_percent, 1) . '%' : '&mdash;'; ?></td>
                                <td class="text-end">
                                    <button class="btn btn-sm p-0" style="color:var(--pillar-energy);"
                                            onclick="confirmDeleteWeightLog(<?php echo $wl->id; ?>, '<?php echo $wl->weight_kg; ?> kg')"
                                            title="Hapus">
                                        <i class="bi bi-trash-fill"></i>
                                    </button>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                <?php else: ?>
                <p style="color:var(--text-muted);font-size:.8rem;margin:0;">Belum ada catatan berat badan.</p>
                <?php endif; ?>
            </div>

        </div>
    </div>
</div>

<!-- ============================================================
     TAB 2: WORKOUT CALENDAR
     ============================================================ -->
<div class="tab-pane fade" id="pane-calendar" role="tabpanel">
    <div class="athena-card mb-4">
        <!-- Calendar Header: Title + Prev/Next Month Navigation -->
        <div class="d-flex align-items-center justify-content-between mb-4 flex-wrap gap-2">
            <div>
                <h5 id="cal-title" style="margin:0;font-family:var(--font-display);font-weight:700;color:var(--text-primary);">
                    📅 Kalender Latihan (<?php echo $calendar_data['month_name']; ?>)
                </h5>
                <p style="color:var(--text-muted);font-size:.82rem;margin:.2rem 0 0;">
                    Jadwal fokus program vs realisasi latihan. Klik ← → untuk ganti bulan secara langsung.
                </p>
            </div>
            <div class="d-flex align-items-center gap-2 flex-wrap">
                <span class="badge" style="background:rgba(249,115,22,.15);color:#f97316;border:1px solid rgba(249,115,22,.3);font-size:.75rem;padding:.4rem .7rem;">
                    💪 Gym Selesai
                </span>
                <span class="badge" style="background:rgba(236,72,153,.15);color:#ec4899;border:1px solid rgba(236,72,153,.3);font-size:.75rem;padding:.4rem .7rem;">
                    💖 Quality Time
                </span>
                <!-- Month navigation buttons -->
                <div class="d-flex gap-1 ms-2">
                    <button id="cal-prev" onclick="calNavigate(-1)" class="btn btn-sm"
                            style="background:var(--bg-input);border:1px solid var(--border-color);color:var(--text-primary);font-size:.85rem;width:32px;height:32px;padding:0;border-radius:var(--radius-md);">
                        ←
                    </button>
                    <button id="cal-today" onclick="calGoToday()" class="btn btn-sm"
                            style="background:var(--bg-input);border:1px solid var(--border-color);color:var(--pillar-energy);font-size:.75rem;padding:.1rem .5rem;border-radius:var(--radius-md);font-weight:700;">
                        Hari Ini
                    </button>
                    <button id="cal-next" onclick="calNavigate(1)" class="btn btn-sm"
                            style="background:var(--bg-input);border:1px solid var(--border-color);color:var(--text-primary);font-size:.85rem;width:32px;height:32px;padding:0;border-radius:var(--radius-md);">
                        →
                    </button>
                </div>
            </div>
        </div>

        <!-- Calendar loading indicator -->
        <div id="cal-loading" style="display:none;text-align:center;padding:2rem 0;color:var(--text-muted);font-size:.85rem;">
            <div class="spinner-border spinner-border-sm me-2" style="color:var(--pillar-energy);"></div> Memuat kalender...
        </div>

        <!-- Calendar Grid Wrapper — will be replaced by AJAX -->
        <div id="cal-grid-wrapper"
             data-month="<?php echo $calendar_data['month']; ?>"
             data-year="<?php echo $calendar_data['year']; ?>"
             data-today="<?php echo date('Y-m-d'); ?>">

            <!-- Day headers -->
            <div class="row g-2 text-center mb-2 font-mono fw-bold" style="font-size:.75rem;color:var(--text-muted);text-transform:uppercase;">
                <div class="col">Sen</div>
                <div class="col">Sel</div>
                <div class="col">Rab</div>
                <div class="col">Kam</div>
                <div class="col">Jum</div>
                <div class="col">Sab</div>
                <div class="col">Min</div>
            </div>

            <!-- Initial server-rendered calendar days -->
            <div class="row g-2" id="cal-day-grid">
                <?php
                $first_day_num = (int) date('N', strtotime(sprintf('%04d-%02d-01', $calendar_data['year'], $calendar_data['month'])));
                for ($pad = 1; $pad < $first_day_num; $pad++):
                ?>
                <div class="col" style="min-height:90px;opacity:.2;">
                    <div class="p-2 rounded h-100" style="background:var(--bg-input);"></div>
                </div>
                <?php endfor; ?>

                <?php foreach ($calendar_data['calendar_days'] as $cd):
                    $is_today = ($cd['date'] === date('Y-m-d'));
                    $bg_style = $is_today ? 'border:2px solid var(--pillar-energy);' : 'border:1px solid var(--border-color);';
                ?>
                <div class="col" style="min-height:90px;">
                    <div class="p-2 rounded h-100 d-flex flex-column justify-content-between" style="background:var(--bg-input);<?php echo $bg_style; ?>">
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="font-mono fw-bold" style="font-size:.82rem;color:<?php echo $is_today ? 'var(--pillar-energy)' : 'var(--text-primary)'; ?>;">
                                <?php echo $cd['day']; ?>
                            </span>
                            <?php if ($cd['scheduled']): ?>
                            <span style="font-size:.65rem;color:var(--text-muted);text-transform:uppercase;" title="Program: <?php echo htmlspecialchars($cd['scheduled']->focus_area); ?>">
                                <?php echo substr($cd['scheduled']->focus_area, 0, 8); ?>..
                            </span>
                            <?php endif; ?>
                        </div>
                        <div class="mt-1">
                            <?php if ($cd['has_gym']): ?>
                            <div class="badge w-100 text-truncate mb-1" style="background:rgba(249,115,22,.2);color:#f97316;font-size:.68rem;padding:.2rem;">💪 Gym Logged</div>
                            <?php endif; ?>
                            <?php if ($cd['has_qt']): ?>
                            <div class="badge w-100 text-truncate" style="background:rgba(236,72,153,.2);color:#ec4899;font-size:.68rem;padding:.2rem;">💖 Rest</div>
                            <?php endif; ?>
                            <?php if (!$cd['has_gym'] && !$cd['has_qt'] && $cd['scheduled']): ?>
                            <div style="font-size:.65rem;color:var(--text-muted);font-style:italic;">Jadwal: <?php echo htmlspecialchars($cd['scheduled']->focus_area); ?></div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>

        </div><!-- /#cal-grid-wrapper -->
    </div>
</div>

<!-- ============================================================
     TAB 3: MOOD, SLEEP & RECOVERY TRACKING
     ============================================================ -->
<div class="tab-pane fade" id="pane-recovery" role="tabpanel">

    <!-- Alignment Index Policy Info Banner -->
    <div class="athena-card mb-4" style="border:1px solid rgba(245,158,11,.3);background:rgba(245,158,11,.05);">
        <div class="d-flex align-items-center gap-3">
            <i class="bi bi-shield-check" style="font-size:1.8rem;color:#f59e0b;"></i>
            <div>
                <h6 class="mb-0 fw-bold" style="color:var(--text-primary);font-size:.9rem;">🛡️ Alignment Index Policy Notice</h6>
                <p class="mb-0" style="color:var(--text-muted);font-size:.8rem;">
                    Sesuai prinsip AetherOS, data <strong>Mood, Sleep, dan Recovery</strong> murni merupakan indikator kondisi pribadi (*well-being tracker*).
                    Metrik ini <strong>TIDAK</strong> mengurangi/menambah skor Alignment Index secara otomatis, melainkan dipakai untuk masukan analisis *Burnout Risk* pada AI Engine.
                </p>
            </div>
        </div>
    </div>

    <div class="row g-4 mb-4">

        <!-- Daily Recovery Tracker Form -->
        <div class="col-lg-5">
            <div class="athena-card h-100">
                <div class="d-flex align-items-center justify-content-between mb-3">
                    <h6 style="font-family:var(--font-display);font-weight:700;color:var(--text-primary);margin:0;">
                        <i class="bi bi-pencil-square me-2" style="color:var(--pillar-energy);"></i>Catat Kondisi Hari Ini
                    </h6>
                    <!-- Realtime date indicator -->
                    <span id="rec-date-label" class="badge font-mono"
                          style="background:var(--pillar-energy-soft);color:var(--pillar-energy);font-size:.78rem;padding:.35rem .6rem;border-radius:var(--radius-md);">
                        <?php echo date('d M Y'); ?>
                    </span>
                </div>
                <p style="color:var(--text-muted);font-size:.78rem;margin-bottom:1rem;"
                   id="rec-date-hint">
                    ⏱ Input otomatis untuk <strong>hari ini</strong>. Setiap hari menghasilkan 1 record (upsert jika sudah ada).
                </p>

                <form id="form-recovery">
                    <input type="hidden" id="rec-date" name="log_date" value="<?php echo date('Y-m-d'); ?>">

                    <!-- Sleep Hours -->
                    <div class="mb-3">
                        <label class="form-label fw-semibold" style="font-size:.85rem;">Durasi Tidur (Jam) <span class="text-danger">*</span></label>
                        <input type="number" id="rec-sleep" name="sleep_hours" step="0.5" min="0" max="24" value="<?php echo $today_recovery ? $today_recovery->sleep_hours : '7.5'; ?>" required class="form-control font-mono"
                               style="background:var(--bg-input);color:var(--text-primary);border-color:var(--border-color);">
                    </div>

                    <!-- Sleep Quality -->
                    <div class="mb-3">
                        <label class="form-label fw-semibold" style="font-size:.85rem;">Kualitas Tidur</label>
                        <select id="rec-sleep-quality" name="sleep_quality" class="form-select"
                                style="background:var(--bg-input);color:var(--text-primary);border-color:var(--border-color);">
                            <option value="excellent" <?php echo ($today_recovery && $today_recovery->sleep_quality === 'excellent') ? 'selected' : ''; ?>>😴 Excellent (Sangat Nyenyak)</option>
                            <option value="good" <?php echo (!$today_recovery || $today_recovery->sleep_quality === 'good') ? 'selected' : ''; ?>>🙂 Good (Nyenyak)</option>
                            <option value="fair" <?php echo ($today_recovery && $today_recovery->sleep_quality === 'fair') ? 'selected' : ''; ?>>😐 Fair (Cukup)</option>
                            <option value="poor" <?php echo ($today_recovery && $today_recovery->sleep_quality === 'poor') ? 'selected' : ''; ?>>😫 Poor (Kurang Tidur / Gelisah)</option>
                        </select>
                    </div>

                    <!-- Mood Rating -->
                    <div class="mb-3">
                        <label class="form-label fw-semibold" style="font-size:.85rem;">Mood Rating</label>
                        <select id="rec-mood" name="mood" class="form-select"
                                style="background:var(--bg-input);color:var(--text-primary);border-color:var(--border-color);">
                            <option value="great" <?php echo ($today_recovery && $today_recovery->mood === 'great') ? 'selected' : ''; ?>>🤩 Great (Sangat Bersemangat)</option>
                            <option value="good" <?php echo (!$today_recovery || $today_recovery->mood === 'good') ? 'selected' : ''; ?>>😊 Good (Positif & Stabil)</option>
                            <option value="neutral" <?php echo ($today_recovery && $today_recovery->mood === 'neutral') ? 'selected' : ''; ?>>😐 Neutral (Biasa Saja)</option>
                            <option value="bad" <?php echo ($today_recovery && $today_recovery->mood === 'bad') ? 'selected' : ''; ?>>🙁 Bad (Lelah / Stres)</option>
                            <option value="terrible" <?php echo ($today_recovery && $today_recovery->mood === 'terrible') ? 'selected' : ''; ?>>😫 Terrible (Sangat Buruk)</option>
                        </select>
                    </div>

                    <!-- Recovery Score Slider -->
                    <div class="mb-3">
                        <div class="d-flex justify-content-between align-items-center mb-1">
                            <label class="form-label fw-semibold mb-0" style="font-size:.85rem;">Skor Recovery (0-100%)</label>
                            <span class="font-mono fw-bold" id="rec-score-label" style="color:var(--pillar-energy);">
                                <?php echo $today_recovery ? $today_recovery->recovery_score : 80; ?>%
                            </span>
                        </div>
                        <input type="range" class="form-range" id="rec-score" name="recovery_score" min="0" max="100" step="5"
                               value="<?php echo $today_recovery ? $today_recovery->recovery_score : 80; ?>"
                               oninput="document.getElementById('rec-score-label').textContent = this.value + '%'">
                    </div>

                    <!-- Notes -->
                    <div class="mb-3">
                        <label class="form-label fw-semibold" style="font-size:.85rem;">Catatan Pemulihan</label>
                        <input type="text" id="rec-notes" name="notes" placeholder="Catatan jam bangun, energi saat sore, dll." value="<?php echo $today_recovery ? htmlspecialchars((string)$today_recovery->notes) : ''; ?>" class="form-control"
                               style="background:var(--bg-input);color:var(--text-primary);border-color:var(--border-color);">
                    </div>

                    <button type="button" class="btn btn-sm w-100 fw-bold" onclick="submitRecoveryLog()"
                            style="background:var(--pillar-energy-gradient);color:#fff;border:none;padding:.6rem;">
                        <i class="bi bi-check-circle-fill me-1"></i> Simpan Catatan Recovery
                    </button>
                </form>
            </div>
        </div>

        <!-- Recovery Trend Chart & History -->
        <div class="col-lg-7">
            <div class="athena-card h-100">
                <h6 style="font-family:var(--font-display);font-weight:700;color:var(--text-primary);margin-bottom:1rem;">
                    <i class="bi bi-graph-up me-2" style="color:var(--pillar-energy);"></i>Tren Recovery & Durasi Tidur
                </h6>
                <div style="position:relative;height:240px;width:100%;">
                    <canvas id="chartRecoveryTrend"></canvas>
                </div>

                <!-- Recent Recovery Logs Table -->
                <h6 class="fw-bold mt-4 mb-2" style="font-size:.85rem;color:var(--text-primary);">Histori Catatan Terakhir</h6>
                <?php if (!empty($recent_recovery)): ?>
                <div style="max-height:160px;overflow-y:auto;">
                    <table class="table table-sm align-middle" style="color:var(--text-primary);font-size:.8rem;">
                        <thead>
                            <tr style="color:var(--text-muted);font-size:.7rem;text-transform:uppercase;">
                                <th>Tanggal</th>
                                <th>Tidur</th>
                                <th>Kualitas</th>
                                <th>Mood</th>
                                <th class="text-center">Recovery</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($recent_recovery as $rr): ?>
                            <tr>
                                <td class="font-mono"><?php echo date('d M Y', strtotime($rr->log_date)); ?></td>
                                <td class="font-mono fw-bold"><?php echo $rr->sleep_hours; ?> jam</td>
                                <td><span class="badge font-mono" style="background:var(--bg-input);color:var(--text-muted);font-size:.68rem;"><?php echo strtoupper($rr->sleep_quality); ?></span></td>
                                <td><span class="badge font-mono" style="background:var(--bg-input);color:var(--text-primary);font-size:.68rem;"><?php echo strtoupper($rr->mood); ?></span></td>
                                <td class="text-center font-mono fw-bold" style="color:var(--pillar-energy);"><?php echo $rr->recovery_score; ?>%</td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                <?php else: ?>
                <p style="color:var(--text-muted);font-size:.8rem;margin:0;">Belum ada histori recovery log.</p>
                <?php endif; ?>
            </div>
        </div>

    </div>
</div>

<!-- ============================================================
     TAB 4: PROGRAM WORKOUT & LOG ENERGI
     ============================================================ -->
<div class="tab-pane fade" id="pane-workout" role="tabpanel">

    <!-- 7-Day Workout Program Grid -->
    <div class="athena-card mb-4">
        <div class="d-flex align-items-center justify-content-between mb-4">
            <div>
                <h5 style="margin:0;font-family:var(--font-display);font-weight:700;color:var(--text-primary);">
                    🏋️ Program Latihan Mingguan (7 Hari)
                </h5>
                <p style="color:var(--text-muted);font-size:.82rem;margin:.2rem 0 0;">Jadwal fokus latihan harian. Menghapus program menggunakan Safe Delete (menjaga energy logs).</p>
            </div>
            <button class="btn btn-sm btn-quick-capture" data-bs-toggle="modal" data-bs-target="#modalSaveWorkout">
                <i class="bi bi-plus-lg"></i> Tambah / Set Program
            </button>
        </div>

        <div class="row g-3">
            <?php
            $days_list = ['senin'=>'Senin','selasa'=>'Selasa','rabu'=>'Rabu','kamis'=>'Kamis','jumat'=>'Jumat','sabtu'=>'Sabtu','minggu'=>'Minggu'];
            $indexed_prog = [];
            foreach ($workout_programs as $p) { $indexed_prog[$p->day_of_week] = $p; }
            ?>

            <?php foreach ($days_list as $day_key => $day_name): ?>
            <?php $prog = isset($indexed_prog[$day_key]) ? $indexed_prog[$day_key] : null; ?>
            <div class="col-md-6 col-lg-4">
                <div class="p-3" style="background:var(--bg-input);border:1px solid var(--border-color);border-radius:var(--radius-lg);">
                    <div class="d-flex align-items-center justify-content-between mb-2">
                        <span class="badge" style="background:var(--pillar-energy-gradient);font-size:.78rem;padding:.3rem .7rem;">
                            <?php echo $day_name; ?>
                        </span>
                        <?php if ($prog): ?>
                            <div>
                                <button class="btn btn-sm p-0 me-2" style="color:var(--text-muted);"
                                        onclick='openEditWorkout(<?php echo json_encode($prog); ?>)' title="Edit Program">
                                    <i class="bi bi-pencil-square"></i>
                                </button>
                                <button class="btn btn-sm p-0" style="color:var(--pillar-energy);"
                                        onclick="confirmDeleteWorkoutProgram(<?php echo $prog->id; ?>, '<?php echo $day_name; ?>')" title="Safe Delete Program">
                                    <i class="bi bi-trash-fill"></i>
                                </button>
                            </div>
                        <?php endif; ?>
                    </div>

                    <?php if ($prog): ?>
                        <div class="fw-bold" style="color:var(--text-primary);font-size:.95rem;"><?php echo htmlspecialchars($prog->focus_area); ?></div>
                        <?php if ($prog->target_description): ?>
                            <div style="font-size:.78rem;color:var(--text-muted);margin-top:.25rem;"><?php echo htmlspecialchars($prog->target_description); ?></div>
                        <?php endif; ?>
                    <?php else: ?>
                        <div style="font-size:.82rem;color:var(--text-muted);font-style:italic;">Rest day / Belum ada program.</div>
                    <?php endif; ?>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>

    <!-- Energy Log History Table -->
    <div class="athena-card">
        <div class="d-flex align-items-center justify-content-between mb-4 flex-wrap gap-2">
            <div>
                <h5 style="margin:0;font-family:var(--font-display);font-weight:700;color:var(--text-primary);">
                    ⚡ Histori Aktivitas Energi
                </h5>
                <p style="color:var(--text-muted);font-size:.82rem;margin:.2rem 0 0;">Catatan sesi gym dan quality time.</p>
            </div>
            <button class="btn btn-sm btn-quick-capture" data-bs-toggle="modal" data-bs-target="#modalAddEnergyLog">
                <i class="bi bi-plus-lg"></i> Tambah Log Energi
            </button>
        </div>

        <?php if (!empty($energy_logs)): ?>
        <div class="table-responsive">
            <table class="table align-middle" style="color:var(--text-primary);font-size:.875rem;">
                <thead>
                    <tr style="color:var(--text-muted);font-size:.73rem;text-transform:uppercase;">
                        <th>Tanggal</th>
                        <th>Jenis Log</th>
                        <th>Aktivitas / Program</th>
                        <th class="text-center">Intensitas</th>
                        <th class="text-center">Durasi</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($energy_logs as $el): ?>
                    <tr>
                        <td class="font-mono" style="font-size:.82rem;white-space:nowrap;"><?php echo date('d M Y', strtotime($el->log_date)); ?></td>
                        <td>
                            <?php if ($el->log_type === 'gym'): ?>
                                <span class="badge" style="background:rgba(249,115,22,.15);color:#f97316;border:1px solid rgba(249,115,22,.3);font-size:.75rem;">💪 Gym / Fitness</span>
                            <?php else: ?>
                                <span class="badge" style="background:rgba(236,72,153,.15);color:#ec4899;border:1px solid rgba(236,72,153,.3);font-size:.75rem;">💖 Quality Time</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <div class="fw-bold"><?php echo htmlspecialchars($el->title); ?></div>
                            <?php if ($el->focus_area): ?>
                                <div style="font-size:.75rem;color:var(--text-muted);">Program: <?php echo htmlspecialchars($el->focus_area); ?> (<?php echo ucfirst($el->day_of_week); ?>)</div>
                            <?php endif; ?>
                        </td>
                        <td class="text-center">
                            <?php
                            $int_badge = match($el->intensity) {
                                'high'   => 'background:rgba(239,68,68,.2);color:#ef4444;',
                                'medium' => 'background:rgba(245,158,11,.2);color:#f59e0b;',
                                default  => 'background:rgba(59,130,246,.2);color:#3b82f6;',
                            };
                            ?>
                            <span class="badge font-mono" style="<?php echo $int_badge; ?>font-size:.7rem;">
                                <?php echo strtoupper($el->intensity ?: 'medium'); ?>
                            </span>
                        </td>
                        <td class="text-center font-mono fw-bold" style="color:var(--pillar-energy);"><?php echo number_format($el->duration_hours, 1); ?>j</td>
                        <td class="text-end">
                            <button class="btn btn-sm p-0" style="color:var(--pillar-energy);"
                                    onclick="confirmDeleteEnergyLog(<?php echo $el->id; ?>, '<?php echo addslashes($el->title); ?>')" title="Hapus Log">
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
            <div style="font-size:3rem;opacity:.4;">⚡</div>
            <h6 style="color:var(--text-primary);font-weight:700;margin-top:.5rem;">Belum ada log energi</h6>
        </div>
        <?php endif; ?>
    </div>
</div>

<!-- ============================================================
     TAB 5: GALLERY TIMELINE
     ============================================================ -->
<div class="tab-pane fade" id="pane-gallery" role="tabpanel">
    <div class="athena-card">
        <div class="d-flex align-items-center justify-content-between mb-4">
            <div>
                <h5 style="margin:0;font-family:var(--font-display);font-weight:700;color:var(--text-primary);">
                    🖼️ Timeline Foto Transformasi Fisik
                </h5>
                <p style="color:var(--text-muted);font-size:.82rem;margin:.2rem 0 0;">Histori visual perubahan fisik dari waktu ke waktu (Disajikan aman via Controller Endpoint).</p>
            </div>
            <button class="btn btn-sm btn-quick-capture" data-bs-toggle="modal" data-bs-target="#modalUploadPhoto">
                <i class="bi bi-upload"></i> Upload Foto
            </button>
        </div>

        <?php if (!empty($photos)): ?>
        <div class="row g-3">
            <?php foreach ($photos as $ph): ?>
            <div class="col-6 col-md-4 col-lg-3">
                <div class="p-2" style="background:var(--bg-input);border:1px solid var(--border-color);border-radius:var(--radius-lg);overflow:hidden;">
                    <div style="position:relative;width:100%;height:180px;border-radius:var(--radius-md);overflow:hidden;background:#000;">
                        <img src="<?php echo base_url('energy/photo/' . htmlspecialchars($ph->photo_path)); ?>"
                             alt="Progress Photo"
                             style="width:100%;height:100%;object-fit:cover;">
                    </div>
                    <div class="d-flex align-items-center justify-content-between mt-2 px-1">
                        <div>
                            <div class="font-mono" style="font-size:.75rem;color:var(--text-muted);">
                                <?php echo date('d M Y', strtotime($ph->taken_at)); ?>
                            </div>
                            <?php if (!empty($ph->notes)): ?>
                            <div style="font-size:.78rem;color:var(--text-primary);white-space:nowrap;overflow:hidden;text-overflow:ellipsis;max-width:120px;">
                                <?php echo htmlspecialchars($ph->notes); ?>
                            </div>
                            <?php endif; ?>
                        </div>
                        <div class="d-flex align-items-center gap-2">
                            <button class="btn btn-sm p-0" style="color:var(--text-secondary);"
                                    onclick="previewProgressPhoto('<?php echo base_url('energy/photo/' . htmlspecialchars($ph->photo_path)); ?>', '<?php echo date('d M Y', strtotime($ph->taken_at)); ?>', '<?php echo htmlspecialchars(addslashes($ph->notes ?? '')); ?>')" 
                                    title="Preview Foto Full">
                                <i class="bi bi-eye-fill" style="font-size:1rem;"></i>
                            </button>
                            <button class="btn btn-sm p-0" style="color:var(--pillar-energy);"
                                    onclick="confirmDeletePhoto(<?php echo $ph->id; ?>)" title="Hapus Foto">
                                <i class="bi bi-trash-fill" style="font-size:1rem;"></i>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        <?php else: ?>
        <div class="text-center py-5">
            <div style="font-size:3rem;opacity:.4;">📸</div>
            <h6 style="color:var(--text-primary);font-weight:700;margin-top:.5rem;">Belum ada foto progress</h6>
            <p style="color:var(--text-muted);font-size:.85rem;">Unggah foto transformasi fisikmu secara berkala untuk melacak progres visual.</p>
        </div>
        <?php endif; ?>
    </div>
</div>

</div><!-- /.tab-content -->


<!-- ============================================================
     MODALS
     ============================================================ -->

<!-- Modal: Edit Body Profile -->
<div class="modal fade" id="modalEditProfile" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content" style="background:var(--bg-card);border:1px solid var(--border-color);border-radius:var(--radius-lg);">
            <div class="modal-header" style="border-bottom:1px solid var(--border-color);">
                <h5 class="modal-title fw-bold" style="color:var(--text-primary);">
                    <i class="bi bi-person-lines-fill me-2" style="color:var(--pillar-energy);"></i> Edit Profil & Target Tubuh
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="form-edit-profile">
                    <div class="mb-3">
                        <label class="form-label fw-semibold" style="font-size:.85rem;">Tinggi Badan (cm) <span class="text-danger">*</span></label>
                        <input type="number" id="ep-height" name="height_cm" step="0.1" value="<?php echo $body_profile->height_cm; ?>" required class="form-control font-mono" style="background:var(--bg-input);color:var(--text-primary);border-color:var(--border-color);">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold" style="font-size:.85rem;">Berat Awal (kg) <span class="text-danger">*</span></label>
                        <input type="number" id="ep-initial" name="initial_weight_kg" step="0.1" value="<?php echo $body_profile->initial_weight_kg; ?>" required class="form-control font-mono" style="background:var(--bg-input);color:var(--text-primary);border-color:var(--border-color);">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold" style="font-size:.85rem;">Target Berat Badan (kg)</label>
                        <input type="number" id="ep-target" name="target_weight_kg" step="0.1" value="<?php echo $body_profile->target_weight_kg; ?>" class="form-control font-mono" style="background:var(--bg-input);color:var(--text-primary);border-color:var(--border-color);">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold" style="font-size:.85rem;">Target Body Fat (%)</label>
                        <input type="number" id="ep-target-fat" name="target_body_fat_percent" step="0.1" value="<?php echo $body_profile->target_body_fat_percent; ?>" placeholder="e.g. 15.0" class="form-control font-mono" style="background:var(--bg-input);color:var(--text-primary);border-color:var(--border-color);">
                    </div>
                </form>
            </div>
            <div class="modal-footer" style="border-top:1px solid var(--border-color);">
                <button type="button" class="btn btn-sm btn-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="button" class="btn btn-sm" onclick="submitProfile()" style="background:var(--pillar-energy-gradient);color:#fff;border:none;font-weight:700;">Simpan Profil</button>
            </div>
        </div>
    </div>
</div>

<!-- Modal: Catat Berat & Body Fat -->
<div class="modal fade" id="modalAddWeightLog" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content" style="background:var(--bg-card);border:1px solid var(--border-color);border-radius:var(--radius-lg);">
            <div class="modal-header" style="border-bottom:1px solid var(--border-color);">
                <h5 class="modal-title fw-bold" style="color:var(--text-primary);">
                    <i class="bi bi-speedometer2 me-2" style="color:var(--pillar-energy);"></i> Catat Berat & Body Fat
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="form-weight-log">
                    <div class="row g-3 mb-3">
                        <div class="col-6">
                            <label class="form-label fw-semibold" style="font-size:.85rem;">Berat Badan (kg) <span class="text-danger">*</span></label>
                            <input type="number" id="wl-weight" name="weight_kg" step="0.1" placeholder="70.5" required class="form-control font-mono" style="background:var(--bg-input);color:var(--text-primary);border-color:var(--border-color);">
                        </div>
                        <div class="col-6">
                            <label class="form-label fw-semibold" style="font-size:.85rem;">Body Fat % (Opsional)</label>
                            <input type="number" id="wl-body-fat" name="body_fat_percent" step="0.1" placeholder="16.5" class="form-control font-mono" style="background:var(--bg-input);color:var(--text-primary);border-color:var(--border-color);">
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold" style="font-size:.85rem;">Tanggal Catat <span class="text-danger">*</span></label>
                        <input type="date" id="wl-date" name="log_date" value="<?php echo date('Y-m-d'); ?>" required class="form-control" style="background:var(--bg-input);color:var(--text-primary);border-color:var(--border-color);">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold" style="font-size:.85rem;">Catatan Singkat</label>
                        <input type="text" id="wl-note" name="note" placeholder="Pagi hari sebelum sarapan" class="form-control" style="background:var(--bg-input);color:var(--text-primary);border-color:var(--border-color);">
                    </div>
                </form>
            </div>
            <div class="modal-footer" style="border-top:1px solid var(--border-color);">
                <button type="button" class="btn btn-sm btn-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="button" class="btn btn-sm" onclick="submitWeightLog()" style="background:var(--pillar-energy-gradient);color:#fff;border:none;font-weight:700;">Simpan</button>
            </div>
        </div>
    </div>
</div>

<!-- Modal: Tambah/Edit Program Workout -->
<div class="modal fade" id="modalSaveWorkout" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content" style="background:var(--bg-card);border:1px solid var(--border-color);border-radius:var(--radius-lg);">
            <div class="modal-header" style="border-bottom:1px solid var(--border-color);">
                <h5 class="modal-title fw-bold" id="modalWorkoutTitle" style="color:var(--text-primary);">
                    <i class="bi bi-calendar-check me-2" style="color:var(--pillar-energy);"></i> Program Workout Harian
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="form-workout">
                    <input type="hidden" id="wp-id" name="id" value="">
                    <div class="mb-3">
                        <label class="form-label fw-semibold" style="font-size:.85rem;">Hari <span class="text-danger">*</span></label>
                        <select id="wp-day" name="day_of_week" required class="form-select" style="background:var(--bg-input);color:var(--text-primary);border-color:var(--border-color);">
                            <option value="senin">Senin</option>
                            <option value="selasa">Selasa</option>
                            <option value="rabu">Rabu</option>
                            <option value="kamis">Kamis</option>
                            <option value="jumat">Jumat</option>
                            <option value="sabtu">Sabtu</option>
                            <option value="minggu">Minggu</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold" style="font-size:.85rem;">Fokus Latihan <span class="text-danger">*</span></label>
                        <input type="text" id="wp-focus" name="focus_area" placeholder="e.g. Chest & Triceps / Leg Day" required class="form-control" style="background:var(--bg-input);color:var(--text-primary);border-color:var(--border-color);">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold" style="font-size:.85rem;">Target & Deskripsi Latihan</label>
                        <textarea id="wp-target" name="target_description" rows="3" placeholder="Bench press 4x8, Incline dumbbell press 3x10..." class="form-control" style="background:var(--bg-input);color:var(--text-primary);border-color:var(--border-color);"></textarea>
                    </div>
                </form>
            </div>
            <div class="modal-footer" style="border-top:1px solid var(--border-color);">
                <button type="button" class="btn btn-sm btn-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="button" class="btn btn-sm" onclick="submitWorkoutProgram()" style="background:var(--pillar-energy-gradient);color:#fff;border:none;font-weight:700;">Simpan Program</button>
            </div>
        </div>
    </div>
</div>

<!-- Modal: Tambah Log Energi -->
<div class="modal fade" id="modalAddEnergyLog" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content" style="background:var(--bg-card);border:1px solid var(--border-color);border-radius:var(--radius-lg);">
            <div class="modal-header" style="border-bottom:1px solid var(--border-color);">
                <h5 class="modal-title fw-bold" style="color:var(--text-primary);">
                    <i class="bi bi-lightning-charge-fill me-2" style="color:var(--pillar-energy);"></i> Tambah Log Energi
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="form-energy-log">
                    <div class="mb-3">
                        <label class="form-label fw-semibold" style="font-size:.85rem;">Jenis Log <span class="text-danger">*</span></label>
                        <select id="el-type" name="log_type" required class="form-select" onchange="toggleWorkoutSelect()" style="background:var(--bg-input);color:var(--text-primary);border-color:var(--border-color);">
                            <option value="gym">💪 Gym / Sesi Olahraga</option>
                            <option value="quality_time">💖 Quality Time / Rest & Recharge</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold" style="font-size:.85rem;">Judul Sesi <span class="text-danger">*</span></label>
                        <input type="text" id="el-title" name="title" placeholder="e.g. Sesi Gym Sore / Nonton Film Refreshing" required class="form-control" style="background:var(--bg-input);color:var(--text-primary);border-color:var(--border-color);">
                    </div>
                    <div class="mb-3" id="group-workout-prog">
                        <label class="form-label fw-semibold" style="font-size:.85rem;">Program Terkait (Opsional)</label>
                        <select id="el-prog" name="workout_program_id" class="form-select" style="background:var(--bg-input);color:var(--text-primary);border-color:var(--border-color);">
                            <option value="">— Tidak terikat program —</option>
                            <?php foreach ($workout_programs as $wp): ?>
                            <option value="<?php echo $wp->id; ?>"><?php echo ucfirst($wp->day_of_week) . ' — ' . htmlspecialchars($wp->focus_area); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="row g-3 mb-3">
                        <div class="col-4">
                            <label class="form-label fw-semibold" style="font-size:.85rem;">Durasi Jam <span class="text-danger">*</span></label>
                            <input type="number" id="el-duration" name="duration_hours" min="0.1" step="0.5" value="1.0" required class="form-control font-mono" style="background:var(--bg-input);color:var(--text-primary);border-color:var(--border-color);">
                        </div>
                        <div class="col-4">
                            <label class="form-label fw-semibold" style="font-size:.85rem;">Intensitas</label>
                            <select id="el-intensity" name="intensity" class="form-select font-mono" style="background:var(--bg-input);color:var(--text-primary);border-color:var(--border-color);">
                                <option value="low">Low</option>
                                <option value="medium" selected>Medium</option>
                                <option value="high">High</option>
                            </select>
                        </div>
                        <div class="col-4">
                            <label class="form-label fw-semibold" style="font-size:.85rem;">Tanggal <span class="text-danger">*</span></label>
                            <input type="date" id="el-date" name="log_date" value="<?php echo date('Y-m-d'); ?>" required class="form-control" style="background:var(--bg-input);color:var(--text-primary);border-color:var(--border-color);">
                        </div>
                    </div>
                </form>
            </div>
            <div class="modal-footer" style="border-top:1px solid var(--border-color);">
                <button type="button" class="btn btn-sm btn-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="button" class="btn btn-sm" onclick="submitEnergyLog()" style="background:var(--pillar-energy-gradient);color:#fff;border:none;font-weight:700;">Simpan Log Energi</button>
            </div>
        </div>
    </div>
</div>

<!-- Modal: Upload Foto Progress -->
<div class="modal fade" id="modalUploadPhoto" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content" style="background:var(--bg-card);border:1px solid var(--border-color);border-radius:var(--radius-lg);">
            <div class="modal-header" style="border-bottom:1px solid var(--border-color);">
                <h5 class="modal-title fw-bold" style="color:var(--text-primary);">
                    <i class="bi bi-camera-fill me-2" style="color:var(--pillar-energy);"></i> Upload Foto Progress
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="form-upload-photo" enctype="multipart/form-data">

                    <!-- Photo Preview Area -->
                    <div id="photo-preview-wrap" style="display:none;margin-bottom:1rem;text-align:center;">
                        <div style="position:relative;display:inline-block;max-width:100%;">
                            <img id="photo-preview-img"
                                 src="" alt="Preview Foto"
                                 style="max-width:100%;max-height:260px;border-radius:var(--radius-lg);object-fit:contain;
                                        border:2px solid var(--pillar-energy);box-shadow:0 4px 20px rgba(249,115,22,.25);">
                            <div style="margin-top:.5rem;font-size:.78rem;color:var(--text-muted);" id="photo-preview-info"></div>
                        </div>
                    </div>

                    <!-- Drop Zone / File Input -->
                    <div id="photo-drop-zone"
                         style="border:2px dashed var(--border-color);border-radius:var(--radius-lg);padding:1.5rem;text-align:center;
                                cursor:pointer;transition:border-color .2s;background:var(--bg-input);"
                         onclick="document.getElementById('up-file').click()"
                         ondragover="event.preventDefault();this.style.borderColor='var(--pillar-energy)';"
                         ondragleave="this.style.borderColor='var(--border-color)';"
                         ondrop="handlePhotoDrop(event)">
                        <div style="font-size:2rem;margin-bottom:.5rem;opacity:.6;">📷</div>
                        <div style="font-size:.85rem;color:var(--text-muted);">Klik atau <strong>drag & drop</strong> foto ke sini</div>
                        <div style="font-size:.75rem;color:var(--text-muted);margin-top:.25rem;">JPG, PNG, WEBP · Max 5MB</div>
                    </div>
                    <input type="file" id="up-file" name="photo" accept="image/jpeg,image/png,image/webp" required
                           class="d-none" onchange="previewPhoto(this)">

                    <div class="mt-3">
                        <label class="form-label fw-semibold" style="font-size:.85rem;">Tanggal Foto <span class="text-danger">*</span></label>
                        <input type="date" id="up-date" name="taken_at" value="<?php echo date('Y-m-d'); ?>" required class="form-control" style="background:var(--bg-input);color:var(--text-primary);border-color:var(--border-color);">
                    </div>
                    <div class="mt-3">
                        <label class="form-label fw-semibold" style="font-size:.85rem;">Catatan / Caption</label>
                        <input type="text" id="up-notes" name="notes" placeholder="e.g. Bulan ke-2 bulking" class="form-control" style="background:var(--bg-input);color:var(--text-primary);border-color:var(--border-color);">
                    </div>
                </form>
            </div>
            <div class="modal-footer" style="border-top:1px solid var(--border-color);">
                <button type="button" class="btn btn-sm btn-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="button" class="btn btn-sm" id="btn-upload-photo" onclick="submitUploadPhoto()"
                        style="background:var(--pillar-energy-gradient);color:#fff;border:none;font-weight:700;">
                    <i class="bi bi-upload me-1"></i>Upload Foto
                </button>
            </div>
        </div>
    </div>
</div>


<!-- ============================================================
     JAVASCRIPT: CHART.JS & AJAX HANDLERS
     ============================================================ -->
<script>
const baseUrl = document.querySelector('meta[name="base-url"]').getAttribute('content');

// ====== Tab pill active style management ======
document.querySelectorAll('#energyTabs .nav-link').forEach(btn => {
    btn.addEventListener('shown.bs.tab', () => {
        document.querySelectorAll('#energyTabs .nav-link').forEach(b => {
            b.style.background = 'var(--bg-input)';
            b.style.color = 'var(--text-primary)';
        });
        btn.style.background = 'var(--pillar-energy-gradient)';
        btn.style.color = '#fff';
    });
});
// Set initial active tab style
document.getElementById('tab-weight-btn').style.background = 'var(--pillar-energy-gradient)';
document.getElementById('tab-weight-btn').style.color = '#fff';

/* ── Render Dual-Axis Weight & Body Fat Chart (Chart.js) ── */
document.addEventListener('DOMContentLoaded', () => {
    const rawData = <?php echo json_encode($weight_logs); ?>;
    const ctx = document.getElementById('weightChart');

    if (ctx) {
        const labels = rawData.map(item => item.log_date);
        const weights = rawData.map(item => parseFloat(item.weight_kg));
        const bodyFats = rawData.map(item => item.body_fat_percent !== null ? parseFloat(item.body_fat_percent) : null);
        const targetWeight = <?php echo (float)$body_profile->target_weight_kg; ?>;
        const targetData = labels.map(() => targetWeight);

        new Chart(ctx.getContext('2d'), {
            type: 'line',
            data: {
                labels: labels.length > 0 ? labels : ['Hari Ini'],
                datasets: [
                    {
                        label: 'Berat Badan (kg)',
                        data: weights.length > 0 ? weights : [<?php echo (float)$summary['latest_weight_kg']; ?>],
                        borderColor: '#f97316',
                        backgroundColor: 'rgba(249, 115, 22, 0.15)',
                        fill: true,
                        tension: 0.3,
                        pointRadius: 5,
                        yAxisID: 'y',
                    },
                    {
                        label: 'Body Fat %',
                        data: bodyFats,
                        borderColor: '#3b82f6',
                        backgroundColor: 'transparent',
                        borderDash: [3, 3],
                        tension: 0.3,
                        pointRadius: 5,
                        pointStyle: 'rectRot',
                        yAxisID: 'y1',
                    },
                    {
                        label: 'Target Berat (kg)',
                        data: targetData.length > 0 ? targetData : [targetWeight],
                        borderColor: '#f59e0b',
                        borderDash: [5, 5],
                        fill: false,
                        pointRadius: 0,
                        yAxisID: 'y',
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { labels: { color: getComputedStyle(document.documentElement).getPropertyValue('--text-primary').trim() || '#f8fafc', font: { family: 'Outfit, sans-serif' } } },
                },
                scales: {
                    x: { ticks: { color: '#94a3b8', font: { family: 'JetBrains Mono, monospace', size: 10 } }, grid: { color: 'rgba(255,255,255,0.05)' } },
                    y: {
                        type: 'linear',
                        display: true,
                        position: 'left',
                        ticks: { color: '#f97316', font: { family: 'JetBrains Mono, monospace', size: 10 } },
                        grid: { color: 'rgba(255,255,255,0.05)' },
                        title: { display: true, text: 'Berat (kg)', color: '#f97316' }
                    },
                    y1: {
                        type: 'linear',
                        display: true,
                        position: 'right',
                        ticks: { color: '#3b82f6', font: { family: 'JetBrains Mono, monospace', size: 10 } },
                        grid: { drawOnChartArea: false },
                        title: { display: true, text: 'Body Fat %', color: '#3b82f6' }
                    }
                }
            }
        });
    }

    // ====== Recovery Trend Line Chart ======
    const recCtx = document.getElementById('chartRecoveryTrend');
    if (recCtx) {
        const recData = <?php echo json_encode(array_reverse($recent_recovery)); ?>;
        const recLabels = recData.map(r => r.log_date);
        const recScores = recData.map(r => parseInt(r.recovery_score));
        const sleepHours = recData.map(r => parseFloat(r.sleep_hours));

        new Chart(recCtx.getContext('2d'), {
            type: 'line',
            data: {
                labels: recLabels.length > 0 ? recLabels : ['Hari Ini'],
                datasets: [
                    {
                        label: 'Recovery Score (%)',
                        data: recScores.length > 0 ? recScores : [80],
                        borderColor: '#f97316',
                        backgroundColor: 'rgba(249,115,22,.15)',
                        fill: true,
                        tension: 0.3,
                        pointRadius: 4,
                        yAxisID: 'y',
                    },
                    {
                        label: 'Durasi Tidur (Jam)',
                        data: sleepHours.length > 0 ? sleepHours : [7.5],
                        borderColor: '#3b82f6',
                        borderDash: [3, 3],
                        tension: 0.3,
                        pointRadius: 4,
                        yAxisID: 'y1',
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { labels: { color: getComputedStyle(document.documentElement).getPropertyValue('--text-primary').trim() || '#f8fafc' } }
                },
                scales: {
                    x: { ticks: { color: '#94a3b8', font: { family: 'JetBrains Mono, monospace', size: 10 } }, grid: { color: 'rgba(255,255,255,0.05)' } },
                    y: {
                        type: 'linear', position: 'left', min: 0, max: 100,
                        ticks: { color: '#f97316', font: { family: 'JetBrains Mono, monospace', size: 10 } },
                        grid: { color: 'rgba(255,255,255,0.05)' }
                    },
                    y1: {
                        type: 'linear', position: 'right', min: 0, max: 12,
                        ticks: { color: '#3b82f6', font: { family: 'JetBrains Mono, monospace', size: 10 } },
                        grid: { drawOnChartArea: false }
                    }
                }
            }
        });
    }
});

/* ── Profile & Weight Handlers ── */
function submitProfile() {
    const data = {
        height_cm:               document.getElementById('ep-height').value,
        initial_weight_kg:       document.getElementById('ep-initial').value,
        target_weight_kg:        document.getElementById('ep-target').value,
        target_body_fat_percent: document.getElementById('ep-target-fat').value,
    };
    AthenaOS.formPost(`${baseUrl}energy/update_body_profile`, data, (res) => {
        if (res.status) { AthenaOS.toast(res.message, 'success'); setTimeout(() => location.reload(), 600); }
        else AthenaOS.toast(res.message || 'Gagal.', 'error');
    });
}

function submitWeightLog() {
    const data = {
        weight_kg:        document.getElementById('wl-weight').value,
        body_fat_percent: document.getElementById('wl-body-fat').value,
        log_date:         document.getElementById('wl-date').value,
        note:             document.getElementById('wl-note').value.trim(),
    };
    if (!data.weight_kg || !data.log_date) { AthenaOS.toast('Berat dan Tanggal wajib diisi.', 'warning'); return; }
    AthenaOS.formPost(`${baseUrl}energy/add_weight_log`, data, (res) => {
        if (res.status) { AthenaOS.toast(res.message, 'success'); setTimeout(() => location.reload(), 600); }
        else AthenaOS.toast(res.message || 'Gagal.', 'error');
    });
}

function confirmDeleteWeightLog(id, label) {
    AthenaOS.confirmDelete('Hapus Catatan Berat?', `Catatan ${label} akan dihapus.`, () => {
        AthenaOS.formPost(`${baseUrl}energy/delete_weight_log`, { id: id }, (res) => {
            if (res.status) { AthenaOS.toast(res.message, 'success'); setTimeout(() => location.reload(), 600); }
            else AthenaOS.toast(res.message || 'Gagal.', 'error');
        });
    });
}

/* ── Recovery Log Handler ── */
function submitRecoveryLog() {
    const data = {
        log_date:       document.getElementById('rec-date').value,
        sleep_hours:    document.getElementById('rec-sleep').value,
        sleep_quality:  document.getElementById('rec-sleep-quality').value,
        mood:           document.getElementById('rec-mood').value,
        recovery_score: document.getElementById('rec-score').value,
        notes:          document.getElementById('rec-notes').value.trim(),
    };

    if (!data.sleep_hours || data.sleep_hours < 0) {
        AthenaOS.toast('Durasi tidur wajib diisi.', 'warning');
        return;
    }

    AthenaOS.formPost(`${baseUrl}energy/save_recovery_log`, data, (res) => {
        if (res.status) { AthenaOS.toast(res.message, 'success'); setTimeout(() => location.reload(), 600); }
        else AthenaOS.toast(res.message || 'Gagal menyimpan.', 'error');
    });
}

/* ── Workout Program Handlers ── */
function openEditWorkout(prog) {
    document.getElementById('wp-id').value     = prog.id;
    document.getElementById('wp-day').value    = prog.day_of_week;
    document.getElementById('wp-focus').value  = prog.focus_area;
    document.getElementById('wp-target').value = prog.target_description || '';
    document.getElementById('modalWorkoutTitle').innerHTML = '<i class="bi bi-pencil-square me-2" style="color:var(--pillar-energy);"></i> Edit Program Latihan';
    new bootstrap.Modal(document.getElementById('modalSaveWorkout')).show();
}

function submitWorkoutProgram() {
    const data = {
        id:                 document.getElementById('wp-id').value,
        day_of_week:        document.getElementById('wp-day').value,
        focus_area:         document.getElementById('wp-focus').value.trim(),
        target_description: document.getElementById('wp-target').value.trim(),
        is_active:          1,
    };
    if (!data.focus_area) { AthenaOS.toast('Fokus latihan wajib diisi.', 'warning'); return; }
    AthenaOS.formPost(`${baseUrl}energy/save_workout_program`, data, (res) => {
        if (res.status) { AthenaOS.toast(res.message, 'success'); setTimeout(() => location.reload(), 600); }
        else AthenaOS.toast(res.message || 'Gagal.', 'error');
    });
}

function confirmDeleteWorkoutProgram(id, dayName) {
    AthenaOS.confirmDelete(
        `Safe Delete Program ${dayName}?`,
        'Program akan dihapus. Log energi historis TETAP AMAN (workout_program_id → NULL).',
        () => {
            AthenaOS.formPost(`${baseUrl}energy/delete_workout_program`, { id: id }, (res) => {
                if (res.status) { AthenaOS.toast(res.message, 'success'); setTimeout(() => location.reload(), 600); }
                else AthenaOS.toast(res.message || 'Gagal.', 'error');
            });
        }
    );
}

/* ── Energy Log Handlers ── */
function toggleWorkoutSelect() {
    const type = document.getElementById('el-type').value;
    document.getElementById('group-workout-prog').style.display = (type === 'gym') ? 'block' : 'none';
}

function submitEnergyLog() {
    const data = {
        title:              document.getElementById('el-title').value.trim(),
        log_type:           document.getElementById('el-type').value,
        workout_program_id: document.getElementById('el-prog').value,
        duration_hours:     document.getElementById('el-duration').value,
        intensity:          document.getElementById('el-intensity').value,
        log_date:           document.getElementById('el-date').value,
    };
    if (!data.title || !data.log_date || !data.duration_hours) {
        AthenaOS.toast('Judul, Tanggal, dan Durasi wajib diisi.', 'warning'); return;
    }
    AthenaOS.formPost(`${baseUrl}energy/add_energy_log`, data, (res) => {
        if (res.status) { AthenaOS.toast(res.message, 'success'); setTimeout(() => location.reload(), 600); }
        else AthenaOS.toast(res.message || 'Gagal.', 'error');
    });
}

function confirmDeleteEnergyLog(id, title) {
    AthenaOS.confirmDelete('Hapus Log Energi?', `"${title}" akan dihapus.`, () => {
        AthenaOS.formPost(`${baseUrl}energy/delete_energy_log`, { id: id }, (res) => {
            if (res.status) { AthenaOS.toast(res.message, 'success'); setTimeout(() => location.reload(), 600); }
            else AthenaOS.toast(res.message || 'Gagal.', 'error');
        });
    });
}

/* ============================================================
   WORKOUT CALENDAR: AJAX Dynamic Month Navigation
   ============================================================ */
let calCurrentMonth = parseInt(document.getElementById('cal-grid-wrapper')?.dataset.month || new Date().getMonth() + 1);
let calCurrentYear  = parseInt(document.getElementById('cal-grid-wrapper')?.dataset.year  || new Date().getFullYear());
const calToday      = document.getElementById('cal-grid-wrapper')?.dataset.today || '';
const MONTH_NAMES   = ['', 'January','February','March','April','May','June','July','August','September','October','November','December'];
const MONTH_NAMES_ID = ['', 'Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'];

function calNavigate(delta) {
    calCurrentMonth += delta;
    if (calCurrentMonth > 12) { calCurrentMonth = 1; calCurrentYear++; }
    if (calCurrentMonth < 1)  { calCurrentMonth = 12; calCurrentYear--; }
    calFetchAndRender(calCurrentMonth, calCurrentYear);
}

function calGoToday() {
    const now = new Date();
    calCurrentMonth = now.getMonth() + 1;
    calCurrentYear  = now.getFullYear();
    calFetchAndRender(calCurrentMonth, calCurrentYear);
}

function calFetchAndRender(month, year) {
    const grid    = document.getElementById('cal-day-grid');
    const loading = document.getElementById('cal-loading');
    const title   = document.getElementById('cal-title');

    if (!grid) return;
    loading.style.display = 'block';
    grid.style.opacity = '0.3';

    AthenaOS.formPost(`${baseUrl}energy/get_calendar_data`, { month: month, year: year }, (res) => {
        loading.style.display = 'none';
        grid.style.opacity = '1';

        if (!res.status || !res.calendar) {
            AthenaOS.toast('Gagal memuat kalender.', 'error');
            return;
        }

        const cal = res.calendar;
        title.innerHTML = `📅 Kalender Latihan (${MONTH_NAMES_ID[cal.month]} ${cal.year})`;

        // Calculate first-day padding (1=Mon, 7=Sun — same as PHP date('N'))
        const firstDate = new Date(cal.year, cal.month - 1, 1);
        let firstDay = firstDate.getDay(); // 0=Sun, 1=Mon...
        firstDay = (firstDay === 0) ? 7 : firstDay; // convert to ISO: Mon=1, Sun=7

        let html = '';
        for (let p = 1; p < firstDay; p++) {
            html += `<div class="col" style="min-height:90px;opacity:.2;"><div class="p-2 rounded h-100" style="background:var(--bg-input);"></div></div>`;
        }

        cal.calendar_days.forEach(cd => {
            const isToday = cd.date === calToday;
            const borderStyle = isToday
                ? 'border:2px solid var(--pillar-energy);'
                : 'border:1px solid var(--border-color);';
            const dayColor = isToday ? 'var(--pillar-energy)' : 'var(--text-primary)';

            let scheduledHtml = '';
            if (cd.scheduled) {
                const focusShort = cd.scheduled.focus_area.substring(0, 8);
                scheduledHtml = `<span style="font-size:.65rem;color:var(--text-muted);text-transform:uppercase;" title="${cd.scheduled.focus_area}">${focusShort}..</span>`;
            }

            let logsHtml = '';
            if (cd.has_gym) logsHtml += `<div class="badge w-100 text-truncate mb-1" style="background:rgba(249,115,22,.2);color:#f97316;font-size:.68rem;padding:.2rem;">💪 Gym Logged</div>`;
            if (cd.has_qt)  logsHtml += `<div class="badge w-100 text-truncate" style="background:rgba(236,72,153,.2);color:#ec4899;font-size:.68rem;padding:.2rem;">💖 Rest</div>`;
            if (!cd.has_gym && !cd.has_qt && cd.scheduled) {
                logsHtml += `<div style="font-size:.65rem;color:var(--text-muted);font-style:italic;">Jadwal: ${cd.scheduled.focus_area}</div>`;
            }

            html += `
                <div class="col" style="min-height:90px;">
                    <div class="p-2 rounded h-100 d-flex flex-column justify-content-between" style="background:var(--bg-input);${borderStyle}">
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="font-mono fw-bold" style="font-size:.82rem;color:${dayColor};">${cd.day}</span>
                            ${scheduledHtml}
                        </div>
                        <div class="mt-1">${logsHtml}</div>
                    </div>
                </div>`;
        });

        grid.innerHTML = html;
    });
}

/* ============================================================
   PHOTO UPLOAD: Preview & Drag-and-Drop
   ============================================================ */
function previewPhoto(input) {
    const file = input.files[0];
    if (!file) return;

    const reader = new FileReader();
    reader.onload = (e) => {
        const img  = document.getElementById('photo-preview-img');
        const wrap = document.getElementById('photo-preview-wrap');
        const info = document.getElementById('photo-preview-info');
        const zone = document.getElementById('photo-drop-zone');

        img.src  = e.target.result;
        info.textContent = `${file.name} · ${(file.size / 1024 / 1024).toFixed(2)} MB`;
        wrap.style.display = 'block';
        zone.style.display = 'none';
    };
    reader.readAsDataURL(file);
}

function handlePhotoDrop(event) {
    event.preventDefault();
    const zone = document.getElementById('photo-drop-zone');
    zone.style.borderColor = 'var(--border-color)';
    const files = event.dataTransfer.files;
    if (files.length > 0) {
        const input = document.getElementById('up-file');
        // Assign via DataTransfer
        const dt = new DataTransfer();
        dt.items.add(files[0]);
        input.files = dt.files;
        previewPhoto(input);
    }
}

// Reset modal when closed
document.getElementById('modalUploadPhoto').addEventListener('hidden.bs.modal', () => {
    document.getElementById('photo-preview-wrap').style.display = 'none';
    document.getElementById('photo-drop-zone').style.display = 'block';
    document.getElementById('photo-preview-img').src = '';
    document.getElementById('form-upload-photo').reset();
});

/* ── Photo Upload & Delete Handlers ── */
function submitUploadPhoto() {
    const form     = document.getElementById('form-upload-photo');
    const file     = document.getElementById('up-file').files[0];
    const btn      = document.getElementById('btn-upload-photo');

    if (!file) {
        AthenaOS.toast('Pilih file foto terlebih dahulu.', 'warning'); return;
    }

    // Client-side size check (5MB)
    if (file.size > 5 * 1024 * 1024) {
        AthenaOS.toast('Ukuran file maksimal 5MB.', 'warning'); return;
    }

    btn.disabled = true;
    btn.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span>Mengupload...';

    const formData = new FormData(form);

    fetch(`${baseUrl}energy/upload_photo`, {
        method: 'POST',
        headers: { 'X-Requested-With': 'XMLHttpRequest' },
        body: formData,
    })
    .then(res => res.json())
    .then(res => {
        btn.disabled = false;
        btn.innerHTML = '<i class="bi bi-upload me-1"></i>Upload Foto';

        if (res.status) {
            AthenaOS.toast(res.message, 'success');
            // Inject the preview image into the gallery grid before reload
            const galleryRow = document.querySelector('#pane-gallery .row.g-3');
            const previewSrc = document.getElementById('photo-preview-img').src;
            const captionTxt = document.getElementById('up-notes').value.trim();
            const dateTxt    = document.getElementById('up-date').value;
            if (galleryRow && previewSrc) {
                const card = document.createElement('div');
                card.className = 'col-6 col-md-4 col-lg-3';
                const today = new Date(dateTxt);
                const dateStr = today.toLocaleDateString('id-ID', { day: '2-digit', month: 'short', year: 'numeric' });
                card.innerHTML = `
                    <div class="p-2" style="background:var(--bg-input);border:1px solid var(--pillar-energy);border-radius:var(--radius-lg);overflow:hidden;animation:fadeIn .4s ease;">
                        <div style="position:relative;width:100%;height:180px;border-radius:var(--radius-md);overflow:hidden;background:#000;">
                            <img src="${previewSrc}" alt="Foto Baru"
                                 style="width:100%;height:100%;object-fit:cover;">
                            <div style="position:absolute;top:.4rem;right:.4rem;background:var(--pillar-energy);color:#fff;font-size:.65rem;padding:.15rem .4rem;border-radius:6px;font-weight:700;">✨ Baru</div>
                        </div>
                        <div class="d-flex align-items-center justify-content-between mt-2 px-1">
                            <div>
                                <div class="font-mono" style="font-size:.75rem;color:var(--text-muted);">${dateStr}</div>
                                ${captionTxt ? `<div style="font-size:.78rem;color:var(--text-primary);">${captionTxt}</div>` : ''}
                            </div>
                        </div>
                    </div>`;
                galleryRow.insertBefore(card, galleryRow.firstChild);
            }
            // Close modal and trigger tab switch to Gallery to show the preview
            bootstrap.Modal.getInstance(document.getElementById('modalUploadPhoto'))?.hide();
            const galleryTabBtn = document.getElementById('tab-gallery-btn');
            if (galleryTabBtn) {
                setTimeout(() => {
                    galleryTabBtn.click();
                    // Reload after 2s to get real server URL
                    setTimeout(() => location.reload(), 2000);
                }, 300);
            } else {
                setTimeout(() => location.reload(), 900);
            }
        } else {
            AthenaOS.toast(res.message || 'Gagal upload.', 'error');
        }
    })
    .catch(() => {
        btn.disabled = false;
        btn.innerHTML = '<i class="bi bi-upload me-1"></i>Upload Foto';
        AthenaOS.toast('Terjadi kesalahan jaringan.', 'error');
    });
}

function previewProgressPhoto(imgUrl, dateStr, notes) {
    document.getElementById('previewPhotoImage').src = imgUrl;
    document.getElementById('previewPhotoDate').innerText = dateStr ? 'Tanggal Ambil: ' + dateStr : '';
    document.getElementById('previewPhotoCaption').innerText = notes || '';
    const modal = new bootstrap.Modal(document.getElementById('modalPreviewPhoto'));
    modal.show();
}
function confirmDeletePhoto(id) {
    AthenaOS.confirmDelete('Hapus Foto Progress?', 'Foto akan dihapus dari penyimpanan.', () => {
        AthenaOS.formPost(`${baseUrl}energy/delete_photo`, { id: id }, (res) => {
            if (res.status) { AthenaOS.toast(res.message, 'success'); setTimeout(() => location.reload(), 600); }
            else AthenaOS.toast(res.message || 'Gagal.', 'error');
        });
    });
}
</script>

<!-- Modal Preview Foto Progress (Full Size / Lightbox) -->
<div class="modal fade" id="modalPreviewPhoto" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content" style="background:var(--bg-surface);border:1px solid var(--border-color);border-radius:var(--radius-xl);overflow:hidden;box-shadow:0 20px 40px rgba(0,0,0,.4);">
            <div class="modal-header border-0 pb-1" style="background:var(--bg-surface);">
                <div>
                    <h5 class="modal-title fw-bold" style="color:var(--text-primary);font-family:var(--font-display);">
                        <i class="bi bi-eye-fill me-2" style="color:var(--pillar-energy);"></i>Preview Foto Progress
                    </h5>
                    <div id="previewPhotoDate" class="font-mono text-muted" style="font-size:.8rem;"></div>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body text-center p-3">
                <div style="max-height:75vh;width:100%;display:flex;align-items:center;justify-content:center;background:#050811;border-radius:var(--radius-lg);overflow:hidden;padding:12px;border:1px solid var(--border-color);">
                    <img id="previewPhotoImage" src="" alt="Preview Foto Progress" 
                         style="max-width:100%;max-height:70vh;width:auto;height:auto;object-fit:contain;border-radius:var(--radius-md);box-shadow:0 8px 20px rgba(0,0,0,.5);">
                </div>
                <div id="previewPhotoCaption" class="mt-3 text-center fw-medium" style="color:var(--text-primary);font-size:.9rem;"></div>
            </div>
            <div class="modal-footer border-0 pt-0">
                <button type="button" class="btn btn-sm btn-secondary font-mono px-3" data-bs-dismiss="modal" style="border-radius:var(--radius-md);">Tutup</button>
            </div>
        </div>
    </div>
</div>
