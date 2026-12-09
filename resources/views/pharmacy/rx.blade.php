
@extends('layouts.app')

@section('content')

@php
    $isPharmacist = session('user_role') === 'apoteker';
@endphp

<div class="page-head">
    <div>
        <div class="breadcrumb">
            <a href="{{ route('dashboard') }}">Dashboard</a> &rsaquo; E-Resep
        </div>

        <h1>E-Resep</h1>

        <p>
            {{ $isPharmacist
                ? 'Terima, cek alergi, siapkan, dan serahkan resep elektronik dari dokter.'
                : 'Pantau status e-resep yang dikirim ke apotek (hanya lihat).' }}
        </p>
    </div>

    @if($isPharmacist)
        <div class="head-buttons">
            <a href="{{ route('stock.index') }}" class="btn outline">
                Kelola Stok Obat
            </a>
        </div>
    @endif
</div>

{{-- Statistik resep --}}
<div class="stats-grid" style="margin-top:0;">
    <div class="stat-card">
        <span>Menunggu</span>
        <strong id="rxWait">0</strong>
        <small>Perlu diproses</small>
    </div>

    <div class="stat-card">
        <span>Disiapkan</span>
        <strong id="rxPrep">0</strong>
        <small>Sedang diracik</small>
    </div>

    <div class="stat-card">
        <span>Siap diserahkan</span>
        <strong id="rxReady">0</strong>
        <small>Menunggu pasien</small>
    </div>

    <div class="stat-card">
        <span>Diserahkan</span>
        <strong id="rxDone">0</strong>
        <small>Selesai hari ini</small>
    </div>
</div>

{{-- Tabel E-Resep --}}
<section class="panel">

    <div class="filter-bar" style="flex-wrap:wrap;">
        <input
            type="search"
            id="rxSearch"
            placeholder="Cari pasien, nomor resep, atau nama obat..."
            style="max-width:none;flex:1;min-width:180px;"
        >

        <select id="rxFilter" style="width:175px;">
            <option value="Semua">Semua Status</option>
            <option value="Menunggu">Menunggu</option>
            <option value="Disiapkan">Disiapkan</option>
            <option value="Siap">Siap</option>
            <option value="Diserahkan">Diserahkan</option>
        </select>

        <button type="button" class="btn outline small" id="rxReset">
            Reset
        </button>
    </div>

    <div class="status-tabs" id="rxTabs"></div>

    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>No. Resep</th>
                    <th>Pasien</th>
                    <th>Dokter</th>
                    <th>Masuk</th>
                    <th>Obat</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody id="rxBody"></tbody>
        </table>
    </div>

</section>

{{-- OVERLAY DAN DETAIL DARI KIRI --}}
<div id="rxOverlay" class="rx-overlay"></div>

<aside id="rxDetail" class="rx-detail">

    <div class="rx-detail-header">
        <h2 id="detailTitle">Detail Resep</h2>

        <button type="button" class="btn outline small" id="closeDetail">
            Tutup
        </button>
    </div>

    <div id="detailContent"></div>

</aside>

<style>
    .rx-overlay {
        position: fixed;
        inset: 0;
        background: rgba(0, 0, 0, .45);
        z-index: 9998;
        display: none;
    }

    .rx-overlay.active {
        display: block;
    }

    /* Panel detail muncul dari sebelah kiri */
    .rx-detail {
        position: fixed;
        top: 0;
        left: 0;
        width: 380px;
        max-width: 90%;
        height: 100vh;
        background: #fff;
        z-index: 9999;
        padding: 22px;
        overflow-y: auto;
        box-shadow: 5px 0 20px rgba(0, 0, 0, .15);
        transform: translateX(-105%);
        transition: transform .3s ease;
    }

    .rx-detail.active {
        transform: translateX(0);
    }

    .rx-detail-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 10px;
        margin-bottom: 20px;
    }

    .rx-detail-header h2 {
        font-size: 18px;
        margin: 0;
    }

    .rx-detail-info {
        display: flex;
        justify-content: space-between;
        gap: 12px;
        padding: 10px 0;
        border-bottom: 1px solid #e1e7eb;
        font-size: 13px;
    }

    .rx-detail-info span {
        color: #617789;
    }

    .rx-detail-info strong {
        text-align: right;
    }

    .rx-medicine {
        padding: 12px 0;
        border-bottom: 1px solid #e1e7eb;
        font-size: 13px;
    }

    .rx-medicine strong {
        display: block;
        margin-bottom: 5px;
    }

    .rx-allergy {
        background: #fff0f0;
        color: #a52a2a;
        padding: 10px;
        border-radius: 7px;
        font-size: 12px;
        margin-bottom: 15px;
    }

    .rx-detail-actions {
        display: flex;
        flex-direction: column;
        gap: 8px;
        margin-top: 20px;
    }

    .rx-detail-actions button {
        width: 100%;
    }

    @media(max-width: 600px) {
        .rx-detail {
            width: 320px;
        }
    }
</style>

<script>
document.addEventListener('DOMContentLoaded', () => {

    const isPharmacist = @json($isPharmacist);

    const rxList = [
        {
            id: 'RX-0456',
            patient: 'Agus Setiawan',
            allergy: 'Sulfa',
            doctor: 'dr. Andika Pratama',
            time: '09:05',
            medicines: [
                { name: 'Cotrimoxazole 480 mg', dose: '1 tab', rule: '2x/hari', qty: 10, stock: 25 },
                { name: 'Paracetamol 500 mg', dose: '1 tab', rule: '3x/hari', qty: 10, stock: 300 }
            ],
            status: 'Menunggu'
        },
        {
            id: 'RX-0455',
            patient: 'Joko Santoso',
            allergy: '',
            doctor: 'dr. Andika Pratama',
            time: '08:40',
            medicines: [
                { name: 'Paracetamol 500 mg', dose: '1 tab', rule: '3x/hari', qty: 10, stock: 300 },
                { name: 'Antasida DOEN', dose: '1 tab', rule: '3x/hari', qty: 15, stock: 100 }
            ],
            status: 'Siap'
        },
        {
            id: 'RX-0454',
            patient: 'Lina Marlina',
            allergy: '',
            doctor: 'dr. Andika Pratama',
            time: '08:30',
            medicines: [
                { name: 'Amlodipine 5 mg', dose: '1 tab', rule: '1x/hari', qty: 30, stock: 50 }
            ],
            status: 'Disiapkan'
        },
        {
            id: 'RX-0453',
            patient: 'Hendra Wijaya',
            allergy: '',
            doctor: 'drg. Bima Aditya',
            time: '09:20',
            medicines: [
                { name: 'Paracetamol 500 mg', dose: '1 tab', rule: '3x/hari', qty: 10, stock: 300 },
                { name: 'Amoxicillin 500 mg', dose: '1 tab', rule: '3x/hari', qty: 15, stock: 40 }
            ],
            status: 'Menunggu'
        },
        {
            id: 'RX-0452',
            patient: 'Rizky Pratama',
            allergy: '',
            doctor: 'dr. Andika Pratama',
            time: '08:10',
            medicines: [
                { name: 'Paracetamol 500 mg', dose: '1 tab', rule: '3x/hari', qty: 10, stock: 300 },
                { name: 'Cetirizine 10 mg', dose: '1 tab', rule: '1x/hari', qty: 5, stock: 80 }
            ],
            status: 'Diserahkan'
        }
    ];

    const body = document.getElementById('rxBody');
    const search = document.getElementById('rxSearch');
    const filter = document.getElementById('rxFilter');
    const detail = document.getElementById('rxDetail');
    const overlay = document.getElementById('rxOverlay');

    function badgeClass(status) {
        if (status === 'Diserahkan' || status === 'Siap') {
            return 'status-selesai';
        }

        if (status === 'Disiapkan') {
            return 'status-diperiksa';
        }

        return 'status-menunggu-ttv';
    }

    function updateStats() {
        document.getElementById('rxWait').textContent =
            rxList.filter(r => r.status === 'Menunggu').length;

        document.getElementById('rxPrep').textContent =
            rxList.filter(r => r.status === 'Disiapkan').length;

        document.getElementById('rxReady').textContent =
            rxList.filter(r => r.status === 'Siap').length;

        document.getElementById('rxDone').textContent =
            rxList.filter(r => r.status === 'Diserahkan').length;
    }

    function render() {
        updateStats();

        const q = search.value.trim().toLowerCase();
        const st = filter.value;

        const filtered = rxList.filter(r => {
            const medicineNames = r.medicines.map(m => m.name).join(' ');

            return (
                (!q || (r.id + r.patient + medicineNames).toLowerCase().includes(q)) &&
                (st === 'Semua' || r.status === st)
            );
        });

        if (!filtered.length) {
            body.innerHTML = `
                <tr>
                    <td colspan="7">
                        <div class="empty-state" style="padding:20px;">
                            <h3>Tidak ada resep</h3>
                            <p>Ubah kata kunci atau reset filter.</p>
                        </div>
                    </td>
                </tr>
            `;
            return;
        }

        body.innerHTML = filtered.map(r => {
            let action = `
                <button type="button" class="btn outline small"
                    onclick="showRxDetail('${r.id}')">
                    Detail
                </button>
            `;

            return `
                <tr>
                    <td><b>${r.id}</b></td>
                    <td>
                        <b>${r.patient}</b>
                        ${r.allergy ? `<br><em class="allergy">⚠ Alergi ${r.allergy}</em>` : ''}
                    </td>
                    <td>${r.doctor}</td>
                    <td>${r.time}</td>
                    <td>${r.medicines.length}</td>
                    <td>
                        <span class="status ${badgeClass(r.status)}">
                            ${r.status}
                        </span>
                    </td>
                    <td>${action}</td>
                </tr>
            `;
        }).join('');
    }

    // Membuka detail resep dari sebelah kiri
    window.showRxDetail = function(id) {
        const r = rxList.find(x => x.id === id);

        if (!r) return;

        document.getElementById('detailTitle').textContent =
            `${r.id} · ${r.patient}`;

        const allergyHTML = r.allergy
            ? `<div class="rx-allergy">⚠ Bertentangan dengan alergi ${r.allergy}</div>`
            : '';

        const medicineHTML = r.medicines.map(m => `
            <div class="rx-medicine">
                <strong>${m.name}</strong>
                <div class="rx-detail-info">
                    <span>Dosis</span>
                    <b>${m.dose}</b>
                </div>
                <div class="rx-detail-info">
                    <span>Aturan</span>
                    <b>${m.rule}</b>
                </div>
                <div class="rx-detail-info">
                    <span>Jumlah</span>
                    <b>${m.qty}</b>
                </div>
                <div class="rx-detail-info">
                    <span>Stok</span>
                    <b>${m.stock > 0 ? 'Cukup (' + m.stock + ')' : 'Habis'}</b>
                </div>
            </div>
        `).join('');

        let actionHTML = '';

        if (isPharmacist) {
            if (r.status === 'Menunggu') {
                actionHTML = `
                    <button class="btn primary" onclick="nextRx('${r.id}', 'Disiapkan')">
                        Mulai Siapkan Resep
                    </button>
                `;
            } else if (r.status === 'Disiapkan') {
                actionHTML = `
                    <button class="btn primary" onclick="nextRx('${r.id}', 'Siap')">
                        Tandai Siap Diserahkan
                    </button>
                `;
            } else if (r.status === 'Siap') {
                actionHTML = `
                    <button class="btn primary" onclick="nextRx('${r.id}', 'Diserahkan')">
                        Serahkan Obat
                    </button>
                `;
            }
        }

        document.getElementById('detailContent').innerHTML = `
            <span class="status ${badgeClass(r.status)}">${r.status}</span>

            ${allergyHTML}

            <div style="margin-top:18px;">
                <div class="rx-detail-info">
                    <span>Dokter</span>
                    <strong>${r.doctor}</strong>
                </div>

                <div class="rx-detail-info">
                    <span>Masuk</span>
                    <strong>${r.time}</strong>
                </div>
            </div>

            <h3 style="font-size:14px;margin:22px 0 10px;">
                Daftar Obat
            </h3>

            ${medicineHTML}

            <div class="rx-detail-actions">
                ${actionHTML}
            </div>
        `;

        detail.classList.add('active');
        overlay.classList.add('active');
    };

    function closeDetail() {
        detail.classList.remove('active');
        overlay.classList.remove('active');
    }

    document.getElementById('closeDetail').addEventListener('click', closeDetail);
    overlay.addEventListener('click', closeDetail);

    // Mengubah status resep
    window.nextRx = function(id, nextStatus) {
        const r = rxList.find(x => x.id === id);

        if (!r) return;

        r.status = nextStatus;

        render();
        closeDetail();

        if (window.ClinicUX) {
            window.ClinicUX.showToast(
                `Status ${r.id} berhasil diubah menjadi ${nextStatus}.`,
                'success'
            );
        }
    };

    search.addEventListener('input', render);
    filter.addEventListener('change', render);

    document.getElementById('rxReset').addEventListener('click', () => {
        search.value = '';
        filter.value = 'Semua';
        render();
    });

    document.addEventListener('keydown', e => {
        if (e.key === 'Escape') closeDetail();
    });

    render();

});
</script>

@endsection
