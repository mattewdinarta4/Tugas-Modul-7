@extends('layouts.app')

@section('content')
@php
    $role = session('user_role', 'resepsionis');
    $todayLabel = now()->translatedFormat('d M Y');

    $totalVisits = \App\Models\Visit::whereDate('visit_date', today())->count();
    $doneVisits = \App\Models\Visit::whereDate('visit_date', today())->where('status', 'Selesai')->count();
    $absentVisits = \App\Models\Visit::whereDate('visit_date', today())->where('status', 'Belum hadir')->count();
    $totalPatients = \App\Models\Patient::count();
@endphp

<div class="page-head">
    <div>
        <div class="breadcrumb"><a href="{{ route('dashboard') }}">Dashboard</a> &rsaquo; Laporan Harian</div>
        <h1>Laporan Harian</h1>
        <p>{{ $todayLabel }} &middot; {{ $role === 'apoteker' ? 'Ringkasan farmasi dan pemakaian obat hari ini.' : 'Ringkasan aktivitas kunjungan klinik hari ini.' }}</p>
    </div>
    <div class="head-buttons">
        <button type="button" class="btn outline" onclick="window.print()">Cetak</button>
        <button type="button" class="btn primary" id="copyReportBtn">Salin Ringkasan</button>
    </div>
</div>

@if($role === 'apoteker')
    <div class="stats-grid" style="margin-top:0;">
        <div class="stat-card">
            <span>Resep masuk</span>
            <strong>5</strong>
            <small>Hari ini</small>
        </div>
        <div class="stat-card">
            <span>Diserahkan</span>
            <strong>1</strong>
            <small>Selesai</small>
        </div>
        <div class="stat-card">
            <span>Dikembalikan</span>
            <strong>0</strong>
            <small>Ke dokter</small>
        </div>
        <div class="stat-card">
            <span>Stok menipis</span>
            <strong>2</strong>
            <small>Perlu dipesan</small>
        </div>
    </div>

    <div class="two-column" style="grid-template-columns: minmax(0, 1.35fr) minmax(280px, 1fr);">
        <section class="panel">
            <div class="panel-head">
                <h2>Pemakaian Obat Hari Ini</h2>
            </div>
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>Obat</th>
                            <th>Jumlah Keluar</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td><b>Paracetamol 500 mg</b></td>
                            <td>10 tab</td>
                        </tr>
                        <tr>
                            <td><b>Cetirizine 10 mg</b></td>
                            <td>5 tab</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </section>

        <section class="panel">
            <div class="panel-head">
                <h2>Stok Menipis</h2>
                <a href="{{ route('stock.index') }}">Kelola stok &rarr;</a>
            </div>
            <div class="table-wrap">
                <table>
                    <tbody>
                        <tr>
                            <td><b>Amoxicillin 500 mg</b><small>Minimum 40</small></td>
                            <td><span class="status status-batal">8 tersisa</span></td>
                        </tr>
                        <tr>
                            <td><b>Ambroxol 30 mg</b><small>Minimum 50</small></td>
                            <td><span class="status status-batal">10 tersisa</span></td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </section>
    </div>
@else
    <div class="stats-grid" style="margin-top:0;">
        <div class="stat-card">
            <span>Total kunjungan</span>
            <strong>{{ $totalVisits }}</strong>
            <small>Semua poli hari ini</small>
        </div>
        <div class="stat-card">
            <span>Selesai</span>
            <strong>{{ $doneVisits }}</strong>
            <small>Pemeriksaan tuntas</small>
        </div>
        <div class="stat-card">
            <span>Belum hadir</span>
            <strong>{{ $absentVisits }}</strong>
            <small>Belum check-in</small>
        </div>
        <div class="stat-card">
            <span>Data pasien</span>
            <strong>{{ $totalPatients }}</strong>
            <small>Terdaftar di sistem</small>
        </div>
    </div>

    <section class="panel">
        <div class="panel-head">
            <h2>Catatan</h2>
        </div>
        <p class="muted">Halaman ini sudah terhubung ke database. Laporan dapat dicetak langsung atau dikembangkan ke ekspor PDF/Excel pada tahap berikutnya.</p>
    </section>
@endif

<script>
document.addEventListener('DOMContentLoaded', () => {
    const isPharmacist = @json($role === 'apoteker');
    const summaryText = isPharmacist
        ? [
            'Laporan Farmasi ({{ $todayLabel }})',
            'Resep masuk: 5',
            'Diserahkan: 1',
            'Dikembalikan: 0',
            'Pemakaian obat: Paracetamol 500 mg (10), Cetirizine 10 mg (5)',
            'Stok menipis: Amoxicillin 500 mg (8), Ambroxol 30 mg (10)'
        ].join('\n')
        : [
            'Laporan Kunjungan ({{ $todayLabel }})',
            'Total kunjungan: {{ $totalVisits }}',
            'Selesai: {{ $doneVisits }}',
            'Belum hadir: {{ $absentVisits }}',
            'Total data pasien: {{ $totalPatients }}'
        ].join('\n');

    document.getElementById('copyReportBtn').addEventListener('click', async () => {
        try {
            await navigator.clipboard.writeText(summaryText);
            if (window.ClinicUX) window.ClinicUX.showToast('Ringkasan laporan berhasil disalin.', 'success');
        } catch (err) {
            if (window.ClinicUX) window.ClinicUX.showToast('Gagal menyalin otomatis. Gunakan tombol Cetak.', 'error');
        }
    });
});
</script>
@endsection