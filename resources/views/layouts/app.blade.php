<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'POS System')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@500;700&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        :root {
            --blue-deep: #051735;
            --blue-navy: #0b2545;
            --blue-royal: #1b4b82;
            --blue-soft: #e3edf9;
            --blue-accent: #4f83ff;
            --blue-accent-soft: #edf2ff;
            --text-main: #fdfcf7;
            --text-muted: #f3efe2;
        }

        body {
            font-family: 'Inter', system-ui, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
            background: radial-gradient(circle at top left, #102a54 0, #020617 55%, #000 100%);
            color: #e2e8f0;
        }

        h1, h2, h3, h4, h5, h6 {
            font-family: 'Playfair Display', 'Times New Roman', serif;
            letter-spacing: 0.03em;
        }

        .main-content {
            min-height: 100vh;
            background: radial-gradient(circle at top right, rgba(59, 130, 246, 0.18), transparent 55%),
                        radial-gradient(circle at bottom left, rgba(37, 99, 235, 0.12), transparent 55%);
            color: #e5e7eb;
        }

        /* Navbar utama (ganti sidebar) */
        .main-navbar {
            background: linear-gradient(90deg, var(--blue-deep), var(--blue-navy));
            border-bottom: 1px solid rgba(148, 163, 184, 0.35);
            box-shadow: 0 12px 30px rgba(15, 23, 42, 0.8);
        }

        .main-navbar .navbar-brand {
            font-family: 'Playfair Display', serif;
            font-weight: 600;
            letter-spacing: 0.06em;
            color: #f9fafb;
        }

        .main-navbar .nav-link {
            color: var(--text-muted);
            border-radius: 999px;
            padding-inline: 0.9rem;
            padding-block: 0.45rem;
            display: flex;
            align-items: center;
            gap: 0.4rem;
            transition: background-color 0.18s ease, color 0.18s ease, transform 0.12s ease;
        }

        .main-navbar .nav-link i {
            font-size: 1rem;
        }

        .main-navbar .nav-link:hover {
            background-color: rgba(148, 163, 184, 0.18);
            color: #e5e7eb;
            transform: translateY(-1px);
        }

        .main-navbar .nav-link.active {
            background: linear-gradient(90deg, var(--blue-accent), #7aa2ff);
            color: #0b1120 !important;
            font-weight: 600;
            box-shadow: 0 8px 18px rgba(37, 99, 235, 0.35);
        }

        .main-navbar .navbar-text {
            color: var(--text-muted);
        }

        .card {
            background: radial-gradient(circle at top left, rgba(148, 163, 184, 0.08), rgba(15, 23, 42, 0.98));
            border: 1px solid rgba(255, 255, 255, 0.35) !important;
            border-radius: 1rem;
            box-shadow: 0 22px 45px rgba(15, 23, 42, 0.75);
            backdrop-filter: blur(12px);
        }

        .table {
            color: #f9fafb;
        }

        .table thead th {
            border-bottom-color: rgba(148, 163, 184, 0.45);
            text-transform: uppercase;
            font-size: 0.78rem;
            letter-spacing: 0.09em;
        }

        /* Tabel khusus dengan header berwarna dan baris unik */
        .table-eclipse {
            border-collapse: separate;
            border-spacing: 0;
            overflow: hidden;
        }

        .table-eclipse thead tr {
            background: linear-gradient(90deg, #1b4b82, #4f83ff);
        }

        .table-eclipse thead th {
            color: #000000;
            border-bottom: none;
        }

        .table-eclipse tbody tr:nth-child(odd) {
            background: rgba(15, 23, 42, 0.9);
        }

        .table-eclipse tbody tr:nth-child(even) {
            background: rgba(15, 23, 42, 0.75);
        }

        .table-eclipse tbody tr:hover {
            background: rgba(37, 99, 235, 0.25);
        }

        .table-eclipse tbody td,
        .table-eclipse thead th {
            border-color: rgba(51, 65, 85, 0.9);
        }

        .table tbody tr {
            border-color: rgba(51, 65, 85, 0.7);
        }

        .badge.bg-success {
            background: linear-gradient(135deg, #22c55e, #16a34a) !important;
            box-shadow: 0 0 14px rgba(34, 197, 94, 0.35);
        }

        .badge.bg-warning {
            background: linear-gradient(135deg, #f97316, #ea580c) !important;
            color: #0b1120;
        }

        .btn {
            border-radius: 999px;
            font-weight: 500;
            letter-spacing: 0.02em;
            padding-inline: 1rem;
            padding-block: 0.45rem;
            box-shadow: 0 10px 18px rgba(15, 23, 42, 0.35);
            transition: background-color 0.18s ease, color 0.18s ease, box-shadow 0.18s ease, transform 0.12s ease;
        }

        .btn-sm {
            padding-block: 0.3rem;
            padding-inline: 0.85rem;
            font-size: 0.78rem;
        }

        .btn-primary {
            background: linear-gradient(135deg, var(--blue-accent), #2563eb);
            border: none;
            color: #f9fafb;
        }

        .btn-primary:hover {
            background: linear-gradient(135deg, #3b82f6, #1d4ed8);
            box-shadow: 0 16px 30px rgba(37, 99, 235, 0.5);
            transform: translateY(-1px);
        }

        .btn-outline-secondary,
        .btn-outline-primary {
            border-width: 1px;
            background-color: rgba(15, 23, 42, 0.65);
            color: var(--blue-soft);
            border-color: rgba(148, 163, 184, 0.7);
        }

        .btn-outline-secondary:hover,
        .btn-outline-primary:hover {
            background-color: var(--blue-accent-soft);
            color: var(--blue-navy);
            box-shadow: 0 16px 30px rgba(148, 163, 184, 0.45);
        }

        .btn-warning {
            background: linear-gradient(120deg, #facc15, #eab308);
            border: none;
            color: #0b1120;
        }

        .btn-danger {
            background: linear-gradient(135deg, #f97373, #ef4444);
            border: none;
        }

        .btn-info {
            background: linear-gradient(135deg, #38bdf8, #0ea5e9);
            border: none;
        }

        .btn-secondary {
            background: linear-gradient(135deg, #64748b, #475569);
            border: none;
        }

        .btn:hover {
            transform: translateY(-1px);
        }

        .alert {
            border-radius: 0.85rem;
            border: none;
            box-shadow: 0 16px 34px rgba(15, 23, 42, 0.7);
        }

        /* Form & label di tema gelap supaya teks terang */
        .form-label,
        .form-check-label {
            color: var(--text-main);
        }

        .card-header h5,
        .card-header h4,
        .card-header h3 {
            color: var(--text-main);
        }

        /* Utility overrides so teks di dalam card tetap jelas di tema gelap */
        .card .card-title,
        .card h1,
        .card h2,
        .card h3,
        .card h4,
        .card h5,
        .card h6 {
            color: var(--text-main);
        }

        .stat-value,
        .stat-label,
        .section-title {
            color: var(--text-main) !important;
        }

        .text-muted {
            color: rgba(148, 163, 184, 0.9) !important;
        }
    </style>
    @stack('styles')
</head>
<body>
    @auth
    <nav class="navbar navbar-expand-lg main-navbar">
        <div class="container-fluid">
            <a class="navbar-brand" href="{{ route('dashboard') }}">POS System</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavbar"
                aria-controls="mainNavbar" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="mainNavbar">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}">
                            <i class="bi bi-speedometer2"></i><span>Dashboard</span>
                        </a>
                    </li>

                    @if(auth()->user()->isAdmin() || auth()->user()->isSuperadmin())
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('products.*') ? 'active' : '' }}" href="{{ route('products.index') }}">
                                <i class="bi bi-box-seam"></i><span>Produk</span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('categories.*') ? 'active' : '' }}" href="{{ route('categories.index') }}">
                                <i class="bi bi-tags"></i><span>Kategori</span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('users.*') ? 'active' : '' }}" href="{{ route('users.index') }}">
                                <i class="bi bi-people"></i><span>User</span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('settings.web.*') ? 'active' : '' }}" href="{{ route('settings.web.edit') }}">
                                <i class="bi bi-gear"></i><span>Nota Settings</span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('reports.*') ? 'active' : '' }}" href="{{ route('reports.dashboard') }}">
                                <i class="bi bi-graph-up"></i><span>Laporan</span>
                            </a>
                        </li>
                    @endif

                    @if(auth()->user()->isSuperadmin())
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('reports.backup*') ? 'active' : '' }}" href="{{ route('reports.backup') }}">
                                <i class="bi bi-database-down"></i><span>Backup Laporan</span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('recycle-bin.*') ? 'active' : '' }}" href="{{ route('recycle-bin.users') }}">
                                <i class="bi bi-recycle"></i><span>Recycle Bin</span>
                            </a>
                        </li>
                    @endif

                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('transactions.*') ? 'active' : '' }}" href="{{ route('transactions.index') }}">
                            <i class="bi bi-cart"></i><span>Transaksi</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('transactions.history') ? 'active' : '' }}" href="{{ route('transactions.history') }}">
                            <i class="bi bi-clock-history"></i><span>Riwayat</span>
                        </a>
                    </li>
                </ul>

                @php
                    $roleLabels = [
                        'superadmin' => 'Super Admin',
                        'admin' => 'Admin',
                        'leader_cashier' => 'Leader Kasir',
                        'cashier' => 'Kasir',
                        'manager' => 'Manajer',
                    ];
                    $resolvedRole = $roleLabels[auth()->user()->role] ?? ucfirst(auth()->user()->role);
                @endphp

                <div class="d-flex align-items-center gap-3">
                    <div class="text-end small navbar-text">
                        <div>{{ auth()->user()->name }}</div>
                        <div>{{ $resolvedRole }}</div>
                    </div>
                    <form action="{{ route('logout') }}" method="POST" class="mb-0">
                        @csrf
                        <button type="submit" class="btn btn-sm btn-outline-danger">
                            <i class="bi bi-box-arrow-right"></i> Logout
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </nav>

    <main class="main-content py-4">
        <div class="container-fluid">
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif
            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif
            @yield('content')
        </div>
    </main>
    @else
        @yield('content')
    @endauth

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
    @stack('scripts')
</body>
</html>
