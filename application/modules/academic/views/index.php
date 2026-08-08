<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<!-- ============================================================
     PILAR AKADEMIK — KRS, Matkul, Tasks, Proyeksi IPK & CPL Tracking
     AetherOS v2.0 (V2 Academic Engine)
     ============================================================ -->

<!-- Page Header -->
<div class="d-flex align-items-center justify-content-between mb-4 flex-wrap gap-2">
    <div>
        <h2 style="font-family:var(--font-display);font-weight:800;font-size:1.8rem;margin:0;color:var(--text-primary);letter-spacing:-0.02em;">
            📘 Pilar Akademik
        </h2>
        <p style="color:var(--text-muted);margin:.35rem 0 0;font-size:.9rem;">
            Kelola KRS 8 Semester, Proyeksi IPK/IPS, Countdown UTS/UAS, Tugas, dan Capaian CPL KK1.
        </p>
    </div>
    <div class="d-flex gap-2 flex-wrap">
        <button class="btn btn-sm d-flex align-items-center gap-1"
                data-bs-toggle="modal" data-bs-target="#modalExamDates"
                style="background:var(--bg-input);border:1px solid var(--border-color);color:var(--text-primary);font-weight:600;">
            <i class="bi bi-calendar-event"></i> Atur Tanggal Ujian
        </button>
        <button class="btn btn-sm d-flex align-items-center gap-1"
                data-bs-toggle="modal" data-bs-target="#modalAddCourse"
                id="btn-open-add-course"
                style="background:var(--pillar-academic-gradient);color:#fff;border:none;font-weight:700;padding:.45rem 1rem;border-radius:var(--radius-md);box-shadow:0 4px 14px var(--pillar-academic-glow);">
            <i class="bi bi-plus-lg"></i> Tambah Matkul
        </button>
        <button class="btn btn-sm btn-quick-capture d-flex align-items-center gap-1"
                data-bs-toggle="modal" data-bs-target="#modalAddTask"
                id="btn-open-add-task">
            <i class="bi bi-journal-plus"></i> Tambah Tugas
        </button>
    </div>
</div>

<!-- ============================================================
     OVERVIEW STAT CARDS (WITH IPK PROJECTION & EXAM COUNTDOWN)
     ============================================================ -->
<div class="row g-3 mb-4">

    <!-- IPK Kumulatif & Proyeksi -->
    <div class="col-6 col-lg-3">
        <div class="athena-card h-100" style="border-left:4px solid var(--pillar-academic);">
            <div class="d-flex align-items-center justify-content-between mb-2">
                <span style="font-size:.76rem;font-weight:700;color:var(--text-muted);text-transform:uppercase;letter-spacing:.5px;">IPK Kumulatif</span>
                <span class="icon-badge icon-badge-academic"><i class="bi bi-mortarboard-fill"></i></span>
            </div>
            <div class="stat-number-gradient stat-number-academic" style="font-size:2rem;">
                <?php echo number_format($gpa_summary['cumulative_gpa'], 2); ?>
            </div>
            <div class="mt-2 pt-2" style="border-top:1px dashed var(--border-color);font-size:.78rem;">
                <div class="d-flex justify-content-between">
                    <span style="color:var(--text-muted);">Proyeksi IPK:</span>
                    <strong style="color:var(--accent-gold);font-family:var(--font-mono);"><?php echo number_format($gpa_summary['projected_gpa'], 2); ?></strong>
                </div>
                <div class="d-flex justify-content-between mt-1">
                    <span style="color:var(--text-muted);">Target: <strong><?php echo $gpa_summary['target_gpa']; ?></strong></span>
                    <span class="badge" style="background:var(--pillar-academic-soft);color:var(--pillar-academic);font-size:.68rem;">
                        <?php echo ($gpa_summary['cumulative_gpa'] >= $gpa_summary['target_gpa']) ? '🎯 On Target' : 'In Progress'; ?>
                    </span>
                </div>
            </div>
        </div>
    </div>

    <!-- Progress SKS Breakdown -->
    <div class="col-6 col-lg-3">
        <div class="athena-card h-100">
            <div class="d-flex align-items-center justify-content-between mb-2">
                <span style="font-size:.76rem;font-weight:700;color:var(--text-muted);text-transform:uppercase;letter-spacing:.5px;">Progress SKS</span>
                <span class="icon-badge icon-badge-academic"><i class="bi bi-book-half"></i></span>
            </div>
            <div class="stat-number-gradient" style="font-size:2rem;">
                <?php echo $gpa_summary['completed_sks'] + $gpa_summary['active_sks']; ?>
                <span style="font-size:1rem;color:var(--text-muted);">/ 144 SKS</span>
            </div>
            <div class="progress mt-2 mb-2" style="height:6px;background:var(--bg-input);">
                <?php $pct_sks = round((($gpa_summary['completed_sks'] + $gpa_summary['active_sks']) / 144) * 100); ?>
                <div class="progress-bar" style="width:<?php echo min(100, $pct_sks); ?>%;background:var(--pillar-academic-gradient);"></div>
            </div>
            <div class="d-flex justify-content-between" style="font-size:.72rem;color:var(--text-muted);">
                <span>Lulus: <strong><?php echo $gpa_summary['completed_sks']; ?></strong></span>
                <span>Aktif: <strong style="color:var(--accent-gold);"><?php echo $gpa_summary['active_sks']; ?></strong></span>
                <span>Rencana: <strong><?php echo $gpa_summary['planned_sks']; ?></strong></span>
            </div>
        </div>
    </div>

    <!-- Countdown UTS / UAS Widget -->
    <div class="col-6 col-lg-3">
        <div class="athena-card h-100" style="border-left:4px solid var(--accent-gold);">
            <div class="d-flex align-items-center justify-content-between mb-2">
                <span style="font-size:.76rem;font-weight:700;color:var(--text-muted);text-transform:uppercase;letter-spacing:.5px;">Ujian Sem <?php echo $exam_countdown['semester_number']; ?></span>
                <span class="icon-badge icon-badge-compass"><i class="bi bi-alarm-fill"></i></span>
            </div>
            <div class="d-flex flex-column gap-1 mt-1">
                <div class="d-flex justify-content-between align-items-center p-1 rounded" style="background:var(--bg-input);">
                    <span style="font-size:.78rem;font-weight:600;color:var(--text-primary);">UTS:</span>
                    <?php if ($exam_countdown['uts_days'] !== null): ?>
                        <span class="badge" style="background:<?php echo $exam_countdown['uts_days'] <= 14 && $exam_countdown['uts_days'] >= 0 ? '#e74c3c22' : 'var(--accent-gold-soft)'; ?>;color:<?php echo $exam_countdown['uts_days'] <= 14 && $exam_countdown['uts_days'] >= 0 ? '#e74c3c' : 'var(--accent-gold)'; ?>;font-family:var(--font-mono);font-size:.78rem;">
                            <?php echo $exam_countdown['uts_days'] > 0 ? "H-{$exam_countdown['uts_days']}" : ($exam_countdown['uts_days'] == 0 ? "Hari Ini" : "Selesai"); ?>
                        </span>
                    <?php else: ?>
                        <span style="font-size:.75rem;color:var(--text-muted);">Belum diset</span>
                    <?php endif; ?>
                </div>
                <div class="d-flex justify-content-between align-items-center p-1 rounded" style="background:var(--bg-input);">
                    <span style="font-size:.78rem;font-weight:600;color:var(--text-primary);">UAS:</span>
                    <?php if ($exam_countdown['uas_days'] !== null): ?>
                        <span class="badge" style="background:<?php echo $exam_countdown['uas_days'] <= 14 && $exam_countdown['uas_days'] >= 0 ? '#e74c3c22' : 'var(--pillar-academic-soft)'; ?>;color:<?php echo $exam_countdown['uas_days'] <= 14 && $exam_countdown['uas_days'] >= 0 ? '#e74c3c' : 'var(--pillar-academic)'; ?>;font-family:var(--font-mono);font-size:.78rem;">
                            <?php echo $exam_countdown['uas_days'] > 0 ? "H-{$exam_countdown['uas_days']}" : ($exam_countdown['uas_days'] == 0 ? "Hari Ini" : "Selesai"); ?>
                        </span>
                    <?php else: ?>
                        <span style="font-size:.75rem;color:var(--text-muted);">Belum diset</span>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <!-- CPL KK1 -->
    <div class="col-6 col-lg-3">
        <div class="athena-card h-100">
            <div class="d-flex align-items-center justify-content-between mb-2">
                <span style="font-size:.76rem;font-weight:700;color:var(--text-muted);text-transform:uppercase;letter-spacing:.5px;">CPL KK1</span>
                <button class="btn btn-link p-0" data-bs-toggle="modal" data-bs-target="#modalCPL" title="Edit CPL">
                    <span class="icon-badge icon-badge-compass" style="width:28px;height:28px;font-size:.8rem;"><i class="bi bi-pencil-fill"></i></span>
                </button>
            </div>
            <div class="stat-number-gradient" style="color:var(--accent-gold);font-size:2rem;">
                <?php echo $cpl ? number_format($cpl->current_score, 2) . '%' : '0%'; ?>
            </div>
            <div class="d-flex justify-content-between mt-2" style="font-size:.78rem;color:var(--text-muted);">
                <span>Target: <strong><?php echo $cpl ? $cpl->target_score . '%' : '85%'; ?></strong></span>
                <span style="color:var(--accent-gold);font-weight:600;"><?php echo $cpl ? htmlspecialchars($cpl->cpl_code) : 'KK1'; ?></span>
            </div>
        </div>
    </div>

</div>

<!-- ============================================================
     TABS: KRS | TUGAS | CPL & REMINDER
     ============================================================ -->
<ul class="nav nav-pills mb-4 gap-1" id="acTabs" role="tablist" style="border-bottom:1px solid var(--border-color);padding-bottom:.75rem;">
    <li class="nav-item"><button class="nav-link active fw-bold" data-bs-toggle="tab" data-bs-target="#tab-krs"><i class="bi bi-journal-bookmark-fill me-1"></i>KRS & Semester (1–8)</button></li>
    <li class="nav-item"><button class="nav-link fw-bold" data-bs-toggle="tab" data-bs-target="#tab-tasks"><i class="bi bi-list-task me-1"></i>Tugas Akademik (<?php echo count($tasks); ?>)</button></li>
    <li class="nav-item"><button class="nav-link fw-bold" data-bs-toggle="tab" data-bs-target="#tab-cpl"><i class="bi bi-diagram-3-fill me-1"></i>CPL & Reminder Akademik</button></li>
</ul>

<div class="tab-content">

    <!-- ─── TAB 1: KRS PER SEMESTER ─── -->
    <div class="tab-pane fade show active" id="tab-krs">
        <div class="row g-4">
            <?php foreach ($semesters as $sem): ?>
            <div class="col-md-6">
                <div class="athena-card">

                    <!-- Semester Header -->
                    <div class="d-flex align-items-center justify-content-between mb-3 pb-2" style="border-bottom:1px solid var(--border-color);">
                        <div>
                            <h5 style="margin:0;font-family:var(--font-display);font-weight:800;font-size:1rem;color:var(--text-primary);">
                                <?php echo htmlspecialchars($sem->name); ?>
                            </h5>
                            <span style="font-size:.75rem;">
                                Status:
                                <strong style="color:<?php
                                    echo match($sem->status) {
                                        'active'    => 'var(--accent-gold)',
                                        'completed' => 'var(--pillar-career)',
                                        default     => 'var(--text-muted)',
                                    };
                                ?>;"><?php echo strtoupper($sem->status); ?></strong>
                            </span>
                        </div>
                        <div class="text-end">
                            <?php if ($sem->ips !== null): ?>
                            <div class="font-mono fw-bold" style="font-size:1.05rem;color:var(--pillar-academic);">IPS <?php echo number_format($sem->ips, 2); ?></div>
                            <?php elseif ($sem->projected_ips !== null): ?>
                            <div class="font-mono fw-bold" style="font-size:.9rem;color:var(--accent-gold);" title="Proyeksi IPS berbasis target grade">Proj IPS <?php echo number_format($sem->projected_ips, 2); ?></div>
                            <?php else: ?>
                            <div style="font-size:.8rem;color:var(--text-muted);">IPS —</div>
                            <?php endif; ?>
                            <div style="font-size:.75rem;color:var(--text-muted);">
                                SKS Bernilai: <?php echo $sem->graded_sks; ?>/<?php echo $sem->total_sks; ?>
                            </div>
                        </div>
                    </div>

                    <!-- Courses Table -->
                    <?php if (!empty($sem->courses)): ?>
                    <div class="table-responsive">
                        <table class="table table-sm align-middle mb-0" style="color:var(--text-primary);font-size:.83rem;">
                            <thead>
                                <tr style="color:var(--text-muted);font-size:.72rem;text-transform:uppercase;">
                                    <th>Kode</th>
                                    <th>Mata Kuliah</th>
                                    <th class="text-center">SKS</th>
                                    <th class="text-center">Nilai</th>
                                    <th class="text-center">Target</th>
                                    <th class="text-end">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($sem->courses as $c): ?>
                                <tr>
                                    <td class="font-mono fw-bold" style="color:var(--pillar-academic);"><?php echo htmlspecialchars($c->course_code); ?></td>
                                    <td>
                                        <div class="fw-semibold"><?php echo htmlspecialchars($c->course_name); ?></div>
                                        <?php if ($c->lecturer): ?><div style="font-size:.72rem;color:var(--text-muted);"><?php echo htmlspecialchars($c->lecturer); ?></div><?php endif; ?>
                                    </td>
                                    <td class="text-center font-mono"><?php echo $c->sks; ?></td>
                                    <td class="text-center">
                                        <?php if ($c->final_grade): ?>
                                            <span class="badge font-mono" style="background:var(--pillar-academic-soft);color:var(--pillar-academic);border:1px solid var(--pillar-academic);"><?php echo htmlspecialchars($c->final_grade); ?></span>
                                        <?php else: ?>
                                            <span style="color:var(--text-muted);">&mdash;</span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="text-center">
                                        <span class="badge bg-secondary-subtle text-secondary border border-secondary font-mono" style="font-size:.7rem;"><?php echo htmlspecialchars($c->target_grade); ?></span>
                                    </td>
                                    <td class="text-end">
                                        <button class="btn btn-sm p-0 me-2" style="color:var(--text-muted);"
                                                onclick='openEditCourse(<?php echo json_encode($c); ?>)'
                                                title="Edit Matkul">
                                            <i class="bi bi-pencil-square"></i>
                                        </button>
                                        <button class="btn btn-sm p-0" style="color:var(--pillar-energy);"
                                                onclick="confirmDeleteCourse(<?php echo $c->id; ?>, '<?php echo addslashes($c->course_name); ?>')"
                                                title="Safe Delete">
                                            <i class="bi bi-trash-fill"></i>
                                        </button>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                    <?php else: ?>
                    <div class="text-center py-3" style="color:var(--text-muted);font-size:.85rem;">
                        <em>Belum ada matkul di semester ini.</em>
                        <br><button class="btn btn-sm mt-2" data-bs-toggle="modal" data-bs-target="#modalAddCourse"
                                    style="background:var(--pillar-academic-soft);color:var(--pillar-academic);font-size:.78rem;"
                                    onclick="preselectSemester(<?php echo $sem->id; ?>)">
                            <i class="bi bi-plus"></i> Tambah Matkul
                        </button>
                    </div>
                    <?php endif; ?>

                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>

    <!-- ─── TAB 2: TUGAS AKADEMIK ─── -->
    <div class="tab-pane fade" id="tab-tasks">
        <div class="athena-card">
            <div class="d-flex align-items-center justify-content-between mb-4">
                <div>
                    <h5 style="margin:0;font-family:var(--font-display);font-weight:700;color:var(--text-primary);">Daftar Tugas & Assignment Akademik</h5>
                    <p style="color:var(--text-muted);font-size:.82rem;margin:.2rem 0 0;">Setiap tugas yang diselesaikan menyumbang jam durasi ke Alignment Index.</p>
                </div>
                <button class="btn btn-sm btn-quick-capture" data-bs-toggle="modal" data-bs-target="#modalAddTask">
                    <i class="bi bi-plus-lg"></i> Tambah Tugas
                </button>
            </div>

            <?php if (!empty($tasks)): ?>
            <div class="table-responsive" style="min-height:260px; overflow:visible;">
                <table class="table align-middle" style="color:var(--text-primary);font-size:.875rem;">
                    <thead>
                        <tr style="color:var(--text-muted);font-size:.73rem;text-transform:uppercase;">
                            <th>Judul Tugas</th>
                            <th>Matkul</th>
                            <th>Deadline</th>
                            <th>Durasi Est.</th>
                            <th class="text-center">Status</th>
                            <th class="text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($tasks as $t): ?>
                        <tr>
                            <td class="fw-semibold">
                                <div class="<?php echo ($t->status === 'done') ? 'text-decoration-line-through text-muted' : ''; ?>">
                                    <?php echo htmlspecialchars($t->title); ?>
                                </div>
                            </td>
                            <td style="font-size:.8rem;">
                                <?php if ($t->course_name): ?>
                                    <span class="badge font-mono" style="background:var(--pillar-academic-soft);color:var(--pillar-academic);">
                                        <?php echo htmlspecialchars($t->course_code); ?>
                                    </span>
                                    <span style="color:var(--text-muted);"><?php echo htmlspecialchars($t->course_name); ?></span>
                                <?php else: ?>
                                    <span style="color:var(--text-muted);">&mdash;</span>
                                <?php endif; ?>
                            </td>
                            <td class="font-mono" style="font-size:.82rem;color:var(--text-muted);">
                                <?php echo date('d M Y', strtotime($t->due_date)); ?>
                            </td>
                            <td class="font-mono" style="font-size:.82rem;">
                                <span class="badge" style="background:rgba(245,158,11,.12);color:var(--accent-gold);border:1px solid rgba(245,158,11,.3);">
                                    <?php echo number_format($t->duration_hours, 1); ?> jam
                                </span>
                            </td>
                            <td class="text-center">
                                <div class="dropdown d-inline-block">
                                    <button class="btn btn-sm font-mono fw-bold px-2.5 py-1 d-inline-flex align-items-center gap-1.5" type="button" 
                                            id="statusBtn_<?php echo $t->id; ?>"
                                            data-bs-toggle="dropdown" 
                                            data-bs-boundary="viewport"
                                            aria-expanded="false"
                                            style="font-size:.72rem; border-radius:var(--radius-md); transition:all .2s; cursor:pointer; <?php
                                                if ($t->status === 'done') {
                                                    echo 'background:rgba(16,185,129,.15); color:#10b981; border:1px solid rgba(16,185,129,.35);';
                                                } elseif ($t->status === 'doing') {
                                                    echo 'background:rgba(245,158,11,.15); color:#f59e0b; border:1px solid rgba(245,158,11,.35);';
                                                } else {
                                                    echo 'background:rgba(148,163,184,.15); color:#94a3b8; border:1px solid rgba(148,163,184,.35);';
                                                }
                                            ?>">
                                        <span><?php echo strtoupper($t->status); ?></span>
                                        <i class="bi bi-chevron-down" style="font-size:.65rem; opacity:.75;"></i>
                                    </button>
                                    <ul class="dropdown-menu dropdown-menu-end status-dropdown-menu" aria-labelledby="statusBtn_<?php echo $t->id; ?>">
                                        <li>
                                            <a class="dropdown-item status-dropdown-item d-flex align-items-center gap-2" 
                                               href="javascript:void(0)" 
                                               onclick="updateTaskStatus(<?php echo $t->id; ?>, 'todo')">
                                                <span style="width:8px;height:8px;border-radius:50%;background:#94a3b8;display:inline-block;flex-shrink:0;"></span>
                                                <span>TODO</span>
                                            </a>
                                        </li>
                                        <li>
                                            <a class="dropdown-item status-dropdown-item d-flex align-items-center gap-2" 
                                               href="javascript:void(0)" 
                                               onclick="updateTaskStatus(<?php echo $t->id; ?>, 'doing')">
                                                <span style="width:8px;height:8px;border-radius:50%;background:#f59e0b;display:inline-block;flex-shrink:0;"></span>
                                                <span>DOING</span>
                                            </a>
                                        </li>
                                        <li>
                                            <a class="dropdown-item status-dropdown-item d-flex align-items-center gap-2" 
                                               href="javascript:void(0)" 
                                               onclick="updateTaskStatus(<?php echo $t->id; ?>, 'done')">
                                                <span style="width:8px;height:8px;border-radius:50%;background:#10b981;display:inline-block;flex-shrink:0;"></span>
                                                <span>DONE</span>
                                            </a>
                                        </li>
                                    </ul>
                                </div>
                            </td>
                            <td class="text-end">
                                <button class="btn btn-sm p-0 text-danger"
                                        onclick="confirmDeleteTask(<?php echo $t->id; ?>, '<?php echo addslashes($t->title); ?>')"
                                        title="Hapus Tugas">
                                    <i class="bi bi-trash-fill"></i>
                                </button>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            <?php else: ?>
            <div class="text-center py-4" style="color:var(--text-muted);font-size:.88rem;">
                <em>Belum ada tugas akademik. Tambahkan lewat tombol di atas.</em>
            </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- ─── TAB 3: CPL TRACKING & REMINDERS ─── -->
    <div class="tab-pane fade" id="tab-cpl">
        <div class="row g-4">
            
            <!-- CPL Chart Card -->
            <div class="col-lg-7">
                <div class="athena-card">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <div>
                            <h5 style="margin:0;font-family:var(--font-display);font-weight:700;color:var(--text-primary);">
                                📈 Grafik Pencapaian CPL KK1
                            </h5>
                            <p style="color:var(--text-muted);font-size:.82rem;margin:.2rem 0 0;">Visualisasi persentase capaian CPL KK1 terhadap target prodi (85.00%).</p>
                        </div>
                        <button class="btn btn-sm" data-bs-toggle="modal" data-bs-target="#modalCPL"
                                style="background:var(--accent-gold);color:#0d0d1a;font-weight:700;border:none;">
                            Update Score
                        </button>
                    </div>

                    <div style="position:relative;height:240px;width:100%;">
                        <canvas id="cplChart"></canvas>
                    </div>
                </div>
            </div>

            <!-- Academic Reminders & Notifications -->
            <div class="col-lg-5">
                <div class="athena-card h-100">
                    <h5 style="margin:0 0 .5rem;font-family:var(--font-display);font-weight:700;color:var(--text-primary);">
                        🔔 Reminder & Notifikasi Akademik
                    </h5>

                    <!-- Dependency Alert Note per PRD / Instruction -->
                    <div class="p-3 mb-3 rounded" style="background:rgba(59,130,246,0.1);border:1px solid rgba(59,130,246,0.25);font-size:.8rem;color:var(--text-primary);line-height:1.5;">
                        <i class="bi bi-info-circle-fill me-1 text-primary"></i>
                        <strong>Dependensi Modul Intelligence (Command #14):</strong> Notifikasi otomatis harian akan dihasilkan penuh oleh Rule Engine V2.
                    </div>

                    <?php if (!empty($notifications)): ?>
                    <div class="d-flex flex-column gap-2">
                        <?php foreach ($notifications as $n): ?>
                        <div class="p-2 rounded" style="background:var(--bg-input);border:1px solid var(--border-color);">
                            <div class="fw-bold" style="font-size:.85rem;color:var(--text-primary);"><?php echo htmlspecialchars($n->title); ?></div>
                            <div style="font-size:.78rem;color:var(--text-muted);"><?php echo htmlspecialchars($n->message); ?></div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                    <?php else: ?>
                    <div class="text-center py-4" style="color:var(--text-muted);font-size:.85rem;">
                        <i class="bi bi-bell-slash" style="font-size:2rem;opacity:.4;"></i>
                        <div class="mt-2">Belum ada notifikasi akademik aktif saat ini.</div>
                    </div>
                    <?php endif; ?>

                </div>
            </div>

        </div>
    </div>

</div>

<!-- ============================================================
     MODAL: Atur Tanggal Ujian (UTS / UAS)
     ============================================================ -->
<div class="modal fade" id="modalExamDates" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content" style="background:var(--bg-card);border:1px solid var(--border-color);border-radius:var(--radius-lg);">
            <div class="modal-header" style="border-bottom:1px solid var(--border-color);">
                <h5 class="modal-title" style="font-family:var(--font-display);font-weight:700;color:var(--text-primary);">
                    📅 Atur Tanggal Ujian (UTS / UAS)
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" style="filter:var(--btn-close-filter);"></button>
            </div>
            <div class="modal-body">
                <form id="formExamDates">
                    <input type="hidden" name="semester_id" value="<?php echo $exam_countdown['semester_id']; ?>">

                    <div class="mb-3">
                        <label class="form-label fw-semibold" style="font-size:.85rem;">Tanggal UTS (Ujian Tengah Semester)</label>
                        <input type="date" name="uts_date" id="inputUtsDate" class="form-control athena-input"
                               value="<?php echo $exam_countdown['uts_date']; ?>">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold" style="font-size:.85rem;">Tanggal UAS (Ujian Akhir Semester)</label>
                        <input type="date" name="uas_date" id="inputUasDate" class="form-control athena-input"
                               value="<?php echo $exam_countdown['uas_date']; ?>">
                    </div>
                </form>
            </div>
            <div class="modal-footer" style="border-top:1px solid var(--border-color);">
                <button type="button" class="btn btn-sm btn-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="button" class="btn btn-sm" onclick="submitExamDates()"
                        style="background:var(--accent-gold);color:#0d0d1a;font-weight:700;border:none;">
                    Simpan Tanggal Ujian
                </button>
            </div>
        </div>
    </div>
</div>

<!-- ============================================================
     MODAL: Tambah / Edit Course
     ============================================================ -->
<div class="modal fade" id="modalAddCourse" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content" style="background:var(--bg-card);border:1px solid var(--border-color);border-radius:var(--radius-lg);">
            <div class="modal-header" style="border-bottom:1px solid var(--border-color);">
                <h5 class="modal-title" id="modalCourseTitle" style="font-family:var(--font-display);font-weight:700;color:var(--text-primary);">
                    <i class="bi bi-journal-plus me-2"></i> Tambah Mata Kuliah
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" style="filter:var(--btn-close-filter);"></button>
            </div>
            <div class="modal-body">
                <form id="form-course">
                    <input type="hidden" id="mc-id" name="id">

                    <div class="mb-3">
                        <label class="form-label fw-semibold" style="font-size:.85rem;">Semester <span class="text-danger">*</span></label>
                        <select id="mc-semester" name="semester_id" class="form-select" required style="background:var(--bg-input);color:var(--text-primary);border-color:var(--border-color);">
                            <?php foreach ($semesters as $s): ?>
                            <option value="<?php echo $s->id; ?>"><?php echo htmlspecialchars($s->name); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="row g-2 mb-3">
                        <div class="col-5">
                            <label class="form-label fw-semibold" style="font-size:.85rem;">Kode MK <span class="text-danger">*</span></label>
                            <input type="text" id="mc-code" name="course_code" placeholder="MKKKTI38" required class="form-control font-mono" style="background:var(--bg-input);color:var(--text-primary);border-color:var(--border-color);">
                        </div>
                        <div class="col-7">
                            <label class="form-label fw-semibold" style="font-size:.85rem;">Nama Mata Kuliah <span class="text-danger">*</span></label>
                            <input type="text" id="mc-name" name="course_name" placeholder="Pemrograman Web" required class="form-control" style="background:var(--bg-input);color:var(--text-primary);border-color:var(--border-color);">
                        </div>
                    </div>

                    <div class="row g-2 mb-3">
                        <div class="col-4">
                            <label class="form-label fw-semibold" style="font-size:.85rem;">SKS <span class="text-danger">*</span></label>
                            <input type="number" id="mc-sks" name="sks" min="1" max="6" value="3" required class="form-control font-mono" style="background:var(--bg-input);color:var(--text-primary);border-color:var(--border-color);">
                        </div>
                        <div class="col-4">
                            <label class="form-label fw-semibold" style="font-size:.85rem;">Target Grade</label>
                            <select id="mc-target-grade" name="target_grade" class="form-select font-mono" style="background:var(--bg-input);color:var(--text-primary);border-color:var(--border-color);">
                                <option value="A" selected>A (4.0)</option>
                                <option value="A-">A- (3.7)</option>
                                <option value="B+">B+ (3.3)</option>
                                <option value="B">B (3.0)</option>
                            </select>
                        </div>
                        <div class="col-4">
                            <label class="form-label fw-semibold" style="font-size:.85rem;">Nilai Akhir</label>
                            <select id="mc-final-grade" name="final_grade" class="form-select font-mono" style="background:var(--bg-input);color:var(--text-primary);border-color:var(--border-color);">
                                <option value="">Belum Ada</option>
                                <option value="A">A (4.0)</option>
                                <option value="A-">A- (3.7)</option>
                                <option value="B+">B+ (3.3)</option>
                                <option value="B">B (3.0)</option>
                                <option value="B-">B- (2.7)</option>
                                <option value="C+">C+ (2.3)</option>
                                <option value="C">C (2.0)</option>
                                <option value="D">D (1.0)</option>
                                <option value="E">E (0.0)</option>
                            </select>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold" style="font-size:.85rem;">Dosen Pengampu</label>
                        <input type="text" id="mc-lecturer" name="lecturer" placeholder="Nama Dosen, M.Kom" class="form-control" style="background:var(--bg-input);color:var(--text-primary);border-color:var(--border-color);">
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold" style="font-size:.85rem;">CPL Target</label>
                        <input type="text" id="mc-cpl" name="cpl_target" value="KK1" class="form-control font-mono" style="background:var(--bg-input);color:var(--text-primary);border-color:var(--border-color);">
                    </div>
                </form>
            </div>
            <div class="modal-footer" style="border-top:1px solid var(--border-color);gap:.6rem;">
                <button type="button" class="btn btn-sm btn-secondary" data-bs-dismiss="modal">
                    <i class="bi bi-x-lg me-1"></i> Batal
                </button>
                <button type="button" class="btn btn-sm btn-primary" onclick="submitCourse()" style="background:var(--pillar-academic-gradient) !important;color:#fff !important;border:none !important;font-weight:700 !important;box-shadow:0 4px 14px var(--pillar-academic-glow) !important;">
                    <i class="bi bi-check2-circle me-1"></i> Simpan Matkul
                </button>
            </div>
        </div>
    </div>
</div>

<!-- ============================================================
     MODAL: Tambah Tugas Akademik
     ============================================================ -->
<div class="modal fade" id="modalAddTask" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content" style="background:var(--bg-card);border:1px solid var(--border-color);border-radius:var(--radius-lg);">
            <div class="modal-header" style="border-bottom:1px solid var(--border-color);">
                <h5 class="modal-title" style="font-family:var(--font-display);font-weight:700;color:var(--text-primary);">
                    <i class="bi bi-journal-plus me-2"></i> Tambah Tugas Akademik
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" style="filter:var(--btn-close-filter);"></button>
            </div>
            <div class="modal-body">
                <form id="form-task">
                    <div class="mb-3">
                        <label class="form-label fw-semibold" style="font-size:.85rem;">Judul Tugas <span class="text-danger">*</span></label>
                        <input type="text" id="mt-title" name="title" placeholder="Contoh: Laporan Basis Data Lab 3" required class="form-control" style="background:var(--bg-input);color:var(--text-primary);border-color:var(--border-color);">
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold" style="font-size:.85rem;">Mata Kuliah Terkait</label>
                        <select id="mt-course" name="course_id" class="form-select" style="background:var(--bg-input);color:var(--text-primary);border-color:var(--border-color);">
                            <option value="">&mdash; Tanpa Matkul Spesifik &mdash;</option>
                            <?php foreach ($semesters as $s): ?>
                                <?php if (!empty($s->courses)): ?>
                                    <optgroup label="<?php echo htmlspecialchars($s->name); ?>">
                                        <?php foreach ($s->courses as $c): ?>
                                        <option value="<?php echo $c->id; ?>"><?php echo htmlspecialchars($c->course_code . ' - ' . $c->course_name); ?></option>
                                        <?php endforeach; ?>
                                    </optgroup>
                                <?php endif; ?>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="row g-2 mb-3">
                        <div class="col-7">
                            <label class="form-label fw-semibold" style="font-size:.85rem;">Deadline Tanggal <span class="text-danger">*</span></label>
                            <input type="date" id="mt-date" name="due_date" value="<?php echo date('Y-m-d', strtotime('+3 days')); ?>" required class="form-control font-mono" style="background:var(--bg-input);color:var(--text-primary);border-color:var(--border-color);">
                        </div>
                        <div class="col-5">
                            <label class="form-label fw-semibold" style="font-size:.85rem;">Durasi Jam <span class="text-danger">*</span></label>
                            <input type="number" id="mt-duration" name="duration_hours" min="0.5" step="0.5" value="2.0" required class="form-control font-mono" style="background:var(--bg-input);color:var(--text-primary);border-color:var(--border-color);">
                        </div>
                    </div>
                </form>
            </div>
            <div class="modal-footer" style="border-top:1px solid var(--border-color);gap:.6rem;">
                <button type="button" class="btn btn-sm btn-secondary" data-bs-dismiss="modal">
                    <i class="bi bi-x-lg me-1"></i> Batal
                </button>
                <button type="button" class="btn btn-sm btn-primary" onclick="submitTask()" style="background:var(--pillar-academic-gradient) !important;color:#fff !important;border:none !important;font-weight:700 !important;box-shadow:0 4px 14px var(--pillar-academic-glow) !important;">
                    <i class="bi bi-check2-circle me-1"></i> Simpan Tugas
                </button>
            </div>
        </div>
    </div>
</div>

<!-- ============================================================
     MODAL: Update CPL Score
     ============================================================ -->
<div class="modal fade" id="modalCPL" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-sm">
        <div class="modal-content" style="background:var(--bg-card);border:1px solid var(--border-color);border-radius:var(--radius-lg);">
            <div class="modal-header" style="border-bottom:1px solid var(--border-color);">
                <h5 class="modal-title" style="font-family:var(--font-display);font-weight:700;color:var(--text-primary);">
                    🎯 Update CPL KK1
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" style="filter:var(--btn-close-filter);"></button>
            </div>
            <div class="modal-body">
                <form id="form-cpl">
                    <div class="mb-3">
                        <label class="form-label fw-semibold" style="font-size:.85rem;">Target Skor (%) <span class="text-danger">*</span></label>
                        <input type="number" id="cpl-target" name="target_score" min="0" max="100" step="0.1" value="<?php echo $cpl ? $cpl->target_score : 85; ?>" required class="form-control font-mono" style="background:var(--bg-input);color:var(--text-primary);border-color:var(--border-color);">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold" style="font-size:.85rem;">Skor Capaian Saat Ini (%) <span class="text-danger">*</span></label>
                        <input type="number" id="cpl-current" name="current_score" min="0" max="100" step="0.01" value="<?php echo $cpl ? $cpl->current_score : 84.29; ?>" required class="form-control font-mono" style="background:var(--bg-input);color:var(--text-primary);border-color:var(--border-color);">
                    </div>
                </form>
            </div>
            <div class="modal-footer" style="border-top:1px solid var(--border-color);">
                <button type="button" class="btn btn-sm btn-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="button" class="btn btn-sm" onclick="submitCPL()" style="background:var(--accent-gold-gradient);color:#fff;border:none;font-weight:700;">Update CPL</button>
            </div>
        </div>
    </div>
</div>

<!-- ============================================================
     JAVASCRIPT: CHART.JS CPL & HANDLERS
     ============================================================ -->
<script>
const baseUrl = document.querySelector('meta[name="base-url"]').getAttribute('content');

document.addEventListener('DOMContentLoaded', () => {
    const cplCurrent = <?php echo $cpl ? $cpl->current_score : 84.29; ?>;
    const cplTarget  = <?php echo $cpl ? $cpl->target_score : 85.00; ?>;
    
    const ctx = document.getElementById('cplChart').getContext('2d');
    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: ['Capaian Saat Ini', 'Target Prodi'],
            datasets: [{
                label: 'Skor CPL KK1 (%)',
                data: [cplCurrent, cplTarget],
                backgroundColor: [
                    'rgba(59, 130, 246, 0.75)',
                    'rgba(245, 158, 11, 0.75)'
                ],
                borderColor: [
                    '#3b82f6',
                    '#f59e0b'
                ],
                borderWidth: 2,
                borderRadius: 6,
                barThickness: 40
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { display: false }
            },
            scales: {
                y: {
                    min: 50,
                    max: 100,
                    grid: { color: 'rgba(255, 255, 255, 0.08)' },
                    ticks: { color: '#94a3b8', stepSize: 10 }
                },
                x: {
                    grid: { display: false },
                    ticks: { color: '#f8fafc', font: { weight: 'bold' } }
                }
            }
        }
    });
});

/* ── Exam Dates Handler ── */
function submitExamDates() {
    const data = {
        semester_id: document.querySelector('#formExamDates input[name="semester_id"]').value,
        uts_date:    document.getElementById('inputUtsDate').value,
        uas_date:    document.getElementById('inputUasDate').value,
    };
    AthenaOS.formPost(`${baseUrl}academic/update_exam_dates`, data, (res) => {
        if (res.status) {
            AthenaOS.toast(res.message, 'success');
            bootstrap.Modal.getInstance(document.getElementById('modalExamDates')).hide();
            setTimeout(() => location.reload(), 600);
        } else {
            AthenaOS.toast(res.message || 'Gagal.', 'error');
        }
    });
}

/* ── Reset modal form on open ── */
document.getElementById('modalAddCourse').addEventListener('show.bs.modal', () => {
    const id = document.getElementById('mc-id');
    if (!id.value) {
        document.getElementById('modalCourseTitle').innerHTML = '<i class="bi bi-journal-plus me-2"></i> Tambah Mata Kuliah';
        document.getElementById('form-course').reset();
    }
});

function openEditCourse(c) {
    document.getElementById('mc-id').value           = c.id;
    document.getElementById('mc-semester').value     = c.semester_id;
    document.getElementById('mc-code').value         = c.course_code;
    document.getElementById('mc-name').value         = c.course_name;
    document.getElementById('mc-sks').value          = c.sks;
    document.getElementById('mc-lecturer').value     = c.lecturer || '';
    document.getElementById('mc-target-grade').value = c.target_grade || 'A';
    document.getElementById('mc-final-grade').value  = c.final_grade || '';
    document.getElementById('mc-cpl').value          = c.cpl_target || 'KK1';
    document.getElementById('modalCourseTitle').innerHTML = '<i class="bi bi-pencil-square me-2"></i> Edit Mata Kuliah';
    new bootstrap.Modal(document.getElementById('modalAddCourse')).show();
}

function preselectSemester(semId) {
    document.getElementById('mc-id').value = '';
    document.getElementById('mc-semester').value = semId;
    document.getElementById('form-course').reset();
    document.getElementById('mc-semester').value = semId;
}

function submitCourse() {
    const id = document.getElementById('mc-id').value;
    const url = id ? `${baseUrl}academic/edit_course` : `${baseUrl}academic/add_course`;
    const data = {
        id,
        semester_id:   document.getElementById('mc-semester').value,
        course_code:   document.getElementById('mc-code').value.trim(),
        course_name:   document.getElementById('mc-name').value.trim(),
        sks:           document.getElementById('mc-sks').value,
        lecturer:      document.getElementById('mc-lecturer').value.trim(),
        target_grade:  document.getElementById('mc-target-grade').value,
        final_grade:   document.getElementById('mc-final-grade').value,
        cpl_target:    document.getElementById('mc-cpl').value,
    };
    if (!data.course_code || !data.course_name || !data.sks) {
        AthenaOS.toast('Kode MK, Nama MK, dan SKS wajib diisi.', 'warning'); return;
    }
    AthenaOS.formPost(url, data, (res) => {
        if (res.status) { AthenaOS.toast(res.message, 'success'); setTimeout(() => location.reload(), 600); }
        else AthenaOS.toast(res.message || 'Gagal.', 'error');
    });
}

function confirmDeleteCourse(id, name) {
    AthenaOS.confirmDelete(
        'Hapus Mata Kuliah?',
        `"${name}" akan dihapus. Semua tugas terkait akan dilepas dari matkul ini (Safe Delete).`,
        () => AthenaOS.formPost(`${baseUrl}academic/delete_course`, { course_id: id }, (res) => {
            if (res.status) { AthenaOS.toast(res.message, 'success'); setTimeout(() => location.reload(), 600); }
            else AthenaOS.toast(res.message || 'Gagal.', 'error');
        })
    );
}

function submitTask() {
    const data = {
        title:          document.getElementById('mt-title').value.trim(),
        course_id:      document.getElementById('mt-course').value,
        due_date:       document.getElementById('mt-date').value,
        duration_hours: document.getElementById('mt-duration').value,
    };
    if (!data.title || !data.due_date || !data.duration_hours) {
        AthenaOS.toast('Judul, Deadline, dan Durasi Jam wajib diisi.', 'warning'); return;
    }
    AthenaOS.formPost(`${baseUrl}academic/add_task`, data, (res) => {
        if (res.status) { AthenaOS.toast(res.message, 'success'); setTimeout(() => location.reload(), 600); }
        else AthenaOS.toast(res.message || 'Gagal.', 'error');
    });
}

function updateTaskStatus(taskId, status) {
    AthenaOS.formPost(`${baseUrl}academic/update_task_status`, { task_id: taskId, status }, (res) => {
        if (res.status) {
            AthenaOS.toast(res.message, 'success');
            setTimeout(() => location.reload(), 500);
        } else {
            AthenaOS.toast(res.message || 'Gagal update status.', 'error');
        }
    });
}

function confirmDeleteTask(id, title) {
    AthenaOS.confirmDelete(
        'Hapus Tugas?',
        `"${title}" akan dihapus permanen.`,
        () => AthenaOS.formPost(`${baseUrl}academic/delete_task`, { task_id: id }, (res) => {
            if (res.status) { AthenaOS.toast(res.message, 'success'); setTimeout(() => location.reload(), 600); }
            else AthenaOS.toast(res.message || 'Gagal.', 'error');
        })
    );
}

function submitCPL() {
    const data = {
        target_score:  document.getElementById('cpl-target').value,
        current_score: document.getElementById('cpl-current').value,
    };
    AthenaOS.formPost(`${baseUrl}academic/update_cpl`, data, (res) => {
        if (res.status) { AthenaOS.toast(res.message, 'success'); setTimeout(() => location.reload(), 600); }
        else AthenaOS.toast(res.message || 'Gagal.', 'error');
    });
}
</script>
