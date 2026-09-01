<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Siswa PKL') — MyPKL</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Archivo+Black&family=Space+Grotesk:wght@400;500;700&display=swap" rel="stylesheet">

    <style>
        /* ===================================================================
           Design Tokens — Neo Brutalism
           =================================================================== */
        :root {
            --bg:          #FDF6E3;
            --panel:       #FFFFFF;
            --ink:         #111111;
            --border:      3px solid var(--ink);
            --shadow:      6px 6px 0 var(--ink);
            --shadow-md:   4px 4px 0 var(--ink);
            --yellow:      #FDE047;
            --blue:        #3B82F6;
            --red:         #EF4444;
            --green:       #22C55E;
            --muted:       #6B7280;
            --radius:      10px;
        }

        * { box-sizing: border-box; }

        body {
            margin: 0;
            font-family: "Space Grotesk", system-ui, sans-serif;
            background:
                radial-gradient(#111 1px, transparent 1px);
            background-size: 22px 22px;
            background-color: var(--bg);
            color: var(--ink);
            min-height: 100vh;
        }

        .dashboard {
            display: flex;
            min-height: 100vh;
        }

        .sidebar {
            flex: 0 0 240px;
            background: var(--ink);
            color: var(--bg);
            border-right: var(--border);
            box-shadow: 6px 0 0 rgba(17, 17, 17, 0.15);
            position: sticky;
            top: 0;
            height: 100vh;
            padding: 24px 18px;
            display: flex;
            flex-direction: column;
            gap: 24px;
            overflow-y: auto;
        }

        .sidebar .logo {
            font-family: "Archivo Black", sans-serif;
            font-size: 1.25rem;
            text-decoration: none;
            color: var(--ink);
            background: var(--yellow);
            border: var(--border);
            box-shadow: var(--shadow-md);
            padding: 10px 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            border-radius: var(--radius);
        }

        .sidebar .logo:hover { transform: translate(2px, 2px); box-shadow: 2px 2px 0 var(--ink); }

        .sidebar .nav-label {
            font-size: 0.68rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1.5px;
            color: rgba(253, 246, 227, 0.45);
            margin: 8px 6px 0;
        }

        .side-nav {
            list-style: none;
            margin: 0;
            padding: 0;
            display: flex;
            flex-direction: column;
            gap: 8px;
        }

        .side-nav a {
            color: var(--bg);
            text-decoration: none;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            padding: 12px 14px;
            border: 3px solid transparent;
            border-radius: var(--radius);
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .side-nav a:hover { background: rgba(253, 246, 227, 0.12); }

        .side-nav a.active {
            background: var(--bg);
            color: var(--ink);
            border-color: var(--ink);
            box-shadow: var(--shadow-md);
        }

        .side-nav a .ico,
        .sidebar .logo .ico {
            width: 1.15em;
            height: 1.15em;
            flex: none;
        }

        .alert-ico {
            width: 1.1em;
            height: 1.1em;
            flex: none;
        }

        .sidebar-foot {
            margin-top: auto;
            font-size: 0.72rem;
            color: rgba(253, 246, 227, 0.5);
            text-align: center;
            border-top: 2px solid rgba(253, 246, 227, 0.15);
            padding-top: 16px;
        }

        .page {
            flex: 1;
            max-width: 1080px;
            width: 100%;
            margin: 0 auto;
            padding: 32px 24px 64px;
        }

        .page-head {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 16px;
            flex-wrap: wrap;
            margin-bottom: 24px;
        }

        .page-head h1 {
            font-size: 1.8rem;
            text-transform: uppercase;
        }

        @media (max-width: 768px) {
            .dashboard { flex-direction: column; }

            .sidebar {
                flex: none;
                width: 100%;
                height: auto;
                position: static;
                flex-direction: row;
                flex-wrap: wrap;
                align-items: center;
                justify-content: center;
                gap: 12px;
                padding: 16px;
                border-right: none;
                border-bottom: var(--border);
            }

            .sidebar .nav-label,
            .sidebar-foot { display: none; }

            .side-nav { flex-direction: row; flex-wrap: wrap; justify-content: center; }
        }

        h1, h2, h3 {
            font-family: "Archivo Black", "Arial Black", sans-serif;
            letter-spacing: 0.5px;
            margin: 0;
        }

        /* ===================================================================
           Navbar
           =================================================================== */
        .navbar {
            background: var(--ink);
            color: var(--bg);
            border-bottom: var(--border);
            box-shadow: 0 6px 0 rgba(17, 17, 17, 0.15);
            padding: 14px 16px;
        }

        .navbar-inner {
            max-width: 1080px;
            margin: 0 auto;
            display: flex;
            align-items: center;
            gap: 24px;
            flex-wrap: wrap;
        }

        .navbar .logo {
            font-family: "Archivo Black", sans-serif;
            font-size: 1.25rem;
            text-decoration: none;
            color: var(--ink);
            background: var(--yellow);
            border: var(--border);
            box-shadow: var(--shadow-md);
            padding: 8px 14px;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            border-radius: var(--radius);
        }

        .navbar .logo:hover { transform: translate(2px, 2px); box-shadow: 2px 2px 0 var(--ink); }

        .nav-links {
            display: flex;
            gap: 12px;
            flex-wrap: wrap;
            list-style: none;
            margin: 0;
            padding: 0;
        }

        .nav-links a {
            color: var(--bg);
            text-decoration: none;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            padding: 10px 16px;
            border: 3px solid transparent;
            border-radius: var(--radius);
        }

        .nav-links a:hover { background: rgba(253, 246, 227, 0.12); }

        .nav-links a.active {
            background: var(--bg);
            color: var(--ink);
            border-color: var(--ink);
            box-shadow: var(--shadow-md);
        }

        /* ===================================================================
           Buttons
           =================================================================== */
        .btn {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            font-family: inherit;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            font-size: 0.85rem;
            text-decoration: none;
            cursor: pointer;
            border: var(--border);
            border-radius: var(--radius);
            background: var(--panel);
            color: var(--ink);
            padding: 10px 18px;
            box-shadow: var(--shadow-md);
            transition: transform 0.05s ease, box-shadow 0.05s ease;
        }

        .btn:hover { transform: translate(-2px, -2px); box-shadow: 6px 6px 0 var(--ink); }

        .btn:active { transform: translate(2px, 2px); box-shadow: 1px 1px 0 var(--ink); }

        .btn:disabled {
            opacity: 0.6;
            cursor: not-allowed;
            transform: none !important;
            box-shadow: var(--shadow-md) !important;
        }

        a:focus-visible,
        button:focus-visible,
        .form-control:focus-visible {
            outline: 3px solid var(--blue);
            outline-offset: 2px;
        }

        .btn-primary { background: var(--yellow); }
        .btn-blue    { background: var(--blue);  color: #fff; }
        .btn-green   { background: var(--green); color: #fff; }
        .btn-red     { background: var(--red);   color: #fff; }

        .btn-sm { padding: 6px 12px; font-size: 0.72rem; border-width: 2.5px; box-shadow: 3px 3px 0 var(--ink); }
        .btn-sm:hover { box-shadow: 4px 4px 0 var(--ink); }

        /* ===================================================================
           Cards & Alerts
           =================================================================== */
        .card {
            background: var(--panel);
            border: var(--border);
            border-radius: var(--radius);
            box-shadow: var(--shadow);
            padding: 24px;
            margin-bottom: 24px;
        }

        .card-head {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 16px;
            flex-wrap: wrap;
            margin-bottom: 20px;
        }

        .alert {
            border: var(--border);
            border-radius: var(--radius);
            box-shadow: var(--shadow-md);
            padding: 14px 18px;
            font-weight: 700;
            margin-bottom: 24px;
        }

        .alert-success { background: var(--green); color: #fff; }

        .alert.fade-out {
            opacity: 0;
            transform: translateY(-8px);
            transition: opacity 0.4s ease, transform 0.4s ease;
        }

        /* ===================================================================
           Stats
           =================================================================== */
        .stats {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
            gap: 16px;
            margin-bottom: 24px;
        }

        .stat-card {
            background: var(--panel);
            border: var(--border);
            border-radius: var(--radius);
            box-shadow: var(--shadow-md);
            padding: 16px 20px;
        }

        .stat-card .stat-num {
            font-family: "Archivo Black", sans-serif;
            font-size: 2rem;
            line-height: 1;
        }

        .stat-card .stat-label {
            font-size: 0.72rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1px;
            color: var(--muted);
            margin-top: 8px;
        }

        .stat-num--yellow { color: #ca8a04; }
        .stat-num--blue   { color: var(--blue); }
        .stat-num--green  { color: #15803d; }
        .stat-num--red    { color: var(--red); }

        /* ===================================================================
           Search bar
           =================================================================== */
        .search-bar {
            display: flex;
            align-items: center;
            gap: 10px;
            flex-wrap: wrap;
            margin-bottom: 20px;
        }

        .search-bar .form-control { max-width: 340px; }

        .search-bar .form-control::-webkit-search-cancel-button { cursor: pointer; }

        /* ===================================================================
           Pagination
           =================================================================== */
        .pagination {
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 8px;
            flex-wrap: wrap;
            list-style: none;
            margin: 24px 0 0;
            padding: 0;
        }

        .pagination a,
        .pagination span {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-width: 40px;
            height: 40px;
            padding: 0 12px;
            border: var(--border);
            border-radius: 8px;
            font-weight: 700;
            text-decoration: none;
            box-shadow: 3px 3px 0 var(--ink);
        }

        .pagination a { background: var(--panel); color: var(--ink); }

        .pagination a:hover { background: var(--yellow); transform: translate(-1px, -1px); }

        .pagination li.active span { background: var(--ink); color: var(--bg); }

        .pagination li.disabled span { opacity: 0.4; box-shadow: none; }

        /* ===================================================================
           Table
           =================================================================== */
        .table-wrap {
            overflow-x: auto;
            border: var(--border);
            border-radius: var(--radius);
            box-shadow: var(--shadow);
            background: var(--panel);
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 720px;
        }

        thead th {
            background: var(--ink);
            color: var(--bg);
            text-align: left;
            text-transform: uppercase;
            font-size: 0.75rem;
            letter-spacing: 1px;
            padding: 14px 16px;
        }

        tbody td {
            padding: 14px 16px;
            border-top: 2px solid var(--ink);
            vertical-align: middle;
        }

        tbody tr:nth-child(even) { background: var(--bg); }

        tbody tr:hover { background: var(--yellow); }

        .actions { display: flex; gap: 8px; flex-wrap: wrap; }

        /* ===================================================================
           Forms
           =================================================================== */
        .form-group { margin-bottom: 18px; }

        label {
            display: block;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            font-size: 0.78rem;
            margin-bottom: 6px;
        }

        .form-control {
            width: 100%;
            font-family: inherit;
            font-size: 1rem;
            padding: 12px 14px;
            background: #fff;
            border: var(--border);
            border-radius: var(--radius);
            box-shadow: 3px 3px 0 var(--ink);
            color: var(--ink);
        }

        .form-control:focus {
            outline: none;
            transform: translate(-2px, -2px);
            box-shadow: 5px 5px 0 var(--ink);
            background: #fffbe6;
        }

        .form-control.is-invalid { background: #fee2e2; }

        .error-text {
            color: #b91c1c;
            background: #fee2e2;
            border: 2px solid var(--ink);
            border-radius: 6px;
            padding: 6px 10px;
            font-size: 0.8rem;
            font-weight: 700;
            margin-top: 8px;
            display: inline-block;
        }

        textarea.form-control { resize: vertical; }

        .form-actions {
            display: flex;
            gap: 12px;
            flex-wrap: wrap;
            margin-top: 24px;
        }

        /* ===================================================================
           Detail / misc
           =================================================================== */
        .detail-list { list-style: none; margin: 0; padding: 0; }

        .detail-list li {
            display: flex;
            gap: 16px;
            padding: 14px 0;
            border-bottom: 2px solid #e5dcc3;
        }

        .detail-list li:last-child { border-bottom: none; }

        .detail-list dt {
            flex: 0 0 180px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            font-size: 0.78rem;
            padding-top: 2px;
        }

        .detail-list dd { margin: 0; font-size: 1rem; }

        .badge {
            display: inline-block;
            font-weight: 700;
            text-transform: uppercase;
            font-size: 0.7rem;
            letter-spacing: 1px;
            padding: 5px 12px;
            border: 2.5px solid var(--ink);
            border-radius: 999px;
        }

        .badge-yellow { background: var(--yellow); }
        .badge-gray  { background: #e5e7eb; }
        .badge-green { background: var(--green); color: #fff; }
        .badge-blue  { background: var(--blue);  color: #fff; }
        .badge-red   { background: var(--red);   color: #fff; }

        /* ===================================================================
           Checkbox (kompetensi)
           =================================================================== */
        .kategori-group { margin-bottom: 24px; }

        .kategori-group h3 {
            display: inline-block;
            background: var(--ink);
            color: var(--bg);
            font-size: 0.8rem;
            text-transform: uppercase;
            letter-spacing: 1px;
            padding: 6px 14px;
            border-radius: 999px;
            margin: 0 0 12px;
        }

        .checkbox-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
            gap: 10px;
        }

        .checkbox-item {
            display: flex;
            align-items: center;
            gap: 10px;
            border: 2.5px solid var(--ink);
            border-radius: 8px;
            padding: 10px 12px;
            background: #fff;
            box-shadow: 2px 2px 0 var(--ink);
            cursor: pointer;
            font-weight: 700;
            font-size: 0.88rem;
            user-select: none;
        }

        .checkbox-item:hover { transform: translate(-1px, -1px); box-shadow: 3px 3px 0 var(--ink); }

        .checkbox-item input[type="checkbox"] {
            width: 18px;
            height: 18px;
            accent-color: #111;
            cursor: pointer;
            flex: none;
        }

        .checkbox-item:has(input:checked) { background: var(--yellow); }

        .empty-state {
            text-align: center;
            padding: 48px 16px;
            border: var(--border);
            border-radius: var(--radius);
            box-shadow: var(--shadow);
            background: var(--panel);
        }

        .empty-state h2 { margin-bottom: 8px; }

        .muted { color: var(--muted); }
    </style>
</head>
<body>

    <div class="dashboard">
        <aside class="sidebar">
            <a class="logo" href="{{ route('dashboard') }}">
                <x-heroicon-o-star class="ico" /> MyPKL
            </a>

            <nav>
                <p class="nav-label">Menu</p>
                <ul class="side-nav">
                    <li>
                        <a href="{{ route('dashboard') }}" class="{{ (request()->routeIs('dashboard')) ? 'active' : '' }}">
                            <x-heroicon-o-chart-bar class="ico" /> Dashboard
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('perusahaan.index') }}" class="{{ (request()->routeIs('perusahaan.*')) ? 'active' : '' }}">
                            <x-heroicon-o-building-office class="ico" /> Perusahaan
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('siswa.index') }}" class="{{ (request()->routeIs('siswa.*')) ? 'active' : '' }}">
                            <x-heroicon-o-users class="ico" /> Siswa
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('kompetensi.index') }}" class="{{ (request()->routeIs('kompetensi.*')) ? 'active' : '' }}">
                            <x-heroicon-o-academic-cap class="ico" /> Kompetensi
                        </a>
                    </li>
                </ul>
            </nav>

            <div class="sidebar-foot">MyPKL &middot; Dashboard</div>
        </aside>

        <main class="page">
            @if (session('success'))
                <div class="alert alert-success" id="flash-success">
                    <x-heroicon-o-check-circle class="alert-ico" /> {{ session('success') }}
                </div>
            @endif

            @yield('content')
        </main>
    </div>

    <script>
        (() => {
            const flash = document.getElementById('flash-success');
            if (flash) {
                setTimeout(() => flash.classList.add('fade-out'), 3500);
                setTimeout(() => flash.remove(), 4000);
            }

            document.addEventListener('submit', (e) => {
                const btn = e.target.querySelector('button[type="submit"]');
                if (btn && !btn.disabled) {
                    btn.disabled = true;
                    btn.textContent = btn.dataset.loadingText || 'Memproses...';
                }
            });
        })();
    </script>

    @yield('scripts')
</body>
</html>