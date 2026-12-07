@extends('layouts.app')

@section('content')

@php
    $hasFilter = filled($q) || ($department && $department !== 'Semua') || ($status && $status !== 'Semua');
@endphp

<div class="page-head">
    <div>
        <div class="breadcrumb">
            <a href="{{ route('dashboard') }}">Dashboard</a> &rsaquo; Antrean
        </div>

        <h1>Antrean Hari Ini</h1>

        <p>
            {{ $counts['Semua'] }} pasien &middot;
            {{ $counts['Menunggu TTV'] }} menunggu TTV &middot;
            {{ $counts['Siap diperiksa'] }} siap diperiksa &middot;
            diperbarui {{ now()->format('H:i') }}
        </p>
    </div>

    <div class="head-buttons">
        <a class="btn outline" href="{{ route('queue.index') }}" data-skeleton-click="#queueTableWrap">
            &#8635; Segarkan
        </a>
        <a class="btn primary" href="{{ route('visits.create') }}">
            + Tambah ke Antrean
        </a>
    </div>
</div>

<div class="role-note">
    Peran <b>Resepsionis</b> dapat: check-in pasien, tambah pasien, prioritas, pindah poli,
    batalkan antrean, cetak nomor. Tidak dapat memanggil atau memeriksa pasien.
</div>

<div class="filter-bar queue-filter">
    <form method="GET" action="{{ route('queue.index') }}" class="queue-form" data-skeleton-target="#queueTableWrap">
        <input
            type="search"
            name="q"
            value="{{ $q }}"
            placeholder="Cari nama atau nomor rekam medis"
        >

        <select name="department" aria-label="Filter poli">
            <option value="Semua">Semua Poli</option>
            @foreach($departments as $d)
                <option value="{{ $d->id }}" {{ (string)$department === (string)$d->id ? 'selected' : '' }}>
                    {{ $d->name }}
                </option>
            @endforeach
        </select>

        <select name="status" aria-label="Filter status">
            <option value="Semua">Semua Status</option>
            @foreach(['Dipanggil','Diperiksa','Siap diperiksa','Menunggu TTV','Belum hadir','Selesai','Batal'] as $s)
                <option value="{{ $s }}" {{ $status === $s ? 'selected' : '' }}>{{ $s }}</option>
            @endforeach
        </select>

        <button class="btn outline" type="submit">Filter</button>
        @if($hasFilter)
            <a class="btn outline" href="{{ route('queue.index') }}" data-skeleton-click="#queueTableWrap">Reset</a>
        @endif
    </form>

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
                        <td><b>A-{{ str_pad($visit->queue_number, 3, '0', STR_PAD_LEFT) }}</b></td>
                        <td>
                            <b>{{ $visit->patient->name }}</b>
                            <small>
                                {{ $visit->patient->age }} th &middot;
                                {{ $visit->patient->gender }} &middot;
                                {{ $visit->patient->guarantor }}
                                @if($visit->patient->drug_allergy)
                                    <em class="allergy">&#9888; {{ $visit->patient->drug_allergy }}</em>
                                @endif
                            </small>
                        </td>
                        <td>
                            {{ $visit->department->name }}
                            <small>{{ $visit->doctor->name }}</small>
                        </td>
                        <td>{{ substr($visit->schedule, 0, 5) }}</td>
                        <td>
                            {{
                                $visit->status === 'Belum hadir'
                                    ? '—'
                                    : ($visit->checked_in_at ? $visit->checked_in_at->diffInMinutes(now()) . ' mnt' : '—')
                            }}
                        </td>
                        <td>
                            <span class="status status-{{ str($visit->status)->slug() }}">
                                {{ $visit->status }}
                            </span>
                        </td>
                        <td class="actions">
                            @if($visit->status === 'Belum hadir')
                                <form method="POST" action="{{ route('visits.checkin', $visit) }}">
                                    @csrf
                                    <button class="btn primary small" type="submit" data-loading-text="Check-in...">
                                        Check-in
                                    </button>
                                </form>
                            @endif
                            <a class="btn outline small" href="{{ route('visits.show', $visit) }}">Detail</a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7">
                            <div class="empty-state">
                                <div class="empty-state-icon" aria-hidden="true">&#128269;</div>
                                <h3>Tidak ada antrean yang cocok</h3>
                                <p>Ubah kata kunci pencarian, pilih poli lain, atau reset filter untuk melihat semua antrean hari ini.</p>
                                <div style="display:flex;gap:8px;flex-wrap:wrap;justify-content:center;">
                                    @if($hasFilter)
                                        <a class="btn outline" href="{{ route('queue.index') }}" data-skeleton-click="#queueTableWrap">Reset Filter</a>
                                    @endif
                                    <a class="btn primary" href="{{ route('visits.create') }}">+ Tambah ke Antrean</a>
                                </div>
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</section>

@endsection