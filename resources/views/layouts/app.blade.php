<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'Klinik Sehat' }}</title>
    <link rel="stylesheet" href="{{ asset('css/clinic.css') }}">
</head>
<body>
<div class="app-shell">
    <aside class="sidebar">
        <a class="brand" href="{{ route('dashboard') }}"><span class="brand-icon">✚</span><span>Klinik Sehat</span></a>
        <nav class="nav-menu">
            <a class="nav-item {{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}"><span>▦</span> Dashboard</a>
            <a class="nav-item {{ request()->routeIs('queue.*') ? 'active' : '' }}" href="{{ route('queue.index') }}"><span>☷</span> Antrean</a>
            <a class="nav-item {{ request()->routeIs('patients.*') ? 'active' : '' }}" href="{{ route('patients.index') }}"><span>🙂</span> Data Pasien</a>
            <a class="nav-item {{ request()->routeIs('reports.*') ? 'active' : '' }}" href="{{ route('reports.index') }}"><span>▥</span> Laporan Harian</a>
            <a class="nav-item {{ request()->routeIs('settings.*') ? 'active' : '' }}" href="{{ route('settings.index') }}"><span>⚙</span> Profil & Pengaturan</a>
        </nav>
    </aside>
    <main class="main-area">
        <header class="topbar">
            <form class="top-search" action="{{ route('queue.index') }}" method="GET"><span>⌕</span><input name="q" value="{{ request('q') }}" placeholder="Cari pasien (nama / NIK / No. RM)..."></form>
            <div class="top-actions"><span class="wireframe-label">wireframe⌄</span><span class="bell">♟<b>3</b></span><div class="profile"><span class="avatar">{{ strtoupper(substr(session('user_name','SW'),0,2)) }}</span><span>{{ session('user_name','Sari Wulandari') }}</span><span>⌄</span></div></div>
        </header>
        <div class="content">
            @if(session('success')) <div class="alert success">✓ {{ session('success') }}</div> @endif
            @if(session('error')) <div class="alert danger">⚠ {{ session('error') }}</div> @endif
            @if($errors->any()) <div class="alert danger"><strong>Periksa input:</strong><ul>@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div> @endif
            @yield('content')
        </div>
    </main>
</div>
</body>
</html>
