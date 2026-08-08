<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<!-- ============================================================
     GOALS & TARGET — AetherOS V2
     CRUD user_goals dengan soft-delete dan tab filter per pilar
     ============================================================ -->

<?php
$pillarMeta = [
    'academic'   => ['label' => '🎓 Akademik',  'color' => 'var(--pillar-academic)',   'bg' => 'var(--pillar-academic-soft)'],
    'career'     => ['label' => '💼 Karier',    'color' => 'var(--pillar-career)',     'bg' => 'var(--pillar-career-soft)'],
    'reputation' => ['label' => '🌟 Reputasi',  'color' => 'var(--pillar-reputation)', 'bg' => 'var(--pillar-reputation-soft)'],
    'energy'     => ['label' => '⚡ Energi',    'color' => 'var(--pillar-energy)',     'bg' => 'var(--pillar-energy-soft)'],
];
?>

<!-- Page Header -->
<div class="d-flex align-items-center justify-content-between mb-4 flex-wrap gap-2">
    <div>
        <h2 style="font-family:var(--font-display);font-weight:800;font-size:1.8rem;margin:0;color:var(--text-primary);letter-spacing:-0.02em;">
            🎯 Goals & Target
        </h2>
        <p style="color:var(--text-muted);margin:.35rem 0 0;font-size:.9rem;">
            Tetapkan dan pantau target kuantitatif untuk setiap pilar pertumbuhan.
        </p>
    </div>
    <div class="d-flex gap-2 flex-wrap">
        <button class="btn btn-sm" onclick="openAddModal()"
                style="background:var(--accent-gold);color:#0d0d1a;font-weight:700;border:none;">
            <i class="bi bi-plus-lg me-1"></i> Tambah Goal
        </button>
        <a href="<?php echo base_url('settings'); ?>" class="btn btn-sm"
           style="background:var(--bg-input);border:1px solid var(--border-color);color:var(--text-primary);">
            <i class="bi bi-arrow-left me-1"></i> Kembali
        </a>
    </div>
</div>

<!-- Pillar Tab Filter -->
<div class="athena-card mb-4 p-2">
    <div class="d-flex gap-2 flex-wrap" id="pillarTabs" role="tablist">
        <?php
        $tabs = ['all' => ['label' => '🌐 Semua', 'color' => 'var(--accent-gold)']];
        foreach ($pillarMeta as $k => $m) { $tabs[$k] = $m; }
        foreach ($tabs as $k => $m):
        ?>
        <button class="btn btn-sm tab-btn <?php echo ($k === 'all') ? 'tab-active' : ''; ?>"
                id="tab-<?php echo $k; ?>"
                onclick="filterGoals('<?php echo $k; ?>')"
                style="border-radius:var(--radius-sm);font-size:.82rem;font-weight:600;
                       background:var(--bg-input);border:1px solid var(--border-color);
                       color:var(--text-muted);transition:all .2s ease;">
            <?php echo $m['label']; ?>
            <span class="ms-1 badge rounded-pill" id="cnt-<?php echo $k; ?>"
                  style="background:<?php echo $m['color'] ?? 'var(--accent-gold)'; ?>;color:#fff;font-size:.68rem;">
                <?php echo $goal_counts[$k] ?? 0; ?>
            </span>
        </button>
        <?php endforeach; ?>
    </div>
</div>

<!-- Goals Grid -->
<div id="goalsContainer">
<?php if (empty($goals)): ?>
    <div class="athena-card text-center py-5">
        <div style="font-size:3.5rem;opacity:.35;margin-bottom:.75rem;">🎯</div>
        <h5 style="color:var(--text-primary);font-weight:700;">Belum Ada Goal</h5>
        <p style="color:var(--text-muted);font-size:.88rem;max-width:320px;margin:.25rem auto 1.25rem;">
            Mulai tetapkan target kuantitatif untuk melacak progres pertumbuhan Anda.
        </p>
        <button class="btn btn-sm" onclick="openAddModal()"
                style="background:var(--accent-gold);color:#0d0d1a;font-weight:700;border:none;">
            <i class="bi bi-plus-lg me-1"></i> Buat Goal Pertama
        </button>
    </div>
<?php else: ?>
    <div class="row g-3" id="goalsGrid">
        <?php foreach ($goals as $g): $m = $pillarMeta[$g->pillar]; ?>
        <div class="col-md-6 col-xl-4 goal-card-wrap" data-pillar="<?php echo $g->pillar; ?>">
            <div class="athena-card h-100 d-flex flex-column" style="border-left:3px solid <?php echo $m['color']; ?>;">
                <!-- Header -->
                <div class="d-flex align-items-start justify-content-between gap-2 mb-2">
                    <div class="flex-grow-1">
                        <span class="badge mb-1" style="background:<?php echo $m['bg']; ?>;color:<?php echo $m['color']; ?>;font-size:.7rem;font-weight:700;">
                            <?php echo $m['label']; ?>
                        </span>
                        <h6 class="mb-0 <?php echo $g->is_achieved ? 'text-decoration-line-through' : ''; ?>"
                            style="color:var(--text-primary);font-weight:700;font-size:.95rem;line-height:1.3;">
                            <?php echo htmlspecialchars($g->goal_title); ?>
                        </h6>
                    </div>
                    <?php if ($g->is_achieved): ?>
                    <span style="font-size:1.3rem;" title="Tercapai!">✅</span>
                    <?php endif; ?>
                </div>

                <?php if (!empty($g->goal_description)): ?>
                <p style="color:var(--text-muted);font-size:.82rem;line-height:1.5;margin:0 0 .75rem;flex-grow:1;">
                    <?php echo nl2br(htmlspecialchars($g->goal_description)); ?>
                </p>
                <?php else: ?>
                <div class="flex-grow-1"></div>
                <?php endif; ?>

                <!-- Meta Info -->
                <div class="d-flex flex-wrap gap-2 mb-3" style="font-size:.75rem;">
                    <?php if ($g->target_value !== null): ?>
                    <span class="badge" style="background:var(--bg-input);color:var(--text-primary);border:1px solid var(--border-color);font-family:var(--font-mono);">
                        🎯 <?php echo number_format((float)$g->target_value, 2); ?> <?php echo htmlspecialchars($g->target_unit ?? ''); ?>
                    </span>
                    <?php endif; ?>
                    <?php if ($g->deadline): ?>
                    <?php $daysLeft = (int) ceil((strtotime($g->deadline) - time()) / 86400); ?>
                    <span class="badge" style="background:<?php echo ($daysLeft <= 7 && !$g->is_achieved) ? '#e74c3c22' : 'var(--bg-input)'; ?>;
                          color:<?php echo ($daysLeft <= 7 && !$g->is_achieved) ? '#e74c3c' : 'var(--text-muted)'; ?>;
                          border:1px solid <?php echo ($daysLeft <= 7 && !$g->is_achieved) ? '#e74c3c44' : 'var(--border-color)'; ?>;">
                        📅 <?php echo date('d M Y', strtotime($g->deadline)); ?>
                        <?php if (!$g->is_achieved): ?>
                        (<?php echo $daysLeft > 0 ? "{$daysLeft} hari lagi" : 'Terlewat'; ?>)
                        <?php endif; ?>
                    </span>
                    <?php endif; ?>
                    <?php if ($g->is_achieved && $g->achieved_at): ?>
                    <span class="badge" style="background:#2ecc7122;color:#2ecc71;border:1px solid #2ecc7144;">
                        ✅ <?php echo date('d M Y', strtotime($g->achieved_at)); ?>
                    </span>
                    <?php endif; ?>
                </div>

                <!-- Actions -->
                <div class="d-flex gap-2 pt-2" style="border-top:1px solid var(--border-color);">
                    <button class="btn btn-sm flex-grow-1" style="font-size:.78rem;background:var(--bg-input);border:1px solid var(--border-color);color:var(--text-primary);"
                            onclick="toggleAchieved(<?php echo $g->id; ?>, this)">
                        <?php echo $g->is_achieved ? '<i class="bi bi-arrow-counterclockwise me-1"></i>Batalkan' : '<i class="bi bi-check2 me-1"></i>Tandai Tercapai'; ?>
                    </button>
                    <button class="btn btn-sm" style="font-size:.78rem;background:var(--bg-input);border:1px solid var(--border-color);color:var(--text-muted);"
                            onclick="openEditModal(<?php echo htmlspecialchars(json_encode($g)); ?>)"
                            title="Edit">
                        <i class="bi bi-pencil"></i>
                    </button>
                    <button class="btn btn-sm" style="font-size:.78rem;background:var(--pillar-energy-soft);color:var(--pillar-energy);border:1px solid var(--pillar-energy);"
                            onclick="confirmDeleteGoal(<?php echo $g->id; ?>, '<?php echo addslashes(htmlspecialchars($g->goal_title)); ?>')"
                            title="Hapus">
                        <i class="bi bi-trash"></i>
                    </button>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>
</div>

<!-- ============================================================
     MODAL: Add / Edit Goal
     ============================================================ -->
<div class="modal fade" id="goalModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content" style="background:var(--bg-card);border:1px solid var(--border-color);border-radius:var(--radius-lg);">
            <div class="modal-header" style="border-bottom:1px solid var(--border-color);">
                <h5 class="modal-title" id="modalTitle" style="font-family:var(--font-display);font-weight:700;color:var(--text-primary);">
                    Tambah Goal
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" style="filter:var(--btn-close-filter);"></button>
            </div>
            <div class="modal-body">
                <form id="formGoal">
                    <input type="hidden" id="goalId" name="id" value="">

                    <div class="mb-3">
                        <label class="form-label" style="color:var(--text-muted);font-size:.8rem;font-weight:600;text-transform:uppercase;">Pilar</label>
                        <select name="pillar" id="goalPillar" class="form-select athena-input" required>
                            <option value="">-- Pilih Pilar --</option>
                            <option value="academic">🎓 Akademik</option>
                            <option value="career">💼 Karier</option>
                            <option value="reputation">🌟 Reputasi</option>
                            <option value="energy">⚡ Energi</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label" style="color:var(--text-muted);font-size:.8rem;font-weight:600;text-transform:uppercase;">Judul Goal <span class="text-danger">*</span></label>
                        <input type="text" name="goal_title" id="goalTitle" class="form-control athena-input"
                               placeholder="Contoh: IPK >= 3.90" maxlength="150" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label" style="color:var(--text-muted);font-size:.8rem;font-weight:600;text-transform:uppercase;">Deskripsi</label>
                        <textarea name="goal_description" id="goalDesc" class="form-control athena-input"
                                  rows="2" placeholder="Detail target..."></textarea>
                    </div>

                    <div class="row g-2 mb-3">
                        <div class="col-5">
                            <label class="form-label" style="color:var(--text-muted);font-size:.8rem;font-weight:600;text-transform:uppercase;">Nilai Target</label>
                            <input type="number" name="target_value" id="goalTargetValue" class="form-control athena-input"
                                   placeholder="3.90" step="any">
                        </div>
                        <div class="col-7">
                            <label class="form-label" style="color:var(--text-muted);font-size:.8rem;font-weight:600;text-transform:uppercase;">Satuan</label>
                            <input type="text" name="target_unit" id="goalUnit" class="form-control athena-input"
                                   placeholder="IPK, jam, submission, commit..." maxlength="30">
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label" style="color:var(--text-muted);font-size:.8rem;font-weight:600;text-transform:uppercase;">Deadline</label>
                        <input type="date" name="deadline" id="goalDeadline" class="form-control athena-input">
                    </div>
                </form>
            </div>
            <div class="modal-footer" style="border-top:1px solid var(--border-color);">
                <button type="button" class="btn btn-sm" data-bs-dismiss="modal"
                        style="background:var(--bg-input);border:1px solid var(--border-color);color:var(--text-muted);">
                    Batal
                </button>
                <button type="button" id="btnSubmitGoal" onclick="submitGoal()"
                        class="btn btn-sm" style="background:var(--accent-gold);color:#0d0d1a;font-weight:700;border:none;">
                    <i class="bi bi-check-lg me-1"></i> Simpan
                </button>
            </div>
        </div>
    </div>
</div>

<script>
const baseUrl   = document.querySelector('meta[name="base-url"]').getAttribute('content');
let activeFilter = 'all';
let editMode     = false;

// ── Tab Filter ─────────────────────────────────────
function filterGoals(pillar) {
    activeFilter = pillar;
    document.querySelectorAll('.tab-btn').forEach(b => {
        const isActive = b.id === 'tab-' + pillar;
        b.style.background = isActive ? 'var(--accent-gold)' : 'var(--bg-input)';
        b.style.color       = isActive ? '#0d0d1a' : 'var(--text-muted)';
        b.style.borderColor = isActive ? 'var(--accent-gold)' : 'var(--border-color)';
        b.classList.toggle('tab-active', isActive);
    });
    document.querySelectorAll('.goal-card-wrap').forEach(card => {
        const show = pillar === 'all' || card.dataset.pillar === pillar;
        card.style.display = show ? '' : 'none';
    });
}

// ── Modals ─────────────────────────────────────────
function openAddModal() {
    editMode = false;
    document.getElementById('modalTitle').textContent = '🎯 Tambah Goal Baru';
    document.getElementById('goalId').value           = '';
    document.getElementById('goalPillar').value       = '';
    document.getElementById('goalTitle').value        = '';
    document.getElementById('goalDesc').value         = '';
    document.getElementById('goalTargetValue').value  = '';
    document.getElementById('goalUnit').value         = '';
    document.getElementById('goalDeadline').value     = '';
    new bootstrap.Modal(document.getElementById('goalModal')).show();
}

function openEditModal(g) {
    editMode = true;
    document.getElementById('modalTitle').textContent    = '✏️ Edit Goal';
    document.getElementById('goalId').value              = g.id;
    document.getElementById('goalPillar').value          = g.pillar;
    document.getElementById('goalTitle').value           = g.goal_title;
    document.getElementById('goalDesc').value            = g.goal_description || '';
    document.getElementById('goalTargetValue').value     = g.target_value !== null ? g.target_value : '';
    document.getElementById('goalUnit').value            = g.target_unit || '';
    document.getElementById('goalDeadline').value        = g.deadline || '';
    new bootstrap.Modal(document.getElementById('goalModal')).show();
}

function submitGoal() {
    const pillar = document.getElementById('goalPillar').value;
    const title  = document.getElementById('goalTitle').value.trim();
    if (!pillar || !title) { AthenaOS.toast('Pillar dan judul wajib diisi.', 'error'); return; }

    const data = {
        id:               document.getElementById('goalId').value,
        pillar,
        goal_title:       title,
        goal_description: document.getElementById('goalDesc').value,
        target_value:     document.getElementById('goalTargetValue').value,
        target_unit:      document.getElementById('goalUnit').value,
        deadline:         document.getElementById('goalDeadline').value,
    };
    const url = editMode ? `${baseUrl}settings/update_goal` : `${baseUrl}settings/save_goal`;

    AthenaOS.formPost(url, data, (res) => {
        if (res.status) {
            AthenaOS.toast(res.message, 'success');
            bootstrap.Modal.getInstance(document.getElementById('goalModal')).hide();
            setTimeout(() => location.reload(), 600);
        } else {
            AthenaOS.toast(res.message || 'Gagal.', 'error');
        }
    });
}

// ── Toggle Achieved ────────────────────────────────
function toggleAchieved(id, btn) {
    AthenaOS.formPost(`${baseUrl}settings/toggle_goal_achieved`, { id }, (res) => {
        if (res.status) {
            AthenaOS.toast(res.message, 'success');
            setTimeout(() => location.reload(), 500);
        } else {
            AthenaOS.toast(res.message || 'Gagal.', 'error');
        }
    });
}

// ── Delete ─────────────────────────────────────────
function confirmDeleteGoal(id, title) {
    AthenaOS.confirmDelete(
        'Hapus Goal?',
        `Goal "<strong>${title}</strong>" akan dihapus (soft-delete).`,
        () => {
            AthenaOS.formPost(`${baseUrl}settings/delete_goal`, { id }, (res) => {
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
