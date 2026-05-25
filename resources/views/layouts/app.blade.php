<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'EduAdmin') — Student Management</title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&family=Space+Mono:wght@400;700&display=swap" rel="stylesheet">
    <!-- SweetAlert2 -->
    <link href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css" rel="stylesheet">
    <!-- DataTables -->
    <link href="https://cdn.datatables.net/1.13.7/css/dataTables.bootstrap5.min.css" rel="stylesheet">

    <style>
        :root {
            --primary: #4f46e5;
            --primary-dark: #3730a3;
            --primary-light: #818cf8;
            --accent: #06b6d4;
            --success: #10b981;
            --warning: #f59e0b;
            --danger: #ef4444;
            --sidebar-bg: #0f172a;
            --sidebar-width: 260px;
            --topbar-height: 64px;
            --body-bg: #f1f5f9;
            --card-bg: #ffffff;
            --text-primary: #0f172a;
            --text-muted: #64748b;
            --border: #e2e8f0;
            --font-main: 'Plus Jakarta Sans', sans-serif;
            --font-mono: 'Space Mono', monospace;
        }

        * { box-sizing: border-box; }

        body {
            font-family: var(--font-main);
            background: var(--body-bg);
            color: var(--text-primary);
            margin: 0;
            padding: 0;
        }

        /* ── Sidebar ── */
        .sidebar {
            width: var(--sidebar-width);
            height: 100vh;
            background: var(--sidebar-bg);
            position: fixed;
            top: 0; left: 0;
            z-index: 1000;
            display: flex;
            flex-direction: column;
            transition: transform .3s ease;
            overflow-y: auto;
        }

        .sidebar-brand {
            padding: 1.5rem 1.5rem 1rem;
            border-bottom: 1px solid rgba(255,255,255,.07);
        }

        .sidebar-brand .brand-logo {
            width: 38px; height: 38px;
            background: linear-gradient(135deg, var(--primary), var(--accent));
            border-radius: 10px;
            display: flex; align-items: center; justify-content: center;
            font-size: 1.1rem; color: #fff;
            font-weight: 800;
        }

        .brand-name {
            font-size: 1.15rem;
            font-weight: 800;
            color: #fff;
            letter-spacing: -.5px;
        }

        .brand-sub {
            font-size: .68rem;
            color: rgba(255,255,255,.4);
            letter-spacing: .08em;
            text-transform: uppercase;
        }

        .sidebar-nav {
            padding: 1.25rem .75rem;
            flex: 1;
        }

        .nav-section-label {
            font-size: .6rem;
            font-weight: 700;
            letter-spacing: .12em;
            text-transform: uppercase;
            color: rgba(255,255,255,.3);
            padding: .75rem 1rem .35rem;
        }

        .sidebar-nav .nav-link {
            display: flex;
            align-items: center;
            gap: .75rem;
            padding: .6rem 1rem;
            border-radius: 10px;
            color: rgba(255,255,255,.6);
            font-size: .875rem;
            font-weight: 500;
            text-decoration: none;
            transition: all .2s;
            margin-bottom: 2px;
        }

        .sidebar-nav .nav-link:hover {
            background: rgba(255,255,255,.07);
            color: #fff;
        }

        .sidebar-nav .nav-link.active {
            background: linear-gradient(135deg, var(--primary), #6366f1);
            color: #fff;
            box-shadow: 0 4px 12px rgba(79,70,229,.35);
        }

        .sidebar-nav .nav-link i {
            font-size: 1.1rem;
            width: 20px;
            text-align: center;
        }

        .sidebar-footer {
            padding: 1rem 1.25rem;
            border-top: 1px solid rgba(255,255,255,.07);
        }

        .sidebar-user {
            display: flex; align-items: center; gap: .75rem;
        }

        .user-avatar {
            width: 36px; height: 36px;
            background: linear-gradient(135deg, var(--primary-light), var(--accent));
            border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            font-weight: 700; color: #fff; font-size: .85rem;
        }

        .user-name { font-size: .8rem; font-weight: 600; color: #fff; }
        .user-role { font-size: .68rem; color: rgba(255,255,255,.4); }

        /* ── Topbar ── */
        .topbar {
            height: var(--topbar-height);
            background: #fff;
            border-bottom: 1px solid var(--border);
            position: fixed;
            top: 0;
            left: var(--sidebar-width);
            right: 0;
            z-index: 999;
            display: flex;
            align-items: center;
            padding: 0 1.5rem;
            gap: 1rem;
        }

        .topbar-title {
            font-size: 1rem;
            font-weight: 700;
            color: var(--text-primary);
        }

        .sidebar-toggle {
            display: none;
            background: none;
            border: none;
            font-size: 1.3rem;
            color: var(--text-primary);
            cursor: pointer;
            padding: .25rem;
        }

        /* ── Main content ── */
        .main-content {
            margin-left: var(--sidebar-width);
            margin-top: var(--topbar-height);
            padding: 2rem;
            min-height: calc(100vh - var(--topbar-height));
        }

        /* ── Cards ── */
        .stat-card {
            background: var(--card-bg);
            border-radius: 16px;
            padding: 1.5rem;
            border: 1px solid var(--border);
            transition: all .25s;
            position: relative;
            overflow: hidden;
        }

        .stat-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 12px 32px rgba(0,0,0,.08);
        }

        .stat-card::before {
            content: '';
            position: absolute;
            top: 0; right: 0;
            width: 80px; height: 80px;
            border-radius: 0 0 0 80px;
            opacity: .08;
        }

        .stat-card.primary::before  { background: var(--primary); }
        .stat-card.success::before  { background: var(--success); }
        .stat-card.accent::before   { background: var(--accent); }
        .stat-card.warning::before  { background: var(--warning); }

        .stat-icon {
            width: 48px; height: 48px;
            border-radius: 12px;
            display: flex; align-items: center; justify-content: center;
            font-size: 1.3rem; margin-bottom: 1rem;
        }

        .stat-icon.primary { background: rgba(79,70,229,.1); color: var(--primary); }
        .stat-icon.success { background: rgba(16,185,129,.1); color: var(--success); }
        .stat-icon.accent  { background: rgba(6,182,212,.1);  color: var(--accent); }
        .stat-icon.warning { background: rgba(245,158,11,.1);  color: var(--warning); }

        .stat-value {
            font-size: 2rem;
            font-weight: 800;
            font-family: var(--font-mono);
            line-height: 1;
            margin-bottom: .25rem;
        }

        .stat-label {
            font-size: .8rem;
            color: var(--text-muted);
            font-weight: 500;
        }

        /* ── Content cards ── */
        .content-card {
            background: var(--card-bg);
            border-radius: 16px;
            border: 1px solid var(--border);
            overflow: hidden;
        }

        .content-card-header {
            padding: 1.25rem 1.5rem;
            border-bottom: 1px solid var(--border);
            display: flex; align-items: center; justify-content: space-between;
            gap: 1rem; flex-wrap: wrap;
        }

        .content-card-title {
            font-size: .95rem;
            font-weight: 700;
            margin: 0;
        }

        .content-card-body { padding: 1.5rem; }

        /* ── Table ── */
        .table-responsive { border-radius: 0; }

        .custom-table { margin: 0; border-collapse: separate; border-spacing: 0; }

        .custom-table thead th {
            background: #f8fafc;
            font-size: .7rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: .08em;
            color: var(--text-muted);
            padding: .85rem 1rem;
            border: none;
            border-bottom: 1px solid var(--border);
            white-space: nowrap;
        }

        .custom-table tbody td {
            padding: .85rem 1rem;
            border: none;
            border-bottom: 1px solid #f1f5f9;
            font-size: .875rem;
            vertical-align: middle;
        }

        .custom-table tbody tr:last-child td { border-bottom: none; }

        .custom-table tbody tr:hover { background: #f8fafc; }

        /* ── Student avatar ── */
        .student-avatar {
            width: 38px; height: 38px;
            border-radius: 10px;
            object-fit: cover;
            border: 2px solid var(--border);
        }

        .student-avatar-placeholder {
            width: 38px; height: 38px;
            border-radius: 10px;
            background: linear-gradient(135deg, var(--primary-light), var(--accent));
            display: inline-flex; align-items: center; justify-content: center;
            font-weight: 700; color: #fff; font-size: .8rem;
        }

        /* ── Badges ── */
        .badge { font-size: .7rem; font-weight: 600; padding: .3em .65em; border-radius: 6px; }

        /* ── Buttons ── */
        .btn-primary-custom {
            background: linear-gradient(135deg, var(--primary), #6366f1);
            border: none;
            color: #fff;
            font-weight: 600;
            border-radius: 10px;
            transition: all .2s;
        }

        .btn-primary-custom:hover {
            transform: translateY(-1px);
            box-shadow: 0 6px 16px rgba(79,70,229,.35);
            color: #fff;
        }

        .btn-action {
            padding: .3rem .55rem;
            border-radius: 8px;
            font-size: .8rem;
            border: 1px solid var(--border);
            background: #fff;
            color: var(--text-muted);
            transition: all .2s;
        }

        .btn-action:hover { background: var(--body-bg); }
        .btn-action.edit:hover  { color: var(--primary); border-color: var(--primary); }
        .btn-action.view:hover  { color: var(--success);  border-color: var(--success); }
        .btn-action.delete:hover { color: var(--danger);  border-color: var(--danger); }

        /* ── Form controls ── */
        .form-control, .form-select {
            border-radius: 10px;
            border: 1.5px solid var(--border);
            font-size: .875rem;
            padding: .55rem .9rem;
            transition: all .2s;
        }

        .form-control:focus, .form-select:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(79,70,229,.12);
        }

        .form-label {
            font-size: .8rem;
            font-weight: 600;
            color: var(--text-primary);
            margin-bottom: .4rem;
        }

        .input-group-text {
            border-radius: 10px 0 0 10px;
            background: #f8fafc;
            border: 1.5px solid var(--border);
            border-right: none;
            color: var(--text-muted);
        }

        .input-group .form-control { border-radius: 0 10px 10px 0; }

        /* ── Page header ── */
        .page-header { margin-bottom: 1.75rem; }
        .page-title { font-size: 1.5rem; font-weight: 800; margin: 0; letter-spacing: -.5px; }
        .page-breadcrumb { font-size: .8rem; color: var(--text-muted); margin-top: .2rem; }

        /* ── Profile photo preview ── */
        .photo-preview-wrap {
            width: 100px; height: 100px;
            border-radius: 16px;
            overflow: hidden;
            border: 2px solid var(--border);
            background: #f8fafc;
            display: flex; align-items: center; justify-content: center;
        }

        .photo-preview-wrap img { width: 100%; height: 100%; object-fit: cover; }
        .photo-placeholder { font-size: 2.5rem; color: var(--text-muted); }

        /* ── Alerts ── */
        .alert { border-radius: 12px; border: none; font-size: .875rem; }

        /* ── Mobile sidebar overlay ── */
        .sidebar-overlay {
            display: none;
            position: fixed; inset: 0;
            background: rgba(0,0,0,.5);
            z-index: 999;
        }

        /* ── Responsive ── */
        @media (max-width: 991.98px) {
            .sidebar {
                transform: translateX(-100%);
            }
            .sidebar.open {
                transform: translateX(0);
            }
            .sidebar-overlay.active { display: block; }
            .topbar { left: 0; }
            .main-content { margin-left: 0; }
            .sidebar-toggle { display: flex; }
        }

        @media (max-width: 575.98px) {
            .main-content { padding: 1rem; }
            .stat-value { font-size: 1.5rem; }
        }

        /* ── Scrollbar ── */
        ::-webkit-scrollbar { width: 5px; height: 5px; }
        ::-webkit-scrollbar-track { background: transparent; }
        ::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 99px; }

        /* ── Search highlight ── */
        .search-input-wrap { position: relative; }
        .search-input-wrap i {
            position: absolute; left: .85rem; top: 50%;
            transform: translateY(-50%);
            color: var(--text-muted); font-size: .9rem;
            pointer-events: none;
        }
        .search-input-wrap .form-control { padding-left: 2.25rem; }

        /* ── Pagination ── */
        .pagination .page-link {
            border-radius: 8px;
            border: 1px solid var(--border);
            color: var(--text-primary);
            font-size: .8rem;
            margin: 0 2px;
        }
        .pagination .page-item.active .page-link {
            background: var(--primary);
            border-color: var(--primary);
        }

        /* ── Student detail card ── */
        .detail-photo {
            width: 110px; height: 110px;
            border-radius: 20px; object-fit: cover;
            border: 3px solid var(--border);
        }
        .detail-photo-placeholder {
            width: 110px; height: 110px;
            border-radius: 20px;
            background: linear-gradient(135deg, var(--primary-light), var(--accent));
            display: flex; align-items: center; justify-content: center;
            font-size: 2.5rem; font-weight: 800; color: #fff;
        }

        .info-row { display: flex; gap: .5rem; margin-bottom: .75rem; font-size: .875rem; }
        .info-label { color: var(--text-muted); min-width: 130px; font-weight: 500; }
        .info-value { font-weight: 600; color: var(--text-primary); }

        /* ── Loading spinner ── */
        #table-loader { display: none; text-align: center; padding: 3rem; }
    </style>
    @stack('styles')
</head>
<body>

{{-- Sidebar Overlay --}}
<div class="sidebar-overlay" id="sidebarOverlay"></div>

{{-- Sidebar --}}
<aside class="sidebar" id="sidebar">
    <div class="sidebar-brand">
        <div class="d-flex align-items-center gap-2">
            <div class="brand-logo">E</div>
            <div>
                <div class="brand-name">EduAdmin</div>
                <div class="brand-sub">Student Portal</div>
            </div>
        </div>
    </div>

    <nav class="sidebar-nav">
        <div class="nav-section-label">Main Menu</div>
        <a href="{{ route('dashboard') }}" class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
            <i class="bi bi-grid-1x2-fill"></i>
            <span>Dashboard</span>
        </a>

        <div class="nav-section-label mt-2">Academic</div>
        <a href="{{ route('students.index') }}" class="nav-link {{ request()->routeIs('students.*') ? 'active' : '' }}">
            <i class="bi bi-people-fill"></i>
            <span>Students</span>
        </a>
        <a href="{{ route('students.create') }}" class="nav-link">
            <i class="bi bi-person-plus-fill"></i>
            <span>Add Student</span>
        </a>
        <a href="{{ route('students.export-pdf') }}" class="nav-link" target="_blank">
            <i class="bi bi-file-earmark-pdf-fill"></i>
            <span>Export PDF</span>
        </a>

        <div class="nav-section-label mt-2">System</div>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="nav-link w-100 text-start" style="background:none; border:none; cursor:pointer;">
                <i class="bi bi-box-arrow-left"></i>
                <span>Logout</span>
            </button>
        </form>
    </nav>

    <div class="sidebar-footer">
        <div class="sidebar-user">
            <div class="user-avatar">{{ substr(auth()->user()->name, 0, 1) }}</div>
            <div>
                <div class="user-name">{{ auth()->user()->name }}</div>
                <div class="user-role">Administrator</div>
            </div>
        </div>
    </div>
</aside>

{{-- Topbar --}}
<header class="topbar">
    <button class="sidebar-toggle" id="sidebarToggle">
        <i class="bi bi-list"></i>
    </button>
    <div class="flex-grow-1">
        <div class="topbar-title">@yield('page-title', 'Dashboard')</div>
    </div>
    <div class="d-flex align-items-center gap-2">
        <span class="badge rounded-pill" style="background: rgba(79,70,229,.1); color: var(--primary); font-size:.7rem;">
            <i class="bi bi-circle-fill me-1" style="font-size:.45rem; vertical-align:middle;"></i>Online
        </span>
        <div class="user-avatar" style="width:34px;height:34px;font-size:.78rem; background: linear-gradient(135deg, var(--primary-light), var(--accent)); border-radius:50%; display:flex; align-items:center; justify-content:center; font-weight:700; color:#fff;">
            {{ substr(auth()->user()->name, 0, 1) }}
        </div>
    </div>
</header>

{{-- Main Content --}}
<main class="main-content">
    @if(session('success'))
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                Swal.fire({ icon: 'success', title: 'Success!', text: '{{ session('success') }}', timer: 3000, showConfirmButton: false, toast: true, position: 'top-end' });
            });
        </script>
    @endif

    @if(session('error'))
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                Swal.fire({ icon: 'error', title: 'Error!', text: '{{ session('error') }}', timer: 4000, showConfirmButton: false, toast: true, position: 'top-end' });
            });
        </script>
    @endif

    @yield('content')
</main>

<!-- Bootstrap 5 JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<!-- SweetAlert2 -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<!-- Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>

<script>
    // Sidebar toggle
    const sidebar = document.getElementById('sidebar');
    const overlay = document.getElementById('sidebarOverlay');
    const toggle  = document.getElementById('sidebarToggle');

    toggle?.addEventListener('click', () => {
        sidebar.classList.toggle('open');
        overlay.classList.toggle('active');
    });

    overlay?.addEventListener('click', () => {
        sidebar.classList.remove('open');
        overlay.classList.remove('active');
    });

    // Delete confirm
    function confirmDelete(formId) {
        Swal.fire({
            title: 'Delete Student?',
            text: 'This action cannot be undone.',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#ef4444',
            cancelButtonColor: '#64748b',
            confirmButtonText: 'Yes, delete!',
            cancelButtonText: 'Cancel',
            borderRadius: '16px',
        }).then(result => {
            if (result.isConfirmed) document.getElementById(formId).submit();
        });
    }
</script>

@stack('scripts')
</body>
</html>