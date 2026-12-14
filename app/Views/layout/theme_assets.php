<meta name="color-scheme" content="light dark">
<script>
    (function () {
        try {
            var saved = localStorage.getItem('color-scheme');
            var meta = document.querySelector('meta[name="color-scheme"]');
            if (saved === 'light' || saved === 'dark') {
                if (meta) meta.content = saved;
            }
            var isDark = saved === 'dark' || (!saved && window.matchMedia('(prefers-color-scheme: dark)').matches);
            document.documentElement.classList.toggle('dark', isDark);
            document.documentElement.setAttribute('data-bs-theme', isDark ? 'dark' : 'light');
        } catch (e) {}
    })();
</script>

<style>
    :root {
        color-scheme: light dark;
    }
    html.dark {
        color-scheme: dark;
        --bs-body-bg: #161513;
        --bs-body-color: #efe9de;
        --bs-emphasis-color: #efe9de;
        --bs-secondary-color: #aaa398;
        --bs-border-color: rgba(239, 233, 222, 0.09);
        --text-main: #efe9de;
        --text-muted-green: #aaa398;
        --card-background: #1c1a18;
        --border-light: rgba(239, 233, 222, 0.09);
        --brand-forest-medium: #262421;
    }

    /* Tombol Toggle Theme untuk Auth & Admin */
    .btn-theme-toggle {
        width: 36px;
        height: 36px;
        border-radius: 8px;
        border: 1px solid rgba(31, 27, 22, 0.1);
        background: #efe9df;
        color: #1f1b16;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        transition: background-color 0.2s ease, border-color 0.2s ease, color 0.2s ease, transform 0.2s ease;
    }
    .btn-theme-toggle:hover {
        background: #e5ddd0;
    }
    html.dark .btn-theme-toggle {
        background: #262421;
        border-color: rgba(239, 233, 222, 0.12);
        color: #f59e0b;
    }
    html.dark .btn-theme-toggle:hover {
        background: #302d29;
    }

    /* Compact 2-Column Register Card */
    .login-card.login-card-wide {
        max-width: 660px !important;
        padding: 1.75rem 2rem !important;
    }
    .login-card.login-card-wide .login-form-group {
        margin-bottom: 0 !important;
    }
    .login-card-header-row {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 0.35rem;
    }

    /* Light Mode Guarantees */
    html:not(.dark) .login-brand,
    html:not(.dark) .login-brand span {
        color: #1f1b16 !important;
    }
    html:not(.dark) .login-brand i {
        color: #b45309 !important;
    }
    html:not(.dark) .forgot-password-link,
    html:not(.dark) .login-footer-text a {
        color: #b45309 !important;
        font-weight: 600;
    }
    html:not(.dark) .login-input {
        color: #1f1b16 !important;
    }

    /* =====================================================
       DARK MODE OVERRIDES: AUTH & ADMIN PANEL (WARM DARK)
       ===================================================== */
    html.dark body {
        background-color: #161513 !important;
        color: #efe9de !important;
    }
    html.dark .login-wrapper {
        background: radial-gradient(circle at top right, #231f1b 0%, #161513 60%) !important;
    }
    html.dark .login-card {
        background: #1c1a18 !important;
        border: 1px solid rgba(239, 233, 222, 0.09) !important;
        box-shadow: 0 24px 60px rgba(0, 0, 0, 0.45) !important;
    }
    html.dark .login-brand,
    html.dark .login-brand span,
    html.dark .login-brand i {
        color: #efe9de !important;
    }
    html.dark .login-brand i {
        color: #f59e0b !important;
    }
    html.dark .login-subtitle,
    html.dark .login-footer-text,
    html.dark .custom-control-label span {
        color: #aaa398 !important;
    }
    html.dark .login-form-label {
        color: #efe9de !important;
    }
    html.dark .login-input {
        background-color: #262421 !important;
        border-color: rgba(239, 233, 222, 0.12) !important;
        color: #efe9de !important;
    }
    html.dark .login-input::placeholder {
        color: #8a847a !important;
    }
    html.dark .login-input-group .input-icon,
    html.dark .password-toggle-btn {
        color: #aaa398 !important;
    }
    html.dark .btn-login {
        background: #f59e0b !important;
        color: #12110f !important;
        font-weight: 600 !important;
    }
    html.dark .forgot-password-link,
    html.dark .login-footer-text a {
        color: #f59e0b !important;
    }

    /* Admin Layout, Navbar, Notifications & Footer */
    html.dark .main-wrapper,
    html.dark .page-content {
        background-color: #161513 !important;
        color: #efe9de !important;
    }
    html.dark .navbar-custom {
        background-color: rgba(28, 26, 24, 0.92) !important;
        border-bottom-color: rgba(239, 233, 222, 0.08) !important;
    }
    html.dark .navbar-search-input {
        background-color: #262421 !important;
        border-color: rgba(239, 233, 222, 0.1) !important;
        color: #efe9de !important;
    }
    html.dark .navbar-search-input::placeholder,
    html.dark .navbar-search-btn {
        color: #8a847a !important;
    }
    html.dark .navbar-action-btn,
    html.dark .navbar-profile-btn,
    html.dark .btn-desktop-toggle,
    html.dark .sidebar-toggle-btn,
    html.dark .btn-quick-action {
        background-color: #262421 !important;
        color: #efe9de !important;
        border-color: rgba(239, 233, 222, 0.1) !important;
    }
    html.dark .navbar-profile-name,
    html.dark .navbar-profile-caret {
        color: #efe9de !important;
    }
    html.dark .dropdown-menu,
    html.dark .dropdown-menu-notification,
    html.dark .dropdown-menu-profile,
    html.dark .dropdown-menu-quick-action,
    html.dark .modal-content {
        background-color: #1c1a18 !important;
        border-color: rgba(239, 233, 222, 0.1) !important;
        color: #efe9de !important;
    }
    html.dark .notification-header,
    html.dark .notification-item,
    html.dark .notification-footer {
        border-color: rgba(239, 233, 222, 0.08) !important;
        background-color: transparent !important;
    }
    html.dark .notification-title,
    html.dark .notification-text,
    html.dark .notification-text strong {
        color: #efe9de !important;
    }
    html.dark .notification-time {
        color: #8a847a !important;
    }
    html.dark .btn-clear-all,
    html.dark .notification-footer {
        color: #f59e0b !important;
    }
    html.dark .dropdown-item,
    html.dark .dropdown-header {
        color: #efe9de !important;
    }
    html.dark .dropdown-item:hover {
        background-color: #262421 !important;
    }
    html.dark .page-header .page-title,
    html.dark h1, html.dark h2, html.dark h3, html.dark h4, html.dark h5, html.dark h6,
    html.dark .card-title,
    html.dark .form-section-title,
    html.dark .text-main,
    html.dark .text-dark:not(.badge):not(.bg-warning):not(.bg-info):not(.bg-light):not(.btn-warning):not(.btn-info):not(.btn-light) {
        color: #efe9de !important;
    }
    html.dark .bg-warning.text-dark,
    html.dark .bg-info.text-dark,
    html.dark .bg-light.text-dark,
    html.dark .badge.text-dark,
    html.dark .notification-icon.text-dark {
        color: #12110f !important;
    }
    html.dark .page-subtitle,
    html.dark .form-section-desc,
    html.dark .text-muted,
    html.dark .text-muted-green,
    html.dark .breadcrumb-item,
    html.dark .breadcrumb-item a {
        color: #aaa398 !important;
    }
    html.dark .card {
        background-color: #1c1a18 !important;
        border: 1px solid rgba(239, 233, 222, 0.08) !important;
        color: #efe9de !important;
    }
    html.dark .border {
        border-color: rgba(239, 233, 222, 0.1) !important;
    }
    html.dark hr {
        border-color: rgba(239, 233, 222, 0.1) !important;
        opacity: 1;
    }
    html.dark .footer-custom {
        background-color: #12110f !important;
        border-top-color: rgba(239, 233, 222, 0.08) !important;
        color: #aaa398 !important;
    }
    html.dark .footer-logo,
    html.dark .footer-link {
        color: #efe9de !important;
    }
    html.dark .form-control,
    html.dark .form-select,
    html.dark .input-group-text,
    html.dark .form-control.bg-light {
        background-color: #262421 !important;
        border-color: rgba(239, 233, 222, 0.12) !important;
        color: #efe9de !important;
    }
    html.dark .form-control::placeholder {
        color: #8a847a !important;
    }
    html.dark .form-label {
        color: #efe9de !important;
    }
    html.dark .btn-light {
        background-color: #262421 !important;
        border-color: rgba(239, 233, 222, 0.12) !important;
        color: #efe9de !important;
    }
    html.dark .btn-primary {
        --bs-btn-bg: #f59e0b;
        --bs-btn-border-color: #f59e0b;
        --bs-btn-color: #12110f;
        --bs-btn-hover-bg: #fbbf24;
        --bs-btn-hover-border-color: #fbbf24;
        --bs-btn-hover-color: #12110f;
    }
    html.dark .btn-outline-primary {
        --bs-btn-color: #f59e0b;
        --bs-btn-border-color: rgba(245, 158, 11, 0.45);
        --bs-btn-hover-bg: #f59e0b;
        --bs-btn-hover-border-color: #f59e0b;
        --bs-btn-hover-color: #12110f;
    }

    /* Tables & Smart Table Dark Mode */
    html.dark .table-custom,
    html.dark .table-custom td,
    html.dark .table-custom th,
    html.dark .smart-table tbody td {
        color: #efe9de !important;
        border-color: rgba(239, 233, 222, 0.08) !important;
    }
    html.dark .table-custom th {
        background-color: #262421 !important;
        color: #aaa398 !important;
        border-bottom-color: rgba(239, 233, 222, 0.1) !important;
    }
    html.dark .table-custom tbody tr:hover {
        background-color: #262421 !important;
    }
    html.dark .smart-table thead th {
        background: #262421 !important;
        color: #aaa398 !important;
    }
    html.dark .smart-table thead th[data-sort]:hover {
        color: #f59e0b !important;
    }
    html.dark .smart-table tbody tr {
        background: #1c1a18 !important;
        box-shadow: 0 1px 4px rgba(0, 0, 0, 0.25) !important;
    }
    html.dark .smart-table tbody tr:hover {
        background: #262421 !important;
    }
    html.dark .smart-table tbody tr.is-selected {
        background: #2d261b !important;
    }
    html.dark .smart-table-footer {
        color: #aaa398 !important;
    }
    html.dark .filter-chip {
        background: #1c1a18 !important;
        border-color: rgba(239, 233, 222, 0.12) !important;
        color: #efe9de !important;
    }
    html.dark .filter-chip.active {
        background: #f59e0b !important;
        color: #12110f !important;
        border-color: #f59e0b !important;
    }
    html.dark .pill-neutral {
        background: #262421 !important;
        color: #efe9de !important;
    }
    html.dark .bg-dark-subtle {
        background-color: #262421 !important;
        color: #efe9de !important;
    }

    /* Sidebar Default Minimized -> Expand on Hover (Desktop >= 992px) */
    @media (min-width: 992px) {
        body.sidebar-minimized .sidebar-wrapper {
            width: 80px;
            transition: width 0.28s cubic-bezier(0.22, 1, 0.36, 1), padding 0.28s cubic-bezier(0.22, 1, 0.36, 1), box-shadow 0.28s ease;
            z-index: 1045;
        }
        body.sidebar-minimized .sidebar-wrapper:hover {
            width: 280px;
            padding: 2rem 1.5rem;
            align-items: stretch;
            box-shadow: 0 20px 50px rgba(0, 0, 0, 0.28);
        }
        body.sidebar-minimized .sidebar-wrapper:hover .sidebar-brand {
            padding-left: 0.75rem;
            justify-content: flex-start;
        }
        body.sidebar-minimized .sidebar-wrapper:hover .sidebar-brand span,
        body.sidebar-minimized .sidebar-wrapper:hover .sidebar-menu-link span,
        body.sidebar-minimized .sidebar-wrapper:hover .sidebar-menu-badge,
        body.sidebar-minimized .sidebar-wrapper:hover .sidebar-profile-info {
            display: inline-block !important;
        }
        body.sidebar-minimized .sidebar-wrapper:hover .sidebar-menu-title {
            display: block !important;
        }
        body.sidebar-minimized .sidebar-wrapper:hover .sidebar-menu-link {
            justify-content: flex-start;
            padding: 0.875rem 1.125rem;
        }
        body.sidebar-minimized .sidebar-wrapper:hover .sidebar-menu-link.active::before {
            left: -1.5rem;
        }
        body.sidebar-minimized .sidebar-wrapper:hover .sidebar-profile {
            padding: 0.875rem;
            justify-content: flex-start;
            border: 1px solid rgba(255, 255, 255, 0.08);
            background-color: rgba(255, 255, 255, 0.03);
        }
    }

    /* Numeric Notification Badge on Admin Bell */
    .navbar-action-badge-count {
        position: absolute;
        top: -5px;
        right: -5px;
        min-width: 18px;
        height: 18px;
        padding: 0 5px;
        border-radius: 9999px;
        background-color: #ef4444;
        color: #ffffff;
        font-size: 10px;
        font-weight: 800;
        line-height: 18px;
        text-align: center;
        border: 2px solid #ffffff;
        box-shadow: 0 2px 6px rgba(239, 68, 68, 0.45);
    }
    html.dark .navbar-action-badge-count {
        border-color: #1c1a18;
    }
</style>

<script>
window.DMBotzZTheme = {
    isDark() {
        return document.documentElement.classList.contains('dark');
    },
    syncIcons() {
        var dark = this.isDark();
        document.documentElement.setAttribute('data-bs-theme', dark ? 'dark' : 'light');
        document.querySelectorAll('[data-theme-icon]').forEach(function (icon) {
            icon.className = dark ? 'bi bi-sun-fill' : 'bi bi-moon-stars-fill';
        });
        document.querySelectorAll('[data-theme-toggle-btn]').forEach(function (btn) {
            btn.setAttribute('aria-label', dark ? 'Aktifkan mode terang' : 'Aktifkan mode gelap');
            btn.setAttribute('title', dark ? 'Mode Terang' : 'Mode Gelap');
        });
    },
    toggle() {
        var nextDark = !this.isDark();
        document.documentElement.classList.toggle('dark', nextDark);
        var meta = document.querySelector('meta[name="color-scheme"]');
        try {
            var mq = window.matchMedia('(prefers-color-scheme: dark)');
            if ((nextDark && mq.matches) || (!nextDark && !mq.matches)) {
                localStorage.removeItem('color-scheme');
                if (meta) meta.content = 'light dark';
            } else {
                localStorage.setItem('color-scheme', nextDark ? 'dark' : 'light');
                if (meta) meta.content = nextDark ? 'dark' : 'light';
            }
        } catch (e) {}
        this.syncIcons();
    }
};
document.addEventListener('DOMContentLoaded', function () {
    window.DMBotzZTheme.syncIcons();
});
</script>
