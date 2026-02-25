<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Expense Tracker — manage your personal finances with ease.">
    <title>@yield('title', 'Dashboard') — ExpenseTracker</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        /* ===== RESET & BASE ===== */
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        :root {
            --bg-base:       #0d0f1a;
            --bg-surface:    #141626;
            --bg-card:       #1a1d2e;
            --bg-hover:      #1f2235;
            --accent:        #7c3aed;
            --accent-light:  #a78bfa;
            --accent-hover:  #6d28d9;
            --danger:        #ef4444;
            --danger-hover:  #dc2626;
            --success:       #22c55e;
            --warning:       #f59e0b;
            --text-primary:  #f1f5f9;
            --text-secondary:#94a3b8;
            --text-muted:    #64748b;
            --border:        rgba(255,255,255,0.06);
            --border-accent: rgba(124,58,237,0.4);
            --sidebar-w:     260px;
            --radius:        12px;
            --radius-sm:     8px;
            --shadow:        0 4px 24px rgba(0,0,0,0.4);
            --shadow-accent: 0 0 20px rgba(124,58,237,0.25);
            --transition:    0.2s ease;
        }

        body {
            font-family: 'Inter', sans-serif;
            background-color: var(--bg-base);
            color: var(--text-primary);
            min-height: 100vh;
            display: flex;
        }

        /* ===== SCROLLBAR ===== */
        ::-webkit-scrollbar { width: 6px; }
        ::-webkit-scrollbar-track { background: var(--bg-base); }
        ::-webkit-scrollbar-thumb { background: var(--accent); border-radius: 10px; }

        /* ===== SIDEBAR ===== */
        .sidebar {
            width: var(--sidebar-w);
            min-height: 100vh;
            background: var(--bg-surface);
            border-right: 1px solid var(--border);
            display: flex;
            flex-direction: column;
            position: fixed;
            top: 0; left: 0; bottom: 0;
            z-index: 100;
            padding: 0;
        }

        .sidebar-logo {
            padding: 28px 24px 20px;
            border-bottom: 1px solid var(--border);
        }
        .sidebar-logo .logo-icon {
            width: 42px; height: 42px;
            background: linear-gradient(135deg, var(--accent), #9f67fa);
            border-radius: 12px;
            display: flex; align-items: center; justify-content: center;
            font-size: 20px;
            margin-bottom: 10px;
            box-shadow: var(--shadow-accent);
        }
        .sidebar-logo h1 { font-size: 17px; font-weight: 700; letter-spacing: -0.3px; }
        .sidebar-logo span { font-size: 12px; color: var(--text-muted); font-weight: 400; }

        .sidebar-nav { padding: 16px 12px; flex: 1; }
        .nav-label {
            font-size: 10px;
            font-weight: 600;
            letter-spacing: 1px;
            text-transform: uppercase;
            color: var(--text-muted);
            padding: 12px 12px 6px;
        }
        .nav-item {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 11px 14px;
            border-radius: var(--radius-sm);
            color: var(--text-secondary);
            text-decoration: none;
            font-size: 14px;
            font-weight: 500;
            transition: var(--transition);
            margin-bottom: 2px;
        }
        .nav-item:hover, .nav-item.active {
            background: rgba(124,58,237,0.15);
            color: var(--accent-light);
        }
        .nav-item.active { color: #fff; background: rgba(124,58,237,0.2); }
        .nav-item .icon { font-size: 18px; width: 20px; text-align: center; }

        .sidebar-footer {
            padding: 16px 24px;
            border-top: 1px solid var(--border);
            font-size: 12px;
            color: var(--text-muted);
        }

        /* ===== MAIN LAYOUT ===== */
        .main {
            margin-left: var(--sidebar-w);
            flex: 1;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }

        .topbar {
            background: var(--bg-surface);
            border-bottom: 1px solid var(--border);
            padding: 16px 32px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            position: sticky;
            top: 0;
            z-index: 50;
            backdrop-filter: blur(10px);
        }
        .topbar h2 { font-size: 20px; font-weight: 700; }
        .topbar-right { display: flex; align-items: center; gap: 16px; }
        .topbar-date {
            font-size: 13px;
            color: var(--text-muted);
            background: var(--bg-card);
            padding: 6px 14px;
            border-radius: 20px;
            border: 1px solid var(--border);
        }

        /* ===== CONTENT ===== */
        .content { padding: 32px; flex: 1; }

        /* ===== ALERTS ===== */
        .alert {
            padding: 14px 18px;
            border-radius: var(--radius-sm);
            font-size: 14px;
            font-weight: 500;
            margin-bottom: 24px;
            display: flex;
            align-items: center;
            gap: 10px;
            animation: slideDown 0.3s ease;
        }
        .alert-success { background: rgba(34,197,94,0.12); color: var(--success); border: 1px solid rgba(34,197,94,0.25); }
        .alert-error   { background: rgba(239,68,68,0.12);  color: var(--danger);  border: 1px solid rgba(239,68,68,0.25); }

        @keyframes slideDown {
            from { opacity:0; transform: translateY(-10px); }
            to   { opacity:1; transform: translateY(0); }
        }

        /* ===== CARDS ===== */
        .card {
            background: var(--bg-card);
            border: 1px solid var(--border);
            border-radius: var(--radius);
            padding: 24px;
        }
        .card-glass {
            background: rgba(26,29,46,0.8);
            backdrop-filter: blur(12px);
        }

        /* ===== BUTTONS ===== */
        .btn {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 10px 20px;
            border-radius: var(--radius-sm);
            font-family: 'Inter', sans-serif;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            border: none;
            transition: var(--transition);
            text-decoration: none;
        }
        .btn-primary {
            background: linear-gradient(135deg, var(--accent), #9f67fa);
            color: white;
            box-shadow: 0 4px 15px rgba(124,58,237,0.35);
        }
        .btn-primary:hover { transform: translateY(-1px); box-shadow: 0 6px 20px rgba(124,58,237,0.5); }
        .btn-outline {
            background: transparent;
            border: 1px solid var(--border);
            color: var(--text-secondary);
        }
        .btn-outline:hover { border-color: var(--accent); color: var(--accent-light); background: rgba(124,58,237,0.08); }
        .btn-danger {
            background: rgba(239,68,68,0.12);
            color: var(--danger);
            border: 1px solid rgba(239,68,68,0.25);
        }
        .btn-danger:hover { background: var(--danger); color: white; }
        .btn-sm { padding: 7px 14px; font-size: 12px; }

        /* ===== FORMS ===== */
        .form-group { margin-bottom: 20px; }
        .form-label {
            display: block;
            font-size: 13px;
            font-weight: 600;
            color: var(--text-secondary);
            margin-bottom: 8px;
            letter-spacing: 0.3px;
        }
        .form-control {
            width: 100%;
            background: var(--bg-base);
            border: 1px solid var(--border);
            border-radius: var(--radius-sm);
            padding: 11px 16px;
            color: var(--text-primary);
            font-family: 'Inter', sans-serif;
            font-size: 14px;
            transition: var(--transition);
            outline: none;
        }
        .form-control:focus { border-color: var(--accent); box-shadow: 0 0 0 3px rgba(124,58,237,0.15); }
        .form-control::placeholder { color: var(--text-muted); }
        select.form-control { cursor: pointer; }
        textarea.form-control { resize: vertical; min-height: 100px; }
        .form-error { font-size: 12px; color: var(--danger); margin-top: 6px; }

        /* ===== TABLE ===== */
        .table-wrap { overflow-x: auto; }
        table { width: 100%; border-collapse: collapse; font-size: 14px; }
        thead th {
            padding: 12px 16px;
            text-align: left;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 0.8px;
            text-transform: uppercase;
            color: var(--text-muted);
            border-bottom: 1px solid var(--border);
            white-space: nowrap;
        }
        tbody tr {
            border-bottom: 1px solid var(--border);
            transition: var(--transition);
        }
        tbody tr:hover { background: var(--bg-hover); }
        tbody tr:last-child { border-bottom: none; }
        td { padding: 14px 16px; color: var(--text-primary); }

        /* ===== BADGES / PILLS ===== */
        .badge {
            display: inline-flex;
            align-items: center;
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 600;
            white-space: nowrap;
        }
        .badge-food          { background: rgba(249,115,22,0.15);  color: #fb923c; }
        .badge-transport     { background: rgba(59,130,246,0.15);  color: #60a5fa; }
        .badge-shopping      { background: rgba(236,72,153,0.15);  color: #f472b6; }
        .badge-entertainment { background: rgba(168,85,247,0.15);  color: #c084fc; }
        .badge-health        { background: rgba(34,197,94,0.15);   color: #4ade80; }
        .badge-education     { background: rgba(234,179,8,0.15);   color: #facc15; }
        .badge-bills         { background: rgba(239,68,68,0.15);   color: #f87171; }
        .badge-other         { background: rgba(148,163,184,0.15); color: #94a3b8; }

        /* ===== AMOUNT ===== */
        .amount { font-weight: 700; font-variant-numeric: tabular-nums; }
        .amount-neg { color: #f87171; }
        .amount-pos { color: var(--success); }

        /* ===== UTILITIES ===== */
        .text-muted  { color: var(--text-muted); }
        .text-sm     { font-size: 13px; }
        .flex        { display: flex; }
        .items-center{ align-items: center; }
        .gap-2       { gap: 8px; }
        .gap-3       { gap: 12px; }
        .gap-4       { gap: 16px; }
        .justify-between { justify-content: space-between; }
        .mt-1        { margin-top: 4px; }
        .mt-4        { margin-top: 16px; }

        /* ===== DELETE CONFIRM ===== */
        .confirm-overlay {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(0,0,0,0.6);
            backdrop-filter: blur(4px);
            z-index: 200;
            align-items: center;
            justify-content: center;
        }
        .confirm-overlay.show { display: flex; }
        .confirm-box {
            background: var(--bg-card);
            border: 1px solid var(--border);
            border-radius: var(--radius);
            padding: 32px;
            max-width: 380px;
            width: 90%;
            text-align: center;
            animation: popIn 0.25s ease;
        }
        @keyframes popIn {
            from { transform: scale(0.9); opacity: 0; }
            to   { transform: scale(1);   opacity: 1; }
        }
        .confirm-icon { font-size: 40px; margin-bottom: 14px; }
        .confirm-box h3 { font-size: 18px; font-weight: 700; margin-bottom: 8px; }
        .confirm-box p  { font-size: 14px; color: var(--text-muted); margin-bottom: 24px; }
        .confirm-actions { display: flex; gap: 12px; justify-content: center; }
    </style>
</head>
<body>

<!-- ========= SIDEBAR ========= -->
<aside class="sidebar">
    <div class="sidebar-logo">
        <div class="logo-icon">💸</div>
        <h1>ExpenseTracker</h1>
        <span>Personal Finance Manager</span>
    </div>

    <nav class="sidebar-nav">
        <div class="nav-label">Menu</div>
        <a href="{{ route('expenses.index') }}"
           class="nav-item {{ request()->routeIs('expenses.index') ? 'active' : '' }}">
            <span class="icon">📊</span> Dashboard
        </a>
        <a href="{{ route('expenses.create') }}"
           class="nav-item {{ request()->routeIs('expenses.create') ? 'active' : '' }}">
            <span class="icon">➕</span> Add Expense
        </a>
        <a href="{{ route('categories.index') }}"
           class="nav-item {{ request()->routeIs('categories.*') ? 'active' : '' }}">
            <span class="icon">🏷️</span> Categories
        </a>
    </nav>

    <div class="sidebar-footer">
        💡 Track every rupee, every day.
    </div>
</aside>

<!-- ========= MAIN ========= -->
<div class="main">
    <div class="topbar">
        <h2>@yield('title', 'Dashboard')</h2>
        <div class="topbar-right">
            <span class="topbar-date">📅 {{ now()->format('D, d M Y') }}</span>
        </div>
    </div>

    <div class="content">

        @if(session('success'))
            <div class="alert alert-success">✅ {{ session('success') }}</div>
        @endif

        @if($errors->any())
            <div class="alert alert-error">⚠️ Please fix the errors below.</div>
        @endif

        @yield('content')
    </div>
</div>

@stack('scripts')
</body>
</html>
