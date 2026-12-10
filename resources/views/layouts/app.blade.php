
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') | Cafe Senja</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, Helvetica, sans-serif;
            background: #f4f8f5;
            color: #263b2e;
        }

        .app {
            display: flex;
            min-height: 100vh;
        }

        .sidebar {
            width: 245px;
            background: #ffffff;
            border-right: 1px solid #e5eee7;
            padding: 25px 18px;
            display: flex;
            flex-direction: column;
            flex-shrink: 0;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 11px;
            padding: 0 8px 30px;
        }

        .brand-icon {
            width: 42px;
            height: 42px;
            border-radius: 13px;
            background: #e3f3e7;
            color: #27834a;
            display: grid;
            place-items: center;
            font-size: 22px;
        }

        .brand h2 {
            font-size: 18px;
            color: #246b3d;
        }

        .brand small {
            color: #91a397;
            font-size: 11px;
        }

        .nav-label {
            font-size: 10px;
            font-weight: bold;
            color: #9aaa9e;
            letter-spacing: 1.2px;
            padding: 12px 10px;
        }

        .nav-link {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px;
            margin-bottom: 5px;
            border-radius: 9px;
            text-decoration: none;
            color: #718077;
            font-size: 13px;
            transition: .2s;
        }

        .nav-link:hover,
        .nav-link.active {
            background: #e9f5ec;
            color: #287d45;
            font-weight: bold;
        }

        .nav-icon {
            width: 20px;
            text-align: center;
            font-size: 17px;
        }

        .sidebar-bottom {
            margin-top: auto;
            padding-top: 20px;
            border-top: 1px solid #edf1ee;
        }

        .logout-button {
            width: 100%;
            border: 0;
            background: #fff0ef;
            color: #cf5550;
            padding: 12px;
            border-radius: 9px;
            font-size: 13px;
            cursor: pointer;
        }

        .main {
            flex: 1;
            min-width: 0;
        }

        .topbar {
            min-height: 76px;
            background: #ffffff;
            border-bottom: 1px solid #e8eee9;
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 15px 35px;
        }

        .topbar h1 {
            font-size: 20px;
        }

        .topbar p {
            color: #91a097;
            font-size: 12px;
            margin-top: 5px;
        }

        .profile {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .avatar {
            width: 38px;
            height: 38px;
            border-radius: 50%;
            display: grid;
            place-items: center;
            background: #e1f1e5;
            color: #267b43;
            font-weight: bold;
        }

        .profile-info strong {
            display: block;
            font-size: 12px;
        }

        .profile-info small {
            color: #91a097;
            font-size: 11px;
        }

        .content {
            padding: 30px 35px;
            max-width: 1500px;
            width: 100%;
        }

        .welcome {
            background: linear-gradient(110deg, #287c47, #4a9b63);
            border-radius: 15px;
            padding: 26px 30px;
            color: white;
            margin-bottom: 25px;
        }

        .welcome h2 {
            font-size: 21px;
            margin-bottom: 8px;
        }

        .welcome p {
            font-size: 13px;
            color: #e3f2e7;
            line-height: 1.6;
        }

        .section-title {
            font-size: 16px;
            margin-bottom: 15px;
        }

        .stats {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 16px;
            margin-bottom: 28px;
        }

        .stat-card {
            background: #fff;
            border: 1px solid #e9f0eb;
            border-radius: 13px;
            padding: 19px;
        }

        .stat-top {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 17px;
        }

        .stat-icon {
            width: 38px;
            height: 38px;
            border-radius: 10px;
            display: grid;
            place-items: center;
            background: #eaf5ed;
            font-size: 18px;
        }

        .stat-card small {
            color: #89998e;
            font-size: 11px;
        }

        .stat-card h3 {
            font-size: 23px;
            margin-top: 7px;
        }

        .panel,
        .card {
            background: #fff;
            border: 1px solid #e9f0eb;
            border-radius: 13px;
            padding: 22px;
            margin-bottom: 20px;
            box-shadow: 0 3px 12px rgba(38, 59, 46, .025);
        }

        .panel-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 17px;
        }

        .panel-header h3 {
            font-size: 15px;
        }

        .panel-header span {
            font-size: 11px;
            color: #8a9b90;
        }

        .quick-links {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 13px;
        }

        .quick-link {
            display: block;
            text-decoration: none;
            color: #355440;
            border: 1px solid #e7eee8;
            border-radius: 11px;
            padding: 17px;
            transition: .2s;
        }

        .quick-link:hover {
            border-color: #83bd91;
            background: #f7fbf8;
        }

        .quick-link .quick-icon {
            font-size: 22px;
            margin-bottom: 12px;
        }

        .quick-link strong {
            display: block;
            font-size: 13px;
            margin-bottom: 5px;
        }

        .quick-link small {
            color: #8a9b90;
            font-size: 11px;
        }

        .empty-state {
            text-align: center;
            padding: 25px 10px;
            color: #91a097;
            font-size: 12px;
        }

        /* CARD DAN JUDUL HALAMAN */
        .page-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            margin-bottom: 22px;
        }

        .page-header h2 {
            font-size: 19px;
            margin-bottom: 6px;
        }

        .page-header p {
            color: #89998e;
            font-size: 12px;
        }

        .card h3 {
            font-size: 16px;
            margin-bottom: 12px;
        }

        /* TABEL */
        .table-responsive {
            width: 100%;
            overflow-x: auto;
        }

        .table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 12px;
            font-size: 13px;
        }

        .table thead {
            background: #f4f8f5;
        }

        .table th {
            padding: 14px 16px;
            color: #607568;
            font-size: 12px;
            font-weight: bold;
            text-align: left;
            white-space: nowrap;
        }

        .table td {
            padding: 15px 16px;
            border-bottom: 1px solid #edf1ee;
            color: #405548;
            white-space: nowrap;
        }

        .table tbody tr:last-child td {
            border-bottom: none;
        }

        .table tbody tr:hover {
            background: #f8fbf8;
        }

        /* TOMBOL */
        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            padding: 10px 16px;
            border: none;
            border-radius: 8px;
            font-size: 12px;
            font-weight: 600;
            text-decoration: none !important;
            cursor: pointer;
            transition: .2s;
        }

        .btn-primary {
            background: #287c47;
            color: #fff !important;
        }

        .btn-primary:hover {
            background: #20683b;
        }

        .btn-danger {
            background: #fff0ef;
            color: #cf5550 !important;
        }

        /* FORM */
        .form-control {
            width: 100%;
            padding: 11px 13px;
            border: 1px solid #dce8df;
            border-radius: 8px;
            background: #fff;
            color: #263b2e;
            font-size: 13px;
            outline: none;
        }

        .form-control:focus {
            border-color: #83bd91;
        }

        /* NOTIFIKASI */
        .alert {
            padding: 14px 16px;
            border-radius: 9px;
            margin-bottom: 18px;
            font-size: 13px;
        }

        .alert-success {
            background: #e9f5ec;
            color: #287c47;
        }

        .alert-danger {
            background: #fff0ef;
            color: #cf5550;
        }

        .content a:not(.btn):not(.nav-link) {
            color: #287c47;
        }

        @media (max-width: 950px) {
            .stats {
                grid-template-columns: repeat(2, 1fr);
            }

            .content {
                padding: 25px 20px;
            }
        }

        @media (max-width: 650px) {
            .sidebar {
                width: 65px;
                padding: 20px 8px;
            }

            .brand {
                justify-content: center;
                padding: 0 0 25px;
            }

            .brand-text,
            .nav-label,
            .nav-text {
                display: none;
            }

            .nav-link {
                justify-content: center;
                padding: 13px 5px;
            }

            .logout-button {
                font-size: 0;
            }

            .logout-button::before {
                content: "↪";
                font-size: 18px;
            }

            .topbar {
                padding: 15px;
            }

            .content {
                padding: 20px 14px;
            }

            .profile-info {
                display: none;
            }

            .quick-links {
                grid-template-columns: 1fr;
            }

            .page-header {
                align-items: flex-start;
                flex-direction: column;
            }

            .card,
            .panel {
                padding: 15px;
            }
        }

        @media (max-width: 400px) {
            .stats {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>

<body>
<div class="app">

    <aside class="sidebar">
        <div class="brand">
            <div class="brand-icon">☕</div>
            <div class="brand-text">
                <h2>Cafe Senja</h2>
                <small>Management System</small>
            </div>
        </div>

        @if(auth()->user()->role === 'manajer')
            <div class="nav-label">MENU UTAMA</div>

            <a href="{{ route('manajer.menu.index') }}"
               class="nav-link {{ request()->routeIs('manajer.menu.*') ? 'active' : '' }}">
                <span class="nav-icon">☕</span>
                <span class="nav-text">Menu</span>
            </a>

            <div class="nav-label">PENGELOLAAN</div>

            <a href="{{ route('manajer.bahan-baku.index') }}"
               class="nav-link {{ request()->routeIs('manajer.bahan-baku.*') ? 'active' : '' }}">
                <span class="nav-icon">▤</span>
                <span class="nav-text">Bahan Baku</span>
            </a>

            <a href="{{ route('manajer.resep.index') }}"
               class="nav-link {{ request()->routeIs('manajer.resep.*') ? 'active' : '' }}">
                <span class="nav-icon">▧</span>
                <span class="nav-text">Resep</span>
            </a>

            <a href="{{ route('manajer.stock-in.index') }}"
               class="nav-link {{ request()->routeIs('manajer.stock-in.*') ? 'active' : '' }}">
                <span class="nav-icon">⇧</span>
                <span class="nav-text">Stok Masuk</span>
            </a>

            <div class="nav-label">LAINNYA</div>

            <a href="{{ route('manajer.laporan.index') }}"
               class="nav-link {{ request()->routeIs('manajer.laporan.*') ? 'active' : '' }}">
                <span class="nav-icon">▥</span>
                <span class="nav-text">Laporan</span>
            </a>

        @elseif(auth()->user()->role === 'kasir')
            <div class="nav-label">MENU UTAMA</div>

            <a href="{{ route('kasir.dashboard') }}"
               class="nav-link {{ request()->routeIs('kasir.dashboard') ? 'active' : '' }}">
                <span class="nav-icon">▦</span>
                <span class="nav-text">Dashboard</span>
            </a>

            <div class="nav-label">TRANSAKSI</div>

            <a href="{{ route('kasir.pesanan.index') }}"
               class="nav-link {{ request()->routeIs('kasir.pesanan.*') ? 'active' : '' }}">
                <span class="nav-icon">▣</span>
                <span class="nav-text">Pesanan</span>
            </a>

            <a href="{{ route('kasir.menu.index') }}"
               class="nav-link {{ request()->routeIs('kasir.menu.*') ? 'active' : '' }}">
                <span class="nav-icon">☕</span>
                <span class="nav-text">Daftar Menu</span>
            </a>

            <div class="nav-label">PELANGGAN</div>

            <a href="{{ route('kasir.pelanggan.index') }}"
               class="nav-link {{ request()->routeIs('kasir.pelanggan.*') ? 'active' : '' }}">
                <span class="nav-icon">♙</span>
                <span class="nav-text">Reset Password</span>
            </a>
        @endif

        <div class="sidebar-bottom">
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="logout-button">↪ Keluar</button>
            </form>
        </div>
    </aside>

    <main class="main">
        <header class="topbar">
            <div>
                <h1>@yield('page-title')</h1>
                <p>Selamat datang di sistem Cafe Senja</p>
            </div>

            <div class="profile">
                <div class="avatar">
                    {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                </div>

                <div class="profile-info">
                    <strong>{{ auth()->user()->name }}</strong>
                    <small>{{ ucfirst(auth()->user()->role) }}</small>
                </div>
            </div>
        </header>

        <section class="content">
            @yield('content')
        </section>
    </main>

</div>
</body>
</html>
