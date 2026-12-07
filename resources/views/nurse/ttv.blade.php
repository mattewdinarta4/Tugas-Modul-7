@extends('layouts.app')

@section('content')
<div class="page-head">
    <div>
        <div class="breadcrumb"><a href="{{ route('dashboard') }}">Dashboard</a> &rsaquo; Input Tanda Vital</div>
        <h1>Input Tanda Vital (TTV)</h1>
        <p>Catat tekanan darah, nadi, suhu, dan BB/TB sebelum pasien masuk ke ruang dokter.</p>
    </div>
    <div class="head-buttons">
        <button type="button" class="btn outline" id="ttvRefreshBtn">&#8635; Segarkan</button>
    </div>
</div>

<div class="stats-grid" style="margin-top:0;">
    <div class="stat-card">
        <span>Menunggu TTV</span>
        <strong id="ttvStatWait">3</strong>
        <small>Perlu diukur</small>
    </div>
    <div class="stat-card">
        <span>TTV selesai</span>
        <strong id="ttvStatDone">2</strong>
        <small>Siap ke dokter</small>
    </div>
</div>

<div class="two-column" style="grid-template-columns: minmax(0, 1.25fr) minmax(320px, 1fr);">
    <section class="panel">
        <div class="panel-head">
            <h2>Menunggu Pemeriksaan Awal</h2>
        </div>
        <div id="ttvTableWrap" class="table-wrap">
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
                <tbody id="ttvTableBody"></tbody>
            </table>
        </div>
    </section>

    <section class="panel">
        <div class="panel-head">
            <h2>Form Input TTV</h2>
        </div>
        <form id="ttvForm" data-validate="true" style="display:flex;flex-direction:column;gap:12px;">
            <div class="field">
                <label for="ttvPatient">Pasien</label>
                <select id="ttvPatient" required></select>
            </div>
            <div class="form-grid" style="gap:10px;">
                <div class="field">
                    <label for="ttvTd">Tekanan Darah (mmHg)</label>
                    <input type="text" id="ttvTd" placeholder="120/80" required>
                </div>
                <div class="field">
                    <label for="ttvNadi">Nadi (/menit)</label>
                    <input type="number" id="ttvNadi" min="30" max="200" placeholder="78" required>
                </div>
            </div>
            <div class="form-grid" style="gap:10px;">
                <div class="field">
                    <label for="ttvSuhu">Suhu (°C)</label>
                    <input type="number" step="0.1" id="ttvSuhu" min="34" max="42" placeholder="36.8" required>
                </div>
                <div class="field">
                    <label for="ttvBb">Berat / Tinggi</label>
                    <input type="text" id="ttvBb" placeholder="65 kg / 170 cm" required>
                </div>
            </div>
            <button type="submit" class="btn primary full" id="ttvSaveBtn" data-loading-text="Menyimpan TTV...">
                Simpan TTV &amp; Siap Diperiksa
            </button>
        </form>
    </section>
</div>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const queue = [
        { id: 'A-003', name: 'Budi Santoso', poli: 'Gigi', allergy: '', status: 'Menunggu TTV', td: '', nadi: '', suhu: '', bb: '' },
        { id: 'A-004', name: 'Dewi Lestari', poli: 'Anak', allergy: 'Amoxicillin', status: 'Menunggu TTV', td: '', nadi: '', suhu: '', bb: '' },
        { id: 'A-005', name: 'Agus Setiawan', poli: 'Umum', allergy: 'Sulfa', status: 'Menunggu TTV', td: '', nadi: '', suhu: '', bb: '' },
        { id: 'A-002', name: 'Siti Nurhaliza', poli: 'Umum', allergy: 'Penisilin', status: 'Siap diperiksa', td: '118/76', nadi: '82', suhu: '37.4', bb: '58 kg / 160 cm' },
        { id: 'A-006', name: 'Maya Putri', poli: 'Umum', allergy: '', status: 'Siap diperiksa', td: '110/70', nadi: '76', suhu: '36.6', bb: '52 kg / 158 cm' }
    ];

    const body = document.getElementById('ttvTableBody');
    const select = document.getElementById('ttvPatient');

    function render() {
        document.getElementById('ttvStatWait').textContent = queue.filter(q => q.status === 'Menunggu TTV').length;
        document.getElementById('ttvStatDone').textContent = queue.filter(q => q.status === 'Siap diperiksa').length;

        select.innerHTML = '<option value="">Pilih pasien...</option>' + queue.map(q =>
            `<option value="${q.id}">${q.id} — ${q.name} (${q.status})</option>`
        ).join('');

        body.innerHTML = queue.map(q => {
            const al = q.allergy ? `<em class="allergy">&#9888; ${q.allergy}</em>` : '';
            const badge = q.status === 'Siap diperiksa' ? 'status-siap-diperiksa' : 'status-menunggu-ttv';
            return `<tr>
                <td><b>${q.id}</b></td>
                <td><b>${q.name}</b> ${al}</td>
                <td>${q.poli}</td>
                <td><span class="status ${badge}">${q.status}</span></td>
                <td><button type="button" class="btn primary small" onclick="pickTtv('${q.id}')">${q.status === 'Siap diperiksa' ? 'Ubah TTV' : 'Input TTV'}</button></td>
            </tr>`;
        }).join('');
    }

    window.pickTtv = function (id) {
        const q = queue.find(x => x.id === id);
        if (!q) return;
        select.value = q.id;
        document.getElementById('ttvTd').value = q.td;
        document.getElementById('ttvNadi').value = q.nadi;
        document.getElementById('ttvSuhu').value = q.suhu;
        document.getElementById('ttvBb').value = q.bb;
        document.getElementById('ttvTd').focus();
    };

    document.getElementById('ttvForm').addEventListener('submit', (e) => {
        e.preventDefault();
        const q = queue.find(x => x.id === select.value);
        if (!q) return;
        q.td = document.getElementById('ttvTd').value.trim();
        q.nadi = document.getElementById('ttvNadi').value.trim();
        q.suhu = document.getElementById('ttvSuhu').value.trim();
        q.bb = document.getElementById('ttvBb').value.trim();
        q.status = 'Siap diperiksa';
        render();
        e.target.reset();
        if (window.ClinicUX) window.ClinicUX.showToast(`TTV ${q.name} tersimpan. Pasien siap diperiksa dokter.`, 'success');
    });

    document.getElementById('ttvRefreshBtn').addEventListener('click', () => {
        if (window.ClinicUX) window.ClinicUX.showToast('Daftar TTV diperbarui.', 'info');
    });

    render();
});
</script>
@endsection