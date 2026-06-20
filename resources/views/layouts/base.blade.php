<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'SIAKAD Enterprise')</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/datatables.net-bs5@1.13.6/css/dataTables.bootstrap5.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11.7.12/dist/sweetalert2.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css" integrity="sha512-b7..." crossorigin="anonymous" referrerpolicy="no-referrer" />
    <style>
        :root {
            color-scheme: light;
            font-family: Inter, ui-sans-serif, system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
            color: #0F172A;
            background: #F8FAFC;
            --surface: #FFFFFF;
            --surface-soft: #F8FAFC;
            --border: rgba(15,23,42,.08);
            --shadow-soft: 0 18px 50px rgba(15,23,42,.08);
            --radius: 24px;
            --radius-sm: 18px;
            --primary: #2563EB;
            --primary-soft: rgba(37,99,235,.12);
            --secondary: #3B82F6;
            --success: #10B981;
            --warning: #F59E0B;
            --danger: #EF4444;
            --text-muted: #64748B;
        }

        * { box-sizing: border-box; }
        body { min-height: 100vh; margin: 0; background: #F8FAFC; color: #0F172A; }
        a { color: inherit; text-decoration: none; }
        .btn-primary { background-color: var(--primary); border-color: var(--primary); color: #fff; }
        .btn-primary:hover { background-color: #1d4ed8; border-color: #1d4ed8; }
        .btn-outline-primary { color: var(--primary); border-color: rgba(37,99,235,.25); }
        .btn-soft-primary { color: var(--primary); background: rgba(37,99,235,.12); border: 1px solid rgba(37,99,235,.18); }
        .btn-soft-primary:hover { background: rgba(37,99,235,.18); }
        .btn-white { background: #fff; color: #0F172A; border: 1px solid rgba(15,23,42,.08); }
        .card, .table-responsive, .dropdown-menu { border-radius: var(--radius); }
        .shadow-soft { box-shadow: var(--shadow-soft); }
        .surface { background: var(--surface); }
        .surface-strong { background: linear-gradient(180deg, rgba(255,255,255,.92), rgba(248,250,252,.95)); }
        .glass { backdrop-filter: blur(18px); background: rgba(255,255,255,.75); border: 1px solid rgba(255,255,255,.55); }
        .text-muted { color: var(--text-muted) !important; }
        .navbar-top { background: rgba(255,255,255,.9); backdrop-filter: blur(16px); border-bottom: 1px solid rgba(15,23,42,.06); }
        .sidebar { width: 300px; min-height: 100vh; background: linear-gradient(180deg, #0f172a, #111827); color: #F8FAFC; position: fixed; top: 0; left: 0; padding: 28px 24px; transition: width .3s ease, transform .3s ease; z-index: 100; }
        .sidebar.collapsed { width: 88px; }
        .sidebar .brand { margin-bottom: 2rem; }
        .brand-icon { width: 48px; height: 48px; display: grid; place-items: center; border-radius: 18px; background: rgba(255,255,255,.08); color: #2563EB; font-size: 1.15rem; }
        .sidebar-scrollbar { display: flex; flex-direction: column; gap: 1rem; max-height: calc(100vh - 240px); overflow-y: auto; padding-right: 6px; }
        .sidebar-nav { display: flex; flex-direction: column; gap: 6px; }
        .sidebar-section { padding-top: 1.5rem; }
        .sidebar-heading { font-size: .78rem; letter-spacing: .16em; text-transform: uppercase; color: rgba(255,255,255,.55); margin-bottom: .75rem; }
        .sidebar-link { display: flex; align-items: center; gap: 12px; padding: 14px 16px; border-radius: 18px; color: rgba(255,255,255,.82); transition: transform .22s ease, background .22s ease, color .22s ease; }
        .sidebar-link:hover { background: rgba(255,255,255,.08); transform: translateX(2px); color: #fff; }
        .sidebar-link.active { background: rgba(37,99,235,.18); color: #fff; }
        .sidebar-link .icon { width: 1.75rem; height: 1.75rem; display: grid; place-items: center; border-radius: 14px; background: rgba(255,255,255,.08); }
        .sidebar-link.active .icon { background: rgba(37,99,235,.22); }
        .sidebar-footer { padding-top: 18px; }
        .btn-soft-white { background: rgba(255,255,255,.12); color: #f8fafc; border: 1px solid rgba(255,255,255,.12); }
        .btn-soft-white:hover { background: rgba(255,255,255,.18); }
        .topbar { background: rgba(255,255,255,.92); backdrop-filter: blur(16px); border-bottom: 1px solid rgba(15,23,42,.08); }
        .search-box { min-width: 320px; max-width: 420px; border-radius: 999px; background: #fff; padding: 0.9rem 1rem; gap: .75rem; }
        .search-box input { width: 100%; min-width: 0; }
        .btn-icon { width: 44px; height: 44px; border-radius: 14px; }
        .avatar { width: 38px; height: 38px; display: grid; place-items: center; border-radius: 50%; font-weight: 700; }
        .badge-pill { display: inline-flex; align-items: center; gap: .4rem; padding: .55rem .85rem; border-radius: 999px; font-size: .75rem; font-weight: 700; }
        .main-layout { margin-left: 300px; transition: margin-left .3s ease; }
        .main-layout.collapsed { margin-left: 88px; }
        .page-header { display: grid; gap: .75rem; }
        .breadcrumb { background: transparent; padding: 0; margin-bottom: 0; }
        .breadcrumb-item + .breadcrumb-item::before { content: '/'; color: rgba(15,23,42,.45); }
        .status-pill { display: inline-flex; align-items: center; gap: .4rem; padding: .55rem .85rem; border-radius: 999px; font-size: .9rem; font-weight: 600; }
        .status-pill.primary { background: rgba(37,99,235,.12); color: #2563EB; }
        .status-pill.success { background: rgba(16,185,129,.12); color: #10B981; }
        .status-pill.warning { background: rgba(245,158,11,.12); color: #F59E0B; }
        .status-pill.danger { background: rgba(239,68,68,.12); color: #EF4444; }
        .data-table thead th { border-bottom: 1px solid rgba(15,23,42,.08); color: #334155; font-size: .92rem; letter-spacing: .01em; }
        .data-table tbody tr { transition: transform .2s ease, background .2s ease; }
        .data-table tbody tr:hover { transform: translateY(-1px); background: rgba(37,99,235,.04); }
        .data-table .badge-grade { min-width: 3.2rem; text-align: center; }
        .grade-A { background: rgba(16,185,129,.12); color: #047857; }
        .grade-B { background: rgba(59,130,246,.12); color: #1D4ED8; }
        .grade-C { background: rgba(245,158,11,.12); color: #92400E; }
        .grade-D { background: rgba(249,115,22,.12); color: #C2410C; }
        .grade-E { background: rgba(239,68,68,.12); color: #991B1B; }
        .form-floating .form-control:focus { border-color: #2563EB; box-shadow: 0 0 0 0.15rem rgba(37,99,235,.18); }
        .form-control { border-radius: 18px; border: 1px solid rgba(15,23,42,.12); padding: 1.2rem 1rem; }
        .form-label { font-weight: 600; color: #0F172A; }
        .section-card { border: 1px solid rgba(15,23,42,.06); }
        .hero-split { min-height: 100vh; display: grid; grid-template-columns: 1.1fr .9fr; }
        .hero-panel { display: flex; align-items: center; justify-content: center; background: linear-gradient(180deg, rgba(37,99,235,.95), rgba(59,130,246,.95)); color: #fff; padding: 3rem; position: relative; overflow: hidden; }
        .hero-panel::before { content: ''; position: absolute; inset: 0; background: radial-gradient(circle at top left, rgba(255,255,255,.18), transparent 30%), radial-gradient(circle at bottom right, rgba(255,255,255,.14), transparent 20%); }
        .hero-panel .hero-card { position: relative; z-index: 1; max-width: 38rem; }
        .auth-shell { display: grid; min-height: 100vh; grid-template-columns: 1.1fr .9fr; }
        .auth-panel { background: linear-gradient(180deg, rgba(37,99,235,.96), rgba(59,130,246,.96)); color: #fff; padding: 3rem 2.5rem; display: flex; flex-direction: column; justify-content: center; gap: 2rem; }
        .auth-panel h1 { font-size: 3rem; line-height: 1.05; }
        .auth-panel p { color: rgba(255,255,255,.82); max-width: 34rem; }
        .auth-panel .pill { display: inline-flex; align-items: center; gap: .5rem; padding: .85rem 1.1rem; border-radius: 999px; background: rgba(255,255,255,.15); border: 1px solid rgba(255,255,255,.18); }
        .auth-card { border-radius: 32px; background: rgba(255,255,255,.88); backdrop-filter: blur(18px); border: 1px solid rgba(255,255,255,.72); padding: 2.25rem; width: 100%; max-width: 480px; box-shadow: 0 45px 90px rgba(15,23,42,.08); }
        .auth-card h2 { margin-bottom: 1rem; }
        .auth-card .form-check-label { color: #334155; }
        .auth-card .link-secondary { color: #2563EB; }
        .auth-footer { margin-top: 1.5rem; font-size: .92rem; color: #64748B; }
        .flex-center { display: flex; align-items: center; gap: 1rem; }
        .stat-ring { width: 52px; height: 52px; display: grid; place-items: center; border-radius: 18px; }
        .stat-ring.primary { background: rgba(37,99,235,.12); color: #2563EB; }
        .stat-ring.success { background: rgba(16,185,129,.12); color: #10B981; }
        .stat-ring.warning { background: rgba(245,158,11,.12); color: #F59E0B; }
        .stat-ring.danger { background: rgba(239,68,68,.12); color: #EF4444; }
        .metric-card { border: 1px solid rgba(15,23,42,.06); }
        .metric-card:hover { transform: translateY(-3px); box-shadow: 0 30px 70px rgba(15,23,42,.08); }
        .chart-card { min-height: 320px; }
        .mini-card { border: 1px solid rgba(15,23,42,.06); }
        .card-header-compact { display: flex; align-items: center; justify-content: space-between; gap: 1rem; }
        .card-header-compact h5 { margin: 0; font-size: 1rem; }
        .badge-pill { padding: .5rem .8rem; border-radius: 999px; font-size: .83rem; }
        .table-responsive { border-radius: var(--radius); overflow: hidden; }
        .dataTables_wrapper .dataTables_paginate .paginate_button { border: none; background: transparent; color: #2563EB !important; }
        .dataTables_wrapper .dataTables_filter input { border-radius: 16px; border: 1px solid rgba(15,23,42,.12); padding: .8rem 1rem; }
        .dataTables_wrapper .dataTables_length select { border-radius: 16px; border: 1px solid rgba(15,23,42,.12); padding: .7rem 1rem; }
        .breadcrumb-custom { color: #64748B; }
        .breadcrumb-custom a { color: inherit; }
        .breadcrumb-custom .active { color: #0F172A; }
        .shadow-float { box-shadow: 0 28px 70px rgba(15,23,42,.08); }
        @media (max-width: 1199px) {
            .sidebar { position: fixed; transform: translateX(-100%); width: 280px; }
            .sidebar.open { transform: translateX(0); }
            .main-layout { margin-left: 0; }
        }
        @media (max-width: 767px) {
            .auth-shell, .hero-split { grid-template-columns: 1fr; }
            .auth-panel, .auth-card { padding: 2rem; }
            .sidebar { width: 100%; min-height: auto; position: relative; }
        }
    </style>
    @stack('styles')
</head>
<body>
    @yield('body')
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/jquery@3.7.1/dist/jquery.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/datatables.net@1.13.6/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/datatables.net-bs5@1.13.6/js/dataTables.bootstrap5.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.7.12/dist/sweetalert2.all.min.js"></script>
    @stack('scripts')
</body>
</html>
