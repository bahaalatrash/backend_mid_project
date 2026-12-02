{{-- Shared <head> content: meta, fonts, framework assets and the application design system. --}}
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="csrf-token" content="{{ csrf_token() }}">

<title>{{ config('app.name', 'BookingSystem') }}</title>

<!-- Fonts -->
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

<!-- Scripts / Styles -->
@if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
    @vite(['resources/css/app.css', 'resources/js/app.js'])
@endif
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

<style>
    /* =========================================================
       Design tokens
       ========================================================= */
    :root {
        --bk-primary: #3157d5;
        --bk-primary-600: #2548b8;
        --bk-primary-700: #1e3a9a;
        --bk-primary-50: #eef2ff;
        --bk-primary-100: #dfe7ff;

        --bk-ink: #0f172a;
        --bk-text: #334155;
        --bk-muted: #64748b;
        --bk-line: #e5e9f2;
        --bk-page: #f4f6fb;
        --bk-surface: #ffffff;

        --bk-success: #15803d;
        --bk-success-bg: #e6f6ec;
        --bk-warning: #b45309;
        --bk-warning-bg: #fff3dc;
        --bk-danger: #b91c1c;
        --bk-danger-bg: #fdeaea;
        --bk-info: #0e7490;
        --bk-info-bg: #e0f4f8;
        --bk-secondary: #475569;
        --bk-secondary-bg: #eef1f6;

        --bk-radius: 14px;
        --bk-sidebar-w: 272px;
        --bk-shadow: 0 1px 2px rgba(15, 23, 42, .04), 0 8px 24px rgba(15, 23, 42, .045);

        --bs-primary: #3157d5;
        --bs-primary-rgb: 49, 87, 213;
        --bs-link-color: #3157d5;
        --bs-link-color-rgb: 49, 87, 213;
        --bs-link-hover-color: #2548b8;
        --bs-link-hover-color-rgb: 37, 72, 184;
        --bs-body-font-family: 'Inter', system-ui, -apple-system, 'Segoe UI', Roboto, sans-serif;
        --bs-body-color: #334155;
        --bs-body-bg: #f4f6fb;
        --bs-border-color: #e5e9f2;
    }

    /* =========================================================
       Base
       ========================================================= */
    body {
        font-family: 'Inter', system-ui, -apple-system, 'Segoe UI', Roboto, sans-serif;
        background: var(--bk-page);
        color: var(--bk-text);
        font-size: .92rem;
        -webkit-font-smoothing: antialiased;
    }

    a { text-decoration: none; }
    .overflow-y-hidden { overflow-y: hidden; }

    /* =========================================================
       Application shell: sidebar + topbar + content
       ========================================================= */
    .bk-sidebar {
        --bs-offcanvas-width: var(--bk-sidebar-w);
        --bs-offcanvas-bg: #0f172a;
        --bs-offcanvas-color: #aeb9d1;
        --bs-offcanvas-border-width: 0;
        --bs-offcanvas-padding-x: 0;
        --bs-offcanvas-padding-y: 0;
        --bs-offcanvas-zindex: 1045;
        display: flex;
        flex-direction: column;
        width: var(--bk-sidebar-w);
        background: #0f172a;
    }

    @media (min-width: 992px) {
        .bk-sidebar.offcanvas {
            visibility: visible !important;
            transform: none !important;
            transition: none;
            z-index: 1030;
        }
        .bk-main { margin-left: var(--bk-sidebar-w); }
        .bk-menu-toggle { display: none !important; }
    }

    .bk-sidebar-top {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 1.15rem 1.25rem;
        border-bottom: 1px solid rgba(255, 255, 255, .07);
    }

    .bk-brand { display: flex; align-items: center; gap: .7rem; color: #fff; }
    .bk-brand:hover { color: #fff; }

    .bk-brand-mark {
        width: 38px; height: 38px; flex: none;
        display: grid; place-items: center;
        border-radius: 11px; color: #fff;
        background: linear-gradient(135deg, #5b80ff, #3157d5);
        box-shadow: 0 6px 16px rgba(49, 87, 213, .35);
    }
    .bk-brand-mark svg { width: 22px; height: 22px; }

    .bk-brand-text strong { display: block; color: #fff; font-size: .98rem; font-weight: 700; line-height: 1.15; }
    .bk-brand-text small { color: #7f8cab; font-size: .72rem; letter-spacing: .04em; }

    .bk-nav { flex: 1; overflow-y: auto; padding: .75rem .85rem; }
    .bk-nav-label {
        padding: 1rem .65rem .4rem;
        color: #5f6c8a; font-size: .68rem; font-weight: 600;
        text-transform: uppercase; letter-spacing: .09em;
    }

    .bk-nav-link {
        display: flex; align-items: center; gap: .75rem;
        margin-bottom: 2px; padding: .6rem .75rem;
        border-radius: .6rem;
        color: #aeb9d1; font-size: .9rem; font-weight: 500;
        transition: background .15s ease, color .15s ease;
    }
    .bk-nav-link i { width: 1.25rem; font-size: 1.05rem; text-align: center; }
    .bk-nav-link:hover { background: rgba(255, 255, 255, .06); color: #fff; }
    .bk-nav-link.active { background: rgba(91, 128, 255, .2); color: #fff; }
    .bk-nav-link.active i { color: #9bb2ff; }

    .bk-sidebar-footer { padding: .9rem; border-top: 1px solid rgba(255, 255, 255, .07); }
    .bk-user { display: flex; align-items: center; gap: .7rem; padding: .3rem .4rem .8rem; min-width: 0; }
    .bk-avatar {
        width: 36px; height: 36px; flex: none;
        display: grid; place-items: center;
        border-radius: 50%; background: #26335a; color: #fff;
        font-size: .85rem; font-weight: 700;
    }
    .bk-user-meta { min-width: 0; }
    .bk-user-meta strong {
        display: block; overflow: hidden; color: #fff;
        font-size: .86rem; font-weight: 600;
        text-overflow: ellipsis; white-space: nowrap;
    }
    .bk-user-meta small { color: #7f8cab; font-size: .74rem; text-transform: capitalize; }
    .bk-user-actions { display: grid; grid-template-columns: 1fr 1fr; gap: .5rem; }
    .bk-user-actions form { margin: 0; }
    .bk-user-btn {
        display: flex; align-items: center; justify-content: center; gap: .4rem;
        width: 100%; padding: .5rem;
        border: 0; border-radius: .55rem;
        background: rgba(255, 255, 255, .06); color: #d3dbee;
        font-size: .8rem; font-weight: 600;
        transition: background .15s ease, color .15s ease;
    }
    .bk-user-btn:hover { background: rgba(255, 255, 255, .13); color: #fff; }

    .bk-main { display: flex; flex-direction: column; min-height: 100vh; }

    .bk-topbar {
        position: sticky; top: 0; z-index: 1020;
        display: flex; align-items: center; gap: .8rem;
        padding: .8rem 1.5rem;
        background: rgba(255, 255, 255, .92);
        backdrop-filter: blur(8px);
        border-bottom: 1px solid var(--bk-line);
    }
    .bk-menu-toggle {
        width: 40px; height: 40px; padding: 0;
        border: 1px solid var(--bk-line); background: #fff;
        font-size: 1.3rem; line-height: 1; color: var(--bk-ink);
    }
    .bk-topbar-title { margin: 0; color: var(--bk-ink); font-size: 1.15rem; font-weight: 700; letter-spacing: -.01em; }
    .bk-topbar-date { margin-left: auto; color: var(--bk-muted); font-size: .82rem; white-space: nowrap; }

    .bk-content { flex: 1; width: 100%; max-width: 1480px; margin: 0 auto; padding: 1.5rem; }
    .bk-footer { padding: 1rem 1.5rem 1.5rem; color: var(--bk-muted); font-size: .8rem; text-align: center; }

    @media (max-width: 575.98px) {
        .bk-content { padding: 1rem .85rem; }
        .bk-topbar { padding: .7rem .85rem; }
        .bk-topbar-date { display: none; }
    }

    /* =========================================================
       Cards & page sections
       ========================================================= */
    .bk-card {
        margin-bottom: 1.25rem;
        background: var(--bk-surface);
        border: 1px solid var(--bk-line);
        border-radius: var(--bk-radius);
        box-shadow: var(--bk-shadow);
    }
    .bk-card-header {
        display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 1rem;
        padding: 1.1rem 1.4rem;
        border-bottom: 1px solid var(--bk-line);
    }
    .bk-card-title { margin: 0; color: var(--bk-ink); font-size: 1.02rem; font-weight: 700; }
    .bk-card-sub { margin: .15rem 0 0; color: var(--bk-muted); font-size: .84rem; }
    .bk-card-body { padding: 1.4rem; }
    .bk-card-footer { padding: .9rem 1.4rem; border-top: 1px solid var(--bk-line); }
    .bk-card-footer nav { margin: 0; }

    .bk-toolbar { display: flex; flex-wrap: wrap; align-items: center; gap: .6rem; }

    .bk-narrow { max-width: 920px; }
    .bk-medium { max-width: 1080px; }

    /* =========================================================
       Buttons
       ========================================================= */
    .btn {
        --bs-btn-font-weight: 600;
        --bs-btn-font-size: .88rem;
        --bs-btn-padding-x: 1rem;
        --bs-btn-padding-y: .5rem;
        --bs-btn-border-radius: .6rem;
        display: inline-flex; align-items: center; justify-content: center; gap: .4rem;
        line-height: 1.25;
        transition: background-color .15s ease, border-color .15s ease, color .15s ease, box-shadow .15s ease;
    }
    .btn-sm {
        --bs-btn-padding-x: .7rem;
        --bs-btn-padding-y: .38rem;
        --bs-btn-font-size: .8rem;
        --bs-btn-border-radius: .5rem;
    }

    .btn-primary {
        --bs-btn-color: #fff; --bs-btn-bg: #3157d5; --bs-btn-border-color: #3157d5;
        --bs-btn-hover-color: #fff; --bs-btn-hover-bg: #2548b8; --bs-btn-hover-border-color: #2548b8;
        --bs-btn-active-color: #fff; --bs-btn-active-bg: #1e3a9a; --bs-btn-active-border-color: #1e3a9a;
        --bs-btn-focus-shadow-rgb: 49, 87, 213;
        --bs-btn-disabled-bg: #3157d5; --bs-btn-disabled-border-color: #3157d5;
    }
    .btn-secondary {
        --bs-btn-color: #334155; --bs-btn-bg: #fff; --bs-btn-border-color: #d6dce8;
        --bs-btn-hover-color: #0f172a; --bs-btn-hover-bg: #f4f6fb; --bs-btn-hover-border-color: #c3cbdb;
        --bs-btn-active-color: #0f172a; --bs-btn-active-bg: #e9edf5; --bs-btn-active-border-color: #c3cbdb;
        --bs-btn-focus-shadow-rgb: 100, 116, 139;
    }
    .btn-danger {
        --bs-btn-color: #fff; --bs-btn-bg: #dc2626; --bs-btn-border-color: #dc2626;
        --bs-btn-hover-color: #fff; --bs-btn-hover-bg: #b91c1c; --bs-btn-hover-border-color: #b91c1c;
        --bs-btn-active-color: #fff; --bs-btn-active-bg: #991b1b; --bs-btn-active-border-color: #991b1b;
        --bs-btn-focus-shadow-rgb: 220, 38, 38;
    }
    .btn-outline-danger {
        --bs-btn-color: #b91c1c; --bs-btn-border-color: #f1b5b5;
        --bs-btn-hover-color: #fff; --bs-btn-hover-bg: #dc2626; --bs-btn-hover-border-color: #dc2626;
        --bs-btn-active-color: #fff; --bs-btn-active-bg: #b91c1c; --bs-btn-active-border-color: #b91c1c;
        --bs-btn-focus-shadow-rgb: 220, 38, 38;
    }

    /* Soft (tinted) buttons: used for row-level actions */
    .btn-soft-primary {
        --bs-btn-color: #2548b8; --bs-btn-bg: #eaf0ff; --bs-btn-border-color: #eaf0ff;
        --bs-btn-hover-color: #fff; --bs-btn-hover-bg: #3157d5; --bs-btn-hover-border-color: #3157d5;
        --bs-btn-active-color: #fff; --bs-btn-active-bg: #2548b8; --bs-btn-active-border-color: #2548b8;
        --bs-btn-focus-shadow-rgb: 49, 87, 213;
    }
    .btn-soft-secondary {
        --bs-btn-color: #475569; --bs-btn-bg: #eef1f6; --bs-btn-border-color: #eef1f6;
        --bs-btn-hover-color: #fff; --bs-btn-hover-bg: #475569; --bs-btn-hover-border-color: #475569;
        --bs-btn-active-color: #fff; --bs-btn-active-bg: #334155; --bs-btn-active-border-color: #334155;
        --bs-btn-focus-shadow-rgb: 71, 85, 105;
    }
    .btn-soft-success {
        --bs-btn-color: #15803d; --bs-btn-bg: #e6f6ec; --bs-btn-border-color: #e6f6ec;
        --bs-btn-hover-color: #fff; --bs-btn-hover-bg: #16a34a; --bs-btn-hover-border-color: #16a34a;
        --bs-btn-active-color: #fff; --bs-btn-active-bg: #15803d; --bs-btn-active-border-color: #15803d;
        --bs-btn-focus-shadow-rgb: 22, 163, 74;
    }
    .btn-soft-warning {
        --bs-btn-color: #b45309; --bs-btn-bg: #fff3dc; --bs-btn-border-color: #fff3dc;
        --bs-btn-hover-color: #fff; --bs-btn-hover-bg: #d97706; --bs-btn-hover-border-color: #d97706;
        --bs-btn-active-color: #fff; --bs-btn-active-bg: #b45309; --bs-btn-active-border-color: #b45309;
        --bs-btn-focus-shadow-rgb: 217, 119, 6;
    }
    .btn-soft-danger {
        --bs-btn-color: #b91c1c; --bs-btn-bg: #fdeaea; --bs-btn-border-color: #fdeaea;
        --bs-btn-hover-color: #fff; --bs-btn-hover-bg: #dc2626; --bs-btn-hover-border-color: #dc2626;
        --bs-btn-active-color: #fff; --bs-btn-active-bg: #b91c1c; --bs-btn-active-border-color: #b91c1c;
        --bs-btn-focus-shadow-rgb: 220, 38, 38;
    }

    .btn-link-muted {
        --bs-btn-color: #64748b; --bs-btn-bg: transparent; --bs-btn-border-color: transparent;
        --bs-btn-hover-color: #0f172a; --bs-btn-hover-bg: #eef1f6; --bs-btn-hover-border-color: #eef1f6;
    }

    /* =========================================================
       Forms
       ========================================================= */
    .form-label { margin-bottom: .4rem; color: var(--bk-ink); font-size: .84rem; font-weight: 600; }

    .form-control,
    .form-select {
        min-height: 42px;
        padding: .6rem .8rem;
        border: 1px solid #d6dce8;
        border-radius: .6rem;
        background-color: #fff;
        color: var(--bk-ink);
        font-size: .92rem;
        line-height: 1.4;
        box-shadow: none;
    }
    .form-control::placeholder { color: #9aa6ba; }
    .form-control:focus,
    .form-select:focus {
        border-color: var(--bk-primary);
        outline: 0;
        box-shadow: 0 0 0 .2rem rgba(49, 87, 213, .15);
    }
    .form-control:disabled { background-color: #f1f4f9; color: var(--bk-muted); }
    .form-control.is-invalid,
    .form-select.is-invalid { border-color: #dc2626; background-image: none; padding-right: .8rem; }
    .form-control.is-invalid:focus { box-shadow: 0 0 0 .2rem rgba(220, 38, 38, .15); }

    .invalid-feedback { margin-top: .35rem; color: #b91c1c; font-size: .8rem; font-weight: 500; }
    ul.invalid-feedback { padding-left: 0; list-style: none; }

    .form-check-input { margin-top: .22em; border: 1px solid #b7c0d1; }
    .form-check-input:focus { border-color: var(--bk-primary); box-shadow: 0 0 0 .2rem rgba(49, 87, 213, .15); }
    .form-check-input[type=radio]:checked,
    .form-check-input[type=checkbox]:checked { background-color: var(--bk-primary); border-color: var(--bk-primary); }
    .form-check-label { color: var(--bk-text); font-size: .9rem; font-weight: 500; }

    .bk-radio-group { display: flex; flex-wrap: wrap; gap: .6rem; }
    .bk-radio-group .form-check {
        display: flex; align-items: center; gap: .55rem;
        margin: 0; padding: .55rem .9rem .55rem 2.3rem;
        position: relative;
        border: 1px solid #d6dce8; border-radius: .6rem; background: #fff;
    }
    .bk-radio-group .form-check-input { position: absolute; left: .9rem; margin: 0; }
    .bk-radio-group .form-check:has(.form-check-input:checked) { border-color: var(--bk-primary); background: var(--bk-primary-50); }
    .bk-radio-group .form-check-label { cursor: pointer; }

    .bk-form-actions {
        display: flex; flex-wrap: wrap; justify-content: flex-end; gap: .6rem;
        padding: 1rem 1.4rem;
        border-top: 1px solid var(--bk-line);
        background: #fafbfd;
        border-radius: 0 0 var(--bk-radius) var(--bk-radius);
    }

    /* =========================================================
       Tables
       ========================================================= */
    .bk-table { --bs-table-bg: transparent; margin: 0; color: var(--bk-text); font-size: .9rem; }
    .bk-table thead th {
        padding: .8rem 1.1rem;
        border-bottom: 1px solid var(--bk-line);
        background: #f8fafc; color: #64748b;
        font-size: .72rem; font-weight: 600;
        text-transform: uppercase; letter-spacing: .06em;
        white-space: nowrap;
    }
    .bk-table tbody td { padding: .9rem 1.1rem; border-bottom: 1px solid #eef1f6; vertical-align: middle; }
    .bk-table tbody tr:last-child td { border-bottom: 0; }
    .bk-table tbody tr:hover > * { background: #fafbff; }
    .bk-table .cell-strong { color: var(--bk-ink); font-weight: 600; }
    .bk-table .cell-muted { color: var(--bk-muted); }
    .bk-table .cell-nowrap { white-space: nowrap; }
    .bk-table .cell-clamp { max-width: 230px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
    .bk-table .cell-sub { display: block; max-width: 260px; overflow: hidden; margin-top: .1rem; color: var(--bk-muted); font-size: .8rem; font-weight: 400; text-overflow: ellipsis; white-space: nowrap; }
    .bk-table .cell-money { color: var(--bk-ink); font-weight: 700; font-variant-numeric: tabular-nums; white-space: nowrap; }
    .bk-table .col-actions { text-align: right; width: 1%; white-space: nowrap; }

    .bk-actions { display: inline-flex; align-items: center; justify-content: flex-end; flex-wrap: nowrap; gap: .4rem; }
    .bk-actions form { display: inline-flex; margin: 0; }

    .bk-empty { padding: 3rem 1rem; color: var(--bk-muted); text-align: center; }
    .bk-empty i { display: block; margin-bottom: .6rem; color: #b6c0d4; font-size: 2rem; }

    /* =========================================================
       Badges & chips
       ========================================================= */
    .bk-badge {
        display: inline-flex; align-items: center; gap: .4rem;
        padding: .28rem .7rem;
        border-radius: 999px;
        font-size: .75rem; font-weight: 600;
        text-transform: capitalize; white-space: nowrap;
    }
    .bk-badge::before { content: ""; width: 6px; height: 6px; border-radius: 50%; background: currentColor; }
    .bk-badge-lg { padding: .4rem .9rem; font-size: .82rem; }
    .bk-badge-success { background: var(--bk-success-bg); color: var(--bk-success); }
    .bk-badge-warning { background: var(--bk-warning-bg); color: var(--bk-warning); }
    .bk-badge-danger { background: var(--bk-danger-bg); color: var(--bk-danger); }
    .bk-badge-info { background: var(--bk-info-bg); color: var(--bk-info); }
    .bk-badge-secondary { background: var(--bk-secondary-bg); color: var(--bk-secondary); }
    .bk-badge-primary { background: var(--bk-primary-50); color: var(--bk-primary-600); }

    .bk-chip {
        display: inline-block; padding: .22rem .6rem;
        border-radius: .45rem;
        background: var(--bk-primary-50); color: var(--bk-primary-600);
        font-size: .76rem; font-weight: 600; text-transform: capitalize;
    }

    /* =========================================================
       Alerts (success / error / warning / info)
       ========================================================= */
    .bk-alert {
        display: flex; align-items: flex-start; gap: .7rem;
        margin-bottom: 1.1rem; padding: .85rem 1rem;
        border: 1px solid; border-radius: .8rem;
        font-size: .9rem; font-weight: 500;
    }
    .bk-alert.alert-dismissible { padding-right: 3rem; }
    .bk-alert > i { margin-top: .1rem; font-size: 1.05rem; }
    .bk-alert ul { margin: .25rem 0 0; padding-left: 1.1rem; font-weight: 400; }
    .bk-alert-success { background: #effaf3; border-color: #bfe6cd; color: #146c36; }
    .bk-alert-error { background: #fff1f1; border-color: #f5c2c2; color: #a31a1a; }
    .bk-alert-warning { background: #fff8e8; border-color: #f4dba5; color: #8a4a08; }
    .bk-alert-info { background: #eef7fb; border-color: #bde0ec; color: #0b5f78; }

    /* =========================================================
       Details pages
       ========================================================= */
    .bk-hero { display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 1rem; padding: 1.4rem; border-bottom: 1px solid var(--bk-line); }
    .bk-hero-main { display: flex; align-items: center; gap: 1rem; min-width: 0; }
    .bk-hero-icon {
        width: 54px; height: 54px; flex: none;
        display: grid; place-items: center;
        border-radius: 15px; background: var(--bk-primary-50); color: var(--bk-primary);
        font-size: 1.5rem;
    }
    .bk-hero-title { margin: 0; color: var(--bk-ink); font-size: 1.3rem; font-weight: 700; letter-spacing: -.01em; }
    .bk-hero-sub { margin: .2rem 0 0; color: var(--bk-muted); font-size: .88rem; }
    .bk-hero-side { display: flex; flex-wrap: wrap; align-items: center; gap: .6rem; }

    .bk-detail { height: 100%; padding: .9rem 1.05rem; border: 1px solid var(--bk-line); border-radius: .8rem; background: #f8fafc; }
    .bk-detail dt { margin-bottom: .3rem; color: var(--bk-muted); font-size: .7rem; font-weight: 600; text-transform: uppercase; letter-spacing: .06em; }
    .bk-detail dd { margin: 0; color: var(--bk-ink); font-weight: 600; word-break: break-word; }
    .bk-detail dd.is-mono { font-family: ui-monospace, SFMono-Regular, Menlo, Consolas, monospace; font-size: .88rem; font-weight: 500; }
    .bk-detail dd.is-money { font-size: 1.15rem; font-weight: 700; color: var(--bk-success); }
    .bk-detail dd.is-prose { font-weight: 400; color: var(--bk-text); line-height: 1.6; }

    /* =========================================================
       Dashboard
       ========================================================= */
    .bk-welcome {
        display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 1rem;
        margin-bottom: 1.25rem; padding: 1.6rem 1.8rem;
        border-radius: var(--bk-radius);
        background: linear-gradient(120deg, #1b2a63, #3157d5);
        color: #fff;
        box-shadow: 0 12px 28px rgba(49, 87, 213, .22);
    }
    .bk-welcome h2 { margin: 0 0 .25rem; color: #fff; font-size: 1.35rem; font-weight: 700; }
    .bk-welcome p { margin: 0; color: rgba(255, 255, 255, .78); font-size: .92rem; }
    .bk-welcome .btn-light { --bs-btn-color: #1e3a9a; font-weight: 600; }

    .bk-stat {
        display: flex; flex-direction: column; gap: .9rem;
        height: 100%; padding: 1.15rem 1.25rem;
        border: 1px solid var(--bk-line); border-radius: var(--bk-radius);
        background: var(--bk-surface); color: inherit;
        box-shadow: var(--bk-shadow);
        transition: transform .18s ease, box-shadow .18s ease, border-color .18s ease;
    }
    a.bk-stat:hover { transform: translateY(-2px); border-color: #cfd8ee; color: inherit; box-shadow: 0 12px 30px rgba(15, 23, 42, .09); }
    .bk-stat-top { display: flex; align-items: center; justify-content: space-between; gap: .5rem; }
    .bk-stat-label { color: var(--bk-muted); font-size: .82rem; font-weight: 600; }
    .bk-stat-icon { width: 40px; height: 40px; display: grid; place-items: center; border-radius: 11px; font-size: 1.15rem; }
    .bk-stat-value { color: var(--bk-ink); font-size: 2rem; font-weight: 700; line-height: 1; font-variant-numeric: tabular-nums; }
    .bk-stat-link { display: flex; align-items: center; gap: .3rem; margin-top: auto; color: var(--bk-primary); font-size: .8rem; font-weight: 600; }
    .bk-stat-primary .bk-stat-icon { background: var(--bk-primary-50); color: var(--bk-primary); }
    .bk-stat-success .bk-stat-icon { background: var(--bk-success-bg); color: var(--bk-success); }
    .bk-stat-warning .bk-stat-icon { background: var(--bk-warning-bg); color: var(--bk-warning); }
    .bk-stat-danger .bk-stat-icon { background: var(--bk-danger-bg); color: var(--bk-danger); }
    .bk-stat-info .bk-stat-icon { background: var(--bk-info-bg); color: var(--bk-info); }
    .bk-stat-secondary .bk-stat-icon { background: var(--bk-secondary-bg); color: var(--bk-secondary); }

    .bk-progress { display: flex; height: 12px; overflow: hidden; border-radius: 99px; background: #eef1f6; }
    .bk-progress span { display: block; height: 100%; }
    .bk-legend { margin: 1.1rem 0 0; padding: 0; list-style: none; }
    .bk-legend li { display: flex; align-items: center; gap: .6rem; padding: .5rem 0; border-bottom: 1px solid #eef1f6; font-size: .88rem; }
    .bk-legend li:last-child { border-bottom: 0; }
    .bk-legend .dot { width: 10px; height: 10px; flex: none; border-radius: 50%; }
    .bk-legend .name { flex: 1; color: var(--bk-text); font-weight: 500; }
    .bk-legend .num { color: var(--bk-ink); font-weight: 700; font-variant-numeric: tabular-nums; }
    .bk-legend .pct { min-width: 3.2rem; color: var(--bk-muted); text-align: right; font-size: .8rem; }

    .bk-quick {
        display: flex; align-items: center; gap: .75rem;
        margin-bottom: .6rem; padding: .7rem .85rem;
        border: 1px solid var(--bk-line); border-radius: .75rem;
        color: var(--bk-ink); font-size: .9rem; font-weight: 600;
        transition: border-color .15s ease, background .15s ease, color .15s ease;
    }
    .bk-quick:last-child { margin-bottom: 0; }
    .bk-quick i:first-child { width: 34px; height: 34px; display: grid; place-items: center; flex: none; border-radius: 9px; background: var(--bk-primary-50); color: var(--bk-primary); }
    .bk-quick i:last-child { margin-left: auto; color: #94a0b8; }
    .bk-quick:hover { border-color: #b9c7f5; background: var(--bk-primary-50); color: var(--bk-primary-600); }

    /* =========================================================
       Dropdowns, pagination
       ========================================================= */
    .dropdown-menu {
        padding: .4rem;
        border: 1px solid var(--bk-line); border-radius: .75rem;
        font-size: .88rem;
        box-shadow: 0 12px 32px rgba(15, 23, 42, .12);
    }
    .dropdown-item { padding: .5rem .75rem; border-radius: .5rem; font-weight: 500; color: var(--bk-text); }
    .dropdown-item:hover, .dropdown-item:focus { background: #f1f4f9; color: var(--bk-ink); }
    .dropdown-item.active, .dropdown-item:active { background: var(--bk-primary-50); color: var(--bk-primary-600); }
    .dropdown-menu .dropdown-item.is-capitalized { text-transform: capitalize; }

    .pagination {
        --bs-pagination-color: #334155;
        --bs-pagination-hover-color: #2548b8;
        --bs-pagination-hover-bg: #eef2ff;
        --bs-pagination-active-bg: #3157d5;
        --bs-pagination-active-border-color: #3157d5;
        --bs-pagination-border-color: #e5e9f2;
        --bs-pagination-focus-box-shadow: 0 0 0 .2rem rgba(49, 87, 213, .15);
        --bs-pagination-font-size: .85rem;
        margin-bottom: 0;
    }

    /* =========================================================
       Custom modal / dropdown components (Alpine powered)
       ========================================================= */
    .bk-modal { position: fixed; inset: 0; z-index: 1080; overflow-y: auto; padding: 1.5rem 1rem; }
    .bk-modal-backdrop { position: fixed; inset: 0; background: rgba(15, 23, 42, .55); }
    .bk-modal-dialog {
        position: relative; width: 100%; margin: 3rem auto 1.5rem; overflow: hidden;
        border-radius: var(--bk-radius); background: #fff;
        box-shadow: 0 25px 60px rgba(15, 23, 42, .3);
    }
    .bk-modal-body { padding: 1.6rem; }
    .bk-modal-actions { display: flex; justify-content: flex-end; gap: .6rem; margin-top: 1.5rem; }

    .bk-dropdown { position: relative; }
    .bk-dropdown-panel { position: absolute; z-index: 1050; margin-top: .5rem; }
    .bk-dropdown-panel.is-right { right: 0; }
    .bk-dropdown-panel.is-left { left: 0; }
    .bk-dropdown-content {
        padding: .4rem;
        border: 1px solid var(--bk-line); border-radius: .75rem; background: #fff;
        box-shadow: 0 12px 32px rgba(15, 23, 42, .12);
    }
    .bk-dropdown-link { display: block; width: 100%; padding: .5rem .75rem; border-radius: .5rem; color: var(--bk-text); font-size: .88rem; font-weight: 500; text-align: left; }
    .bk-dropdown-link:hover, .bk-dropdown-link:focus { background: #f1f4f9; color: var(--bk-ink); outline: 0; }

    /* =========================================================
       Guest / authentication screens
       ========================================================= */
    .bk-guest {
        min-height: 100vh;
        background:
            radial-gradient(900px 420px at 10% -10%, rgba(49, 87, 213, .14), transparent 60%),
            radial-gradient(700px 380px at 100% 110%, rgba(49, 87, 213, .10), transparent 60%),
            var(--bk-page);
    }
    .bk-guest-wrap { display: flex; flex-direction: column; align-items: center; justify-content: center; min-height: 100vh; padding: 2rem 1rem; }
    .bk-guest-brand { display: flex; align-items: center; gap: .7rem; margin-bottom: 1.5rem; color: var(--bk-ink); font-size: 1.2rem; font-weight: 700; }
    .bk-guest-brand:hover { color: var(--bk-ink); }
    .bk-guest-card {
        width: 100%; max-width: 440px; padding: 2rem;
        border: 1px solid var(--bk-line); border-radius: 18px;
        background: #fff; box-shadow: 0 20px 50px rgba(15, 23, 42, .08);
    }
    .bk-guest-foot { margin: 1.25rem 0 0; color: var(--bk-muted); font-size: .8rem; }
    .bk-auth-title { margin: 0 0 .25rem; color: var(--bk-ink); font-size: 1.3rem; font-weight: 700; letter-spacing: -.01em; }
    .bk-auth-sub { margin: 0 0 1.5rem; color: var(--bk-muted); font-size: .9rem; line-height: 1.55; }
    .bk-link { color: var(--bk-primary); font-size: .85rem; font-weight: 600; }
    .bk-link:hover { color: var(--bk-primary-600); text-decoration: underline; }
    button.bk-link { padding: 0; border: 0; background: none; }

    .bk-section-note { margin: 0 0 1.2rem; color: var(--bk-muted); font-size: .86rem; line-height: 1.55; }
    .bk-danger-zone { border-color: #f1c9c9; }
    .bk-danger-zone .bk-card-header { background: #fff7f7; border-radius: var(--bk-radius) var(--bk-radius) 0 0; }

    @media (max-width: 767.98px) {
        .bk-table { font-size: .84rem; }
        .bk-hero { padding: 1.1rem; }
        .bk-card-header, .bk-card-body, .bk-form-actions { padding-left: 1rem; padding-right: 1rem; }
    }
</style>
