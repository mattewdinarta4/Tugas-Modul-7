<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'Klinik Sehat' }}</title>
    <link rel="stylesheet" href="{{ asset('css/clinic.css') }}">
</head>
<body>
<div class="app-shell">
    <aside class="sidebar">
        <a class="brand" href="{{ route('dashboard') }}">
            <span class="brand-icon">+</span>
            <span>Klinik Sehat</span>
        </a>
        <nav class="nav-menu" aria-label="Menu utama">
            <a class="nav-item {{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}">
                <span aria-hidden="true">&#9638;</span> Dashboard
            </a>
            <a class="nav-item {{ request()->routeIs('queue.*') ? 'active' : '' }}" href="{{ route('queue.index') }}">
                <span aria-hidden="true">&#9783;</span> Antrean
            </a>
            <a class="nav-item {{ request()->routeIs('patients.*') ? 'active' : '' }}" href="{{ route('patients.index') }}">
                <span aria-hidden="true">&#9786;</span> Data Pasien
            </a>
            <a class="nav-item {{ request()->routeIs('reports.*') ? 'active' : '' }}" href="{{ route('reports.index') }}">
                <span aria-hidden="true">&#9637;</span> Laporan Harian
            </a>
            <a class="nav-item {{ request()->routeIs('settings.*') ? 'active' : '' }}" href="{{ route('settings.index') }}">
                <span aria-hidden="true">&#9881;</span> Profil &amp; Pengaturan
            </a>
        </nav>
    </aside>

    <main class="main-area">
        <header class="topbar">
            <form class="top-search" action="{{ route('patients.index') }}" method="GET" role="search">
                <span aria-hidden="true">&#8981;</span>
                <input type="search" name="q" value="{{ request('q') }}" placeholder="Cari pasien (nama / NIK / No. RM)..." aria-label="Cari pasien">
            </form>

            <div class="top-actions">
                <div class="topbar-menu-wrap">
                    <button type="button" class="bell topbar-btn" data-dropdown-toggle="notifDropdown" aria-label="Notifikasi">
                        &#128276;<b>3</b>
                    </button>
                    <div id="notifDropdown" class="topbar-dropdown" hidden>
                        <div class="topbar-dropdown-head">Notifikasi Klinik</div>
                        <a href="{{ route('patients.index') }}">Nama mirip terdeteksi — periksa NIK pasien</a>
                        <a href="{{ route('queue.index') }}">Cek daftar pasien belum check-in hari ini</a>
                        <a href="{{ route('dashboard') }}">Pra-registrasi online menunggu konfirmasi</a>
                    </div>
                </div>

                <div class="topbar-menu-wrap">
                    <button type="button" class="profile topbar-btn" data-dropdown-toggle="profileDropdown">
                        <span class="avatar">{{ strtoupper(substr(session('user_name', 'SW'), 0, 2)) }}</span>
                        <span>{{ session('user_name', 'Sari Wulandari') }}</span>
                        <span aria-hidden="true">&#9662;</span>
                    </button>
                    <div id="profileDropdown" class="topbar-dropdown" hidden>
                        <div class="topbar-dropdown-head">
                            {{ session('user_name', 'Sari Wulandari') }}
                            <div style="font-weight:400;font-size:11px;color:#617789;text-transform:capitalize;">
                                {{ session('user_role', 'resepsionis') }}
                            </div>
                        </div>
                        <a href="{{ route('settings.index') }}">Profil &amp; Pengaturan</a>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" data-loading-text="Keluar..." style="color:#b42318;font-weight:600;">
                                Keluar dari sistem
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </header>

        <div class="content">
            <div id="globalOfflineBanner" class="offline-banner" role="alert" hidden>
                <span><strong>Koneksi terputus.</strong> Gagal terhubung ke server, periksa jaringan Anda lalu coba muat ulang.</span>
                <button type="button" class="btn outline small" onclick="window.location.reload()">Coba Lagi</button>
            </div>

            @if(session('success'))
                <div data-flash-toast="{{ session('success') }}" data-flash-type="success" hidden></div>
            @endif
            @if(session('error'))
                <div data-flash-toast="{{ session('error') }}" data-flash-type="error" hidden></div>
            @endif
            @if($errors->any())
                <div data-flash-toast="Periksa kembali input form yang masih salah." data-flash-type="error" hidden></div>
                <div class="alert danger" role="alert">
                    <strong>Periksa input:</strong>
                    <ul>
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @yield('content')
        </div>
    </main>
</div>

<div id="toastContainer" class="toast-container" aria-live="polite"></div>
<script src="{{ asset('js/clinic-ux.js') }}" defer></script>
</body>
</html>