@extends('layouts.app')

@section('content')
@php $isPharmacist = session('user_role') === 'apoteker'; @endphp

<div class="page-head">
    <div>
        <div class="breadcrumb"><a href="{{ route('dashboard') }}">Dashboard</a> &rsaquo; E-Resep</div>
        <h1>E-Resep</h1>
        <p>{{ $isPharmacist ? 'Terima, cek alergi, siapkan, dan serahkan resep elektronik dari dokter.' : 'Pantau status e-resep yang dikirim ke apotek (hanya lihat).' }}</p>
    </div>
    @if($isPharmacist)
        <div class="head-buttons">
            <a href="{{ route('stock.index') }}" class="btn outline">Kelola Stok Obat</a>
        </div>
    @endif
</div>

<div class="stats-grid" style="margin-top:0;">
    <div class="stat-card"><span>Menunggu</span><strong id="rxWait">2</strong><small>Perlu diproses</small></div>
    <div class="stat-card"><span>Disiapkan</span><strong id="rxPrep">1</strong><small>Sedang diracik</small></div>
    <div class="stat-card"><span>Siap diserahkan</span><strong id="rxReady">1</strong><small>Menunggu pasien</small></div>
    <div class="stat-card"><span>Diserahkan</span><strong id="rxDone">1</strong><small>Selesai hari ini</small></div>
</div>

<section class="panel">
    <div class="filter-bar" style="flex-wrap:wrap;">
        <input type="search" id="rxSearch" placeholder="Cari pasien, nomor resep, atau nama obat..." style="max-width:none;flex:1;min-width:180px;">
        <select id="rxFilter" style="width:175px;">
            <option value="Semua">Semua Status</option>
            <option value="Menunggu">Menunggu</option>
            <option value="Disiapkan">Disiapkan</option>
            <option value="Siap">Siap</option>
            <option value="Diserahkan">Diserahkan</option>
        </select>
        <button type="button" class="btn outline small" id="rxReset">Reset</button>
    </div>

    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>No. Resep</th>
                    <th>Pasien</th>
                    <th>Dokter</th>
                    <th>Daftar Obat</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody id="rxBody"></tbody>
        </table>
    </div>
</section>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const isPharmacist = @json($isPharmacist);
    const rxList = [
        { id: 'RX-0456', patient: 'Agus Setiawan', allergy: 'Sulfa', doc: 'dr. Andika Pratama', meds: 'Cotrimoxazole 480 mg (10), Paracetamol 500 mg (10)', status: 'Menunggu' },
        { id: 'RX-0455', patient: 'Joko Santoso', allergy: '', doc: 'dr. Andika Pratama', meds: 'Paracetamol 500 mg (10), Antasida DOEN (15)', status: 'Siap' },
        { id: 'RX-0454', patient: 'Lina Marlina', allergy: '', doc: 'dr. Andika Pratama', meds: 'Amlodipine 5 mg (30)', status: 'Disiapkan' },
        { id: 'RX-0453', patient: 'Hendra Wijaya', allergy: '', doc: 'drg. Bima Aditya', meds: 'Paracetamol 500 mg (10), Amoxicillin 500 mg (15)', status: 'Menunggu' },
        { id: 'RX-0452', patient: 'Rizky Pratama', allergy: '', doc: 'dr. Andika Pratama', meds: 'Paracetamol 500 mg (10), Cetirizine 10 mg (5)', status: 'Diserahkan' }
    ];

    const body = document.getElementById('rxBody');
    const search = document.getElementById('rxSearch');
    const filter = document.getElementById('rxFilter');

    function badgeClass(st) {
        if (st === 'Diserahkan' || st === 'Siap') return 'status-selesai';
        if (st === 'Disiapkan') return 'status-diperiksa';
        return 'status-menunggu-ttv';
    }

    function render() {
        document.getElementById('rxWait').textContent = rxList.filter(r => r.status === 'Menunggu').length;
        document.getElementById('rxPrep').textContent = rxList.filter(r => r.status === 'Disiapkan').length;
        document.getElementById('rxReady').textContent = rxList.filter(r => r.status === 'Siap').length;
        document.getElementById('rxDone').textContent = rxList.filter(r => r.status === 'Diserahkan').length;

        const q = search.value.trim().toLowerCase();
        const st = filter.value;
        const filtered = rxList.filter(r =>
            (!q || (r.id + r.patient + r.meds).toLowerCase().includes(q)) &&
            (st === 'Semua' || r.status === st)
        );

        if (!filtered.length) {
            body.innerHTML = `<tr><td colspan="6"><div class="empty-state" style="padding:20px;"><h3>Tidak ada resep</h3><p>Ubah kata kunci atau reset filter.</p></div></td></tr>`;
            return;
        }

        body.innerHTML = filtered.map(r => {
            const al = r.allergy ? `<em class="allergy">&#9888; Alergi ${r.allergy}</em>` : '';
            let action = '<span style="color:#617789;font-size:12px;">Hanya lihat</span>';
            if (isPharmacist) {
                if (r.status === 'Menunggu') action = `<button type="button" class="btn primary small" onclick="nextRx('${r.id}','Disiapkan')">Proses</button>`;
                else if (r.status === 'Disiapkan') action = `<button type="button" class="btn primary small" onclick="nextRx('${r.id}','Siap')">Tandai Siap</button>`;
                else if (r.status === 'Siap') action = `<button type="button" class="btn primary small" onclick="nextRx('${r.id}','Diserahkan')">Serahkan</button>`;
                else action = '<span style="color:#166a55;font-size:12px;font-weight:600;">&#10003; Selesai</span>';
            }
            return `<tr>
                <td><b>${r.id}</b></td>
                <td><b>${r.patient}</b> ${al}</td>
                <td>${r.doc}</td>
                <td><small style="margin:0;">${r.meds}</small></td>
                <td><span class="status ${badgeClass(r.status)}">${r.status}</span></td>
                <td>${action}</td>
            </tr>`;
        }).join('');
    }

    window.nextRx = function (id, nextStatus) {
        const r = rxList.find(x => x.id === id);
        if (!r) return;
        r.status = nextStatus;
        render();
        if (window.ClinicUX) window.ClinicUX.showToast(`Status ${r.id} (${r.patient}) diubah menjadi ${nextStatus}.`, 'success');
    };

    search.addEventListener('input', render);
    filter.addEventListener('change', render);
    document.getElementById('rxReset').addEventListener('click', () => {
        search.value = '';
        filter.value = 'Semua';
        render();
    });

    render();
});
</script>
@endsection