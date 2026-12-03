@extends('layouts.app')

@section('content')

<style>
    /* =========================================
       DASHBOARD KLINIK SEHAT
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


    /* =========================================
       QUICK MENU
    ========================================= */

    .dashboard-page .quick-grid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 12px;
        margin-bottom: 14px;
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


    /* =========================================
       STATISTICS
    ========================================= */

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


    /* =========================================
       BAGIAN BAWAH
    ========================================= */

    .dashboard-page .dashboard-bottom {
        display: grid;
        grid-template-columns: minmax(0, 1.65fr) minmax(300px, 0.75fr);
        gap: 16px;
        align-items: start;
    }


    /* =========================================
       PANEL
    ========================================= */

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


    /* =========================================
       TABLE ANTREAN
    ========================================= */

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


    /* =========================================
       STATUS
    ========================================= */

    .dashboard-page .status {
        display: inline-block;
        padding: 4px 8px;

        border-radius: 20px;

        font-size: 9px;
        font-weight: 600;

        white-space: nowrap;
    }


    /* =========================================
       KOLOM KANAN
    ========================================= */

    .dashboard-page .dashboard-side {
        display: flex;
        flex-direction: column;
        gap: 16px;
    }


    /* =========================================
       PRA-REGISTRASI
    ========================================= */

    .dashboard-page .registration-list {
        padding: 0 16px;
    }

    .dashboard-page .registration-item {
        min-height: 66px;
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


    /* BUTTON KONFIRMASI */

    .dashboard-page .confirm-btn {
        padding: 7px 11px;

        background: #ffffff;
        border: 1px solid #7ba5b9;
        border-radius: 6px;

        color: #176d96;
        font-size: 10px;
        font-weight: 600;

        cursor: pointer;
        white-space: nowrap;
    }

    .dashboard-page .confirm-btn:hover {
        background: #f3f8fa;
    }


    /* =========================================
       PERLU PERHATIAN
    ========================================= */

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


    /* =========================================
       DATA KOSONG
    ========================================= */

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


    /* =========================================
       RESPONSIVE
    ========================================= */

    @media (max-width: 1000px) {

        .dashboard-page {
            max-width: 100%;
        }

        .dashboard-page .quick-grid,
        .dashboard-page .stats-grid {
            grid-template-columns: repeat(2, 1fr);
        }

        .dashboard-page .dashboard-bottom {
            grid-template-columns: 1fr;
        }

    }


    @media (max-width: 600px) {

        .dashboard-page .quick-grid,
        .dashboard-page .stats-grid {
            grid-template-columns: 1fr;
        }

        .dashboard-page .page-head h1 {
            font-size: 20px;
        }

    }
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

</style>


<div class="dashboard-page">

    {{-- =========================================
         HEADER
    ========================================== --}}

    <div class="page-head">

        <div>

            <h1>
                Selamat
                {{ now()->hour < 12 ? 'pagi' : (now()->hour < 18 ? 'siang' : 'malam') }},
                {{ session('user_name', 'Sari Wulandari') }}
            </h1>

            <p>
                {{ now()->translatedFormat('l, d F Y') }}
                · Resepsionis
            </p>

        </div>

    </div>


    {{-- =========================================
         QUICK MENU
    ========================================== --}}

    <div class="quick-grid">

        <a
            href="{{ route('patients.create') }}"
            class="quick-card"
        >
            <b>+ Pasien Baru</b>
            <span>Daftarkan identitas pasien</span>
        </a>


        <a
            href="{{ route('visits.create') }}"
            class="quick-card"
        >
            <b>Daftarkan Kunjungan</b>
            <span>Pilih poli, dokter, jam</span>
        </a>


        <a
            href="{{ route('queue.index') }}"
            class="quick-card"
        >
            <b>Cari Pasien</b>
            <span>Nama, NIK, atau No. RM</span>
        </a>


        <a
            href="{{ route('queue.index') }}"
            class="quick-card"
        >
            <b>Lihat Antrean</b>
            <span>Check-in dan panggil</span>
        </a>

    </div>


    {{-- =========================================
         STATISTIK
    ========================================== --}}

    <div class="stats-grid">

        <div class="stat-card">
            <span>Pasien hari ini</span>

            <strong>
                {{ $stats['patients'] }}
            </strong>

            <small>
                {{ $stats['done'] }} sudah selesai
            </small>
        </div>


        <div class="stat-card">
            <span>Menunggu</span>

            <strong>
                {{ $stats['waiting'] }}
            </strong>

            <small>
                Menunggu TTV atau dokter
            </small>
        </div>


        <div class="stat-card">
            <span>Pra-registrasi online</span>

            <strong>
                {{ count($registrations) }}
            </strong>

            <small>
                Belum dikonfirmasi
            </small>
        </div>


        <div class="stat-card">
            <span>Belum check-in</span>

            <strong>
                {{ $stats['not_checked_in'] }}
            </strong>

            <small>
                Sudah daftar, belum hadir
            </small>
        </div>

    </div>


    {{-- =========================================
         BAGIAN BAWAH
    ========================================== --}}

    <div class="dashboard-bottom">


        {{-- =====================================
             ANTREAN HARI INI
        ====================================== --}}

        <section class="panel queue-dashboard">

            <div class="panel-head">

                <h2>
                    Antrean Hari Ini
                </h2>

                <a href="{{ route('queue.index') }}">
                    Lihat semua →
                </a>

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

                                <td>
                                    <b>
                                        A-{{ str_pad($visit->queue_number, 3, '0', STR_PAD_LEFT) }}
                                    </b>
                                </td>


                                <td>
                                    <b>
                                        {{ $visit->patient->name }}
                                    </b>
                                </td>


                                <td>
                                    {{ $visit->department->name }}
                                </td>


                                <td>
                                    {{ substr($visit->schedule, 0, 5) }}
                                </td>


                                <td>

                                    <span class="status status-{{ str($visit->status)->slug() }}">
                                        {{ $visit->status }}
                                    </span>

                                </td>

                            </tr>

                        @empty

                            <tr>

                                <td
                                    colspan="5"
                                    class="empty"
                                >
                                    Belum ada antrean hari ini.
                                </td>

                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

        </section>



        {{-- =====================================
             KOLOM KANAN
        ====================================== --}}

        <div class="dashboard-side">


            {{-- =================================
                 PRA-REGISTRASI
            ================================== --}}

            <section class="panel">

                <div class="panel-head">

                    <h2>
                        Pra-registrasi online
                    </h2>

                </div>


                <div class="registration-list">

                    @forelse($registrations as $reg)

                        <div class="registration-item">

                            <div class="registration-info">

                                <b>
                                    {{ $reg['name'] }}
                                </b>

                                <small>
                                    {{ $reg['department'] }}
                                    ·
                                    {{ $reg['time'] }}
                                </small>

                            </div>


                            <button
                                class="confirm-btn"
                                type="button"
                            >
                                Konfirmasi
                            </button>

                        </div>

                    @empty

                        <div class="empty-registration">
                            Tidak ada pra-registrasi baru.
                        </div>

                    @endforelse

                </div>

            </section>



            {{-- =================================
                 PERLU PERHATIAN
            ================================== --}}

            <section class="panel attention">

                <div class="panel-head">

                    <h2>
                        Perlu perhatian
                    </h2>

                </div>


                <div class="warning-box">

                    ⚠
                    <b>
                        Nama mirip: Budi Santoso dan Budi Setiawan
                    </b>

                </div>


                <p class="attention-text">

                    Periksa NIK sebelum membuat kunjungan
                    agar data tidak tertukar.

                </p>


                <a
                    class="patient-btn"
                    href="{{ route('patients.index') }}"
                >
                    Periksa data pasien
                </a>

            </section>

        </div>

    </div>

     <div class="logout-wrap">
        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit" class="logout-btn">
                Keluar
            </button>
        </form>
    </div>

</div>

@endsection