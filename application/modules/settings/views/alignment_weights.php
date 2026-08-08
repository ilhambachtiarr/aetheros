<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<!-- ============================================================
     ALIGNMENT WEIGHT — AetherOS V2
     Configurable pillar weights for the Alignment Index formula
     ============================================================ -->

<div class="d-flex align-items-center justify-content-between mb-4 flex-wrap gap-2">
    <div>
        <h2 style="font-family:var(--font-display);font-weight:800;font-size:1.8rem;margin:0;color:var(--text-primary);letter-spacing:-0.02em;">
            ⚖️ Alignment Weight
        </h2>
        <p style="color:var(--text-muted);margin:.35rem 0 0;font-size:.9rem;">
            Sesuaikan bobot tiap pilar dalam formula Alignment Index. Total bobot <strong>harus selalu = 100%</strong>.
        </p>
    </div>
    <a href="<?php echo base_url('settings'); ?>" class="btn btn-sm" style="background:var(--bg-input);border:1px solid var(--border-color);color:var(--text-primary);border-radius:var(--radius-sm);">
        <i class="bi bi-arrow-left me-1"></i> Kembali
    </a>
</div>

<div class="row g-4">

    <!-- === Weight Config Card === -->
    <div class="col-lg-7">
        <div class="athena-card">
            <h5 style="font-family:var(--font-display);font-weight:700;margin:0 0 .35rem;color:var(--text-primary);">
                🎛️ Konfigurasi Bobot Pilar
            </h5>
            <p style="color:var(--text-muted);font-size:.82rem;margin:0 0 1.5rem;">
                Label konfigurasi aktif: <strong style="color:var(--accent-gold);"><?php echo htmlspecialchars($weights->label); ?></strong>
            </p>

            <!-- Total Indicator -->
            <div id="totalIndicator" class="d-flex align-items-center gap-2 mb-3 p-2"
                 style="background:var(--bg-input);border:1px solid var(--border-color);border-radius:var(--radius-sm);">
                <span style="font-size:.82rem;color:var(--text-muted);">Total Bobot:</span>
                <strong id="totalValue" style="font-family:var(--font-mono);font-size:1rem;color:var(--accent-gold);">100%</strong>
                <span id="totalStatus" style="font-size:.8rem;"></span>
                <div class="ms-auto">
                    <div style="width:120px;height:6px;background:var(--bg-sidebar);border-radius:99px;overflow:hidden;">
                        <div id="totalBar" style="height:100%;width:100%;background:var(--accent-gold);border-radius:99px;transition:width .3s ease,background .3s ease;"></div>
                    </div>
                </div>
            </div>

            <form id="formWeights">
                <!-- Label -->
                <div class="mb-3">
                    <label class="form-label" style="color:var(--text-muted);font-size:.8rem;font-weight:600;text-transform:uppercase;letter-spacing:.04em;">Nama Konfigurasi</label>
                    <input type="text" id="wLabel" name="label" class="form-control athena-input"
                           value="<?php echo htmlspecialchars($weights->label); ?>"
                           placeholder="Nama konfigurasi bobot ini" maxlength="80">
                </div>

                <!-- Academic -->
                <div class="mb-3">
                    <div class="d-flex justify-content-between align-items-center mb-1">
                        <label class="form-label mb-0" style="color:var(--pillar-academic);font-weight:700;font-size:.88rem;">
                            🎓 Akademik
                        </label>
                        <div class="d-flex align-items-center gap-2">
                            <input type="number" id="numAcademic" min="1" max="97" step="1"
                                   value="<?php echo round($weights->weight_academic * 100); ?>"
                                   class="form-control form-control-sm text-center"
                                   style="width:68px;font-family:var(--font-mono);font-weight:700;font-size:.95rem;background:var(--bg-input);color:var(--text-primary);border-color:var(--border-color);"
                                   oninput="syncSlider('academic')">
                            <span style="color:var(--text-muted);font-size:.85rem;">%</span>
                        </div>
                    </div>
                    <input type="range" id="sliderAcademic" class="form-range athena-range pillar-academic"
                           min="1" max="97" step="1"
                           value="<?php echo round($weights->weight_academic * 100); ?>"
                           oninput="syncNum('academic')">
                    <input type="hidden" name="weight_academic" id="hidAcademic" value="<?php echo $weights->weight_academic; ?>">
                </div>

                <!-- Career -->
                <div class="mb-3">
                    <div class="d-flex justify-content-between align-items-center mb-1">
                        <label class="form-label mb-0" style="color:var(--pillar-career);font-weight:700;font-size:.88rem;">
                            💼 Karier
                        </label>
                        <div class="d-flex align-items-center gap-2">
                            <input type="number" id="numCareer" min="1" max="97" step="1"
                                   value="<?php echo round($weights->weight_career * 100); ?>"
                                   class="form-control form-control-sm text-center"
                                   style="width:68px;font-family:var(--font-mono);font-weight:700;font-size:.95rem;background:var(--bg-input);color:var(--text-primary);border-color:var(--border-color);"
                                   oninput="syncSlider('career')">
                            <span style="color:var(--text-muted);font-size:.85rem;">%</span>
                        </div>
                    </div>
                    <input type="range" id="sliderCareer" class="form-range athena-range pillar-career"
                           min="1" max="97" step="1"
                           value="<?php echo round($weights->weight_career * 100); ?>"
                           oninput="syncNum('career')">
                    <input type="hidden" name="weight_career" id="hidCareer" value="<?php echo $weights->weight_career; ?>">
                </div>

                <!-- Reputation -->
                <div class="mb-3">
                    <div class="d-flex justify-content-between align-items-center mb-1">
                        <label class="form-label mb-0" style="color:var(--pillar-reputation);font-weight:700;font-size:.88rem;">
                            🌟 Reputasi
                        </label>
                        <div class="d-flex align-items-center gap-2">
                            <input type="number" id="numReputation" min="1" max="97" step="1"
                                   value="<?php echo round($weights->weight_reputation * 100); ?>"
                                   class="form-control form-control-sm text-center"
                                   style="width:68px;font-family:var(--font-mono);font-weight:700;font-size:.95rem;background:var(--bg-input);color:var(--text-primary);border-color:var(--border-color);"
                                   oninput="syncSlider('reputation')">
                            <span style="color:var(--text-muted);font-size:.85rem;">%</span>
                        </div>
                    </div>
                    <input type="range" id="sliderReputation" class="form-range athena-range pillar-reputation"
                           min="1" max="97" step="1"
                           value="<?php echo round($weights->weight_reputation * 100); ?>"
                           oninput="syncNum('reputation')">
                    <input type="hidden" name="weight_reputation" id="hidReputation" value="<?php echo $weights->weight_reputation; ?>">
                </div>

                <!-- Energy -->
                <div class="mb-4">
                    <div class="d-flex justify-content-between align-items-center mb-1">
                        <label class="form-label mb-0" style="color:var(--pillar-energy);font-weight:700;font-size:.88rem;">
                            ⚡ Energi
                        </label>
                        <div class="d-flex align-items-center gap-2">
                            <input type="number" id="numEnergy" min="1" max="97" step="1"
                                   value="<?php echo round($weights->weight_energy * 100); ?>"
                                   class="form-control form-control-sm text-center"
                                   style="width:68px;font-family:var(--font-mono);font-weight:700;font-size:.95rem;background:var(--bg-input);color:var(--text-primary);border-color:var(--border-color);"
                                   oninput="syncSlider('energy')">
                            <span style="color:var(--text-muted);font-size:.85rem;">%</span>
                        </div>
                    </div>
                    <input type="range" id="sliderEnergy" class="form-range athena-range pillar-energy"
                           min="1" max="97" step="1"
                           value="<?php echo round($weights->weight_energy * 100); ?>"
                           oninput="syncNum('energy')">
                    <input type="hidden" name="weight_energy" id="hidEnergy" value="<?php echo $weights->weight_energy; ?>">
                </div>

                <div class="d-flex gap-2">
                    <button type="button" id="btnSave" onclick="saveWeights()"
                            class="btn flex-grow-1"
                            style="background:var(--accent-gold);color:#0d0d1a;font-weight:700;border:none;">
                        <i class="bi bi-check-lg me-1"></i> Simpan Bobot
                    </button>
                    <button type="button" onclick="resetDefault()"
                            class="btn btn-sm"
                            style="background:var(--bg-input);border:1px solid var(--border-color);color:var(--text-muted);"
                            title="Reset ke default PRD v1.1.0">
                        <i class="bi bi-arrow-counterclockwise"></i> Reset Default
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- === Info & Formula Card === -->
    <div class="col-lg-5 d-flex flex-column gap-4">

        <!-- Visual Breakdown -->
        <div class="athena-card">
            <h6 style="font-family:var(--font-display);font-weight:700;margin:0 0 1rem;color:var(--text-primary);">
                📊 Distribusi Bobot Saat Ini
            </h6>
            <div id="barBreakdown" style="display:flex;flex-direction:column;gap:.6rem;">
                <!-- Rendered by JS -->
            </div>
        </div>

        <!-- Formula Info -->
        <div class="athena-card">
            <h6 style="font-family:var(--font-display);font-weight:700;margin:0 0 .75rem;color:var(--text-primary);">
                📐 Formula Alignment Index
            </h6>
            <div style="background:var(--bg-input);border-radius:var(--radius-sm);padding:.85rem 1rem;font-family:var(--font-mono);font-size:.8rem;color:var(--text-primary);line-height:1.7;border:1px solid var(--border-color);">
                <span id="fAcademic" style="color:var(--pillar-academic);">w_a</span> × Academic_Score<br>
                + <span id="fCareer" style="color:var(--pillar-career);">w_c</span> × Career_Score<br>
                + <span id="fReputation" style="color:var(--pillar-reputation);">w_r</span> × Reputation_Score<br>
                + <span id="fEnergy" style="color:var(--pillar-energy);">w_e</span> × Energy_Score
            </div>
            <p style="font-size:.75rem;color:var(--text-muted);margin:.75rem 0 0;">
                Default PRD v1.1.0: Academic=<strong>0.4</strong>, Career=<strong>0.3</strong>, Reputation=<strong>0.2</strong>, Energy=<strong>0.1</strong>
            </p>
        </div>

    </div>
</div>

<style>
.athena-range { accent-color: var(--accent-gold); }
.athena-range.pillar-academic { accent-color: var(--pillar-academic); }
.athena-range.pillar-career   { accent-color: var(--pillar-career);   }
.athena-range.pillar-reputation { accent-color: var(--pillar-reputation); }
.athena-range.pillar-energy   { accent-color: var(--pillar-energy);   }
</style>

<script>
const baseUrl = document.querySelector('meta[name="base-url"]').getAttribute('content');
const pillars = ['academic', 'career', 'reputation', 'energy'];
const pillarColors = {
    academic: 'var(--pillar-academic)',
    career:   'var(--pillar-career)',
    reputation: 'var(--pillar-reputation)',
    energy:   'var(--pillar-energy)'
};
const pillarLabels = { academic: '🎓 Akademik', career: '💼 Karier', reputation: '🌟 Reputasi', energy: '⚡ Energi' };

function getVal(p) { return parseInt(document.getElementById('num' + cap(p)).value) || 0; }
function cap(s)    { return s.charAt(0).toUpperCase() + s.slice(1); }

function getTotal() { return pillars.reduce((s, p) => s + getVal(p), 0); }

function updateUI() {
    const total = getTotal();
    const ok    = Math.abs(total - 100) <= 0;
    document.getElementById('totalValue').textContent   = total + '%';
    document.getElementById('totalValue').style.color   = ok ? 'var(--accent-gold)' : (total > 100 ? '#e74c3c' : '#f39c12');
    document.getElementById('totalStatus').textContent  = ok ? '✓ Siap disimpan' : (total > 100 ? '⚠ Lebih dari 100%' : '⚠ Kurang dari 100%');
    document.getElementById('totalStatus').style.color  = ok ? '#2ecc71' : '#e74c3c';
    const barW = Math.min(total, 100);
    document.getElementById('totalBar').style.width     = barW + '%';
    document.getElementById('totalBar').style.background = ok ? 'var(--accent-gold)' : (total > 100 ? '#e74c3c' : '#f39c12');
    document.getElementById('btnSave').disabled = !ok;
    document.getElementById('btnSave').style.opacity   = ok ? '1' : '.5';

    // Update hidden inputs (3 decimal precision)
    pillars.forEach(p => {
        document.getElementById('hid' + cap(p)).value = (getVal(p) / 100).toFixed(3);
    });

    // Update formula display
    pillars.forEach(p => {
        document.getElementById('f' + cap(p)).textContent = (getVal(p) / 100).toFixed(2);
    });

    // Bar breakdown
    const bar = document.getElementById('barBreakdown');
    bar.innerHTML = pillars.map(p => {
        const pct = getVal(p);
        return `<div>
            <div class="d-flex justify-content-between mb-1" style="font-size:.8rem;">
                <span style="color:${pillarColors[p]};font-weight:600;">${pillarLabels[p]}</span>
                <span style="font-family:var(--font-mono);color:var(--text-primary);font-weight:700;">${pct}%</span>
            </div>
            <div style="height:6px;background:var(--bg-sidebar);border-radius:99px;overflow:hidden;">
                <div style="height:100%;width:${pct}%;background:${pillarColors[p]};border-radius:99px;transition:width .25s ease;"></div>
            </div>
        </div>`;
    }).join('');
}

function syncSlider(p) {
    document.getElementById('slider' + cap(p)).value = document.getElementById('num' + cap(p)).value;
    updateUI();
}
function syncNum(p) {
    document.getElementById('num' + cap(p)).value = document.getElementById('slider' + cap(p)).value;
    updateUI();
}

function resetDefault() {
    const defaults = { academic: 40, career: 30, reputation: 20, energy: 10 };
    pillars.forEach(p => {
        document.getElementById('num' + cap(p)).value    = defaults[p];
        document.getElementById('slider' + cap(p)).value = defaults[p];
    });
    document.getElementById('wLabel').value = 'Default V2 (PRD v1.1.0)';
    updateUI();
}

function saveWeights() {
    if (getTotal() !== 100) {
        AthenaOS.toast('Total bobot harus tepat 100%.', 'error'); return;
    }
    const data = {
        label:             document.getElementById('wLabel').value,
        weight_academic:   document.getElementById('hidAcademic').value,
        weight_career:     document.getElementById('hidCareer').value,
        weight_reputation: document.getElementById('hidReputation').value,
        weight_energy:     document.getElementById('hidEnergy').value,
    };
    AthenaOS.formPost(`${baseUrl}settings/save_alignment_weights`, data, (res) => {
        if (res.status) {
            AthenaOS.toast(res.message, 'success');
        } else {
            AthenaOS.toast(res.message || 'Gagal.', 'error');
        }
    });
}

// Init
updateUI();
</script>
