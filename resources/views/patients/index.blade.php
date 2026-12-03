@extends('layouts.app')
@section('content')
<div class="page-head"><div><div class="breadcrumb"><a href="{{ route('dashboard') }}">Dashboard</a> › Data Pasien</div><h1>Data Pasien</h1><p>Kelola dan cari data pasien terdaftar.</p></div><a class="btn primary" href="{{ route('patients.create') }}">+ Pasien Baru</a></div>
<form class="filter-bar" method="GET"><input name="q" value="{{ $q }}" placeholder="Cari nama, NIK, atau No. RM..."><button class="btn outline" type="submit">Cari</button></form>
<section class="panel"><div class="table-wrap"><table><thead><tr><th>No. RM</th><th>Pasien</th><th>NIK</th><th>Usia</th><th>Jenis kelamin</th><th>Alergi</th><th>Aksi</th></tr></thead><tbody>@forelse($patients as $p)<tr><td><b>{{ $p->medical_record_number }}</b></td><td>{{ $p->name }}</td><td>{{ $p->nik }}</td><td>{{ $p->age }} th</td><td>{{ $p->gender }}</td><td>{{ $p->drug_allergy ?: '-' }}</td><td><a class="btn outline small" href="{{ route('visits.create',['patient'=>$p->id]) }}">Daftar Kunjungan</a></td></tr>@empty<tr><td colspan="7" class="empty">Data pasien tidak ditemukan.</td></tr>@endforelse</tbody></table></div>{{ $patients->links() }}</section>
@endsection
