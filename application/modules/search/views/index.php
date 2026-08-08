<!-- ============================================================
     GLOBAL SEARCH & SMART FILTER — AetherOS v2.0
     Stateless Cross-Pillar Query Engine
     ============================================================ -->

<div class="d-flex align-items-center justify-content-between mb-4">
    <div>
        <h3 style="font-family:var(--font-display);font-weight:800;color:var(--text-primary);letter-spacing:-0.03em;margin:0;">
            🔍 Global Search & Smart Filter
        </h3>
        <p style="color:var(--text-muted);font-size:.88rem;margin:.2rem 0 0;">
            Cari tugas, log karier, bug bounty, reputasi, energi, dan mata kuliah di seluruh pilar AetherOS.
        </p>
    </div>
</div>

<!-- Search & Filter Form Card -->
<div class="athena-card mb-4">
    <form method="GET" action="<?php echo base_url('search'); ?>" id="searchForm">
        <div class="row g-3 align-items-end">
            <!-- Keyword Query -->
            <div class="col-12 col-md-5">
                <label class="form-label fw-semibold" style="font-size:.82rem;color:var(--text-muted);">Kata Kunci</label>
                <div class="input-group">
                    <span class="input-group-text" style="background:var(--bg-input);border-color:var(--border-color);color:var(--text-muted);"><i class="bi bi-search"></i></span>
                    <input type="text" name="q" class="form-label-custom form-control" placeholder="Cari judul, vuln, CPL, dosen, tag..." value="<?php echo htmlspecialchars($query); ?>">
                </div>
            </div>

            <!-- Pillar Filter -->
            <div class="col-6 col-md-3">
                <label class="form-label fw-semibold" style="font-size:.82rem;color:var(--text-muted);">Pilar</label>
                <select name="pillar" class="form-select">
                    <option value="all" <?php echo $pillar === 'all' ? 'selected' : ''; ?>>🌐 Semua Pilar</option>
                    <option value="academic" <?php echo $pillar === 'academic' ? 'selected' : ''; ?>>📘 Akademik</option>
                    <option value="career" <?php echo $pillar === 'career' ? 'selected' : ''; ?>>💼 Karier & Bug Bounty</option>
                    <option value="reputation" <?php echo $pillar === 'reputation' ? 'selected' : ''; ?>>🌟 Reputasi</option>
                    <option value="energy" <?php echo $pillar === 'energy' ? 'selected' : ''; ?>>⚡ Energi</option>
                </select>
            </div>

            <!-- Date Start -->
            <div class="col-6 col-md-2">
                <label class="form-label fw-semibold" style="font-size:.82rem;color:var(--text-muted);">Dari Tanggal</label>
                <input type="date" name="start_date" class="form-control" value="<?php echo htmlspecialchars($start_date); ?>">
            </div>

            <!-- Action Buttons -->
            <div class="col-12 col-md-2 d-flex gap-2">
                <button type="submit" class="btn btn-warning flex-grow-1 fw-bold">
                    <i class="bi bi-funnel-fill me-1"></i> Cari
                </button>
                <a href="<?php echo base_url('search'); ?>" class="btn btn-outline-secondary" title="Reset Filter">
                    <i class="bi bi-x-lg"></i>
                </a>
            </div>
        </div>
    </form>
</div>

<!-- Search Results Header -->
<div class="d-flex align-items-center justify-content-between mb-3">
    <h5 style="margin:0;font-family:var(--font-display);font-weight:700;color:var(--text-primary);">
        Hasil Pencarian <span class="font-mono text-warning">(<?php echo $total_count; ?>)</span>
    </h5>
    <?php if ($query !== '' || $pillar !== 'all' || $start_date !== ''): ?>
    <div class="d-flex gap-2 align-items-center" style="font-size:.78rem;color:var(--text-muted);">
        <span>Filter aktif:</span>
        <?php if ($query !== ''): ?>
        <span class="badge bg-dark border" style="border-color:var(--border-color)!important;">q: "<?php echo htmlspecialchars($query); ?>"</span>
        <?php endif; ?>
        <?php if ($pillar !== 'all'): ?>
        <span class="badge bg-warning text-dark">pilar: <?php echo ucfirst($pillar); ?></span>
        <?php endif; ?>
    </div>
    <?php endif; ?>
</div>

<!-- Results List -->
<?php if (!empty($results)): ?>
<div class="d-flex flex-column gap-3 mb-4">
    <?php foreach ($results as $res): ?>
    <?php
    $pillar_border = match($res['pillar']) {
        'academic'   => 'var(--pillar-academic)',
        'career'     => 'var(--pillar-career)',
        'reputation' => 'var(--pillar-reputation)',
        'energy'     => 'var(--pillar-energy)',
        default      => 'var(--accent-gold)',
    };
    ?>
    <div class="athena-card p-3 d-flex align-items-center justify-content-between" style="border-left:4px solid <?php echo $pillar_border; ?>;margin-bottom:.75rem;">
        <div>
            <div class="d-flex align-items-center gap-2 mb-1">
                <span class="badge <?php echo $res['badge_class']; ?>" style="font-size:.68rem;"><?php echo $res['entity_type']; ?></span>
                <span style="font-size:.72rem;color:var(--text-muted);text-transform:uppercase;font-weight:600;letter-spacing:.4px;">
                    <?php echo ucfirst($res['pillar']); ?>
                </span>
                <?php if ($res['date'] !== '-'): ?>
                <span style="font-size:.72rem;color:var(--text-muted);" class="font-mono">• <?php echo date('d M Y', strtotime($res['date'])); ?></span>
                <?php endif; ?>
            </div>
            <h6 style="margin:0;font-weight:700;font-size:.92rem;color:var(--text-primary);">
                <?php echo htmlspecialchars($res['title']); ?>
            </h6>
            <p style="margin:.2rem 0 0;font-size:.78rem;color:var(--text-muted);">
                <?php echo htmlspecialchars($res['meta']); ?>
            </p>
        </div>
        <div>
            <a href="<?php echo $res['url']; ?>" class="btn btn-sm btn-outline-warning" style="font-size:.78rem;font-weight:600;">
                Buka <i class="bi bi-arrow-right ms-1"></i>
            </a>
        </div>
    </div>
    <?php endforeach; ?>
</div>
<?php else: ?>
<div class="athena-card text-center py-5" style="color:var(--text-muted);">
    <i class="bi bi-search" style="font-size:2.8rem;opacity:.3;"></i>
    <h5 style="margin-top:1rem;font-weight:700;color:var(--text-primary);">Tidak ada hasil ditemukan</h5>
    <p style="font-size:.85rem;max-width:450px;margin:.3rem auto 0;">
        Coba gunakan kata kunci yang lebih umum atau ubah opsi filter pilar dan tanggal di atas.
    </p>
</div>
<?php endif; ?>
