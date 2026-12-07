@extends('layouts.app')

@section('content')
<div class="page-head">
    <div>
        <div class="breadcrumb"><a href="{{ route('dashboard') }}">Dashboard</a> &rsaquo; Stok Obat</div>
        <h1>Stok Obat</h1>
        <p>Pantau ketersediaan obat farmasi dan perbarui stok saat barang masuk.</p>
    </div>
    <div class="head-buttons">
        <a href="{{ route('rx.index') }}" class="btn outline">Lihat E-Resep</a>
    </div>
</div>

<div class="two-column" style="grid-template-columns: minmax(0, 1.4fr) minmax(300px, 1fr);">
    <section class="panel">
        <div class="filter-bar" style="flex-wrap:wrap;">
            <input type="search" id="stockSearch" placeholder="Cari nama obat..." style="max-width:none;flex:1;min-width:160px;">
            <select id="stockFilter" style="width:160px;">
                <option value="Semua">Semua Status</option>
                <option value="Menipis">Menipis</option>
                <option value="Aman">Aman</option>
            </select>
        </div>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Nama Obat</th>
                        <th>Stok</th>
                        <th>Minimum</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody id="stockBody"></tbody>
            </table>
        </div>
    </section>

    <section class="panel">
        <div class="panel-head">
            <h2>Tambah Stok Obat</h2>
        </div>
        <form id="stockForm" data-validate="true" style="display:flex;flex-direction:column;gap:12px;">
            <div class="field">
                <label for="stockSelect">Pilih Obat</label>
                <select id="stockSelect" required></select>
            </div>
            <div class="field">
                <label for="stockQty">Jumlah Tambah</label>
                <input type="number" id="stockQty" min="1" max="1000" placeholder="Mis. 50" required>
            </div>
            <button type="submit" class="btn primary full" data-loading-text="Memperbarui Stok...">
                + Tambah Stok
            </button>
        </form>
    </section>
</div>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const items = [
        { id: 1, name: 'Paracetamol 500 mg', stock: 300, min: 100 },
        { id: 2, name: 'Amoxicillin 500 mg', stock: 8, min: 40 },
        { id: 3, name: 'Ambroxol 30 mg', stock: 10, min: 50 },
        { id: 4, name: 'Cetirizine 10 mg', stock: 120, min: 40 },
        { id: 5, name: 'Amlodipine 5 mg', stock: 90, min: 40 },
        { id: 6, name: 'Antasida DOEN', stock: 200, min: 60 },
        { id: 7, name: 'Cotrimoxazole 480 mg', stock: 25, min: 20 }
    ];

    const body = document.getElementById('stockBody');
    const select = document.getElementById('stockSelect');
    const search = document.getElementById('stockSearch');
    const filter = document.getElementById('stockFilter');

    function render() {
        const q = search.value.trim().toLowerCase();
        const st = filter.value;

        select.innerHTML = items.map(i => `<option value="${i.id}">${i.name} (sisa ${i.stock})</option>`).join('');

        const filtered = items.filter(i => {
            const status = i.stock <= i.min ? 'Menipis' : 'Aman';
            return (!q || i.name.toLowerCase().includes(q)) && (st === 'Semua' || status === st);
        });

        body.innerHTML = filtered.map(i => {
            const isLow = i.stock <= i.min;
            const badge = isLow
                ? '<span class="status status-batal">Menipis</span>'
                : '<span class="status status-selesai">Aman</span>';
            return `<tr><td><b>${i.name}</b></td><td>${i.stock}</td><td>${i.min}</td><td>${badge}</td></tr>`;
        }).join('');
    }

    document.getElementById('stockForm').addEventListener('submit', (e) => {
        e.preventDefault();
        const item = items.find(i => i.id === Number(select.value));
        const qty = Number(document.getElementById('stockQty').value);
        if (!item || qty <= 0) return;
        item.stock += qty;
        render();
        e.target.reset();
        if (window.ClinicUX) window.ClinicUX.showToast(`Stok ${item.name} bertambah +${qty} (total ${item.stock}).`, 'success');
    });

    search.addEventListener('input', render);
    filter.addEventListener('change', render);
    render();
});
</script>
@endsection