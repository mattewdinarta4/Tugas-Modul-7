@extends('layouts.app')

@section('content')
<div class="page-head">
    <div>
        <div class="breadcrumb"><a href="{{ route('dashboard') }}">Dashboard</a> &rsaquo; Data Pasien</div>
        <h1>Data Pasien</h1>
        <p>Kelola dan cari data pasien terdaftar.</p>
    </div>
    <a class="btn primary" href="{{ route('patients.create') }}">+ Pasien Baru</a>
</div>

<form class="filter-bar" method="GET" action="{{ route('patients.index') }}" data-skeleton-target="#patientTableWrap">
    <input type="search" name="q" value="{{ $q }}" placeholder="Cari nama, NIK, atau No. RM...">
    <button class="btn outline" type="submit">Cari</button>
    @if($q)
        <a class="btn outline" href="{{ route('patients.index') }}" data-skeleton-click="#patientTableWrap">Reset</a>
    @endif
</form>

<section class="panel">
    <div id="patientTableWrap" class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>No. RM</th>
                    <th>Pasien</th>
                    <th>NIK</th>
                    <th>Usia</th>
                    <th>Jenis kelamin</th>
                    <th>Alergi</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($patients as $p)
                    <tr>
                        <td><b>{{ $p->medical_record_number }}</b></td>
                        <td><b>{{ $p->name }}</b></td>
                        <td>{{ $p->nik }}</td>
                        <td>{{ $p->age }} th</td>
                        <td>{{ $p->gender }}</td>
                        <td>
                            @if($p->drug_allergy)
                                <span class="allergy">&#9888; {{ $p->drug_allergy }}</span>
                            @else
                                -
                            @endif
                        </td>
                        <td>
                            <a class="btn outline small" href="{{ route('visits.create', ['patient' => $p->id]) }}">
                                Daftar Kunjungan
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7">
                            <div class="empty-state">
                                <div class="empty-state-icon" aria-hidden="true">&#128269;</div>
                                <h3>Pasien tidak ditemukan</h3>
                                <p>
                                    @if($q)
                                        Tidak ada pasien yang cocok dengan kata kunci <strong>"{{ $q }}"</strong>.
                                    @else
                                        Belum ada data pasien yang terdaftar di sistem.
                                    @endif
                                </p>
                                <div style="display:flex;gap:8px;flex-wrap:wrap;justify-content:center;">
                                    @if($q)
                                        <a class="btn outline" href="{{ route('patients.index') }}" data-skeleton-click="#patientTableWrap">Reset Pencarian</a>
                                    @endif
                                    <a class="btn primary" href="{{ route('patients.create') }}">+ Pasien Baru</a>
                                </div>
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div style="margin-top:14px;">
        {{ $patients->links() }}
    </div>
</section>
@endsection