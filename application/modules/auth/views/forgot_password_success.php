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
    <title>Instruksi Reset Password — AetherOS</title>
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

<div class="auth-card text-center">
    <div style="width:50px;height:50px;background:var(--pillar-career-soft);border:1px solid var(--pillar-career-glow);border-radius:50%;display:flex;align-items:center;justify-content:center;color:var(--pillar-career);font-size:1.5rem;margin:0 auto 1.25rem;">
        <i class="bi bi-shield-lock-fill"></i>
    </div>
    <h4 style="font-family:var(--font-display);font-weight:800;color:var(--text-primary);margin-bottom:.4rem;">Token Reset Dibuat</h4>
    <p style="color:var(--text-muted);font-size:.85rem;line-height:1.6;margin-bottom:1.5rem;">
        Token keamanan telah dibuat dan berlaku selama 1 jam. Silakan klik tombol di bawah untuk melanjutkan pembaruan password.
    </p>

    <div class="p-3 mb-3 text-start" style="background:var(--bg-input);border:1px solid var(--border-color);border-radius:12px;font-size:.78rem;">
        <span style="color:var(--text-muted);display:block;margin-bottom:.3rem;">Link Reset Password:</span>
        <a href="<?php echo $reset_token_url; ?>" class="font-mono text-break" style="color:var(--accent-gold);font-weight:600;"><?php echo $reset_token_url; ?></a>
    </div>

    <a href="<?php echo $reset_token_url; ?>" class="btn btn-success w-100 py-2.5 mb-3" style="background:var(--pillar-career-gradient);color:#fff;border:none;font-weight:700;font-size:.9rem;box-shadow:0 4px 14px var(--pillar-career-glow);">
        <i class="bi bi-arrow-right-circle me-1"></i> Buka Halaman Reset Password
    </a>

    <a href="<?php echo base_url('auth/login'); ?>" style="font-size:.83rem;color:var(--text-muted);text-decoration:none;">
        Kembali ke Login
    </a>
</div>

</body>
</html>
