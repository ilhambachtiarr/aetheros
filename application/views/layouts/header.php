<!DOCTYPE html>
<html lang="id" data-theme="<?php echo isset($current_theme) ? htmlspecialchars($current_theme) : 'night'; ?>">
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
    <meta name="base-url" content="<?php echo base_url(); ?>">
    <meta name="description" content="<?php echo isset($meta_description) ? htmlspecialchars($meta_description) : 'AetherOS — Personal Growth Operating System untuk melacak 4 pilar kehidupan: Akademik, Karier, Reputasi, dan Energi.'; ?>">
    <title><?php echo isset($page_title) ? htmlspecialchars($page_title) . ' — AetherOS' : 'AetherOS — Personal Growth OS'; ?></title>

    <!-- Google Fonts: Plus Jakarta Sans (Display) + Inter (Body) + JetBrains Mono (Code/Stats) -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Inter:wght@400;500;600&family=JetBrains+Mono:wght@400;600&display=swap" rel="stylesheet">

    <!-- Bootstrap 5.3.3 CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">

    <!-- Bootstrap Icons 1.11 -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <!-- Toastify JS CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/toastify-js/src/toastify.min.css">

    <!-- SweetAlert2 CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">

    <!-- AetherOS Theme CSS v2.0 -->
    <link rel="stylesheet" href="<?php echo base_url('assets/css/theme.css'); ?>?v=<?php echo filemtime(FCPATH.'assets/css/theme.css'); ?>">

    <!-- SweetAlert2 Custom Styles (to match AetherOS theme) -->
    <style>
        .athena-swal-popup { border-radius: 16px !important; }
        .athena-swal-confirm, .athena-swal-cancel { border-radius: 8px !important; font-family: 'Inter', sans-serif !important; font-weight: 600 !important; }
    </style>

    <?php if (isset($extra_css)): ?>
        <?php echo $extra_css; ?>
    <?php endif; ?>
</head>
<body>
<div class="app-wrapper">
