<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin Dashboard') - SIMZO HARDWARE</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <style>
        :root {
            --pmx-navy: #17365d;
            --pmx-navy-deep: #10233f;
            --pmx-slate: #4b5c74;
            --pmx-gold: #d7a52f;
            --pmx-gold-soft: #efc765;
            --pmx-surface: #f5f7fa;
            --pmx-border: #d9e3ef;
            --pmx-success: #16a34a;
        }

        body {
            font-family: 'Inter', sans-serif;
            background:
                radial-gradient(circle at top left, rgba(23, 54, 93, 0.12), transparent 26rem),
                radial-gradient(circle at right 10%, rgba(226, 179, 71, 0.12), transparent 24rem),
                linear-gradient(180deg, #f9fbfd 0%, #eef3f8 100%);
            color: var(--pmx-navy);
        }

        .admin-shell {
            min-height: 100vh;
        }

        .admin-sidebar {
            width: 280px;
            min-height: 100vh;
            position: fixed;
            inset: 0 auto 0 0;
            background:
                radial-gradient(circle at top, rgba(226, 179, 71, 0.24), transparent 35%),
                radial-gradient(circle at bottom, rgba(40, 78, 122, 0.22), transparent 28%),
                linear-gradient(180deg, #17365d 0%, #10233f 50%, #0c1a2e 100%);
            color: #fff;
            box-shadow: 24px 0 60px rgba(15, 23, 42, 0.18);
            z-index: 1000;
        }

        .admin-brand {
            padding: 2rem 1.75rem 1.5rem;
            border-bottom: 1px solid rgba(255,255,255,0.1);
        }

        .admin-brand-mark {
            width: 3rem;
            height: 3rem;
            border-radius: 1rem;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(135deg, var(--pmx-gold-soft), var(--pmx-gold));
            font-weight: 800;
            color: white;
            margin-bottom: 1rem;
        }

        .admin-brand h1 {
            font-size: 1.25rem;
            font-weight: 800;
            margin: 0;
        }

        .admin-brand p {
            margin: 0.4rem 0 0;
            color: rgba(255,255,255,0.72);
            font-size: 0.95rem;
            line-height: 1.5;
        }

        .admin-nav {
            padding: 1.5rem 1rem;
        }

        .admin-nav-label {
            color: rgba(255,255,255,0.5);
            text-transform: uppercase;
            letter-spacing: 0.08em;
            font-size: 0.72rem;
            margin: 0 0.75rem 0.75rem;
        }

        .admin-nav .nav-link {
            display: flex;
            align-items: center;
            gap: 0.9rem;
            color: rgba(255,255,255,0.8);
            border-radius: 1rem;
            padding: 0.9rem 1rem;
            margin-bottom: 0.35rem;
            font-weight: 600;
            transition: 0.2s ease;
        }

        .admin-nav .nav-link:hover,
        .admin-nav .nav-link.active {
            background: rgba(255,255,255,0.12);
            color: white;
            transform: translateX(4px);
        }

        .admin-main {
            margin-left: 280px;
            padding: 2rem;
        }

        .admin-topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 1rem;
            background: rgba(255,255,255,0.82);
            backdrop-filter: blur(16px);
            border: 1px solid rgba(226,232,240,0.9);
            border-radius: 1.75rem;
            padding: 1.15rem 1.4rem;
            box-shadow: 0 22px 50px rgba(15,23,42,0.08);
            margin-bottom: 1.75rem;
        }

        .admin-topbar h2 {
            margin: 0;
            font-size: 1.45rem;
            font-weight: 800;
        }

        .admin-topbar p {
            margin: 0.3rem 0 0;
            color: #64748b;
        }

        .admin-user {
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .admin-topbar-meta {
            display: flex;
            flex-wrap: wrap;
            gap: 0.75rem;
            margin-top: 0.85rem;
        }

        .admin-chip {
            display: inline-flex;
            align-items: center;
            gap: 0.45rem;
            border-radius: 999px;
            border: 1px solid rgba(23, 54, 93, 0.12);
            background: rgba(23, 54, 93, 0.08);
            color: var(--pmx-navy);
            padding: 0.45rem 0.8rem;
            font-size: 0.78rem;
            font-weight: 700;
        }

        .admin-avatar {
            width: 2.75rem;
            height: 2.75rem;
            border-radius: 999px;
            background: linear-gradient(135deg, var(--pmx-gold-soft), var(--pmx-gold));
            color: white;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-weight: 800;
        }

        .admin-card {
            background: rgba(255,255,255,0.92);
            border: 1px solid rgba(226,232,240,0.95);
            border-radius: 1.75rem;
            box-shadow: 0 20px 48px rgba(15,23,42,0.07);
        }

        .admin-card-header {
            padding: 1.2rem 1.4rem;
            border-bottom: 1px solid var(--pmx-border);
        }

        .admin-card-body {
            padding: 1.4rem;
        }

        .stat-card {
            padding: 1.5rem;
            border-radius: 1.6rem;
            background: linear-gradient(180deg, rgba(255,255,255,0.98), rgba(248,250,252,0.98));
            border: 1px solid rgba(226,232,240,0.95);
            box-shadow: 0 18px 30px rgba(15,23,42,0.05);
        }

        .stat-icon {
            width: 3rem;
            height: 3rem;
            border-radius: 1rem;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            background: rgba(226,179,71,0.16);
            color: #a06d00;
            margin-bottom: 1rem;
        }

        .stat-value {
            font-size: 2rem;
            font-weight: 800;
            margin: 0;
        }

        .btn-admin-primary {
            background: linear-gradient(135deg, var(--pmx-gold-soft), var(--pmx-gold));
            color: white;
            border: none;
            border-radius: 999px;
            padding: 0.85rem 1.25rem;
            font-weight: 700;
            box-shadow: 0 16px 30px rgba(215,165,47,0.25);
        }

        .btn-admin-primary:hover {
            background: linear-gradient(135deg, #c89a29, #ad7f15);
            color: white;
        }

        .btn-admin-secondary {
            background: white;
            color: var(--pmx-slate);
            border: 1px solid var(--pmx-border);
            border-radius: 999px;
            padding: 0.85rem 1.25rem;
            font-weight: 700;
        }

        .table thead th {
            color: #475569;
            font-size: 0.78rem;
            text-transform: uppercase;
            letter-spacing: 0.08em;
            border-bottom-width: 1px;
        }

        .table td,
        .table th {
            vertical-align: middle;
            padding-top: 1rem;
            padding-bottom: 1rem;
        }

        .badge-soft {
            display: inline-flex;
            align-items: center;
            gap: 0.35rem;
            border-radius: 999px;
            padding: 0.4rem 0.75rem;
            font-weight: 700;
            font-size: 0.78rem;
        }

        .badge-soft-success {
            background: rgba(22,163,74,0.12);
            color: #15803d;
        }

        .badge-soft-muted {
            background: rgba(100,116,139,0.12);
            color: #475569;
        }

        .admin-hero-card {
            position: relative;
            overflow: hidden;
            padding: 1.6rem;
            border-radius: 1.75rem;
            background: linear-gradient(135deg, #10233f 0%, #17365d 54%, #2d5f95 100%);
            color: #fff;
            box-shadow: 0 28px 60px rgba(15, 23, 42, 0.16);
        }

        .admin-hero-card::before,
        .admin-hero-card::after {
            content: "";
            position: absolute;
            border-radius: 999px;
            filter: blur(12px);
        }

        .admin-hero-card::before {
            top: -3rem;
            right: -2rem;
            width: 10rem;
            height: 10rem;
            background: rgba(226, 179, 71, 0.22);
        }

        .admin-hero-card::after {
            bottom: -2rem;
            left: -1.5rem;
            width: 8rem;
            height: 8rem;
            background: rgba(80, 127, 178, 0.18);
        }

        .admin-hero-grid,
        .admin-metrics-grid,
        .admin-table-toolbar,
        .admin-empty-state,
        .admin-form-grid,
        .admin-media-preview {
            position: relative;
            z-index: 1;
        }

        .admin-mini-stat {
            border-radius: 1.15rem;
            border: 1px solid rgba(255,255,255,0.14);
            background: rgba(255,255,255,0.1);
            padding: 1rem;
            backdrop-filter: blur(10px);
        }

        .admin-table-toolbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 1rem;
            padding: 1.25rem 1.4rem 0;
        }

        .admin-toolbar-note {
            color: #64748b;
            font-size: 0.95rem;
            margin: 0;
        }

        .admin-thumb {
            width: 64px;
            height: 64px;
            object-fit: contain;
            border-radius: 1rem;
            border: 1px solid #e2e8f0;
            background: linear-gradient(180deg, #ffffff, #f8fafc);
            padding: 0.35rem;
        }

        .admin-row-title {
            font-weight: 700;
            color: #0f172a;
        }

        .admin-row-meta {
            color: #64748b;
            font-size: 0.86rem;
        }

        .admin-empty-state {
            padding: 3.5rem 1.5rem;
            text-align: center;
            color: #64748b;
        }

        .admin-empty-state-icon {
            width: 4.25rem;
            height: 4.25rem;
            border-radius: 1.5rem;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 1rem;
            background: rgba(23, 54, 93, 0.08);
            color: var(--pmx-navy);
            font-size: 1.4rem;
        }

        .admin-form-grid .form-text {
            color: #64748b;
        }

        .admin-switch-card {
            border: 1px solid var(--pmx-border);
            border-radius: 1.25rem;
            padding: 1rem 1.1rem;
            background: linear-gradient(180deg, #ffffff, #f8fafc);
            min-height: 100%;
        }

        .admin-media-preview img {
            max-width: 180px;
            border-radius: 1rem;
            border: 1px solid var(--pmx-border);
            background: #fff;
            padding: 0.35rem;
        }

        .form-control,
        .form-select {
            border-radius: 1rem;
            border-color: var(--pmx-border);
            padding: 0.85rem 1rem;
            box-shadow: none;
        }

        .form-control:focus,
        .form-select:focus {
            border-color: rgba(215,165,47,0.9);
            box-shadow: 0 0 0 0.25rem rgba(215,165,47,0.12);
        }

        textarea.form-control {
            min-height: 160px;
        }

        @media (max-width: 991.98px) {
            .admin-sidebar {
                position: relative;
                width: 100%;
                min-height: auto;
            }

            .admin-main {
                margin-left: 0;
                padding: 1rem;
            }

            .admin-topbar {
                flex-direction: column;
                align-items: flex-start;
            }
        }
    </style>
    @stack('styles')
</head>
<body>
    <div class="admin-shell">
        <aside class="admin-sidebar">
            <div class="admin-brand">
                <div class="admin-brand-mark">S</div>
                <h1>SIMZO CMS</h1>
                <p>Manage product categories, product content, and pricing from one clean hardware control center.</p>
            </div>

            <nav class="admin-nav">
                <div class="admin-nav-label">Content Management</div>
                <a class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}" href="{{ route('admin.dashboard') }}">
                    <i class="fa-solid fa-gauge-high"></i>
                    <span>Dashboard</span>
                </a>
                <a class="nav-link {{ request()->routeIs('admin.categories.*') ? 'active' : '' }}" href="{{ route('admin.categories.index') }}">
                    <i class="fa-solid fa-folder-tree"></i>
                    <span>Product Categories</span>
                </a>
                <a class="nav-link {{ request()->routeIs('admin.products.*') ? 'active' : '' }}" href="{{ route('admin.products.index') }}">
                    <i class="fa-solid fa-screwdriver-wrench"></i>
                    <span>Products & Prices</span>
                </a>

                <div class="admin-nav-label mt-4">Shortcuts</div>
                <a class="nav-link" href="{{ route('home') }}" target="_blank">
                    <i class="fa-solid fa-arrow-up-right-from-square"></i>
                    <span>View Website</span>
                </a>
            </nav>
        </aside>

        <main class="admin-main">
            @unless(View::hasSection('hide-admin-topbar'))
                <div class="admin-topbar">
                    <div>
                        <h2>@yield('page-title', 'Admin Dashboard')</h2>
                        <p>@yield('page-description', 'Manage the SIMZO catalog, pricing, and content updates.')</p>
                        <div class="admin-topbar-meta">
                            <span class="admin-chip"><i class="fa-solid fa-layer-group"></i> Streamlined catalog</span>
                            <span class="admin-chip"><i class="fa-solid fa-bolt"></i> Faster content edits</span>
                        </div>
                    </div>
                    <div class="admin-user">
                        <div class="text-end">
                            <div class="fw-bold">{{ auth()->user()->name }}</div>
                            <div class="text-secondary small">{{ auth()->user()->email }}</div>
                        </div>
                        <div class="admin-avatar">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</div>
                        <form method="POST" action="{{ route('admin.logout') }}">
                            @csrf
                            <button type="submit" class="btn btn-admin-secondary">Sign out</button>
                        </form>
                    </div>
                </div>
            @endunless

            @if (session('status'))
                <div class="alert alert-success border-0 rounded-4 shadow-sm">{{ session('status') }}</div>
            @endif

            @if (session('error'))
                <div class="alert alert-danger border-0 rounded-4 shadow-sm">{{ session('error') }}</div>
            @endif

            @yield('content')
        </main>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>
</html>
