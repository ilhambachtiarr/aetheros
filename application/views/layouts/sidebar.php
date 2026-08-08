<?php
// Determine the active URI segment to highlight the correct nav link
$active_segment = $this->uri->segment(1) ?: 'dashboard';
?>

<!-- ============================================================
     APP SIDEBAR
     ============================================================ -->
<nav class="app-sidebar" id="app-sidebar">

    <!-- Brand Header -->
    <div class="sidebar-header">
        <a href="<?php echo base_url('dashboard'); ?>" class="sidebar-brand">
            <span class="logo-icon">
                <i class="bi bi-compass"></i>
            </span>
            <span>AetherOS</span>
        </a>
    </div>

    <!-- Navigation Links -->
    <div class="sidebar-nav">

        <!-- Main nav -->
        <p class="nav-section-title">Navigation</p>

        <a href="<?php echo base_url('dashboard'); ?>"
           class="nav-link <?php echo ($active_segment === 'dashboard') ? 'active' : ''; ?>">
            <i class="bi bi-grid-1x2-fill fs-5"></i>
            <span>Dashboard</span>
        </a>

        <!-- Pillars Section -->
        <p class="nav-section-title mt-3">4 Pilar Utama</p>

        <a href="<?php echo base_url('academic'); ?>"
           class="nav-link <?php echo ($active_segment === 'academic') ? 'active' : ''; ?>">
            <span class="pillar-dot academic"></span>
            <span>Akademik</span>
            <i class="bi bi-mortarboard-fill ms-auto fs-6 opacity-75"></i>
        </a>

        <a href="<?php echo base_url('career'); ?>"
           class="nav-link <?php echo ($active_segment === 'career') ? 'active' : ''; ?>">
            <span class="pillar-dot career"></span>
            <span>Karier</span>
            <i class="bi bi-briefcase-fill ms-auto fs-6 opacity-75"></i>
        </a>

        <a href="<?php echo base_url('reputation'); ?>"
           class="nav-link <?php echo ($active_segment === 'reputation') ? 'active' : ''; ?>">
            <span class="pillar-dot reputation"></span>
            <span>Reputasi</span>
            <i class="bi bi-stars ms-auto fs-6 opacity-75"></i>
        </a>

        <a href="<?php echo base_url('energy'); ?>"
           class="nav-link <?php echo ($active_segment === 'energy') ? 'active' : ''; ?>">
            <span class="pillar-dot energy"></span>
            <span>Energi</span>
            <i class="bi bi-lightning-charge-fill ms-auto fs-6 opacity-75"></i>
        </a>

        <!-- System Section -->
        <p class="nav-section-title mt-3">System & AI Engine</p>

        <a href="<?php echo base_url('intelligence'); ?>"
           class="nav-link <?php echo ($active_segment === 'intelligence') ? 'active' : ''; ?>">
            <i class="bi bi-cpu-fill fs-5 text-warning"></i>
            <span>Intelligence</span>
        </a>

        <a href="<?php echo base_url('search'); ?>"
           class="nav-link <?php echo ($active_segment === 'search') ? 'active' : ''; ?>">
            <i class="bi bi-search fs-5 text-info"></i>
            <span>Global Search</span>
        </a>

        <a href="<?php echo base_url('settings'); ?>"
           class="nav-link <?php echo ($active_segment === 'settings') ? 'active' : ''; ?>">
            <i class="bi bi-gear-fill fs-5"></i>
            <span>Settings</span>
        </a>

    </div><!-- /.sidebar-nav -->

    <!-- Sidebar Footer: App Version -->
    <div style="padding: 1rem 1.5rem; border-top: 1px solid var(--border-color);">
        <small style="color: var(--text-muted); font-size: 0.72rem;">
            AetherOS <strong style="color: var(--accent-gold)">v2.0</strong>
        </small>
    </div>

</nav><!-- /.app-sidebar -->

<!-- Mobile Sidebar Backdrop Overlay -->
<div class="sidebar-overlay" id="sidebar-overlay" onclick="AetherOS.closeSidebar()"></div>
