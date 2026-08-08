/**
 * AthenaOS — Global JavaScript Utility Module
 * Version: 1.3.0 (Instant Theme Switch, Mobile Sidebar Engine & Safe Confirmation)
 */
const AthenaOS = (() => {

    // ---------------------------------------------------------------------------
    // Toast Notifications (via Toastify JS)
    // ---------------------------------------------------------------------------
    const toast = (message, type = 'success', duration = 3500) => {
        const styles = {
            success: { bg: 'linear-gradient(135deg, #059669, #10b981)', icon: '✓' },
            error:   { bg: 'linear-gradient(135deg, #dc2626, #ef4444)', icon: '✕' },
            warning: { bg: 'linear-gradient(135deg, #d97706, #f59e0b)', icon: '⚠' },
            info:    { bg: 'linear-gradient(135deg, #2563eb, #6366f1)', icon: 'ℹ' },
        };
        const s = styles[type] || styles.info;
        if (typeof Toastify !== 'undefined') {
            Toastify({
                text: `${s.icon}  ${message}`,
                duration,
                gravity: 'bottom',
                position: 'right',
                stopOnFocus: true,
                style: {
                    background: s.bg,
                    borderRadius: '12px',
                    fontFamily: "'Inter', sans-serif",
                    fontSize: '0.9rem',
                    fontWeight: '600',
                    padding: '0.75rem 1.25rem',
                    boxShadow: '0 8px 24px rgba(0,0,0,0.25)',
                },
            }).showToast();
        }
    };

    // ---------------------------------------------------------------------------
    // Mobile Sidebar Drawer Toggle & Overlay
    // ---------------------------------------------------------------------------
    const toggleSidebar = () => {
        const sidebar = document.getElementById('app-sidebar');
        const overlay = document.getElementById('sidebar-overlay');
        if (sidebar) sidebar.classList.toggle('show');
        if (overlay) overlay.classList.toggle('show');
    };

    const closeSidebar = () => {
        const sidebar = document.getElementById('app-sidebar');
        const overlay = document.getElementById('sidebar-overlay');
        if (sidebar) sidebar.classList.remove('show');
        if (overlay) overlay.classList.remove('show');
    };

    // ---------------------------------------------------------------------------
    // Confirm Delete Dialog (via SweetAlert2 with native fallback)
    // ---------------------------------------------------------------------------
    const confirmDelete = (title, text, onConfirm) => {
        const isDark = document.documentElement.getAttribute('data-theme') === 'night';
        if (typeof Swal !== 'undefined') {
            Swal.fire({
                title: title || 'Yakin ingin menghapus?',
                text: text || 'Tindakan ini tidak dapat dibatalkan.',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Ya, Hapus',
                cancelButtonText: 'Batal',
                reverseButtons: true,
                customClass: {
                    popup:         'athena-swal-popup',
                    title:         'athena-swal-title',
                    htmlContainer: 'athena-swal-text',
                    confirmButton: 'athena-swal-confirm',
                    cancelButton:  'athena-swal-cancel',
                },
                background:        isDark ? '#172033' : '#ffffff',
                color:             isDark ? '#f8fafc' : '#0f172a',
                confirmButtonColor: '#ef4444',
                cancelButtonColor:  isDark ? '#374151' : '#cbd5e1',
            }).then((result) => {
                if (result.isConfirmed && typeof onConfirm === 'function') {
                    onConfirm();
                }
            });
        } else {
            // Native browser fallback if SweetAlert2 is blocked or loading
            if (confirm(`${title || 'Yakin ingin menghapus?'}\n\n${text || ''}`)) {
                if (typeof onConfirm === 'function') {
                    onConfirm();
                }
            }
        }
    };

    // ---------------------------------------------------------------------------
    // Theme Toggle (Instant Local Switch + Background Server Sync)
    // ---------------------------------------------------------------------------
    const toggleTheme = () => {
        const html = document.documentElement;
        const current = html.getAttribute('data-theme') || 'night';
        const next = current === 'night' ? 'light' : 'night';

        // 1. Instant DOM & LocalStorage update for immediate fluid feedback
        html.setAttribute('data-theme', next);
        try { localStorage.setItem('athena_theme', next); } catch(e) {}

        const btn = document.getElementById('theme-toggle-btn');
        if (btn) {
            btn.innerHTML = next === 'night'
                ? '<i class="bi bi-moon-stars-fill"></i>'
                : '<i class="bi bi-sun-fill"></i>';
        }

        const label = document.getElementById('current-theme-label');
        if (label) {
            label.textContent = `${next.toUpperCase()} MODE`;
        }

        toast(`Tema beralih ke ${next === 'night' ? 'Night' : 'Light'} Mode`, 'info', 2000);

        // Dispatch custom themeChanged event for Chart.js and reactive components
        document.dispatchEvent(new CustomEvent('themeChanged', { detail: { theme: next } }));

        // 2. Background sync to database
        const baseUrl = document.querySelector('meta[name="base-url"]')
            ? document.querySelector('meta[name="base-url"]').getAttribute('content')
            : '/AthenaOS/';

        fetch(`${baseUrl}settings/toggle_theme`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
                'X-Requested-With': 'XMLHttpRequest',
            },
            body: `theme=${next}`,
        }).catch(err => console.warn('Server theme sync warning:', err));
    };

    // ---------------------------------------------------------------------------
    // CSRF-safe form submit helper
    // ---------------------------------------------------------------------------
    const formPost = (url, data, onSuccess, onError) => {
        fetch(url, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
                'X-Requested-With': 'XMLHttpRequest',
            },
            body: new URLSearchParams(data).toString(),
        })
        .then(r => r.json())
        .then(json => { if (typeof onSuccess === 'function') onSuccess(json); })
        .catch(err => { if (typeof onError === 'function') onError(err); });
    };

    // ---------------------------------------------------------------------------
    // Bespoke Custom Dropdown Select Engine
    // ---------------------------------------------------------------------------
    const initCustomSelects = (container = document) => {
        container.querySelectorAll('select.form-select:not(.no-custom-select)').forEach(select => {
            if (select.dataset.athenaCustomInit) return;
            select.dataset.athenaCustomInit = "true";

            // Hide original select element visually
            select.style.display = 'none';

            // Create custom select wrapper
            const wrapper = document.createElement('div');
            wrapper.className = 'athena-select-wrapper';

            const trigger = document.createElement('div');
            trigger.className = 'athena-select-trigger';

            const getSelectedOption = () => select.options[select.selectedIndex] || select.options[0];
            let currentOption = getSelectedOption();

            trigger.innerHTML = `<span class="trigger-label">${currentOption ? currentOption.text : 'Pilih...'}</span><i class="bi bi-chevron-down arrow-icon"></i>`;

            const menu = document.createElement('div');
            menu.className = 'athena-select-menu';

            const populateMenu = () => {
                menu.innerHTML = '';
                Array.from(select.options).forEach((opt) => {
                    const item = document.createElement('div');
                    item.className = `athena-select-option ${opt.selected ? 'selected' : ''}`;
                    item.innerHTML = `<span>${opt.text}</span>${opt.selected ? '<i class="bi bi-check2"></i>' : ''}`;

                    item.addEventListener('click', (e) => {
                        e.stopPropagation();
                        select.value = opt.value;
                        select.dispatchEvent(new Event('change', { bubbles: true }));

                        trigger.querySelector('.trigger-label').textContent = opt.text;
                        populateMenu();
                        wrapper.classList.remove('open');
                    });
                    menu.appendChild(item);
                });
            };

            populateMenu();

            wrapper.appendChild(trigger);
            wrapper.appendChild(menu);

            trigger.addEventListener('click', (e) => {
                e.stopPropagation();
                document.querySelectorAll('.athena-select-wrapper.open').forEach(w => {
                    if (w !== wrapper) w.classList.remove('open');
                });
                wrapper.classList.toggle('open');
            });

            // Listen for native select change if changed programmatically
            select.addEventListener('change', () => {
                const sel = select.options[select.selectedIndex];
                if (sel) {
                    trigger.querySelector('.trigger-label').textContent = sel.text;
                    populateMenu();
                }
            });

            select.parentNode.insertBefore(wrapper, select.nextSibling);
        });
    };

    // Auto restore stored theme preference on load & close sidebar on nav link click (mobile)
    document.addEventListener('DOMContentLoaded', () => {
        try {
            const savedTheme = localStorage.getItem('athena_theme');
            if (savedTheme && (savedTheme === 'night' || savedTheme === 'light')) {
                document.documentElement.setAttribute('data-theme', savedTheme);
                const btn = document.getElementById('theme-toggle-btn');
                if (btn) {
                    btn.innerHTML = savedTheme === 'night'
                        ? '<i class="bi bi-moon-stars-fill"></i>'
                        : '<i class="bi bi-sun-fill"></i>';
                }
            }

            // Initialize bespoke custom dropdowns
            initCustomSelects();

            // Re-init custom dropdowns when any Bootstrap modal is shown
            document.addEventListener('shown.bs.modal', (e) => {
                initCustomSelects(e.target);
            });

            // Global click to close open dropdowns
            document.addEventListener('click', () => {
                document.querySelectorAll('.athena-select-wrapper.open').forEach(w => w.classList.remove('open'));
            });

            // Auto close mobile sidebar when clicking any navigation link
            document.querySelectorAll('.sidebar-nav .nav-link').forEach(link => {
                link.addEventListener('click', () => {
                    if (window.innerWidth < 992) {
                        closeSidebar();
                    }
                });
            });

            // Global Tab State Persistence (Restore & Save)
            const pagePath = window.location.pathname;
            const savedTab = localStorage.getItem('athena_activeTab_' + pagePath);
            if (savedTab) {
                const tabButton = document.querySelector(`button[data-bs-toggle="tab"][data-bs-target="${savedTab}"]`);
                if (tabButton && typeof bootstrap !== 'undefined') {
                    const tab = new bootstrap.Tab(tabButton);
                    tab.show();
                }
            }
            
            document.querySelectorAll('button[data-bs-toggle="tab"]').forEach(tab => {
                tab.addEventListener('shown.bs.tab', (e) => {
                    const target = e.target.getAttribute('data-bs-target');
                    if (target) {
                        localStorage.setItem('athena_activeTab_' + pagePath, target);
                    }
                });
            });

        } catch(e) {}
    });

    // ---------------------------------------------------------------------------
    // Public API
    // ---------------------------------------------------------------------------
    return { toast, confirmDelete, toggleTheme, formPost, toggleSidebar, closeSidebar, initCustomSelects };

})();


// AetherOS Alias for JS helper namespace
window.AetherOS = AthenaOS;
