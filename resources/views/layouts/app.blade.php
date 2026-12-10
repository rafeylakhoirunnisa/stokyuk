<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
   <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>@yield('title', 'Stockify') | Stockify</title>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=Nunito+Sans:wght@400;500;600;700;800&family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <style>
        :root {
            --matcha: #A9BE9A;
            --sage: #DCE8D5;
            --cream: #FFF7E8;
            --dark: #514B40;
            --sidebar: #34452D;
            --background: #F7F8F2;
        }

        body {
            font-family: 'Nunito Sans', sans-serif;
            background: var(--background);
            color: var(--dark);
            margin: 0;
        }

        h1, h2, h3, h4, h5,
        .brand, .nav-link {
            font-family: 'Poppins', sans-serif;
        }

        .sidebar {
            width: 250px;
            height: 100vh;
            background: var(--sidebar);
            color: white;
            position: fixed;
            top: 0;
            left: 0;
            padding: 25px 16px;
            display: flex;
            flex-direction: column;
            overflow-y: auto;
    }

    .sidebar .logout-menu {
    margin-top: auto;
}

        .brand {
            font-size: 21px;
            font-weight: 700;
            margin-bottom: 35px;
            padding-left: 10px;
        }

        .sidebar .nav-link {
            color: #E2E9DC;
            padding: 12px 14px;
            border-radius: 10px;
            margin-bottom: 7px;
            font-size: 14px;
        }

        .sidebar .nav-link:hover,
        .sidebar .nav-link.active {
            background: var(--matcha);
            color: #34452D;
        }

        .menu-label {
            color: #B9C9AD;
            font-size: 11px;
            font-weight: 800;
            letter-spacing: 1px;
            margin: 25px 12px 10px;
        }

        .main-content {
            margin-left: 250px;
            padding: 28px;
        }

        .topbar {
            background: white;
            padding: 15px 22px;
            border-radius: 14px;
            margin-bottom: 25px;
            box-shadow: 0 2px 12px rgba(0,0,0,0.03);
        }

        .content-card {
            background: white;
            border-radius: 15px;
            padding: 24px;
            box-shadow: 0 3px 15px rgba(0,0,0,0.04);
        }

        .btn-matcha {
            background: #A9BE9A;
            color: #34452D;
            border: none;
            border-radius: 9px;
            font-weight: 700;
            padding: 10px 18px;
        }

        .btn-matcha:hover {
            background: #91AA80;
            color: white;
        }

        @media (max-width: 768px) {
            .sidebar {
                width: 75px;
                padding: 20px 8px;
            }

            .sidebar .brand span,
            .sidebar .nav-link span,
            .menu-label {
                display: none;
            }

            .sidebar .nav-link {
                text-align: center;
            }

            .main-content {
                margin-left: 75px;
                padding: 15px;
            }
        }
    </style>

    @stack('styles')
</head>

<body>

    <!-- Sidebar -->
    <aside class="sidebar">

        <div class="brand">
            <i class="bi bi-box-seam"></i>
            <span>Stokyuk</span>
        </div>

        <nav class="nav flex-column">

           <a href="{{ route('dashboard') }}"
   class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
    <i class="bi bi-grid"></i>
    <span>Dashboard</span>
</a>

            <div class="menu-label">DATA MASTER</div>

            <a href="{{ route('stok_barang.index') }}"
               class="nav-link">
                <i class="bi bi-box-seam"></i>
                <span>Barang</span>
            </a>

           <a href="{{ route('kategori.index') }}"
   class="nav-link {{ request()->routeIs('kategori.*') ? 'active' : '' }}">
    <i class="bi bi-tags"></i>
    <span>Kategori</span>
</a>

            <div class="menu-label">TRANSAKSI</div>

           <a href="{{ route('transaksi.index') }}"
   class="nav-link {{ request()->routeIs('transaksi.index', 'transaksi.create') ? 'active' : '' }}">
    <i class="bi bi-arrow-down-up"></i>
    <span>Barang Masuk/Keluar</span>
</a>

            <div class="menu-label">LAPORAN</div>

           <a href="{{ route('laporan.index') }}"
   class="nav-link {{ request()->routeIs('laporan.*') ? 'active' : '' }}">
    <i class="bi bi-clipboard-data"></i>
    <span>Laporan Stok</span>
</a>
          <a  href="{{ route('transaksi.laporan') }}"
   class="nav-link {{ request()->routeIs('transaksi.laporan') ? 'active' : '' }}">
    <i class="bi bi-file-earmark-text"></i>
    <span>Laporan Transaksi</span>
</a>

        </nav>
       <!-- Tombol Logout -->
<div class="logout-menu pt-3 border-top border-secondary">
    <form action="{{ route('logout') }}" method="POST">
        @csrf

        <button type="submit"
            class="nav-link w-100 text-start"
            style="background: transparent; border: none; cursor: pointer;">
            <i class="bi bi-box-arrow-right"></i>
            <span>Logout</span>
        </button>
    </form>
</div>

    </aside>

    <!-- Main Content -->
    <main class="main-content">

        <div class="topbar d-flex justify-content-between align-items-center">

            <div>
                <h5 class="mb-0">@yield('page-title', 'Dashboard')</h5>
                <small class="text-muted">Welcome to Stokyuk!</small>
            </div>

            <div class="d-flex align-items-center gap-2">
                <i class="bi bi-person-circle fs-4"></i>
                        <span class="fw-bold">{{ Auth::user()->name }}</span>
            </div>

        </div>

        @yield('content')

    </main>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    @stack('scripts')

</body>
</html>
