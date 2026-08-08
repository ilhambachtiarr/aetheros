</main><!-- /.app-content -->

<!-- ============================================================
     APP FOOTER
     ============================================================ -->
<footer class="app-footer">
    <div>
        <strong style="font-family: var(--font-display); color: var(--text-primary);">AetherOS</strong>
        <span style="margin: 0 0.5rem; color: var(--text-muted);">&mdash;</span>
        <span style="color: var(--text-secondary);">Personal Growth Operating System</span>
    </div>
    <div class="d-flex align-items-center gap-2">
        <span style="background: var(--accent-gold-soft); color: var(--accent-gold); font-family: var(--font-mono); font-size: 0.72rem; font-weight: 700; padding: 0.2rem 0.6rem; border-radius: 20px; border: 1px solid var(--accent-gold-glow);">v2.0</span>
        &middot;
        <span>Ilham Bachtiar</span>
    </div>
</footer>

</div><!-- /.main-container -->
</div><!-- /.app-wrapper -->

<!-- ============================================================
     VENDOR JS (CDN)
     ============================================================ -->
<!-- Bootstrap 5 Bundle (includes Popper) -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<!-- Toastify JS -->
<script src="https://cdn.jsdelivr.net/npm/toastify-js/src/toastify.min.js"></script>

<!-- SweetAlert2 -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<!-- Chart.js (for Growth Compass radar and weight charts) -->
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.4/dist/chart.umd.min.js"></script>

<!-- AetherOS Global JS -->
<script src="<?php echo base_url('assets/js/athenaos.js'); ?>?v=<?php echo filemtime(FCPATH.'assets/js/athenaos.js'); ?>"></script>

<?php if (isset($extra_js)): ?>
    <?php echo $extra_js; ?>
<?php endif; ?>

</body>
</html>
