<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#0a1a1e">

    <title>Branches Relationships | HR System</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:opsz,wght@12..96,600;12..96,700;12..96,800&family=Figtree:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
        /* =====================================================
           1. DESIGN TOKENS
           Petrol ink + brass. Teal = departments, brass = job titles.
           ===================================================== */
        :root {
            --ink-950: #0a1a1e;
            --ink-900: #0f2429;
            --ink-800: #16333a;
            --ink-700: #214650;
            --ink-600: #2f5c67;

            --brass-300: #f0c879;
            --brass-400: #e2b04a;
            --brass-500: #c9922a;

            --teal-400: #3fc1ae;
            --mint-400: #5ee0a0;

            --page: #e9efed;
            --surface: #ffffff;
            --surface-soft: #f3f7f6;
            --line: #dce5e3;
            --line-strong: #c5d3d0;

            --text: #12262b;
            --text-muted: #55696f;
            --text-on-dark: #eaf3f2;
            --text-on-dark-muted: #9db4b8;

            --tone-dept: #0f6b5e;
            --tone-dept-soft: #dff2ee;
            --tone-dept-line: #3fc1ae;
            --tone-title: #85570a;
            --tone-title-soft: #fbefd2;
            --tone-title-line: #e2b04a;

            --font-display: 'Bricolage Grotesque', 'Segoe UI', sans-serif;
            --font-body: 'Figtree', 'Segoe UI', system-ui, sans-serif;

            --radius-lg: 22px;
            --radius-md: 14px;
            --radius-sm: 10px;

            --shadow-soft: 0 1px 2px rgba(10, 26, 30, .05), 0 10px 30px -12px rgba(10, 26, 30, .18);
            --shadow-lift: 0 2px 4px rgba(10, 26, 30, .06), 0 18px 40px -14px rgba(10, 26, 30, .28);

            --sidebar-width: 272px;
        }

        /* =====================================================
           2. BASE
           ===================================================== */
        body {
            font-family: var(--font-body);
            font-size: 14.5px;
            line-height: 1.55;
            background: var(--page);
            color: var(--text);
            -webkit-font-smoothing: antialiased;
        }

        h1, h2, h3, h4 {
            font-family: var(--font-display);
            letter-spacing: -.01em;
        }

        a:focus-visible,
        button:focus-visible {
            outline: 3px solid var(--brass-400);
            outline-offset: 3px;
            border-radius: 8px;
        }

        .visually-hidden-text {
            position: absolute;
            width: 1px;
            height: 1px;
            overflow: hidden;
            clip: rect(0 0 0 0);
            white-space: nowrap;
        }

        /* =====================================================
           3. APP SHELL
           ===================================================== */
        .app-shell {
            min-height: 100vh;
        }

        @media (min-width: 992px) {
            .app-shell {
                display: grid;
                grid-template-columns: var(--sidebar-width) minmax(0, 1fr);
            }

            .sidebar-column {
                position: sticky;
                top: 0;
                height: 100vh;
                display: flex;
            }
        }

        /* =====================================================
           4. SIDEBAR (offcanvas on tablet / mobile)
           ===================================================== */
        .sidebar {
            --bs-offcanvas-width: 296px;
            --bs-offcanvas-bg: var(--ink-950);
            display: flex;
            flex-direction: column;
            flex-grow: 1;
            border: 0;
        }

        .sidebar-panel {
            flex: 1;
            display: flex;
            flex-direction: column;
            padding: 28px 18px 24px;
            background:
                radial-gradient(120% 60% at 0% 0%, rgba(63, 193, 174, .14), transparent 60%),
                linear-gradient(180deg, var(--ink-950), var(--ink-900));
            color: var(--text-on-dark);
            overflow-y: auto;
        }

        .sidebar-top {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 8px;
            margin-bottom: 40px;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 12px;
            font-family: var(--font-display);
            font-size: 21px;
            font-weight: 800;
            letter-spacing: .06em;
            color: #fff;
            margin: 0;
        }

        .brand-mark {
            width: 38px;
            height: 38px;
            border-radius: 11px;
            display: grid;
            place-items: center;
            font-size: 18px;
            color: var(--ink-950);
            background: linear-gradient(145deg, var(--brass-300), var(--brass-500));
            box-shadow: 0 6px 16px -6px rgba(226, 176, 74, .6);
        }

        .sidebar-close {
            width: 44px;
            height: 44px;
            display: grid;
            place-items: center;
            border: 0;
            border-radius: 12px;
            background: rgba(255, 255, 255, .08);
            color: var(--text-on-dark);
            font-size: 18px;
            cursor: pointer;
        }

        .sidebar-close:hover {
            background: rgba(255, 255, 255, .16);
        }

        .sidebar-label {
            padding: 0 12px;
            margin: 26px 0 8px;
            font-size: 12px;
            font-weight: 600;
            color: var(--text-on-dark-muted);
        }

        .sidebar-label:first-of-type {
            margin-top: 0;
        }

        .sidebar-link {
            position: relative;
            display: flex;
            align-items: center;
            gap: 13px;
            min-height: 46px;
            padding: 11px 14px;
            margin-bottom: 4px;
            border-radius: var(--radius-sm);
            color: #c4d6d8;
            font-size: 14.5px;
            font-weight: 500;
            text-decoration: none;
            transition: background-color .2s ease, color .2s ease;
        }

        .sidebar-link i {
            font-size: 17px;
            color: var(--text-on-dark-muted);
            transition: color .2s ease;
        }

        .sidebar-link:hover {
            background: rgba(255, 255, 255, .07);
            color: #fff;
        }

        .sidebar-link:hover i {
            color: var(--teal-400);
        }

        .sidebar-link.active {
            background: rgba(226, 176, 74, .12);
            color: #fff;
            font-weight: 600;
        }

        .sidebar-link.active i {
            color: var(--brass-400);
        }

        .sidebar-link.active::before {
            content: "";
            position: absolute;
            left: -18px;
            top: 10px;
            bottom: 10px;
            width: 4px;
            border-radius: 0 4px 4px 0;
            background: var(--brass-400);
        }

        /* =====================================================
           5. MOBILE TOP BAR
           ===================================================== */
        .mobile-bar {
            position: sticky;
            top: 0;
            z-index: 1020;
            display: flex;
            align-items: center;
            gap: 14px;
            padding: 10px 16px;
            background: var(--ink-950);
            color: #fff;
        }

        .mobile-bar .brand {
            font-size: 18px;
        }

        .mobile-bar .brand-mark {
            width: 32px;
            height: 32px;
            font-size: 15px;
            border-radius: 9px;
        }

        .menu-button {
            width: 44px;
            height: 44px;
            display: grid;
            place-items: center;
            border: 0;
            border-radius: 12px;
            background: rgba(255, 255, 255, .09);
            color: #fff;
            font-size: 22px;
            cursor: pointer;
        }

        .menu-button:hover {
            background: rgba(255, 255, 255, .17);
        }

        /* =====================================================
           6. MAIN AREA + PAGE HEADER
           ===================================================== */
        .main-content {
            min-width: 0;
            padding: 28px 18px 24px;
        }

        @media (min-width: 768px) {
            .main-content {
                padding: 36px 36px 28px;
            }
        }

        @media (min-width: 1200px) {
            .main-content {
                padding: 44px 52px 30px;
            }
        }

        .topbar {
            display: flex;
            flex-direction: column;
            gap: 20px;
            margin-bottom: 30px;
        }

        @media (min-width: 768px) {
            .topbar {
                flex-direction: row;
                align-items: center;
                justify-content: space-between;
                gap: 24px;
            }
        }

        .page-title {
            margin: 0 0 6px;
            font-size: clamp(27px, 4vw, 38px);
            font-weight: 800;
            line-height: 1.1;
            color: var(--ink-900);
        }

        .page-subtitle {
            margin: 0;
            max-width: 52ch;
            color: var(--text-muted);
            font-size: 15px;
        }

        .profile {
            flex-shrink: 0;
            display: inline-flex;
            align-items: center;
            gap: 12px;
            padding: 8px 18px 8px 8px;
            border-radius: 999px;
            background: var(--surface);
            border: 1px solid var(--line);
            box-shadow: var(--shadow-soft);
            align-self: flex-start;
        }

        .profile-icon {
            width: 42px;
            height: 42px;
            border-radius: 50%;
            display: grid;
            place-items: center;
            font-size: 18px;
            color: var(--brass-300);
            background: linear-gradient(145deg, var(--ink-700), var(--ink-900));
        }

        .profile-name {
            font-size: 14px;
            font-weight: 700;
            line-height: 1.2;
            color: var(--text);
        }

        .profile-role {
            font-size: 12.5px;
            color: var(--text-muted);
        }

        /* =====================================================
           7. OVERVIEW BAND (statistics)
           ===================================================== */
        .overview {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            margin: 0 0 40px;
            border-radius: var(--radius-lg);
            overflow: hidden;
            color: var(--text-on-dark);
            background:
                radial-gradient(70% 140% at 100% 0%, rgba(226, 176, 74, .20), transparent 55%),
                radial-gradient(60% 120% at 0% 100%, rgba(63, 193, 174, .16), transparent 60%),
                linear-gradient(135deg, var(--ink-900), var(--ink-950));
            box-shadow: var(--shadow-lift);
        }

        @media (min-width: 768px) {
            .overview {
                grid-template-columns: repeat(4, minmax(0, 1fr));
            }
        }

        .overview-item {
            display: flex;
            align-items: center;
            gap: 14px;
            padding: 22px 20px;
            border-bottom: 1px solid rgba(255, 255, 255, .08);
        }

        .overview-item:nth-child(odd) {
            border-right: 1px solid rgba(255, 255, 255, .08);
        }

        .overview-item:nth-last-child(-n+2) {
            border-bottom: 0;
        }

        @media (min-width: 768px) {
            .overview-item {
                padding: 28px 26px;
                border-bottom: 0;
            }

            .overview-item:nth-child(odd) {
                border-right: 0;
            }

            .overview-item + .overview-item {
                border-left: 1px solid rgba(255, 255, 255, .08);
            }
        }

        .overview-icon {
            flex-shrink: 0;
            width: 44px;
            height: 44px;
            border-radius: 13px;
            display: grid;
            place-items: center;
            font-size: 20px;
            background: rgba(255, 255, 255, .08);
        }

        .overview-icon.tone-branch { color: #f4f8f8; }
        .overview-icon.tone-dept   { color: var(--teal-400); }
        .overview-icon.tone-title  { color: var(--brass-300); }
        .overview-icon.tone-people { color: var(--mint-400); }

        .overview-number {
            font-family: var(--font-display);
            font-size: clamp(28px, 3.2vw, 38px);
            font-weight: 800;
            line-height: 1;
            color: #fff;
        }

        .overview-label {
            margin-top: 6px;
            font-size: 13px;
            color: var(--text-on-dark-muted);
        }

        /* =====================================================
           8. SECTION HEADING
           ===================================================== */
        .section-heading {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            margin-bottom: 20px;
        }

        .section-heading h2 {
            margin: 0;
            font-size: 23px;
            font-weight: 700;
            color: var(--ink-900);
        }

        .section-meta {
            margin: 3px 0 0;
            font-size: 13px;
            color: var(--text-muted);
        }

        .toggle-all {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            min-height: 44px;
            padding: 0 16px;
            border: 1px solid var(--line-strong);
            border-radius: 999px;
            background: var(--surface);
            color: var(--ink-800);
            font-size: 13.5px;
            font-weight: 600;
            cursor: pointer;
            transition: background-color .2s ease, border-color .2s ease;
        }

        .toggle-all:hover {
            background: var(--ink-900);
            border-color: var(--ink-900);
            color: #fff;
        }

        /* =====================================================
           9. BRANCH CARD
           ===================================================== */
        .branch-card {
            margin-bottom: 26px;
            border-radius: var(--radius-lg);
            background: var(--surface);
            border: 1px solid var(--line);
            box-shadow: var(--shadow-soft);
            overflow: hidden;
        }

        .branch-header {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 16px 20px;
            padding: 20px 20px 20px 22px;
            color: var(--text-on-dark);
            background:
                radial-gradient(60% 160% at 100% 0%, rgba(226, 176, 74, .16), transparent 60%),
                linear-gradient(120deg, var(--ink-900), var(--ink-800));
            border-bottom: 3px solid var(--brass-400);
        }

        .branch-info {
            flex: 1 1 280px;
            min-width: 0;
            display: flex;
            align-items: center;
            gap: 16px;
        }

        .branch-icon {
            flex-shrink: 0;
            width: 52px;
            height: 52px;
            border-radius: 15px;
            display: grid;
            place-items: center;
            font-size: 23px;
            color: var(--brass-300);
            background: rgba(255, 255, 255, .09);
            border: 1px solid rgba(255, 255, 255, .12);
        }

        .branch-text {
            min-width: 0;
        }

        .branch-name {
            margin: 0 0 3px;
            font-size: 21px;
            font-weight: 700;
            line-height: 1.2;
            color: #fff;
            overflow-wrap: anywhere;
        }

        .branch-caption {
            display: flex;
            align-items: flex-start;
            gap: 7px;
            font-size: 13px;
            color: var(--text-on-dark-muted);
            overflow-wrap: anywhere;
        }

        .branch-caption i {
            margin-top: 2px;
        }

        .branch-meta {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 8px;
        }

        .branch-badge {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 6px 12px;
            border-radius: 999px;
            font-size: 12.5px;
            font-weight: 600;
            color: #d6f7e6;
            background: rgba(94, 224, 160, .12);
            border: 1px solid rgba(94, 224, 160, .28);
        }

        .branch-badge::before {
            content: "";
            width: 7px;
            height: 7px;
            border-radius: 50%;
            background: var(--mint-400);
            box-shadow: 0 0 0 3px rgba(94, 224, 160, .2);
        }

        .branch-chip {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            padding: 6px 11px;
            border-radius: 999px;
            font-size: 12.5px;
            font-weight: 600;
            color: var(--text-on-dark);
            background: rgba(255, 255, 255, .08);
        }

        .branch-chip i {
            color: var(--text-on-dark-muted);
        }

        .branch-toggle {
            flex-shrink: 0;
            width: 44px;
            height: 44px;
            display: grid;
            place-items: center;
            margin-left: auto;
            border: 1px solid rgba(255, 255, 255, .18);
            border-radius: 50%;
            background: rgba(255, 255, 255, .06);
            color: #fff;
            font-size: 16px;
            cursor: pointer;
            transition: background-color .2s ease;
        }

        .branch-toggle:hover {
            background: rgba(255, 255, 255, .16);
        }

        .branch-toggle i {
            transition: transform .25s ease;
        }

        .branch-toggle.collapsed i {
            transform: rotate(-180deg);
        }

        .branch-body {
            padding: 20px;
        }

        @media (min-width: 768px) {
            .branch-body {
                padding: 26px;
            }
        }

        /* =====================================================
           10. RELATIONS (departments / job titles)
           ===================================================== */
        .relations {
            display: grid;
            grid-template-columns: minmax(0, 1fr);
            gap: 20px;
        }

        @media (min-width: 1200px) {
            .relations {
                grid-template-columns: repeat(2, minmax(0, 1fr));
                gap: 24px;
            }
        }

        .relation-section {
            --tone: var(--tone-dept);
            --tone-soft: var(--tone-dept-soft);
            --tone-line: var(--tone-dept-line);
            min-width: 0;
            padding: 20px 18px 22px;
            border-radius: var(--radius-md);
            background: var(--surface-soft);
            border: 1px solid var(--line);
            border-top: 4px solid var(--tone-line);
        }

        .relation-section.relation-titles {
            --tone: var(--tone-title);
            --tone-soft: var(--tone-title-soft);
            --tone-line: var(--tone-title-line);
        }

        .relation-title {
            display: flex;
            align-items: center;
            gap: 11px;
            margin: 0 0 18px;
            font-size: 17px;
            font-weight: 700;
            color: var(--text);
        }

        .relation-title > i {
            width: 34px;
            height: 34px;
            border-radius: 10px;
            display: grid;
            place-items: center;
            font-size: 17px;
            color: var(--tone);
            background: var(--tone-soft);
        }

        .relation-count {
            margin-left: auto;
            min-width: 30px;
            padding: 3px 10px;
            border-radius: 999px;
            text-align: center;
            font-family: var(--font-body);
            font-size: 13px;
            font-weight: 700;
            color: var(--tone);
            background: var(--tone-soft);
        }

        /* ---- tree rail ---- */
        .tree {
            position: relative;
            margin: 0;
            padding: 0 0 0 20px;
        }

        .tree::before {
            content: "";
            position: absolute;
            left: 6px;
            top: 18px;
            bottom: 18px;
            width: 2px;
            border-radius: 2px;
            background: var(--line-strong);
        }

        .tree-node {
            position: relative;
            padding-bottom: 12px;
        }

        .tree-node:last-child {
            padding-bottom: 0;
        }

        .tree-node::before {
            content: "";
            position: absolute;
            left: -20px;
            top: 19px;
            width: 14px;
            height: 14px;
            border-radius: 50%;
            background: var(--surface-soft);
            border: 3px solid var(--tone-line);
        }

        /* ---- item card ---- */
        .item-card {
            padding: 14px 14px 12px;
            border-radius: 12px;
            background: var(--surface);
            border: 1px solid var(--line);
            transition: border-color .2s ease, box-shadow .2s ease;
        }

        .item-card:hover {
            border-color: var(--tone-line);
            box-shadow: 0 8px 22px -14px rgba(10, 26, 30, .4);
        }

        .item-name {
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 14.5px;
            font-weight: 700;
            color: var(--text);
        }

        .item-name i {
            flex-shrink: 0;
            color: var(--tone);
            font-size: 16px;
        }

        .item-name-text {
            min-width: 0;
            overflow-wrap: anywhere;
        }

        .item-count {
            flex-shrink: 0;
            margin-left: auto;
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 2px 9px;
            border-radius: 999px;
            font-size: 12px;
            font-weight: 700;
            color: var(--text-muted);
            background: var(--surface-soft);
            border: 1px solid var(--line);
        }

        .item-count i {
            font-size: 12px;
            color: var(--text-muted);
        }

        /* ---- employees ---- */
        .employee-list {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(170px, 1fr));
            gap: 8px;
            margin: 12px 0 0;
            padding: 12px 0 0;
            list-style: none;
            border-top: 1px dashed var(--line-strong);
        }

        .employee-list li {
            min-width: 0;
            display: flex;
            align-items: center;
            gap: 9px;
            padding: 6px 10px 6px 6px;
            border-radius: 999px;
            font-size: 13px;
            font-weight: 500;
            color: var(--text);
            background: var(--surface-soft);
        }

        .employee-name {
            min-width: 0;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        .employee-avatar {
            flex-shrink: 0;
            width: 28px;
            height: 28px;
            border-radius: 50%;
            display: grid;
            place-items: center;
            font-size: 12px;
            font-weight: 700;
            color: var(--tone);
            background: var(--tone-soft);
        }

        .employee-list li.employee-empty {
            grid-column: 1 / -1;
            gap: 8px;
            padding: 8px 4px 2px;
            border-radius: 0;
            background: transparent;
            font-weight: 400;
            color: var(--text-muted);
        }

        /* =====================================================
           11. EMPTY STATES
           ===================================================== */
        .empty-message {
            display: flex;
            align-items: center;
            gap: 10px;
            margin: 0;
            padding: 16px;
            border-radius: var(--radius-sm);
            border: 1px dashed var(--line-strong);
            background: var(--surface);
            font-size: 13.5px;
            color: var(--text-muted);
        }

        .empty-message i {
            font-size: 18px;
            color: var(--tone);
        }

        .empty-branches {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 10px;
            padding: 56px 24px;
            border-radius: var(--radius-lg);
            border: 1px dashed var(--line-strong);
            background: var(--surface);
            text-align: center;
            color: var(--text-muted);
        }

        .empty-branches i {
            width: 56px;
            height: 56px;
            border-radius: 16px;
            display: grid;
            place-items: center;
            font-size: 26px;
            color: var(--brass-500);
            background: var(--tone-title-soft);
        }

        .empty-branches p {
            margin: 0;
            font-size: 15px;
            font-weight: 600;
            color: var(--text);
        }

        /* =====================================================
           12. FOOTER
           ===================================================== */
        .footer {
            padding: 26px 0 4px;
            text-align: center;
            font-size: 12.5px;
            color: var(--text-muted);
        }

        /* =====================================================
           13. SMALL SCREENS
           ===================================================== */
        @media (max-width: 575.98px) {
            .section-heading {
                align-items: flex-start;
            }

            .branch-header {
                padding: 16px;
            }

            .branch-icon {
                width: 46px;
                height: 46px;
                font-size: 20px;
            }

            .branch-name {
                font-size: 18px;
            }

            .relation-section {
                padding: 16px 12px 18px;
            }

            .employee-list {
                grid-template-columns: minmax(0, 1fr);
            }
        }

        @media (prefers-reduced-motion: reduce) {
            *, *::before, *::after {
                transition-duration: .01ms !important;
                animation-duration: .01ms !important;
            }
        }
    </style>
</head>

<body>

    <div class="app-shell">

        {{-- Mobile / tablet top bar --}}
        <header class="mobile-bar d-lg-none">
            <button class="menu-button"
                    type="button"
                    data-bs-toggle="offcanvas"
                    data-bs-target="#sidebar"
                    aria-controls="sidebar"
                    aria-label="Open navigation menu">
                <i class="bi bi-list" aria-hidden="true"></i>
            </button>

            <div class="brand">
                <span class="brand-mark"><i class="bi bi-buildings-fill" aria-hidden="true"></i></span>
                PAYROLL
            </div>
        </header>

        <div class="sidebar-column">

            <aside class="sidebar offcanvas-lg offcanvas-start"
                   id="sidebar"
                   tabindex="-1"
                   aria-label="Main navigation">

                <div class="sidebar-panel">

                    <div class="sidebar-top">
                        <div class="brand">
                            <span class="brand-mark"><i class="bi bi-buildings-fill" aria-hidden="true"></i></span>
                            PAYROLL
                        </div>

                        <button class="sidebar-close d-lg-none"
                                type="button"
                                data-bs-dismiss="offcanvas"
                                data-bs-target="#sidebar"
                                aria-label="Close navigation menu">
                            <i class="bi bi-x-lg" aria-hidden="true"></i>
                        </button>
                    </div>

                    <div class="sidebar-label">Main menu</div>

                    <a href="{{ route('branches.index') }}" class="sidebar-link">
                        <i class="bi bi-building" aria-hidden="true"></i>
                        Branches
                    </a>

                    <a href="{{ route('branches.relationships') }}" class="sidebar-link active" aria-current="page">
                        <i class="bi bi-diagram-3" aria-hidden="true"></i>
                        Relationships
                    </a>

                    <div class="sidebar-label">Management</div>

                    <a href="{{ route('departments.index') }}" class="sidebar-link">
                        <i class="bi bi-diagram-2" aria-hidden="true"></i>
                        Departments
                    </a>

                    <a href="{{ route('job-titles.index') }}" class="sidebar-link">
                        <i class="bi bi-person-badge" aria-hidden="true"></i>
                        Job Titles
                    </a>

                    <a href="{{ route('employees.index') }}" class="sidebar-link">
                        <i class="bi bi-people" aria-hidden="true"></i>
                        Employees
                    </a>

                </div>

            </aside>

        </div>

        <main class="main-content">

            <div class="topbar">

                <div>
                    <h1 class="page-title">Branches Relationships</h1>
                    <p class="page-subtitle">
                        Manage and explore your organizational structure
                    </p>
                </div>

                <div class="profile">
                    <div class="profile-icon">
                        <i class="bi bi-person-fill" aria-hidden="true"></i>
                    </div>

                    <div>
                        <div class="profile-name">HR Administrator</div>
                        <div class="profile-role">System Manager</div>
                    </div>
                </div>

            </div>

            @php
                $totalBranches = $branches->count();
                $totalDepartments = $branches->sum(fn($branch) => $branch->departments->count());
                $totalJobTitles = $branches->sum(fn($branch) => $branch->jobTitles->count());
                $totalEmployees = $branches->sum(fn($branch) => $branch->employees->count());
            @endphp

            <section class="overview" aria-label="Organization summary">

                <div class="overview-item">
                    <div class="overview-icon tone-branch">
                        <i class="bi bi-buildings" aria-hidden="true"></i>
                    </div>
                    <div>
                        <div class="overview-number">{{ $totalBranches }}</div>
                        <div class="overview-label">Total Branches</div>
                    </div>
                </div>

                <div class="overview-item">
                    <div class="overview-icon tone-dept">
                        <i class="bi bi-diagram-2" aria-hidden="true"></i>
                    </div>
                    <div>
                        <div class="overview-number">{{ $totalDepartments }}</div>
                        <div class="overview-label">Departments</div>
                    </div>
                </div>

                <div class="overview-item">
                    <div class="overview-icon tone-title">
                        <i class="bi bi-person-badge" aria-hidden="true"></i>
                    </div>
                    <div>
                        <div class="overview-number">{{ $totalJobTitles }}</div>
                        <div class="overview-label">Job Titles</div>
                    </div>
                </div>

                <div class="overview-item">
                    <div class="overview-icon tone-people">
                        <i class="bi bi-people" aria-hidden="true"></i>
                    </div>
                    <div>
                        <div class="overview-number">{{ $totalEmployees }}</div>
                        <div class="overview-label">Employees</div>
                    </div>
                </div>

            </section>

            <div class="section-heading">
                <div>
                    <h2>Organizational Structure</h2>
                    <p class="section-meta">Departments and job titles, grouped by branch</p>
                </div>

                @if($branches->count())
                    <button type="button" class="toggle-all" id="toggleAll">
                        <i class="bi bi-arrows-collapse" aria-hidden="true"></i>
                        <span id="toggleAllLabel">Collapse all</span>
                    </button>
                @endif
            </div>

            @forelse($branches as $branch)

                @php
                    $branchPanelId = 'branch-panel-' . $loop->iteration;
                @endphp

                <article class="branch-card">

                    <div class="branch-header">

                        <div class="branch-info">

                            <div class="branch-icon">
                                <i class="bi bi-building" aria-hidden="true"></i>
                            </div>

                            <div class="branch-text">
                                <h3 class="branch-name">
                                    {{ $branch->branchName }}
                                </h3>

                                <div class="branch-caption">
                                    <i class="bi bi-geo-alt" aria-hidden="true"></i>
                                    <span>{{ $branch->address }}</span>
                                </div>
                            </div>

                        </div>

                        <div class="branch-meta">

                            <div class="branch-badge">
                                Active Branch
                            </div>

                            <span class="branch-chip" title="Departments">
                                <i class="bi bi-diagram-2" aria-hidden="true"></i>
                                {{ $branch->departments->count() }}
                                <span class="visually-hidden-text">Departments</span>
                            </span>

                            <span class="branch-chip" title="Job Titles">
                                <i class="bi bi-person-badge" aria-hidden="true"></i>
                                {{ $branch->jobTitles->count() }}
                                <span class="visually-hidden-text">Job Titles</span>
                            </span>

                            <span class="branch-chip" title="Employees">
                                <i class="bi bi-people" aria-hidden="true"></i>
                                {{ $branch->employees->count() }}
                                <span class="visually-hidden-text">Employees</span>
                            </span>

                        </div>

                        <button type="button"
                                class="branch-toggle"
                                data-bs-toggle="collapse"
                                data-bs-target="#{{ $branchPanelId }}"
                                aria-expanded="true"
                                aria-controls="{{ $branchPanelId }}"
                                aria-label="Show or hide branch details">
                            <i class="bi bi-chevron-up" aria-hidden="true"></i>
                        </button>

                    </div>

                    <div class="collapse show branch-panel" id="{{ $branchPanelId }}">

                        <div class="branch-body">

                            <div class="relations">

                                {{-- Departments --}}
                                <section class="relation-section relation-departments">

                                    <h4 class="relation-title">
                                        <i class="bi bi-diagram-2" aria-hidden="true"></i>
                                        Departments

                                        <span class="relation-count">
                                            {{ $branch->departments->count() }}
                                        </span>
                                    </h4>

                                    @forelse($branch->departments as $department)

                                        @if($loop->first)
                                            <div class="tree">
                                        @endif

                                        <div class="tree-node">

                                            <div class="item-card">

                                                <div class="item-name">
                                                    <i class="bi bi-folder2" aria-hidden="true"></i>
                                                    <span class="item-name-text">{{ $department->departmentName }}</span>

                                                    <span class="item-count" title="Employees">
                                                        <i class="bi bi-people" aria-hidden="true"></i>
                                                        {{ $department->employees->count() }}
                                                        <span class="visually-hidden-text">Employees</span>
                                                    </span>
                                                </div>

                                                <ul class="employee-list">

                                                    @forelse($department->employees as $employee)

                                                        <li>
                                                            <span class="employee-avatar" aria-hidden="true">
                                                                {{ strtoupper(substr($employee->name, 0, 1)) }}
                                                            </span>

                                                            <span class="employee-name" title="{{ $employee->name }}">{{ $employee->name }}</span>
                                                        </li>

                                                    @empty

                                                        <li class="employee-empty">
                                                            <i class="bi bi-info-circle" aria-hidden="true"></i>
                                                            No employees in this department.
                                                        </li>

                                                    @endforelse

                                                </ul>

                                            </div>

                                        </div>

                                        @if($loop->last)
                                            </div>
                                        @endif

                                    @empty

                                        <p class="empty-message">
                                            <i class="bi bi-folder-x" aria-hidden="true"></i>
                                            No departments found.
                                        </p>

                                    @endforelse

                                </section>

                                {{-- Job Titles --}}
                                <section class="relation-section relation-titles">

                                    <h4 class="relation-title">
                                        <i class="bi bi-person-badge" aria-hidden="true"></i>
                                        Job Titles

                                        <span class="relation-count">
                                            {{ $branch->jobTitles->count() }}
                                        </span>
                                    </h4>

                                    @forelse($branch->jobTitles as $jobTitle)

                                        @if($loop->first)
                                            <div class="tree">
                                        @endif

                                        <div class="tree-node">

                                            <div class="item-card">

                                                <div class="item-name">
                                                    <i class="bi bi-briefcase" aria-hidden="true"></i>
                                                    <span class="item-name-text">{{ $jobTitle->jobName }}</span>

                                                    <span class="item-count" title="Employees">
                                                        <i class="bi bi-people" aria-hidden="true"></i>
                                                        {{ $jobTitle->employees->count() }}
                                                        <span class="visually-hidden-text">Employees</span>
                                                    </span>
                                                </div>

                                                <ul class="employee-list">

                                                    @forelse($jobTitle->employees as $employee)

                                                        <li>
                                                            <span class="employee-avatar" aria-hidden="true">
                                                                {{ strtoupper(substr($employee->name, 0, 1)) }}
                                                            </span>

                                                            <span class="employee-name" title="{{ $employee->name }}">{{ $employee->name }}</span>
                                                        </li>

                                                    @empty

                                                        <li class="employee-empty">
                                                            <i class="bi bi-info-circle" aria-hidden="true"></i>
                                                            No employees with this job title.
                                                        </li>

                                                    @endforelse

                                                </ul>

                                            </div>

                                        </div>

                                        @if($loop->last)
                                            </div>
                                        @endif

                                    @empty

                                        <p class="empty-message">
                                            <i class="bi bi-briefcase" aria-hidden="true"></i>
                                            No job titles found.
                                        </p>

                                    @endforelse

                                </section>

                            </div>

                        </div>

                    </div>

                </article>

            @empty

                <div class="empty-branches">
                    <i class="bi bi-buildings" aria-hidden="true"></i>
                    <p>No branches found.</p>
                </div>

            @endforelse

            <div class="footer">
                © {{ date('Y') }} Payroll Management System. All rights reserved.
            </div>

        </main>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        /* Expand / collapse every branch at once, keeping the label in sync. */
        (function () {
            var button = document.getElementById('toggleAll');
            if (!button) { return; }

            var label = document.getElementById('toggleAllLabel');
            var icon = button.querySelector('i');
            var panels = Array.prototype.slice.call(document.querySelectorAll('.branch-panel'));

            function allOpen() {
                return panels.every(function (panel) {
                    return panel.classList.contains('show');
                });
            }

            function syncLabel() {
                var open = allOpen();
                label.textContent = open ? 'Collapse all' : 'Expand all';
                icon.className = open ? 'bi bi-arrows-collapse' : 'bi bi-arrows-expand';
            }

            button.addEventListener('click', function () {
                var shouldHide = allOpen();

                panels.forEach(function (panel) {
                    var instance = bootstrap.Collapse.getOrCreateInstance(panel, { toggle: false });
                    if (shouldHide) { instance.hide(); } else { instance.show(); }
                });
            });

            panels.forEach(function (panel) {
                panel.addEventListener('shown.bs.collapse', syncLabel);
                panel.addEventListener('hidden.bs.collapse', syncLabel);
            });
        })();
    </script>

</body>
</html>