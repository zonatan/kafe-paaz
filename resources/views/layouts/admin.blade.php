<!DOCTYPE html>
<html lang="id" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin') — Kafe Paaz</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&family=DM+Sans:opsz,wght@9..40,300;9..40,400;9..40,500;9..40,600&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">

    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        :root {
            /* Brand */
            --ink:          #0F0D0A;
            --ink-2:        #1E1A14;
            --rust:         #B84A2E;
            --rust-dark:    #8C3621;
            --rust-dim:     #3D1A0F;
            --rust-glow:    rgba(184,74,46,.18);
            --gold:         #D4A053;
            --gold-light:   #F5E6C8;

            /* Sidebar */
            --sb-bg:        #131008;
            --sb-border:    rgba(255,255,255,.07);
            --sb-text:      rgba(255,255,255,.52);
            --sb-text-hov:  rgba(255,255,255,.88);
            --sb-active-bg: rgba(184,74,46,.22);
            --sb-width:     248px;

            /* Surface */
            --bg:           #F5F2EE;
            --surface:      #FFFFFF;
            --surface-2:    #FAF8F5;
            --surface-3:    #F2EEE9;
            --border:       #E8E3DC;
            --border-2:     #D5CFC6;

            /* Text */
            --t1:  #16120C;
            --t2:  #5A5248;
            --t3:  #9C9188;

            /* Status */
            --s-pending:    #C07D2A;
            --s-confirmed:  #2672B5;
            --s-processing: #7C40AA;
            --s-ready:      #2A8A52;
            --s-completed:  #1A7A6A;
            --s-cancelled:  #7A7268;

            /* Radii */
            --r-xs:  4px;
            --r-sm:  7px;
            --r-md:  11px;
            --r-lg:  16px;
            --r-xl:  22px;

            /* Shadows */
            --sh-sm: 0 1px 3px rgba(15,13,10,.06), 0 1px 2px rgba(15,13,10,.04);
            --sh-md: 0 4px 16px rgba(15,13,10,.09), 0 2px 4px rgba(15,13,10,.04);
            --sh-lg: 0 12px 40px rgba(15,13,10,.14), 0 4px 8px rgba(15,13,10,.06);

            --topbar-h: 60px;
            --transition: .18s cubic-bezier(.4,0,.2,1);
        }

        html, body { height: 100%; }
        body {
            font-family: 'Plus Jakarta Sans', 'DM Sans', sans-serif;
            font-size: 13.5px;
            color: var(--t1);
            background: var(--bg);
            display: flex;
            overflow: hidden;
        }

        /* ══════════════════════════════════════
           SIDEBAR
        ══════════════════════════════════════ */
        .sidebar {
            width: var(--sb-width);
            min-height: 100vh;
            background: var(--sb-bg);
            display: flex;
            flex-direction: column;
            position: fixed;
            left: 0; top: 0; bottom: 0;
            z-index: 100;
            overflow: hidden;
        }

        /* subtle noise texture overlay */
        .sidebar::after {
            content: '';
            position: absolute;
            inset: 0;
            background-image: url("data:image/svg+xml,%3Csvg viewBox='0 0 200 200' xmlns='http://www.w3.org/2000/svg'%3E%3Cfilter id='n'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='0.9' numOctaves='4' stitchTiles='stitch'/%3E%3C/filter%3E%3Crect width='100%25' height='100%25' filter='url(%23n)' opacity='0.03'/%3E%3C/svg%3E");
            pointer-events: none;
            z-index: 0;
        }

        /* warm glow behind brand */
        .sidebar::before {
            content: '';
            position: absolute;
            top: -40px; left: -40px;
            width: 200px; height: 200px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(184,74,46,.2), transparent 70%);
            pointer-events: none;
            z-index: 0;
        }

        .sidebar > * { position: relative; z-index: 1; }

        /* Brand */
        .sidebar-brand {
            padding: 24px 20px 18px;
            border-bottom: 1px solid var(--sb-border);
        }

        .brand-lockup {
            display: flex;
            align-items: center;
            gap: 11px;
        }

        .brand-mark {
            width: 34px; height: 34px;
            border-radius: var(--r-md);
            background: linear-gradient(135deg, var(--rust), #E06040);
            display: flex; align-items: center; justify-content: center;
            font-size: 15px;
            color: #fff;
            flex-shrink: 0;
            box-shadow: 0 4px 12px rgba(184,74,46,.4);
        }

        .brand-text { line-height: 1; }

        .brand-name {
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: 17px;
            font-weight: 700;
            color: #fff;
            letter-spacing: -.3px;
            display: block;
        }

        .brand-sub {
            font-size: 10px;
            color: rgba(255,255,255,.32);
            letter-spacing: .9px;
            text-transform: uppercase;
            display: block;
            margin-top: 2px;
        }

        /* Nav */
        .sidebar-nav {
            flex: 1;
            padding: 14px 10px;
            overflow-y: auto;
            scrollbar-width: none;
        }
        .sidebar-nav::-webkit-scrollbar { display: none; }

        .nav-section {
            font-size: 9.5px;
            font-weight: 700;
            color: rgba(255,255,255,.22);
            letter-spacing: 1.2px;
            text-transform: uppercase;
            padding: 14px 10px 5px;
        }

        .nav-item {
            display: flex;
            align-items: center;
            gap: 11px;
            padding: 9px 10px;
            border-radius: var(--r-md);
            color: var(--sb-text);
            text-decoration: none;
            font-size: 13px;
            font-weight: 400;
            transition: background var(--transition), color var(--transition);
            cursor: pointer;
            width: 100%;
            background: transparent;
            border: none;
            text-align: left;
            position: relative;
        }

        .nav-item:hover {
            background: rgba(255,255,255,.06);
            color: var(--sb-text-hov);
        }

        .nav-item.active {
            background: var(--sb-active-bg);
            color: #fff;
            font-weight: 500;
        }

        /* active left accent bar */
        .nav-item.active::before {
            content: '';
            position: absolute;
            left: 0; top: 6px; bottom: 6px;
            width: 3px;
            background: var(--rust);
            border-radius: 0 3px 3px 0;
        }

        .nav-icon {
            width: 18px;
            display: flex; align-items: center; justify-content: center;
            font-size: 13.5px;
            flex-shrink: 0;
            opacity: .75;
        }
        .nav-item.active .nav-icon,
        .nav-item:hover .nav-icon { opacity: 1; }

        .nav-badge {
            margin-left: auto;
            background: var(--rust);
            color: #fff;
            font-size: 10.5px;
            font-weight: 700;
            padding: 2px 7px;
            border-radius: 20px;
            line-height: 1.6;
            animation: badgePulse 2.5s ease-in-out infinite;
        }
        @keyframes badgePulse {
            0%,100% { box-shadow: 0 0 0 0 rgba(184,74,46,.5); }
            50%      { box-shadow: 0 0 0 4px rgba(184,74,46,0); }
        }
        .nav-item.active .nav-badge { background: rgba(255,255,255,.22); animation: none; }

        /* Footer */
        .sidebar-footer {
            padding: 12px 10px;
            border-top: 1px solid var(--sb-border);
        }

        .sidebar-user {
            padding: 10px;
            border-radius: var(--r-md);
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 6px;
        }

        .sidebar-avatar {
            width: 28px; height: 28px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--rust), var(--gold));
            color: #fff;
            font-size: 11px;
            font-weight: 700;
            display: flex; align-items: center; justify-content: center;
            flex-shrink: 0;
        }

        .sidebar-user-info { flex: 1; overflow: hidden; }
        .sidebar-user-label { font-size: 10px; color: rgba(255,255,255,.3); }
        .sidebar-user-name  { font-size: 12.5px; color: rgba(255,255,255,.75); font-weight: 500; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }

        /* ══════════════════════════════════════
           MAIN WRAPPER
        ══════════════════════════════════════ */
        .main-wrap {
            margin-left: var(--sb-width);
            flex: 1;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
            overflow: hidden;
        }

        /* ══════════════════════════════════════
           TOP BAR
        ══════════════════════════════════════ */
        .topbar {
            height: var(--topbar-h);
            background: var(--surface);
            border-bottom: 1px solid var(--border);
            display: flex;
            align-items: center;
            padding: 0 26px;
            gap: 16px;
            position: sticky;
            top: 0;
            z-index: 50;
        }

        .topbar-title {
            flex: 1;
        }

        .topbar-heading {
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: 16px;
            font-weight: 700;
            color: var(--t1);
            line-height: 1.2;
            letter-spacing: -.2px;
        }

        .topbar-breadcrumb {
            font-size: 11.5px;
            color: var(--t3);
            margin-top: 1px;
        }

        .topbar-sep {
            color: var(--border-2);
            margin: 0 4px;
        }

        .topbar-actions {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .topbar-user {
            display: flex;
            align-items: center;
            gap: 9px;
            padding: 5px 12px 5px 6px;
            border-radius: 40px;
            border: 1px solid var(--border);
            background: var(--surface-2);
            color: var(--t2);
            font-size: 12.5px;
            font-weight: 500;
            transition: border-color var(--transition);
            cursor: default;
        }
        .topbar-user:hover { border-color: var(--border-2); }

        .topbar-avatar {
            width: 26px; height: 26px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--rust), var(--gold));
            color: #fff;
            font-size: 10.5px;
            font-weight: 700;
            display: flex; align-items: center; justify-content: center;
        }

        /* ══════════════════════════════════════
           FLASH MESSAGES
        ══════════════════════════════════════ */
        .flash-zone { padding: 16px 26px 0; }

        .alert {
            padding: 11px 16px;
            border-radius: var(--r-md);
            font-size: 13px;
            display: flex;
            align-items: flex-start;
            gap: 9px;
            line-height: 1.5;
        }
        .alert i { margin-top: 1px; flex-shrink: 0; }
        .alert-success { background: #EDF7F1; color: #1B6B3A; border: 1px solid #A8D5BA; }
        .alert-error   { background: #FEF0EE; color: #8C2318; border: 1px solid #F4B0A6; }
        .alert-warning { background: #FEF8EC; color: #8A6010; border: 1px solid #F5D98A; }
        .alert-info    { background: #EDF3FD; color: #1A3E78; border: 1px solid #A6BEF0; }

        /* ══════════════════════════════════════
           PAGE CONTENT
        ══════════════════════════════════════ */
        .page-content {
            flex: 1;
            padding: 26px;
            overflow-y: auto;
            height: calc(100vh - var(--topbar-h));
        }

        /* ══════════════════════════════════════
           PAGE HEADER
        ══════════════════════════════════════ */
        .page-header {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 16px;
            margin-bottom: 24px;
        }
        .page-header h1 {
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: 22px;
            font-weight: 700;
            color: var(--t1);
            line-height: 1.25;
            letter-spacing: -.3px;
        }
        .page-header .subtitle {
            font-size: 12.5px;
            color: var(--t3);
            margin-top: 4px;
        }
        .page-header-actions {
            display: flex;
            align-items: center;
            gap: 8px;
            flex-shrink: 0;
        }

        /* ══════════════════════════════════════
           BUTTONS
        ══════════════════════════════════════ */
        .btn {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            padding: 8px 16px;
            border-radius: var(--r-md);
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
            text-decoration: none;
            border: 1px solid transparent;
            transition: all var(--transition);
            line-height: 1;
            white-space: nowrap;
            outline: none;
        }
        .btn:focus-visible { box-shadow: 0 0 0 3px rgba(184,74,46,.3); }

        .btn-primary {
            background: var(--rust);
            color: #fff;
            border-color: var(--rust);
            box-shadow: 0 1px 4px rgba(184,74,46,.25);
        }
        .btn-primary:hover { background: var(--rust-dark); border-color: var(--rust-dark); transform: translateY(-1px); box-shadow: 0 4px 12px rgba(184,74,46,.3); }
        .btn-primary:active { transform: translateY(0); }

        .btn-secondary {
            background: var(--surface);
            color: var(--t2);
            border-color: var(--border-2);
        }
        .btn-secondary:hover { background: var(--surface-2); color: var(--t1); border-color: var(--border-2); }

        .btn-success {
            background: #2A8A52;
            color: #fff;
            border-color: #2A8A52;
        }
        .btn-success:hover { background: #217342; }

        .btn-warning {
            background: #C07D2A;
            color: #fff;
            border-color: #C07D2A;
        }
        .btn-warning:hover { background: #A06820; }

        .btn-danger {
            background: #C0392B;
            color: #fff;
            border-color: #C0392B;
        }
        .btn-danger:hover { background: #A53025; }

        .btn-outline {
            background: transparent;
            color: var(--t2);
            border-color: var(--border-2);
        }
        .btn-outline:hover { background: var(--surface-2); color: var(--t1); }

        .btn-ghost {
            background: transparent;
            color: var(--t3);
            border-color: transparent;
        }
        .btn-ghost:hover { background: var(--surface-3); color: var(--t2); }

        .btn-sm { padding: 5px 11px; font-size: 12px; border-radius: var(--r-sm); }
        .btn-xs { padding: 3px 8px; font-size: 11px; border-radius: var(--r-xs); }
        .btn-icon { padding: 8px; border-radius: var(--r-md); }
        .btn-icon.btn-sm { padding: 6px; border-radius: var(--r-sm); }

        /* ══════════════════════════════════════
           CARD
        ══════════════════════════════════════ */
        .card {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: var(--r-lg);
            overflow: hidden;
            box-shadow: var(--sh-sm);
        }
        .card-header {
            padding: 16px 20px;
            border-bottom: 1px solid var(--border);
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
        }
        .card-title {
            font-size: 13.5px;
            font-weight: 600;
            color: var(--t1);
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .card-title i {
            color: var(--rust);
            font-size: 13px;
        }
        .card-body { padding: 20px; }
        .card-footer {
            padding: 12px 20px;
            border-top: 1px solid var(--border);
            background: var(--surface-2);
        }

        /* ══════════════════════════════════════
           STAT CARDS
        ══════════════════════════════════════ */
        .stat-card {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: var(--r-lg);
            padding: 20px;
            position: relative;
            overflow: hidden;
            box-shadow: var(--sh-sm);
            transition: transform var(--transition), box-shadow var(--transition);
        }
        .stat-card:hover { transform: translateY(-2px); box-shadow: var(--sh-md); }

        .stat-card .stat-icon-bg {
            position: absolute;
            right: 16px; top: 50%;
            transform: translateY(-50%);
            width: 52px; height: 52px;
            border-radius: var(--r-lg);
            display: flex; align-items: center; justify-content: center;
            font-size: 20px;
        }

        .stat-label {
            font-size: 11px;
            font-weight: 600;
            color: var(--t3);
            text-transform: uppercase;
            letter-spacing: .6px;
            margin-bottom: 7px;
        }
        .stat-value {
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: 28px;
            font-weight: 700;
            color: var(--t1);
            line-height: 1;
            letter-spacing: -.5px;
        }
        .stat-sub {
            font-size: 11.5px;
            color: var(--t3);
            margin-top: 6px;
            display: flex;
            align-items: center;
            gap: 4px;
        }
        .stat-delta-up   { color: #2A8A52; }
        .stat-delta-down { color: var(--rust); }

        /* ══════════════════════════════════════
           BADGES
        ══════════════════════════════════════ */
        .badge {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            padding: 3px 9px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 600;
            letter-spacing: .2px;
            line-height: 1.6;
        }
        .badge::before {
            content: '';
            width: 5px; height: 5px;
            border-radius: 50%;
            background: currentColor;
            opacity: .6;
            flex-shrink: 0;
        }

        .badge-pending    { background: #FEF3E7; color: #9A5800; }
        .badge-confirmed  { background: #EBF3FD; color: #1A4D8C; }
        .badge-processing { background: #F4EFF9; color: #5E2D99; }
        .badge-ready      { background: #EAF7F0; color: #1B6B40; }
        .badge-completed  { background: #E7F7F5; color: #12665A; }
        .badge-cancelled  { background: #F2F1EF; color: #5A5248; }
        .badge-paid       { background: #EAF7F0; color: #1B6B40; }
        .badge-unpaid     { background: #FEF3E7; color: #9A5800; }
        .badge-available  { background: #EAF7F0; color: #1B6B40; }
        .badge-occupied   { background: #FEF3E7; color: #9A5800; }

        /* ══════════════════════════════════════
           TABLE
        ══════════════════════════════════════ */
        .table-wrap { overflow-x: auto; }

        table { width: 100%; border-collapse: collapse; }

        thead th {
            font-size: 11px;
            font-weight: 700;
            color: var(--t3);
            text-transform: uppercase;
            letter-spacing: .7px;
            padding: 10px 16px;
            border-bottom: 1px solid var(--border);
            text-align: left;
            white-space: nowrap;
            background: var(--surface-2);
        }

        tbody td {
            padding: 12px 16px;
            border-bottom: 1px solid var(--border);
            font-size: 13.5px;
            color: var(--t1);
            vertical-align: middle;
        }

        tbody tr:last-child td { border-bottom: none; }

        tbody tr {
            transition: background var(--transition);
        }
        tbody tr:hover td { background: var(--surface-2); }

        /* ══════════════════════════════════════
           FORMS
        ══════════════════════════════════════ */
        .form-group { margin-bottom: 16px; }

        .form-label {
            display: block;
            font-size: 12px;
            font-weight: 600;
            color: var(--t2);
            margin-bottom: 6px;
            letter-spacing: .2px;
        }
        .form-label .required { color: var(--rust); margin-left: 2px; }

        .form-input, .form-select, .form-textarea {
            width: 100%;
            padding: 9px 12px;
            border: 1.5px solid var(--border-2);
            border-radius: var(--r-md);
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: 13.5px;
            color: var(--t1);
            background: var(--surface);
            transition: border-color var(--transition), box-shadow var(--transition);
            outline: none;
            appearance: none;
        }
        .form-input:focus, .form-select:focus, .form-textarea:focus {
            border-color: var(--rust);
            box-shadow: 0 0 0 3px rgba(184,74,46,.1);
        }
        .form-input::placeholder { color: var(--t3); }
        .form-textarea { resize: vertical; min-height: 88px; }

        .form-hint { font-size: 11.5px; color: var(--t3); margin-top: 5px; }
        .form-error { font-size: 11.5px; color: var(--rust); margin-top: 5px; }

        .form-check {
            display: flex;
            align-items: center;
            gap: 8px;
            cursor: pointer;
        }
        .form-check input[type=checkbox] {
            width: 15px; height: 15px;
            border: 1.5px solid var(--border-2);
            border-radius: 4px;
            cursor: pointer;
            accent-color: var(--rust);
        }
        .form-check label {
            font-size: 13.5px;
            color: var(--t2);
            cursor: pointer;
        }

        /* Search */
        .search-wrap { position: relative; }
        .search-wrap .search-icon {
            position: absolute;
            left: 12px; top: 50%;
            transform: translateY(-50%);
            color: var(--t3);
            font-size: 12.5px;
            pointer-events: none;
        }
        .search-wrap .form-input { padding-left: 34px; }

        /* ══════════════════════════════════════
           MODAL
        ══════════════════════════════════════ */
        .modal-backdrop {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(15,13,10,.6);
            z-index: 200;
            align-items: center;
            justify-content: center;
            padding: 20px;
            backdrop-filter: blur(2px);
        }
        .modal-backdrop.open { display: flex; animation: backdropIn .2s ease; }
        @keyframes backdropIn { from { opacity: 0; } to { opacity: 1; } }

        .modal {
            background: var(--surface);
            border-radius: var(--r-xl);
            width: 100%;
            max-width: 580px;
            max-height: 90vh;
            overflow-y: auto;
            box-shadow: var(--sh-lg);
            animation: modalIn .22s cubic-bezier(.34,1.56,.64,1);
        }
        .modal-lg { max-width: 740px; }
        @keyframes modalIn {
            from { opacity: 0; transform: scale(.95) translateY(10px); }
            to   { opacity: 1; transform: scale(1) translateY(0); }
        }

        .modal-header {
            padding: 20px 24px 16px;
            border-bottom: 1px solid var(--border);
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
        }
        .modal-title {
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: 16px;
            font-weight: 700;
            color: var(--t1);
            letter-spacing: -.2px;
        }
        .modal-close {
            width: 28px; height: 28px;
            border-radius: var(--r-sm);
            border: 1px solid var(--border);
            background: var(--surface-2);
            cursor: pointer;
            display: flex; align-items: center; justify-content: center;
            color: var(--t3);
            font-size: 14px;
            transition: all var(--transition);
        }
        .modal-close:hover { color: var(--t1); background: var(--surface-3); border-color: var(--border-2); }
        .modal-body { padding: 20px 24px; }
        .modal-footer {
            padding: 14px 24px;
            border-top: 1px solid var(--border);
            display: flex;
            justify-content: flex-end;
            gap: 8px;
            background: var(--surface-2);
        }

        /* ══════════════════════════════════════
           TOGGLE SWITCH
        ══════════════════════════════════════ */
        .toggle-wrap { display: flex; align-items: center; gap: 9px; }
        .toggle { position: relative; width: 34px; height: 19px; }
        .toggle input { display: none; }
        .toggle-slider {
            position: absolute;
            inset: 0;
            border-radius: 20px;
            background: var(--border-2);
            cursor: pointer;
            transition: background .2s;
        }
        .toggle-slider::before {
            content: '';
            position: absolute;
            width: 13px; height: 13px;
            left: 3px; top: 3px;
            border-radius: 50%;
            background: #fff;
            transition: transform .2s;
            box-shadow: 0 1px 3px rgba(0,0,0,.15);
        }
        .toggle input:checked + .toggle-slider { background: var(--rust); }
        .toggle input:checked + .toggle-slider::before { transform: translateX(15px); }

        /* ══════════════════════════════════════
           FILTER PILLS
        ══════════════════════════════════════ */
        .filter-pills { display: flex; flex-wrap: wrap; gap: 6px; }
        .filter-pill {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 500;
            cursor: pointer;
            border: 1.5px solid var(--border-2);
            background: var(--surface);
            color: var(--t2);
            text-decoration: none;
            transition: all var(--transition);
        }
        .filter-pill:hover { border-color: var(--rust); color: var(--rust); background: rgba(184,74,46,.04); }
        .filter-pill.active {
            background: rgba(184,74,46,.08);
            border-color: var(--rust);
            color: var(--rust);
            font-weight: 600;
        }
        .filter-pill .count {
            background: rgba(0,0,0,.06);
            padding: 0 5px;
            border-radius: 8px;
            font-size: 10.5px;
        }
        .filter-pill.active .count { background: rgba(184,74,46,.15); }

        /* ══════════════════════════════════════
           MENU CARD (grid)
        ══════════════════════════════════════ */
        .menu-card {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: var(--r-lg);
            overflow: hidden;
            transition: box-shadow var(--transition), transform var(--transition);
            box-shadow: var(--sh-sm);
        }
        .menu-card:hover { box-shadow: var(--sh-md); transform: translateY(-2px); }
        .menu-card .thumb { height: 162px; object-fit: cover; width: 100%; display: block; }
        .menu-card .thumb-placeholder {
            height: 162px;
            background: var(--surface-3);
            display: flex; align-items: center; justify-content: center;
            color: var(--t3);
            font-size: 28px;
        }
        .menu-card .card-content { padding: 14px 16px; }
        .menu-card .menu-name { font-weight: 600; font-size: 14px; color: var(--t1); margin-bottom: 4px; }
        .menu-card .menu-desc { font-size: 12px; color: var(--t3); line-height: 1.5; margin-bottom: 10px; }
        .menu-card .price-tag {
            display: inline-flex;
            align-items: center;
            background: rgba(184,74,46,.08);
            color: var(--rust);
            font-weight: 700;
            font-size: 12.5px;
            padding: 3px 10px;
            border-radius: 20px;
        }
        .menu-card .card-footer-inner {
            padding: 10px 16px;
            border-top: 1px solid var(--border);
            display: flex;
            align-items: center;
            justify-content: space-between;
            background: var(--surface-2);
        }

        /* ══════════════════════════════════════
           TABLE CARD (meja)
        ══════════════════════════════════════ */
        .table-card {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: var(--r-lg);
            overflow: hidden;
            transition: box-shadow var(--transition);
            box-shadow: var(--sh-sm);
        }
        .table-card:hover { box-shadow: var(--sh-md); }
        .table-card-head {
            padding: 14px 18px 12px;
            border-bottom: 1px solid var(--border);
            display: flex;
            align-items: center;
            justify-content: space-between;
        }
        .table-number {
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: 20px;
            font-weight: 700;
            color: var(--t1);
            letter-spacing: -.3px;
        }
        .table-card-body { padding: 16px; }
        .qr-wrap {
            border: 1.5px dashed var(--border-2);
            border-radius: var(--r-md);
            padding: 12px;
            text-align: center;
            margin-bottom: 12px;
            background: var(--surface-2);
        }
        .table-card-foot {
            padding: 10px 16px;
            border-top: 1px solid var(--border);
            background: var(--surface-2);
            display: flex;
            gap: 6px;
        }

        /* ══════════════════════════════════════
           KITCHEN DISPLAY
        ══════════════════════════════════════ */
        .kitchen-order-card {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: var(--r-lg);
            overflow: hidden;
            box-shadow: var(--sh-sm);
        }
        .kitchen-order-card.confirmed  { border-top: 3px solid #2672B5; }
        .kitchen-order-card.processing { border-top: 3px solid #7C40AA; }

        .kitchen-order-head {
            padding: 13px 16px;
            border-bottom: 1px solid var(--border);
            display: flex;
            align-items: center;
            justify-content: space-between;
            background: var(--surface-2);
        }
        .kitchen-item {
            padding: 10px 16px;
            border-bottom: 1px solid var(--border);
            display: flex;
            align-items: flex-start;
            gap: 10px;
        }
        .kitchen-item:last-child { border-bottom: none; }
        .kitchen-qty {
            min-width: 28px; height: 28px;
            border-radius: var(--r-sm);
            background: var(--rust);
            color: #fff;
            font-weight: 700;
            font-size: 12px;
            display: flex; align-items: center; justify-content: center;
            flex-shrink: 0;
        }
        .kitchen-order-foot {
            padding: 10px 16px;
            border-top: 1px solid var(--border);
            background: var(--surface-2);
        }

        .timer-badge {
            font-family: 'DM Mono', 'Courier New', monospace;
            font-size: 12.5px;
            font-weight: 600;
            color: var(--t2);
            background: var(--surface-3);
            padding: 3px 9px;
            border-radius: var(--r-sm);
        }

        /* ══════════════════════════════════════
           TIMELINE
        ══════════════════════════════════════ */
        .timeline { position: relative; padding-left: 22px; }
        .timeline::before {
            content: '';
            position: absolute;
            left: 6px; top: 6px; bottom: 6px;
            width: 1.5px;
            background: var(--border);
        }
        .timeline-item { position: relative; padding-bottom: 18px; }
        .timeline-item:last-child { padding-bottom: 0; }
        .timeline-dot {
            position: absolute;
            left: -19px; top: 4px;
            width: 12px; height: 12px;
            border-radius: 50%;
            background: var(--border-2);
            border: 2px solid var(--surface);
        }
        .timeline-item.done .timeline-dot { background: var(--rust); }
        .timeline-time  { font-size: 11px; color: var(--t3); margin-bottom: 2px; }
        .timeline-label { font-size: 13px; color: var(--t2); }

        /* ══════════════════════════════════════
           PAGINATION
        ══════════════════════════════════════ */
        .pagination { display: flex; align-items: center; gap: 4px; flex-wrap: wrap; }
        .pagination a, .pagination span {
            display: inline-flex; align-items: center; justify-content: center;
            min-width: 32px; height: 32px;
            padding: 0 9px;
            border-radius: var(--r-md);
            font-size: 12.5px;
            text-decoration: none;
            border: 1px solid var(--border);
            color: var(--t2);
            background: var(--surface);
            transition: all var(--transition);
        }
        .pagination a:hover { background: var(--surface-2); border-color: var(--border-2); }
        .pagination .active span {
            background: var(--rust);
            color: #fff;
            border-color: var(--rust);
            box-shadow: 0 2px 6px rgba(184,74,46,.25);
        }
        .pagination [disabled] span { opacity: .35; pointer-events: none; }

        /* ══════════════════════════════════════
           EMPTY STATE
        ══════════════════════════════════════ */
        .empty-state { text-align: center; padding: 60px 20px; }
        .empty-state .empty-icon {
            width: 56px; height: 56px;
            border-radius: var(--r-lg);
            background: rgba(184,74,46,.08);
            color: var(--rust);
            font-size: 22px;
            display: flex; align-items: center; justify-content: center;
            margin: 0 auto 16px;
        }
        .empty-state h3 { font-size: 15px; font-weight: 600; color: var(--t2); margin-bottom: 6px; }
        .empty-state p  { font-size: 13px; color: var(--t3); margin-bottom: 18px; }

        /* ══════════════════════════════════════
           UTILITY
        ══════════════════════════════════════ */
        .grid-2 { display: grid; grid-template-columns: repeat(2, 1fr); gap: 16px; }
        .grid-3 { display: grid; grid-template-columns: repeat(3, 1fr); gap: 16px; }
        .grid-4 { display: grid; grid-template-columns: repeat(4, 1fr); gap: 16px; }
        .divider { height: 1px; background: var(--border); margin: 18px 0; }
        .text-muted { color: var(--t3) !important; }
        .text-rust   { color: var(--rust) !important; }
        .fw-600      { font-weight: 600; }

        @media (max-width: 1100px) { .grid-4 { grid-template-columns: repeat(2, 1fr); } }
        @media (max-width: 820px) {
            .sidebar { transform: translateX(-100%); }
            .main-wrap { margin-left: 0; }
            .grid-2, .grid-3, .grid-4 { grid-template-columns: 1fr; }
        }

        /* Scrollbar */
        ::-webkit-scrollbar { width: 5px; height: 5px; }
        ::-webkit-scrollbar-track { background: transparent; }
        ::-webkit-scrollbar-thumb { background: var(--border-2); border-radius: 3px; }
        ::-webkit-scrollbar-thumb:hover { background: var(--t3); }
    </style>

    @stack('head')
</head>
<body>

{{-- ═══════════════ SIDEBAR ═══════════════ --}}
<aside class="sidebar">
    <div class="sidebar-brand">
        <div class="brand-lockup">
            <div class="brand-mark"><i class="fas fa-mug-hot"></i></div>
            <div class="brand-text">
                <span class="brand-name">Kafe Paaz</span>
                <span class="brand-sub">Admin Panel</span>
            </div>
        </div>
    </div>

    <nav class="sidebar-nav">
        <div class="nav-section">Utama</div>

        <a href="{{ route('admin.dashboard') }}"
           class="nav-item {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
            <span class="nav-icon"><i class="fas fa-chart-pie"></i></span>
            Dashboard
        </a>

        <a href="{{ route('admin.orders.index') }}"
           class="nav-item {{ request()->routeIs('admin.orders.*') ? 'active' : '' }}">
            <span class="nav-icon"><i class="fas fa-receipt"></i></span>
            Pesanan
            @if(isset($pendingOrdersCount) && $pendingOrdersCount > 0)
                <span class="nav-badge">{{ $pendingOrdersCount }}</span>
            @endif
        </a>

        <a href="{{ route('admin.kitchen.display') }}"
           class="nav-item {{ request()->routeIs('admin.kitchen.*') ? 'active' : '' }}">
            <span class="nav-icon"><i class="fas fa-fire-burner"></i></span>
            Display Dapur
        </a>

        <div class="nav-section" style="margin-top:6px;">Pengaturan</div>

        <a href="{{ route('admin.menus.index') }}"
           class="nav-item {{ request()->routeIs('admin.menus.*') ? 'active' : '' }}">
            <span class="nav-icon"><i class="fas fa-utensils"></i></span>
            Manajemen Menu
        </a>

        <a href="{{ route('admin.tables.index') }}"
           class="nav-item {{ request()->routeIs('admin.tables.*') ? 'active' : '' }}">
            <span class="nav-icon"><i class="fas fa-border-all"></i></span>
            Manajemen Meja
        </a>
    </nav>

    <div class="sidebar-footer">
        <div class="sidebar-user">
            <div class="sidebar-avatar">{{ strtoupper(substr(Auth::user()->name, 0, 1)) }}</div>
            <div class="sidebar-user-info">
                <div class="sidebar-user-label">Masuk sebagai</div>
                <div class="sidebar-user-name">{{ Auth::user()->name }}</div>
            </div>
        </div>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="nav-item" style="color:rgba(255,255,255,.4);">
                <span class="nav-icon"><i class="fas fa-arrow-right-from-bracket"></i></span>
                Keluar
            </button>
        </form>
    </div>
</aside>

{{-- ═══════════════ MAIN ═══════════════ --}}
<div class="main-wrap">

    {{-- TOP BAR --}}
    <header class="topbar">
        <div class="topbar-title">
            <div class="topbar-heading">@yield('page-title', 'Dashboard')</div>
            @hasSection('breadcrumb')
            <div class="topbar-breadcrumb">
                <span>Kafe Paaz</span>
                <span class="topbar-sep">/</span>
                @yield('breadcrumb')
            </div>
            @endif
        </div>
        <div class="topbar-actions">
            @yield('topbar-actions')
            <div class="topbar-user">
                <div class="topbar-avatar">{{ strtoupper(substr(Auth::user()->name, 0, 1)) }}</div>
                <span>{{ Auth::user()->name }}</span>
            </div>
        </div>
    </header>

    {{-- FLASH MESSAGES --}}
    @if(session('success'))
    <div class="flash-zone">
        <div class="alert alert-success">
            <i class="fas fa-circle-check"></i>
            {{ session('success') }}
        </div>
    </div>
    @endif
    @if(session('error'))
    <div class="flash-zone">
        <div class="alert alert-error">
            <i class="fas fa-circle-exclamation"></i>
            {{ session('error') }}
        </div>
    </div>
    @endif

    {{-- PAGE CONTENT --}}
    <main class="page-content">
        @yield('content')
    </main>
</div>

{{-- MODAL HELPER JS --}}
<script>
function openModal(id) {
    document.getElementById(id).classList.add('open');
    document.body.style.overflow = 'hidden';
}
function closeModal(id) {
    document.getElementById(id).classList.remove('open');
    document.body.style.overflow = '';
}
document.addEventListener('click', function(e) {
    if (e.target.classList.contains('modal-backdrop')) {
        e.target.classList.remove('open');
        document.body.style.overflow = '';
    }
});
document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') {
        document.querySelectorAll('.modal-backdrop.open').forEach(m => {
            m.classList.remove('open');
            document.body.style.overflow = '';
        });
    }
});
</script>

@stack('scripts')
</body>
</html>