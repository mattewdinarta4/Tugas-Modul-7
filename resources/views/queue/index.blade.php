
@extends('layouts.app')

@section('content')

@php
    $hasFilter = filled($q)
        || ($department && $department !== 'Semua')
        || ($status && $status !== 'Semua');
@endphp

<!-- HEADER HALAMAN -->
<div class="page-head">
    <div>
        <div class="breadcrumb">
            <a href="{{ route('dashboard') }}">Dashboard</a>
            &rsaquo; Antrean
        </div>

        <h1>Antrean Hari Ini</h1>

        <p>
            {{ $counts['Semua'] }} pasien
            &middot;
            {{ $counts['Menunggu TTV'] }} menunggu TTV
            &middot;
            {{ $counts['Siap diperiksa'] }} siap diperiksa
            &middot;
            diperbarui {{ now()->format('H:i') }}
        </p>
    </div>

    <div class="head-buttons">
        <a
            class="btn outline"
            href="{{ route('queue.index') }}"
            data-skeleton-click="#queueTableWrap"
        >
            &#8635; Segarkan
        </a>

        <a class="btn primary" href="{{ route('visits.create') }}">
            + Tambah ke Antrean
        </a>
    </div>
</div>


<!-- INFORMASI HAK AKSES -->
<div class="role-note">
    Peran <b>Resepsionis</b> dapat: check-in pasien, tambah pasien,
    prioritas, pindah poli, batalkan antrean, dan cetak nomor.
    Tidak dapat memanggil atau memeriksa pasien.
</div>


<!-- FILTER ANTREAN -->
<div class="filter-bar queue-filter">

    <form
        method="GET"
        action="{{ route('queue.index') }}"
        class="queue-form"
        data-skeleton-target="#queueTableWrap"
    >

        <input
            type="search"
            name="q"
            value="{{ $q }}"
            placeholder="Cari nama atau nomor rekam medis"
        >

        <select name="department" aria-label="Filter poli">

            <option value="Semua">Semua Poli</option>

            @foreach($departments as $d)
                <option
                    value="{{ $d->id }}"
                    {{ (string)$department === (string)$d->id ? 'selected' : '' }}
                >
                    {{ $d->name }}
                </option>
            @endforeach

        </select>

        <select name="status" aria-label="Filter status">

            <option value="Semua">Semua Status</option>

            @foreach([
                'Dipanggil',
                'Diperiksa',
                'Siap diperiksa',
                'Menunggu TTV',
                'Belum hadir',
                'Selesai',
                'Batal'
            ] as $s)

                <option
                    value="{{ $s }}"
                    {{ $status === $s ? 'selected' : '' }}
                >
                    {{ $s }}
                </option>

            @endforeach

        </select>

        <button class="btn outline" type="submit">
            Filter
        </button>

        @if($hasFilter)
            <a
                class="btn outline"
                href="{{ route('queue.index') }}"
                data-skeleton-click="#queueTableWrap"
            >
                Reset
            </a>
        @endif

    </form>


    <!-- TAB STATUS -->
    <div class="status-tabs">

        @foreach($counts as $label => $count)

            <a
                class="tab {{ ($status === $label || (!$status && $label === 'Semua')) ? 'selected' : '' }}"

                data-skeleton-click="#queueTableWrap"

                href="{{ route('queue.index', array_filter([
                    'status' => $label === 'Semua' ? null : $label,
                    'q' => $q,
                    'department' => $department !== 'Semua' ? $department : null
                ])) }}"
            >
                {{ $label }} {{ $count }}
            </a>

        @endforeach

    </div>

</div>


<!-- TABEL ANTREAN -->
<section class="panel queue-panel">

    <div id="queueTableWrap" class="table-wrap">

        <table class="queue-table">

            <thead>
                <tr>
                    <th>No.</th>
                    <th>Pasien</th>
                    <th>Poli / Dokter</th>
                    <th>Jadwal</th>
                    <th>Tunggu</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>


            <tbody>

                @forelse($visits as $visit)

                    <tr>

                        <!-- NOMOR ANTREAN -->
                        <td>
                            <b>
                                A-{{ str_pad($visit->queue_number, 3, '0', STR_PAD_LEFT) }}
                            </b>
                        </td>


                        <!-- IDENTITAS PASIEN -->
                        <td>

                            <b>{{ $visit->patient->name }}</b>

                            <small>
                                {{ $visit->patient->age }} th
                                &middot;
                                {{ $visit->patient->gender }}
                                &middot;
                                {{ $visit->patient->guarantor }}

                                @if($visit->patient->drug_allergy)
                                    <em class="allergy">
                                        &#9888; {{ $visit->patient->drug_allergy }}
                                    </em>
                                @endif

                            </small>

                        </td>


                        <!-- POLI DAN DOKTER -->
                        <td>
                            {{ $visit->department->name }}

                            <small>
                                {{ $visit->doctor->name }}
                            </small>
                        </td>


                        <!-- JADWAL -->
                        <td>
                            {{ substr($visit->schedule, 0, 5) }}
                        </td>


                        <!-- WAKTU TUNGGU -->
                        <td>
                            {{
                                $visit->status === 'Belum hadir'
                                    ? '—'
                                    : (
                                        $visit->checked_in_at
                                            ? $visit->checked_in_at->diffInMinutes(now()) . ' mnt'
                                            : '—'
                                    )
                            }}
                        </td>


                        <!-- STATUS -->
                        <td>
                            <span class="status status-{{ str($visit->status)->slug() }}">
                                {{ $visit->status }}
                            </span>
                        </td>


                        <!-- AKSI -->
                        <td class="actions">

                            @if($visit->status === 'Belum hadir')

                                <form
                                    method="POST"
                                    action="{{ route('visits.checkin', $visit) }}"
                                >
                                    @csrf

                                    <button
                                        class="btn primary small"
                                        type="submit"
                                        data-loading-text="Check-in..."
                                    >
                                        Check-in
                                    </button>
                                </form>

                            @endif


                            <!-- TOMBOL DETAIL -->
                            <button
                                type="button"
                                class="btn outline small"
                                onclick="openVisitDetail('visit-{{ $visit->id }}')"
                            >
                                Detail
                            </button>

                        </td>

                    </tr>


                    <!-- DATA DETAIL UNTUK SIDEBAR -->
                    <template id="visit-{{ $visit->id }}">

                        <div class="detail-patient-header">

                            <h2>
                                A-{{ str_pad($visit->queue_number, 3, '0', STR_PAD_LEFT) }}
                                - {{ $visit->patient->name }}
                            </h2>

                            <span class="status status-{{ str($visit->status)->slug() }}">
                                {{ $visit->status }}
                            </span>

                        </div>


                        <!-- IDENTITAS -->
                        <div class="detail-section">

                            <div class="detail-row">
                                <span>Usia / JK</span>
                                <strong>
                                    {{ $visit->patient->age }} th
                                    &middot;
                                    {{ $visit->patient->gender }}
                                </strong>
                            </div>

                            <div class="detail-row">
                                <span>Nomor Rekam Medis</span>
                                <strong>
                                    {{ $visit->patient->medical_record_number ?? '—' }}
                                </strong>
                            </div>

                            <div class="detail-row">
                                <span>Poli / Dokter</span>
                                <strong>
                                    {{ $visit->department->name }}
                                    - {{ $visit->doctor->name }}
                                </strong>
                            </div>

                            <div class="detail-row">
                                <span>Jadwal</span>
                                <strong>
                                    {{ substr($visit->schedule, 0, 5) }}
                                </strong>
                            </div>

                            <div class="detail-row">
                                <span>Penjamin</span>
                                <strong>
                                    {{ $visit->patient->guarantor ?? '—' }}
                                </strong>
                            </div>

                            <div class="detail-row">
                                <span>Alergi Obat</span>
                                <strong>
                                    {{ $visit->patient->drug_allergy ?: 'Tidak ada' }}
                                </strong>
                            </div>

                            <div class="detail-row">
                                <span>Keluhan</span>
                                <strong>
                                    {{ $visit->complaint ?: '—' }}
                                </strong>
                            </div>

                            <div class="detail-row">
                                <span>Waktu Tunggu</span>
                                <strong>
                                    {{
                                        $visit->checked_in_at
                                            ? $visit->checked_in_at->diffInMinutes(now()) . ' menit'
                                            : '—'
                                    }}
                                </strong>
                            </div>

                            <div class="detail-row">
                                <span>Ruang</span>
                                <strong>
                                    {{ data_get($visit, 'room.name') ?? '—' }}
                                </strong>
                            </div>

                        </div>


                        <!-- TANDA VITAL -->
                        <div class="detail-section">

                            <h3>Tanda Vital</h3>

                            <div class="detail-row">
                                <span>Tekanan darah</span>
                                <strong>
                                    {{ data_get($visit, 'blood_pressure') ?? '—' }}
                                </strong>
                            </div>

                            <div class="detail-row">
                                <span>Nadi</span>
                                <strong>
                                    {{ data_get($visit, 'pulse') ?? '—' }}
                                </strong>
                            </div>

                            <div class="detail-row">
                                <span>Suhu</span>
                                <strong>
                                    {{ data_get($visit, 'temperature') ?? '—' }}
                                </strong>
                            </div>

                            <div class="detail-row">
                                <span>BB / TB</span>
                                <strong>
                                    {{ data_get($visit, 'weight') ?? '—' }}
                                    /
                                    {{ data_get($visit, 'height') ?? '—' }}
                                </strong>
                            </div>

                        </div>


                        <!-- RIWAYAT STATUS -->
                        <div class="detail-section">

                            <h3>Riwayat Status</h3>

                            <div class="detail-row">
                                <span>
                                    {{ $visit->created_at?->format('H:i') ?? '—' }}
                                </span>
                                <strong>Terdaftar</strong>
                            </div>

                            @if($visit->checked_in_at)

                                <div class="detail-row">
                                    <span>
                                        {{ $visit->checked_in_at->format('H:i') }}
                                    </span>
                                    <strong>Check-in</strong>
                                </div>

                            @endif

                            <div class="detail-row">
                                <span>Status sekarang</span>
                                <strong>
                                    {{ $visit->status }}
                                </strong>
                            </div>

                        </div>


                        <!-- TOMBOL AKSI SIDEBAR -->
                        <div class="detail-section">

                            <h3>Aksi</h3>

                            <a
                                href="{{ route('exam.index', $visit) }}"
                                class="btn outline detail-action"
                            >
                                Lanjutkan Pemeriksaan
                            </a>


                            @if(\Illuminate\Support\Facades\Route::has('visits.complete'))

                                <form
                                    method="POST"
                                    action="{{ route('visits.complete', $visit) }}"
                                >
                                    @csrf
                                    @method('PATCH')

                                    <button
                                        type="submit"
                                        class="btn outline detail-action"
                                    >
                                        Tandai Selesai
                                    </button>
                                </form>

                            @endif


                            @if(\Illuminate\Support\Facades\Route::has('patients.show'))

                                <a
                                    href="{{ route('patients.show', $visit->patient) }}"
                                    class="btn outline detail-action"
                                >
                                    Buka Data Pasien
                                </a>

                            @else

                                <a
                                    href="{{ route('patients.index') }}"
                                    class="btn outline detail-action"
                                >
                                    Buka Data Pasien
                                </a>

                            @endif


                            <a
                                href="{{ route('history.index') }}"
                                class="btn outline detail-action"
                            >
                                Lihat Riwayat Medis
                            </a>

                        </div>

                    </template>

                @empty

                    <tr>
                        <td colspan="7">

                            <div class="empty-state">

                                <div class="empty-state-icon" aria-hidden="true">
                                    &#128269;
                                </div>

                                <h3>Tidak ada antrean yang cocok</h3>

                                <p>
                                    Ubah kata kunci pencarian, pilih poli lain,
                                    atau reset filter untuk melihat semua antrean hari ini.
                                </p>

                                <div style="
                                    display:flex;
                                    gap:8px;
                                    flex-wrap:wrap;
                                    justify-content:center;
                                ">

                                    @if($hasFilter)

                                        <a
                                            class="btn outline"
                                            href="{{ route('queue.index') }}"
                                        >
                                            Reset Filter
                                        </a>

                                    @endif

                                    <a
                                        class="btn primary"
                                        href="{{ route('visits.create') }}"
                                    >
                                        + Tambah ke Antrean
                                    </a>

                                </div>

                            </div>

                        </td>
                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>

</section>


<!-- BACKDROP SIDEBAR -->
<div
    id="detailBackdrop"
    class="detail-backdrop"
    onclick="closeVisitDetail()"
></div>


<!-- SIDEBAR DETAIL PASIEN -->
<aside id="visitDetailSidebar" class="visit-detail-sidebar">

    <div class="detail-sidebar-header">

        <div id="visitDetailContent"></div>

        <button
            type="button"
            class="btn outline small detail-close"
            onclick="closeVisitDetail()"
        >
            Tutup
        </button>

    </div>

</aside>


<!-- CSS SIDEBAR -->
<style>

    .detail-backdrop {
        position: fixed;
        inset: 0;
        background: rgba(0, 0, 0, 0.45);
        z-index: 9998;
        opacity: 0;
        visibility: hidden;
        transition: 0.25s;
    }

    .detail-backdrop.active {
        opacity: 1;
        visibility: visible;
    }

    .visit-detail-sidebar {
        position: fixed;
        top: 0;
        right: 0;
        width: 380px;
        max-width: 92%;
        height: 100vh;
        background: #fff;
        z-index: 9999;
        padding: 20px;
        overflow-y: auto;
        box-shadow: -5px 0 25px rgba(0, 0, 0, 0.15);
        transform: translateX(100%);
        transition: transform 0.25s ease;
    }

    .visit-detail-sidebar.active {
        transform: translateX(0);
    }

    .detail-sidebar-header {
        position: relative;
    }

    .detail-close {
        position: absolute;
        top: 0;
        right: 0;
    }

    .detail-patient-header {
        padding-right: 65px;
        margin-bottom: 18px;
    }

    .detail-patient-header h2 {
        font-size: 19px;
        margin: 0 0 10px;
        color: #172c3c;
    }

    .detail-section {
        margin-bottom: 20px;
    }

    .detail-section h3 {
        font-size: 14px;
        margin-bottom: 10px;
        color: #172c3c;
    }

    .detail-row {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        gap: 12px;
        padding: 9px 0;
        border-bottom: 1px solid #e5e9ed;
        font-size: 12px;
    }

    .detail-row span {
        color: #617789;
        flex: 1;
    }

    .detail-row strong {
        color: #263b4b;
        text-align: right;
        flex: 1;
    }

    .detail-action {
        display: block;
        width: 100%;
        text-align: center;
        margin-bottom: 8px;
        text-decoration: none;
    }

    @media (max-width: 600px) {
        .visit-detail-sidebar {
            width: 100%;
            max-width: 100%;
        }
    }

</style>


<!-- JAVASCRIPT SIDEBAR -->
<script>

    function openVisitDetail(templateId) {

        const template = document.getElementById(templateId);

        if (!template) {
            return;
        }

        const sidebar = document.getElementById('visitDetailSidebar');
        const backdrop = document.getElementById('detailBackdrop');
        const content = document.getElementById('visitDetailContent');

        // Memasukkan detail pasien ke sidebar
        content.innerHTML = template.innerHTML;

        // Membuka sidebar
        sidebar.classList.add('active');
        backdrop.classList.add('active');

        // Mencegah halaman belakang ikut digulir
        document.body.style.overflow = 'hidden';

    }


    function closeVisitDetail() {

        const sidebar = document.getElementById('visitDetailSidebar');
        const backdrop = document.getElementById('detailBackdrop');

        sidebar.classList.remove('active');
        backdrop.classList.remove('active');

        document.body.style.overflow = '';

    }


    // Menutup sidebar menggunakan tombol ESC
    document.addEventListener('keydown', function(event) {

        if (event.key === 'Escape') {
            closeVisitDetail();
        }

    });

</script>

@endsection
