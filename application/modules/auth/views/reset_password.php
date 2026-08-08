<!DOCTYPE html>
<html lang="id" data-theme="night">
<head>
    <script>
    (function() {
        try {
            var saved = localStorage.getItem('athena_theme');
            if (saved && (saved === 'night' || saved === 'light')) {
                document.documentElement.setAttribute('data-theme', saved);
            }
        } catch(e) {}
    })();
    </script>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ubah Password — AetherOS</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Inter:wght@400;500;600&family=JetBrains+Mono:wght@400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="<?php echo base_url('assets/css/theme.css'); ?>?v=<?php echo filemtime(FCPATH.'assets/css/theme.css'); ?>">
    <style>
        body { min-height:100vh; display:flex; align-items:center; justify-content:center; padding:1.5rem; }
    </style>
</head>
<body>

<div class="auth-card">
    <div class="text-center mb-4">
        <a href="<?php echo base_url(); ?>" class="d-inline-flex align-items-center gap-2 text-decoration-none mb-3">
            <span style="width:40px;height:40px;background:var(--accent-gold-gradient);border-radius:12px;display:flex;align-items:center;justify-content:center;color:#fff;font-size:1.2rem;box-shadow:0 0 16px var(--accent-gold-glow);">
                <i class="bi bi-shield-check"></i>
            </span>
            <span style="font-family:var(--font-display);font-size:1.4rem;font-weight:800;color:var(--text-primary);">AetherOS</span>
        </a>
        <h4 style="font-family:var(--font-display);font-weight:800;color:var(--text-primary);margin:0;">Ubah Password Baru</h4>
        <p style="color:var(--text-muted);font-size:.85rem;margin-top:.3rem;">Masukkan password baru untuk akun <strong><?php echo htmlspecialchars($email); ?></strong></p>
    </div>

    <?php if ($this->session->flashdata('error')): ?>
    <div class="alert alert-danger d-flex align-items-center gap-2 mb-3" style="font-size:.84rem;border-radius:10px;background:rgba(239,68,68,.12);border-color:#ef4444;color:#fca5a5;">
        <i class="bi bi-exclamation-triangle-fill"></i>
        <div><?php echo $this->session->flashdata('error'); ?></div>
    </div>
    <?php endif; ?>

    <form method="POST" action="<?php echo base_url('auth/reset_password?token='.$token); ?>">
        <input type="hidden" name="token" value="<?php echo htmlspecialchars($token); ?>">

        <div class="mb-3">
            <label class="form-label" style="font-size:.83rem;color:var(--text-secondary);font-weight:600;">Password Baru (Bcrypt)</label>
            <div class="input-group">
                <span class="input-group-text"><i class="bi bi-lock"></i></span>
                <input type="password" name="password" required minlength="6" placeholder="Minimal 6 karakter" class="form-control">
            </div>
        </div>

        <div class="mb-3">
            <label class="form-label" style="font-size:.83rem;color:var(--text-secondary);font-weight:600;">Konfirmasi Password Baru</label>
            <div class="input-group">
                <span class="input-group-text"><i class="bi bi-check-circle"></i></span>
                <input type="password" name="password_confirm" required minlength="6" placeholder="Ulangi password" class="form-control">
            </div>
        </div>

        <button type="submit" class="btn btn-warning w-100 mt-2 py-2.5" style="background:var(--accent-gold-gradient);color:#fff;border:none;font-weight:700;font-size:.9rem;box-shadow:0 4px 14px var(--accent-gold-glow);">
            <i class="bi bi-arrow-repeat me-1"></i> Perbarui Password
        </button>
    </form>

    <div class="text-center mt-4 pt-3" style="border-top:1px solid var(--border-color);font-size:.83rem;color:var(--text-muted);">
        Batal? <a href="<?php echo base_url('auth/login'); ?>" style="color:var(--accent-gold);font-weight:700;text-decoration:none;">Kembali ke Login</a>
    </div>
</div>

</body>
</html>
