
@extends('layouts.app')

@section('content')

<div class="page-head">
    <div>
        <div class="breadcrumb">
            <a href="{{ route('dashboard') }}">Dashboard</a>
            &rsaquo; Riwayat Medis
        </div>

        <h1>Riwayat Medis</h1>
        <p>Riwayat kunjungan, hasil pemeriksaan, diagnosis, dan resep pasien.</p>
    </div>

    <div class="head-buttons">
        <a href="{{ route('patients.index') }}" class="btn outline">
            Data Pasien
        </a>

        <button type="button" class="btn outline" onclick="window.print()">
            Cetak
        </button>
    </div>
</div>

<!-- FILTER DAN PENCARIAN -->
<section class="panel" style="margin-bottom:18px;">
    <div class="filter-bar" style="flex-wrap:wrap;">

        <select id="histPatientFilter" style="width:220px;">
            <option value="">Semua pasien</option>
            <option value="Siti Nurhaliza">Siti Nurhaliza</option>
            <option value="Rizky Pratama">Rizky Pratama</option>
            <option value="Agus Setiawan">Agus Setiawan</option>
            <option value="Lina Marlina">Lina Marlina</option>
        </select>

        <input
            type="search"
            id="histSearch"
            placeholder="Cari diagnosis atau nama obat..."
            style="max-width:none;flex:1;min-width:180px;"
        >

        <button type="button" class="btn outline small" id="histReset">
            Reset
        </button>

    </div>
</section>

<!-- DAFTAR KUNJUNGAN DAN DETAIL -->
<div class="two-column" style="grid-template-columns:minmax(280px,1fr) minmax(0,1.45fr);">

    <!-- BAGIAN KIRI: DAFTAR KUNJUNGAN -->
    <section class="panel">

        <div class="panel-head">
            <h2>Daftar Kunjungan</h2>
        </div>

        <div
            id="histList"
            style="display:flex;flex-direction:column;gap:10px;"
        ></div>

    </section>


    <!-- BAGIAN KANAN: DETAIL REKAM MEDIS -->
    <section class="panel">

        <div class="panel-head">
            <h2>Detail Rekam Medis</h2>
        </div>

        <div id="histDetail">
            <p style="color:#617789;font-size:13px;">
                Pilih kunjungan di sebelah kiri untuk melihat detail rekam medis.
            </p>
        </div>

    </section>

</div>


<script>
document.addEventListener('DOMContentLoaded', () => {

    // DATA RIWAYAT KUNJUNGAN PASIEN
    const records = [

        {
            kj: 'KJ-000433',
            name: 'Lina Marlina',
            date: '26 Okt 2026',
            doc: 'dr. Andika Pratama',
            poli: 'Umum',
            allergy: '',
            dx: 'Hipertensi esensial (I10)',
            complaint: 'Kontrol rutin, pusing ringan',
            physical: 'TD 130/85, jantung dan paru normal',
            action: 'Edukasi diet rendah garam',
            ttv: '130/85 · Nadi 74 · 36.7°C',
            rx: 'Amlodipine 5 mg (1x1, 30 tab)'
        },

        {
            kj: 'KJ-000412',
            name: 'Rizky Pratama',
            date: '12 Okt 2026',
            doc: 'dr. Andika Pratama',
            poli: 'Umum',
            allergy: '',
            dx: 'Faringitis akut (J02.9)',
            complaint: 'Nyeri menelan 3 hari, demam ringan',
            physical: 'Faring hiperemis, tonsil T1-T1',
            action: 'Edukasi, istirahat cukup',
            ttv: '120/80 · Nadi 78 · 36.8°C',
            rx: 'Paracetamol 500 mg (3x1, 10 tab), Cetirizine 10 mg (1x1, 5 tab)'
        },

        {
            kj: 'KJ-000395',
            name: 'Agus Setiawan',
            date: '28 Agu 2026',
            doc: 'dr. Andika Pratama',
            poli: 'Umum',
            allergy: 'Sulfa',
            dx: 'Hipertensi esensial (I10)',
            complaint: 'Pusing dan tengkuk berat',
            physical: 'TD 160/100',
            action: 'Edukasi, kontrol 2 minggu',
            ttv: '160/100 · Nadi 84 · 36.6°C',
            rx: 'Amlodipine 5 mg (1x1, 30 tab)'
        },

        {
            kj: 'KJ-000380',
            name: 'Siti Nurhaliza',
            date: '28 Agu 2026',
            doc: 'dr. Andika Pratama',
            poli: 'Umum',
            allergy: 'Penisilin',
            dx: 'ISPA (J06.9)',
            complaint: 'Batuk pilek 3 hari',
            physical: 'Faring sedikit hiperemis',
            action: 'Edukasi, banyak minum',
            ttv: '116/76 · Nadi 80 · 37.0°C',
            rx: 'Ambroxol 30 mg (3x1, 10 tab)'
        }

    ];


    // MENYIMPAN KUNJUNGAN YANG DIPILIH
    let selectedKj = records[0].kj;

    const listEl = document.getElementById('histList');
    const detailEl = document.getElementById('histDetail');

    const patFilter = document.getElementById('histPatientFilter');
    const searchEl = document.getElementById('histSearch');


    // FUNGSI MENAMPILKAN DAFTAR DAN DETAIL
    function render() {

        const p = patFilter.value;
        const q = searchEl.value.trim().toLowerCase();

        const filtered = records.filter(r =>

            (!p || r.name === p) &&

            (!q || (
                r.dx + ' ' +
                r.rx + ' ' +
                r.name
            ).toLowerCase().includes(q))

        );


        // JIKA DATA TIDAK DITEMUKAN
        if (!filtered.length) {

            listEl.innerHTML = `
                <div class="empty-state" style="padding:20px 10px;">
                    <h3>Belum ada riwayat</h3>
                    <p>Tidak ada kunjungan yang cocok dengan filter.</p>
                </div>
            `;

            detailEl.innerHTML = `
                <p style="color:#617789;font-size:13px;">
                    Tidak ada detail rekam medis yang ditemukan.
                </p>
            `;

            return;
        }


        // MEMASTIKAN KUNJUNGAN TERPILIH MASIH ADA
        if (!filtered.some(r => r.kj === selectedKj)) {
            selectedKj = filtered[0].kj;
        }


        // MENAMPILKAN DAFTAR KUNJUNGAN
        listEl.innerHTML = filtered.map(r => {

            const active = r.kj === selectedKj
                ? 'border:2px solid #0b5d97;background:#f3f9fd;'
                : 'border:1px solid #d6e1ea;background:#fff;';

            return `

                <button
                    type="button"
                    onclick="selectHist('${r.kj}')"
                    style="
                        text-align:left;
                        padding:12px;
                        border-radius:10px;
                        cursor:pointer;
                        width:100%;
                        ${active}
                    "
                >

                    <div style="
                        display:flex;
                        justify-content:space-between;
                        font-size:12px;
                        color:#617789;
                    ">
                        <b>${r.date}</b>
                        <span>Poli ${r.poli}</span>
                    </div>

                    <div style="
                        font-weight:700;
                        margin:4px 0 2px;
                        color:#12283b;
                    ">
                        ${r.name}
                    </div>

                    <div style="font-size:12px;color:#526b7c;">
                        ${r.dx}
                    </div>

                </button>

            `;

        }).join('');


        // MENGAMBIL DATA KUNJUNGAN YANG DIPILIH
        const s = filtered.find(r => r.kj === selectedKj);


        // MENAMPILKAN INFORMASI ALERGI
        const allergyHtml = s.allergy

            ? `
                <div class="warning-box" style="margin-bottom:15px;">
                    &#9888;
                    <strong>Alergi Obat: ${s.allergy}</strong>
                </div>
            `

            : `
                <div style="
                    background:#f0f9f4;
                    color:#267447;
                    padding:10px 12px;
                    border-radius:8px;
                    margin-bottom:15px;
                    font-size:13px;
                ">
                    Tidak ada riwayat alergi obat.
                </div>
            `;


        // MENAMPILKAN DETAIL REKAM MEDIS DI SEBELAH KANAN
        detailEl.innerHTML = `

            ${allergyHtml}

            <div style="margin-bottom:18px;">

                <h3 style="
                    margin:0 0 6px;
                    color:#12283b;
                ">
                    ${s.name} &middot; ${s.date}
                </h3>

                <div style="font-size:12px;color:#617789;">
                    ${s.kj} &middot; ${s.doc} &middot; Poli ${s.poli}
                </div>

            </div>


            <div class="table-wrap">

                <table style="width:100%;">

                    <tbody>

                        <tr>
                            <td style="width:150px;color:#617789;">
                                TTV
                            </td>
                            <td>
                                <strong>${s.ttv}</strong>
                            </td>
                        </tr>

                        <tr>
                            <td style="color:#617789;">
                                Keluhan
                            </td>
                            <td>${s.complaint}</td>
                        </tr>

                        <tr>
                            <td style="color:#617789;">
                                Pemeriksaan Fisik
                            </td>
                            <td>${s.physical}</td>
                        </tr>

                        <tr>
                            <td style="color:#617789;">
                                Diagnosis
                            </td>
                            <td>
                                <strong>${s.dx}</strong>
                            </td>
                        </tr>

                        <tr>
                            <td style="color:#617789;">
                                Tindakan / Edukasi
                            </td>
                            <td>${s.action}</td>
                        </tr>

                        <tr>
                            <td style="color:#617789;">
                                Resep Obat
                            </td>
                            <td>${s.rx}</td>
                        </tr>

                    </tbody>

                </table>

            </div>

        `;

    }


    // FUNGSI MEMILIH KUNJUNGAN
    window.selectHist = function(kj) {

        selectedKj = kj;

        render();

    };


    // FILTER BERDASARKAN NAMA PASIEN
    patFilter.addEventListener('change', render);


    // PENCARIAN DIAGNOSIS DAN NAMA OBAT
    searchEl.addEventListener('input', render);


    // TOMBOL RESET
    document.getElementById('histReset').addEventListener('click', () => {

        patFilter.value = '';
        searchEl.value = '';

        render();

    });


    // MENAMPILKAN DATA PERTAMA KALI
    render();

});

</script>

@endsection
