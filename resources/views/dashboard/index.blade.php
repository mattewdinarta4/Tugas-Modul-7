@extends('layouts.app')

@section('content')

@php
    $role = session('user_role', 'resepsionis');
    $userName = session('user_name', 'Sari Wulandari');
    $greeting = now()->hour < 11 ? 'pagi' : (now()->hour < 15 ? 'siang' : (now()->hour < 18 ? 'sore' : 'malam'));
    $roleLabel = match ($role) {
        'dokter' => 'Dokter',
        'perawat' => 'Perawat',
        'apoteker' => 'Apoteker',
        default => 'Resepsionis',
    };
@endphp

<style>
    /* =========================================
       DASHBOARD KLINIK SEHAT (4 PERAN)
    ========================================= */

    .dashboard-page {
        width: 100%;
        max-width: 1100px;
        margin: 0 auto;
        padding: 8px 0 30px;
        box-sizing: border-box;
    }

    /* HEADER */

    .dashboard-page .page-head {
        margin-bottom: 18px;
    }

    .dashboard-page .page-head h1 {
        margin: 0 0 5px;
        color: #172b3a;
        font-size: 24px;
        font-weight: 700;
        line-height: 1.3;
    }

    .dashboard-page .page-head p {
        margin: 0;
        color: #6b7280;
        font-size: 13px;
    }

    /* HERO CARD (DOKTER) */

    .dashboard-page .hero-panel {
        background: #f3f9fd;
        border: 2px solid #176d96;
        border-radius: 10px;
        padding: 18px;
        margin-bottom: 16px;
        box-sizing: border-box;
    }

    .dashboard-page .hero-top {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 14px;
        flex-wrap: wrap;
        margin-bottom: 12px;
    }

    .dashboard-page .hero-panel h2 {
        margin: 8px 0 4px;
        color: #172b3a;
        font-size: 20px;
        font-weight: 700;
    }

    .dashboard-page .hero-panel h2 small {
        font-size: 13px;
        font-weight: 400;
        color: #526b7c;
    }

    .dashboard-page .hero-meta {
        margin: 0;
        color: #526b7c;
        font-size: 12px;
    }

    .dashboard-page .hero-actions {
        display: flex;
        gap: 8px;
        flex-wrap: wrap;
    }

    /* QUICK MENU */

    .dashboard-page .quick-grid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 12px;
        margin-bottom: 14px;
    }

    .dashboard-page .quick-grid.cols-3 {
        grid-template-columns: repeat(3, 1fr);
    }

    .dashboard-page .quick-card {
        min-height: 72px;
        padding: 15px;
        display: flex;
        flex-direction: column;
        justify-content: center;
        background: #ffffff;
        border: 1px solid #dce3e8;
        border-radius: 10px;
        text-decoration: none;
        color: #172b3a;
        box-sizing: border-box;
        transition: 0.2s ease;
    }

    .dashboard-page .quick-card:hover {
        border-color: #1478a5;
        transform: translateY(-1px);
    }

    .dashboard-page .quick-card b {
        display: block;
        margin-bottom: 4px;
        font-size: 13px;
        font-weight: 700;
    }

    .dashboard-page .quick-card span {
        color: #6b7280;
        font-size: 11px;
    }

    /* STATISTICS */

    .dashboard-page .stats-grid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 12px;
        margin-bottom: 16px;
    }

    .dashboard-page .stat-card {
        min-height: 84px;
        padding: 14px 15px;
        background: #ffffff;
        border: 1px solid #dce3e8;
        border-radius: 10px;
        box-sizing: border-box;
    }

    .dashboard-page .stat-card span {
        display: block;
        margin-bottom: 4px;
        color: #6b7280;
        font-size: 11px;
    }

    .dashboard-page .stat-card strong {
        display: block;
        margin-bottom: 3px;
        color: #172b3a;
        font-size: 23px;
        line-height: 1.2;
    }

    .dashboard-page .stat-card small {
        color: #6b7280;
        font-size: 10px;
    }

    /* BAGIAN BAWAH */

    .dashboard-page .dashboard-bottom {
        display: grid;
        grid-template-columns: minmax(0, 1.65fr) minmax(300px, 0.75fr);
        gap: 16px;
        align-items: start;
    }

    /* PANEL */

    .dashboard-page .panel {
        background: #ffffff;
        border: 1px solid #dce3e8;
        border-radius: 10px;
        overflow: hidden;
        box-sizing: border-box;
    }

    .dashboard-page .panel-head {
        min-height: 55px;
        padding: 15px 17px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        border-bottom: 1px solid #edf0f2;
        box-sizing: border-box;
    }

    .dashboard-page .panel-head h2 {
        margin: 0;
        color: #172b3a;
        font-size: 15px;
        font-weight: 700;
    }

    .dashboard-page .panel-head a {
        color: #176d96;
        font-size: 11px;
        font-weight: 600;
        text-decoration: underline;
    }

    /* TABLE */

    .dashboard-page .table-wrap {
        width: 100%;
        overflow-x: auto;
    }

    .dashboard-page table {
        width: 100%;
        border-collapse: collapse;
    }

    .dashboard-page th {
        padding: 10px 16px;
        color: #6b7280;
        font-size: 10px;
        font-weight: 600;
        text-align: left;
        border-bottom: 1px solid #edf0f2;
        white-space: nowrap;
    }

    .dashboard-page td {
        padding: 11px 16px;
        color: #344454;
        font-size: 11px;
        border-bottom: 1px solid #edf0f2;
        white-space: nowrap;
    }

    .dashboard-page tbody tr:last-child td {
        border-bottom: none;
    }

    .dashboard-page td b {
        color: #172b3a;
        font-weight: 600;
    }

    /* STATUS & TAGS */

    .dashboard-page .status {
        display: inline-block;
        padding: 4px 8px;
        border-radius: 20px;
        font-size: 9px;
        font-weight: 600;
        white-space: nowrap;
    }

    .dashboard-page .allergy-tag {
        display: inline-block;
        margin-left: 5px;
        padding: 2px 6px;
        border-radius: 10px;
        background: #fde5e1;
        color: #b43b2f;
        font-size: 9px;
        font-weight: 600;
        font-style: normal;
    }

    /* KOLOM KANAN */

    .dashboard-page .dashboard-side {
        display: flex;
        flex-direction: column;
        gap: 16px;
    }

    /* LIST ITEMS */

    .dashboard-page .registration-list {
        padding: 0 16px;
    }

    .dashboard-page .registration-item {
        min-height: 62px;
        padding: 12px 0;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        border-bottom: 1px solid #edf0f2;
        box-sizing: border-box;
    }

    .dashboard-page .registration-item:last-child {
        border-bottom: none;
    }

    .dashboard-page .registration-info {
        min-width: 0;
    }

    .dashboard-page .registration-item b {
        display: block;
        margin-bottom: 4px;
        color: #172b3a;
        font-size: 12px;
        font-weight: 700;
    }

    .dashboard-page .registration-item small {
        display: block;
        color: #6b7280;
        font-size: 10px;
    }

    /* BUTTONS */

    .dashboard-page .confirm-btn,
    .dashboard-page .action-btn {
        display: inline-block;
        padding: 7px 11px;
        background: #ffffff;
        border: 1px solid #7ba5b9;
        border-radius: 6px;
        color: #176d96;
        font-size: 10px;
        font-weight: 600;
        text-decoration: none;
        cursor: pointer;
        white-space: nowrap;
    }

    .dashboard-page .confirm-btn:hover,
    .dashboard-page .action-btn:hover {
        background: #f3f8fa;
    }

    .dashboard-page .action-btn.primary {
        background: #176d96;
        border-color: #176d96;
        color: #ffffff;
    }

    .dashboard-page .action-btn.primary:hover {
        background: #0f5273;
    }

    /* PERLU PERHATIAN & STOK BAR */

    .dashboard-page .attention {
        padding-bottom: 16px;
    }

    .dashboard-page .warning-box {
        margin: 14px 16px 10px;
        padding: 11px;
        background: #fde5e1;
        border-radius: 6px;
        color: #b43b2f;
        font-size: 10px;
        line-height: 1.4;
    }

    .dashboard-page .hero-panel .warning-box {
        margin: 0;
    }

    .dashboard-page .attention-text {
        margin: 0 16px 14px;
        color: #6b7280;
        font-size: 10px;
        line-height: 1.5;
    }

    .dashboard-page .patient-btn {
        display: block;
        width: calc(100% - 32px);
        margin: 0 16px;
        padding: 8px;
        background: #ffffff;
        border: 1px solid #7ba5b9;
        border-radius: 6px;
        color: #176d96;
        font-size: 10px;
        font-weight: 600;
        text-align: center;
        text-decoration: none;
        box-sizing: border-box;
    }

    .dashboard-page .patient-btn:hover {
        background: #f3f8fa;
    }

    .dashboard-page .stock-meter {
        height: 6px;
        background: #edf0f2;
        border-radius: 4px;
        margin-top: 6px;
        overflow: hidden;
    }

    .dashboard-page .stock-meter i {
        display: block;
        height: 100%;
        background: #b43b2f;
        border-radius: 4px;
    }

    /* DATA KOSONG */

    .dashboard-page .empty {
        padding: 22px !important;
        color: #9ca3af;
        text-align: center;
        font-size: 11px;
    }

    .dashboard-page .empty-registration {
        padding: 20px 0;
        color: #9ca3af;
        font-size: 11px;
        text-align: center;
    }

    /* LOGOUT */

    .dashboard-page .logout-wrap {
        position: fixed;
        left: 24px;
        bottom: 24px;
        z-index: 50;
    }

    .dashboard-page .logout-btn {
        padding: 9px 22px;
        background: #ffffff;
        border: 1px solid #7ba5b9;
        border-radius: 6px;
        color: #176d96;
        font-size: 12px;
        font-weight: 600;
        cursor: pointer;
        transition: 0.2s ease;
    }

    .dashboard-page .logout-btn:hover {
        background: #176d96;
        color: #ffffff;
    }

    /* RESPONSIVE */

    @media (max-width: 1000px) {
        .dashboard-page {
            max-width: 100%;
        }

        .dashboard-page .quick-grid,
        .dashboard-page .quick-grid.cols-3,
        .dashboard-page .stats-grid {
            grid-template-columns: repeat(2, 1fr);
        }

        .dashboard-page .dashboard-bottom {
            grid-template-columns: 1fr;
        }
    }

    @media (max-width: 600px) {
        .dashboard-page .quick-grid,
        .dashboard-page .quick-grid.cols-3,
        .dashboard-page .stats-grid {
            grid-template-columns: 1fr;
        }

        .dashboard-page .page-head h1 {
            font-size: 20px;
        }
    }
</style>

<div class="dashboard-page">

    {{-- =========================================
         HEADER (OTOMATIS SESUAI PERAN)
    ========================================== --}}

    <div class="page-head">
        <div>
            <h1>Selamat {{ $greeting }}, {{ $userName }}</h1>
            <p>{{ now()->translatedFormat('l, d F Y') }} &middot; {{ $roleLabel }}</p>
        </div>
    </div>

    {{-- =========================================
         1. DASHBOARD DOKTER
    ========================================== --}}
    @if($role === 'dokter')

        <section class="hero-panel">
            <div class="hero-top">
                <div>
                    <span class="status status-siap-diperiksa">Pasien berikutnya &middot; A-002</span>
                    <h2>Siti Nurhaliza <small>&middot; 34 th &middot; Perempuan</small></h2>
                    <p class="hero-meta">Keluhan: Batuk dan demam 5 hari &middot; TD 118/76 &middot; Suhu 37,4 &deg;C</p>
                </div>
                <div class="hero-actions">
                    <a href="{{ route('exam.index') }}" class="action-btn primary">Panggil &amp; Mulai Periksa</a>
                    <a href="{{ route('history.index') }}" class="action-btn">Lihat Riwayat</a>
                </div>
            </div>
            <div class="warning-box">
                &#9888; <b>Alergi obat: Penisilin</b> &mdash; hindari resep golongan Amoxicillin / Ampicillin.
            </div>
        </section>

        <div class="stats-grid">
            <div class="stat-card">
                <span>Pasien saya hari ini</span>
                <strong>6</strong>
                <small>Poli Umum</small>
            </div>
            <div class="stat-card">
                <span>Menunggu</span>
                <strong>3</strong>
                <small>Sudah TTV: 2</small>
            </div>
            <div class="stat-card">
                <span>Selesai</span>
                <strong>2</strong>
                <small>Hari ini</small>
            </div>
            <div class="stat-card">
                <span>Resep terkirim</span>
                <strong>4</strong>
                <small>1 sudah diserahkan</small>
            </div>
        </div>

        <div class="dashboard-bottom">
            <section class="panel">
                <div class="panel-head">
                    <h2>Antrean Saya</h2>
                    <a href="{{ route('queue.index') }}">Lihat semua &rarr;</a>
                </div>
                <div class="table-wrap">
                    <table>
                        <thead>
                            <tr>
                                <th>No.</th>
                                <th>Pasien</th>
                                <th>Jam</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td><b>A-001</b></td>
                                <td><b>Rizky Pratama</b></td>
                                <td>08:10</td>
                                <td><span class="status status-diperiksa">Diperiksa</span></td>
                                <td><a href="{{ route('exam.index') }}" class="action-btn">Lanjutkan</a></td>
                            </tr>
                            <tr>
                                <td><b>A-002</b></td>
                                <td><b>Siti Nurhaliza</b> <em class="allergy-tag">&#9888; Penisilin</em></td>
                                <td>08:25</td>
                                <td><span class="status status-siap-diperiksa">Siap diperiksa</span></td>
                                <td><a href="{{ route('queue.index') }}" class="action-btn primary">Periksa</a></td>
                            </tr>
                            <tr>
                                <td><b>A-005</b></td>
                                <td><b>Agus Setiawan</b> <em class="allergy-tag">&#9888; Sulfa</em></td>
                                <td>09:10</td>
                                <td><span class="status status-menunggu-ttv">Menunggu TTV</span></td>
                                <td><a href="{{ route('history.index') }}" class="action-btn">Riwayat</a></td>
                            </tr>
                            <tr>
                                <td><b>A-006</b></td>
                                <td><b>Maya Putri</b></td>
                                <td>09:25</td>
                                <td><span class="status status-siap-diperiksa">Siap diperiksa</span></td>
                                <td><a href="{{ route('exam.index') }}" class="action-btn">Periksa</a></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </section>

            <div class="dashboard-side">
                <section class="panel">
                    <div class="panel-head">
                        <h2>Peringatan Klinis</h2>
                    </div>
                    <div class="registration-list">
                        <div class="registration-item">
                            <div class="registration-info">
                                <b>Siti Nurhaliza</b>
                                <small>Alergi Penisilin</small>
                            </div>
                            <a href="{{ route('history.index') }}" class="action-btn">Riwayat</a>
                        </div>
                        <div class="registration-item">
                            <div class="registration-info">
                                <b>Agus Setiawan</b>
                                <small>Alergi Sulfa</small>
                            </div>
                            <a href="{{ route('history.index') }}" class="action-btn">Riwayat</a>
                        </div>
                    </div>
                </section>

                <section class="panel">
                    <div class="panel-head">
                        <h2>Status Resep</h2>
                        <a href="{{ route('rx.index') }}">Lihat &rarr;</a>
                    </div>
                    <div class="registration-list">
                        <div class="registration-item">
                            <div class="registration-info">
                                <b>Agus Setiawan</b>
                                <small>RX-0456</small>
                            </div>
                            <span class="status status-menunggu-ttv">Menunggu</span>
                        </div>
                        <div class="registration-item">
                            <div class="registration-info">
                                <b>Joko Santoso</b>
                                <small>RX-0455</small>
                            </div>
                            <span class="status status-siap-diperiksa">Siap</span>
                        </div>
                        <div class="registration-item">
                            <div class="registration-info">
                                <b>Rizky Pratama</b>
                                <small>RX-0452</small>
                            </div>
                            <span class="status status-selesai">Diserahkan</span>
                        </div>
                    </div>
                </section>
            </div>
        </div>

    {{-- =========================================
         2. DASHBOARD PERAWAT
    ========================================== --}}
    @elseif($role === 'perawat')

        <div class="quick-grid">
            <a href="{{ route('ttv.index') }}" class="quick-card">
                <b>Input Tanda Vital</b>
                <span>Catat TD, nadi, suhu, BB/TB</span>
            </a>
            <a href="{{ route('queue.index') }}" class="quick-card">
                <b>Lihat Antrean</b>
                <span>Panggil pasien ke ruang periksa</span>
            </a>
            <a href="{{ route('patients.index') }}" class="quick-card">
                <b>Cari Pasien</b>
                <span>Nama, NIK, atau No. RM</span>
            </a>
            <a href="{{ route('exam.index') }}" class="quick-card">
                <b>Anamnesis Awal</b>
                <span>Bantu isi keluhan pasien</span>
            </a>
        </div>

        <div class="stats-grid">
            <div class="stat-card">
                <span>Menunggu TTV</span>
                <strong>3</strong>
                <small>Perlu diukur</small>
            </div>
            <div class="stat-card">
                <span>TTV selesai</span>
                <strong>2</strong>
                <small>Siap ke dokter</small>
            </div>
            <div class="stat-card">
                <span>Siap diperiksa</span>
                <strong>2</strong>
                <small>Sudah lengkap</small>
            </div>
            <div class="stat-card">
                <span>Kunjungan hari ini</span>
                <strong>11</strong>
                <small>Semua poli</small>
            </div>
        </div>

        <div class="dashboard-bottom">
            <section class="panel">
                <div class="panel-head">
                    <h2>Menunggu Pemeriksaan Awal</h2>
                    <a href="{{ route('queue.index') }}">Lihat antrean &rarr;</a>
                </div>
                <div class="table-wrap">
                    <table>
                        <thead>
                            <tr>
                                <th>No.</th>
                                <th>Pasien</th>
                                <th>Poli</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td><b>A-003</b></td>
                                <td><b>Budi Santoso</b></td>
                                <td>Gigi</td>
                                <td><span class="status status-menunggu-ttv">Menunggu TTV</span></td>
                                <td><a href="{{ route('ttv.index') }}" class="action-btn primary">Input TTV</a></td>
                            </tr>
                            <tr>
                                <td><b>A-004</b></td>
                                <td><b>Dewi Lestari</b> <em class="allergy-tag">&#9888; Amoxicillin</em></td>
                                <td>Anak</td>
                                <td><span class="status status-menunggu-ttv">Menunggu TTV</span></td>
                                <td><a href="{{ route('ttv.index') }}" class="action-btn primary">Input TTV</a></td>
                            </tr>
                            <tr>
                                <td><b>A-005</b></td>
                                <td><b>Agus Setiawan</b> <em class="allergy-tag">&#9888; Sulfa</em></td>
                                <td>Umum</td>
                                <td><span class="status status-menunggu-ttv">Menunggu TTV</span></td>
                                <td><a href="{{ route('ttv.index') }}" class="action-btn primary">Input TTV</a></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </section>

            <div class="dashboard-side">
                <section class="panel">
                    <div class="panel-head">
                        <h2>Siap ke Dokter</h2>
                    </div>
                    <div class="registration-list">
                        <div class="registration-item">
                            <div class="registration-info">
                                <b>Siti Nurhaliza</b>
                                <small>A-002 &middot; TTV lengkap</small>
                            </div>
                            <a href="{{ route('queue.index') }}" class="action-btn">Panggil</a>
                        </div>
                        <div class="registration-item">
                            <div class="registration-info">
                                <b>Maya Putri</b>
                                <small>A-006 &middot; TTV lengkap</small>
                            </div>
                            <a href="{{ route('queue.index') }}" class="action-btn">Panggil</a>
                        </div>
                    </div>
                </section>

                <section class="panel attention">
                    <div class="panel-head">
                        <h2>Pengingat</h2>
                    </div>
                    <div class="warning-box" style="background:#fff1d6;color:#8a4b00;">
                        <b>2 pasien belum check-in</b>
                    </div>
                    <p class="attention-text">
                        Pantau daftar antrean untuk memastikan pasien yang datang segera diarahkan ke pengukuran TTV.
                    </p>
                    <a class="patient-btn" href="{{ route('queue.index') }}">Lihat antrean</a>
                </section>
            </div>
        </div>

    {{-- =========================================
         3. DASHBOARD APOTEKER
    ========================================== --}}
    @elseif($role === 'apoteker')

        <div class="quick-grid cols-3">
            <a href="{{ route('rx.index') }}" class="quick-card">
                <b>Resep Masuk</b>
                <span>Terima dan siapkan resep</span>
            </a>
            <a href="{{ route('stock.index') }}" class="quick-card">
                <b>Stok Obat</b>
                <span>Cek dan perbarui stok</span>
            </a>
            <a href="{{ route('reports.index') }}" class="quick-card">
                <b>Laporan Harian</b>
                <span>Pemakaian obat hari ini</span>
            </a>
        </div>

        <div class="stats-grid">
            <div class="stat-card">
                <span>Resep menunggu</span>
                <strong>2</strong>
                <small>1 perlu cek alergi</small>
            </div>
            <div class="stat-card">
                <span>Sedang disiapkan</span>
                <strong>1</strong>
                <small>Dalam proses</small>
            </div>
            <div class="stat-card">
                <span>Siap diserahkan</span>
                <strong>1</strong>
                <small>Menunggu pasien</small>
            </div>
            <div class="stat-card">
                <span>Stok menipis</span>
                <strong>2</strong>
                <small>Di bawah batas minimum</small>
            </div>
        </div>

        <div class="dashboard-bottom">
            <section class="panel">
                <div class="panel-head">
                    <h2>Resep Masuk</h2>
                    <a href="{{ route('rx.index') }}">Lihat semua &rarr;</a>
                </div>
                <div class="table-wrap">
                    <table>
                        <thead>
                            <tr>
                                <th>No. Resep</th>
                                <th>Pasien</th>
                                <th>Dokter</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td><b>RX-0456</b></td>
                                <td><b>Agus Setiawan</b> <em class="allergy-tag">&#9888; Cek alergi</em></td>
                                <td>dr. Andika Pratama</td>
                                <td><span class="status status-batal">Cek alergi</span></td>
                                <td><a href="{{ route('rx.index') }}" class="action-btn primary">Proses</a></td>
                            </tr>
                            <tr>
                                <td><b>RX-0455</b></td>
                                <td><b>Joko Santoso</b></td>
                                <td>dr. Andika Pratama</td>
                                <td><span class="status status-siap-diperiksa">Siap</span></td>
                                <td><a href="{{ route('rx.index') }}" class="action-btn primary">Serahkan</a></td>
                            </tr>
                            <tr>
                                <td><b>RX-0454</b></td>
                                <td><b>Lina Marlina</b></td>
                                <td>dr. Andika Pratama</td>
                                <td><span class="status status-diperiksa">Disiapkan</span></td>
                                <td><a href="{{ route('rx.index') }}" class="action-btn">Detail</a></td>
                            </tr>
                            <tr>
                                <td><b>RX-0453</b></td>
                                <td><b>Hendra Wijaya</b></td>
                                <td>drg. Bima Aditya</td>
                                <td><span class="status status-menunggu-ttv">Menunggu</span></td>
                                <td><a href="{{ route('rx.index') }}" class="action-btn primary">Proses</a></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </section>

            <div class="dashboard-side">
                <section class="panel attention">
                    <div class="panel-head">
                        <h2>Stok Menipis</h2>
                        <a href="{{ route('stock.index') }}">Kelola stok &rarr;</a>
                    </div>
                    <div class="registration-list" style="margin-bottom:14px;">
                        <div class="registration-item" style="display:block;">
                            <div style="display:flex;justify-content:space-between;font-size:11px;">
                                <b>Amoxicillin 500 mg</b>
                                <span style="color:#b43b2f;font-weight:600;">8 / min 40</span>
                            </div>
                            <div class="stock-meter"><i style="width:20%;"></i></div>
                        </div>
                        <div class="registration-item" style="display:block;">
                            <div style="display:flex;justify-content:space-between;font-size:11px;">
                                <b>Ambroxol 30 mg</b>
                                <span style="color:#b43b2f;font-weight:600;">10 / min 50</span>
                            </div>
                            <div class="stock-meter"><i style="width:20%;"></i></div>
                        </div>
                    </div>
                    <a class="patient-btn" href="{{ route('stock.index') }}">Perbarui Stok</a>
                </section>
            </div>
        </div>

    {{-- =========================================
         4. DASHBOARD RESEPSIONIS (ASLI)
    ========================================== --}}
    @else

        <div class="quick-grid">
            <a href="{{ route('patients.create') }}" class="quick-card">
                <b>+ Pasien Baru</b>
                <span>Daftarkan identitas pasien</span>
            </a>

            <a href="{{ route('visits.create') }}" class="quick-card">
                <b>Daftarkan Kunjungan nya</b>
                <span>Pilih poli, dokter, jam</span>
            </a>

            <a href="{{ route('patients.index') }}" class="quick-card">
                <b>Cari Pasien</b>
                <span>Nama, NIK, atau No. RM</span>
            </a>

            <a href="{{ route('queue.index') }}" class="quick-card">
                <b>Lihat Antrean</b>
                <span>Check-in dan panggil</span>
            </a>
        </div>

        <div class="stats-grid">
            <div class="stat-card">
                <span>Pasien hari ini</span>
                <strong>{{ $stats['patients'] }}</strong>
                <small>{{ $stats['done'] }} sudah selesai</small>
            </div>

            <div class="stat-card">
                <span>Menunggu</span>
                <strong>{{ $stats['waiting'] }}</strong>
                <small>Menunggu TTV atau dokter</small>
            </div>

            <div class="stat-card">
                <span>Pra-registrasi online</span>
                <strong>{{ count($registrations) }}</strong>
                <small>Belum dikonfirmasi</small>
            </div>

            <div class="stat-card">
                <span>Belum check-in</span>
                <strong>{{ $stats['not_checked_in'] }}</strong>
                <small>Sudah daftar, belum hadir</small>
            </div>
        </div>

        <div class="dashboard-bottom">
            <section class="panel queue-dashboard">
                <div class="panel-head">
                    <h2>Antrean Hari Ini</h2>
                    <a href="{{ route('queue.index') }}">Lihat semua &rarr;</a>
                </div>

                <div class="table-wrap">
                    <table>
                        <thead>
                            <tr>
                                <th>No.</th>
                                <th>Pasien</th>
                                <th>Poli</th>
                                <th>Jam</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($todayVisits->take(5) as $visit)
                                <tr>
                                    <td><b>A-{{ str_pad($visit->queue_number, 3, '0', STR_PAD_LEFT) }}</b></td>
                                    <td><b>{{ $visit->patient->name }}</b></td>
                                    <td>{{ $visit->department->name }}</td>
                                    <td>{{ substr($visit->schedule, 0, 5) }}</td>
                                    <td>
                                        <span class="status status-{{ str($visit->status)->slug() }}">
                                            {{ $visit->status }}
                                        </span>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="empty">Belum ada antrean hari ini.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </section>

            <div class="dashboard-side">
                <section class="panel">
                    <div class="panel-head">
                        <h2>Pra-registrasi online</h2>
                    </div>

                    <div class="registration-list">
                        @forelse($registrations as $reg)
                            <div class="registration-item">
                                <div class="registration-info">
                                    <b>{{ $reg['name'] }}</b>
                                    <small>{{ $reg['department'] }} &middot; {{ $reg['time'] }}</small>
                                </div>
                                <button class="confirm-btn" type="button" onclick="this.textContent='&#10003; Terkonfirmasi';this.disabled=true;if(window.ClinicUX)window.ClinicUX.showToast('Pra-registrasi {{ $reg['name'] }} dikonfirmasi.','success');">
                                    Konfirmasi
                                </button>
                            </div>
                        @empty
                            <div class="empty-registration">Tidak ada pra-registrasi baru.</div>
                        @endforelse
                    </div>
                </section>

                <section class="panel attention">
                    <div class="panel-head">
                        <h2>Perlu perhatian</h2>
                    </div>

                    <div class="warning-box">
                        &#9888; <b>Nama mirip: Budi Santoso dan Budi Setiawan</b>
                    </div>

                    <p class="attention-text">
                        Periksa NIK sebelum membuat kunjungan agar data tidak tertukar.
                    </p>

                    <a class="patient-btn" href="{{ route('patients.index') }}">
                        Periksa data pasien
                    </a>
                </section>
            </div>
        </div>

    @endif

    <div class="logout-wrap">
        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit" class="logout-btn">Keluar</button>
        </form>
    </div>

</div>

@endsection