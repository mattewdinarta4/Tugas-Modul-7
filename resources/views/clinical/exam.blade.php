
@extends('layouts.app')

@section('content')

@php
    $role = session('user_role', 'dokter');
@endphp

<!-- HEADER HALAMAN -->
<div class="page-head">
    <div>
        <div class="breadcrumb">
            <a href="{{ route('dashboard') }}">Dashboard</a>
            &rsaquo;
            {{ $role === 'perawat' ? 'Anamnesis Awal' : 'Pemeriksaan' }}
        </div>

        <h1>
            {{ $role === 'perawat' ? 'Anamnesis Awal' : 'Pemeriksaan & E-Resep' }}
        </h1>

        <p>
            {{ $role === 'perawat'
                ? 'Catat keluhan utama dan konfirmasi alergi pasien sebelum masuk ke dokter.'
                : 'Catat anamnesis, diagnosis ICD, tindakan, dan kirim e-resep ke apotek.'
            }}
        </p>
    </div>

    <div class="head-buttons">
        <a href="{{ route('queue.index') }}" class="btn outline">
            Lihat Antrean
        </a>
    </div>
</div>


<!-- PILIH PASIEN -->
<section class="panel" style="margin-bottom:18px;">

    <div class="form-grid" style="align-items:end;">

        <div class="field">
            <label for="examPatient">Pilih Pasien</label>

            <select id="examPatient">
                <option value="A-001">
                    A-001 — Rizky Pratama (Diperiksa · TD 120/80 · Suhu 36.8°C)
                </option>

                <option value="A-002">
                    A-002 — Siti Nurhaliza (Siap diperiksa · Alergi Penisilin)
                </option>

                <option value="A-006">
                    A-006 — Maya Putri (Siap diperiksa · TD 110/70)
                </option>

                <option value="A-006">
                    A-006 — Maya Sari (Siap diperiksa · TD 110/70)
                </option>
            </select>
        </div>

        <!-- PERINGATAN ALERGI -->
        <div
            id="examAllergyWarn"
            class="warning-box"
            style="margin:0;display:none;"
        >
            &#9888;
            <strong>Alergi Obat: Penisilin</strong>
            — hindari resep golongan Amoxicillin / Ampicillin.
        </div>

    </div>

</section>


<!-- FORM PEMERIKSAAN -->
<section class="panel">

    <form
        id="examForm"
        data-validate="true"
        style="display:flex;flex-direction:column;gap:14px;"
    >

        <!-- KELUHAN UTAMA -->
        <div class="field">

            <label for="examComplaint">
                Keluhan Utama (wajib)
            </label>

            <textarea
                id="examComplaint"
                name="keluhan"
                rows="2"
                placeholder="Contoh: Nyeri menelan 3 hari, demam ringan..."
                required
            ></textarea>

        </div>


        @if($role === 'perawat')

            <!-- RIWAYAT PENYAKIT -->
            <div class="field">

                <label>Riwayat Penyakit Dahulu</label>

                <div style="display:flex;gap:18px;flex-wrap:wrap;font-size:13px;">

                    <label>
                        <input type="checkbox" name="riwayat_penyakit[]" value="Hipertensi">
                        Hipertensi
                    </label>

                    <label>
                        <input type="checkbox" name="riwayat_penyakit[]" value="Diabetes">
                        Diabetes
                    </label>

                    <label>
                        <input type="checkbox" name="riwayat_penyakit[]" value="Asma">
                        Asma
                    </label>

                    <label>
                        <input type="checkbox" name="riwayat_penyakit[]" value="Jantung">
                        Jantung
                    </label>

                </div>

            </div>


            <!-- KONFIRMASI ALERGI -->
            <label style="font-size:13px;">

                <input
                    type="checkbox"
                    id="confirmAllergy"
                    required
                >

                Alergi obat sudah dikonfirmasi ulang ke pasien

            </label>


            <!-- TOMBOL PERAWAT -->
            <div class="form-actions">

                <a href="{{ route('ttv.index') }}" class="btn outline">
                    Ke Input TTV
                </a>

                <button
                    type="submit"
                    class="btn primary"
                    data-loading-text="Menyimpan..."
                >
                    Simpan Anamnesis
                </button>

            </div>


        @else

            <!-- PEMERIKSAAN FISIK -->
            <div class="field">

                <label for="examPhysical">
                    Pemeriksaan Fisik
                </label>

                <textarea
                    id="examPhysical"
                    name="pemeriksaan_fisik"
                    rows="2"
                    placeholder="Contoh: Faring hiperemis, tonsil T1-T1..."
                ></textarea>

            </div>


            <!-- DIAGNOSIS DAN TINDAKAN -->
            <div class="form-grid" style="gap:12px;">

                <div class="field">

                    <label for="examIcd">
                        Diagnosis Utama / ICD (wajib)
                    </label>

                    <input
                        type="text"
                        id="examIcd"
                        name="diagnosis"
                        list="icdList"
                        placeholder="Ketik kode atau nama diagnosis..."
                        required
                    >

                    <datalist id="icdList">

                        <option value="J02.9 — Faringitis akut">
                        <option value="J06.9 — ISPA, tidak spesifik">
                        <option value="I10 — Hipertensi esensial">
                        <option value="K29.7 — Gastritis">
                        <option value="R50.9 — Demam">

                    </datalist>

                </div>


                <div class="field">

                    <label for="examAction">
                        Tindakan / Edukasi
                    </label>

                    <input
                        type="text"
                        id="examAction"
                        name="tindakan"
                        placeholder="Contoh: Edukasi istirahat cukup, perbanyak minum"
                    >

                </div>

            </div>


            <!-- E-RESEP -->
            <div class="field">

                <label for="examRx">
                    E-Resep ke Apotek (opsional)
                </label>

                <input
                    type="text"
                    id="examRx"
                    name="resep"
                    placeholder="Contoh: Paracetamol 500 mg (3x1, 10 tab), Cetirizine 10 mg (1x1, 5 tab)"
                >

            </div>


            <!-- TOMBOL DOKTER -->
            <div class="form-actions">

                <a href="{{ route('history.index') }}" class="btn outline">
                    Lihat Riwayat Medis
                </a>

                <button
                    type="submit"
                    class="btn primary"
                    data-loading-text="Menyimpan Rekam Medis..."
                >
                    Simpan Rekam Medis &amp; Kirim Resep
                </button>

            </div>

        @endif

    </form>

</section>


<!-- JAVASCRIPT -->
<script>
document.addEventListener('DOMContentLoaded', function () {

    // Mengambil elemen HTML
    const sel = document.getElementById('examPatient');
    const warn = document.getElementById('examAllergyWarn');
    const form = document.getElementById('examForm');


    // MENAMPILKAN PERINGATAN ALERGI
    function checkAllergy() {

        if (sel.value === 'A-002') {
            warn.style.display = 'block';
        } else {
            warn.style.display = 'none';
        }

    }

    // Jalankan saat halaman dibuka
    checkAllergy();

    // Jalankan saat pasien diganti
    sel.addEventListener('change', checkAllergy);


    // PROSES KETIKA TOMBOL SIMPAN DITEKAN
    form.addEventListener('submit', function (e) {

        // Mencegah form terkirim secara otomatis
        e.preventDefault();


        // VALIDASI KHUSUS PERAWAT
        if (@json($role === 'perawat')) {

            const confirm = document.getElementById('confirmAllergy');

            if (!confirm.checked) {
                confirm.reportValidity();
                return;
            }

        }


        // VALIDASI KHUSUS DOKTER
        if (@json($role !== 'perawat')) {

            const diagnosis = document.getElementById('examIcd');

            if (!diagnosis.value.trim()) {
                diagnosis.setCustomValidity('Diagnosis wajib diisi.');
                diagnosis.reportValidity();
                return;
            }

            diagnosis.setCustomValidity('');

        }


        // VALIDASI KELUHAN UTAMA
        const complaint = document.getElementById('examComplaint');

        if (!complaint.value.trim()) {
            complaint.setCustomValidity('Keluhan utama wajib diisi.');
            complaint.reportValidity();
            return;
        }

        complaint.setCustomValidity('');


        // NOTIFIKASI BERHASIL
        if (window.ClinicUX) {

            const msg = @json(
                $role === 'perawat'
                ? 'Anamnesis awal berhasil disimpan.'
                : 'Rekam medis berhasil disimpan & e-resep terkirim ke Apoteker.'
            );

            window.ClinicUX.showToast(msg, 'success');

        } else {

            alert('Data berhasil diproses.');

        }


        // MENGARAHKAN KE DASHBOARD
        setTimeout(function () {

            window.location.href = @json(route('dashboard'));

        }, 1000);

    });

});
</script>

@endsection
