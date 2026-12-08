@extends('layouts.app')

@section('content')
@php $role = session('user_role', 'dokter'); @endphp

<div class="page-head">
    <div>
        <div class="breadcrumb"><a href="{{ route('dashboard') }}">Dashboard</a> &rsaquo; {{ $role === 'perawat' ? 'Anamnesis Awal' : 'Pemeriksaan' }}</div>
        <h1>{{ $role === 'perawat' ? 'Anamnesis Awal' : 'Pemeriksaan & E-Resep' }}</h1>
        <p>{{ $role === 'perawat' ? 'Catat keluhan utama dan konfirmasi alergi pasien sebelum masuk ke dokter.' : 'Catat anamnesis, diagnosis ICD, tindakan, dan kirim e-resep ke apotek.' }}</p>
    </div>
    <div class="head-buttons">
        <a href="{{ route('queue.index') }}" class="btn outline">Lihat Antrean</a>
    </div>
</div>

<section class="panel" style="margin-bottom:18px;">
    <div class="form-grid" style="align-items:end;">
        <div class="field">
            <label for="examPatient">Pilih Pasien</label>
            <select id="examPatient">
                <option value="A-001">A-001 — Rizky Pratama (Diperiksa · TD 120/80 · Suhu 36.8°C)</option>
                <option value="A-002">A-002 — Siti Nurhaliza (Siap diperiksa · Alergi Penisilin)</option>
                <option value="A-006">A-006 — Maya Putri (Siap diperiksa · TD 110/70)</option>
            </select>
        </div>
        <div id="examAllergyWarn" class="warning-box" style="margin:0;display:none;">
            &#9888; <strong>Alergi Obat: Penisilin</strong> — hindari resep golongan Amoxicillin / Ampicillin.
        </div>
    </div>
</section>

<section class="panel">
    <form id="examForm" data-validate="true" style="display:flex;flex-direction:column;gap:14px;">
        <div class="field">
            <label for="examComplaint">Keluhan Utama (wajib)</label>
            <textarea id="examComplaint" rows="2" placeholder="Contoh: Nyeri menelan 3 hari, demam ringan..." required></textarea>
        </div>

        @if($role === 'perawat')
            <div class="field">
                <label>Riwayat Penyakit Dahulu</label>
                <div style="display:flex;gap:18px;flex-wrap:wrap;font-size:13px;">
                    <label><input type="checkbox"> Hipertensi</label>
                    <label><input type="checkbox"> Diabetes</label>
                    <label><input type="checkbox"> Asma</label>
                    <label><input type="checkbox"> Jantung</label>
                </div>
            </div>
            <label style="font-size:13px;"><input type="checkbox" id="confirmAllergy" required> Alergi obat sudah dikonfirmasi ulang ke pasien</label>
            <div class="form-actions">
                <a href="{{ route('ttv.index') }}" class="btn outline">Ke Input TTV</a>
                <button type="submit" class="btn primary" data-loading-text="Menyimpan...">Simpan Anamnesis</button>
            </div>
        @else
            <div class="field">
                <label for="examPhysical">Pemeriksaan Fisik</label>
                <textarea id="examPhysical" rows="2" placeholder="Contoh: Faring hiperemis, tonsil T1-T1..."></textarea>
            </div>
            <div class="form-grid" style="gap:12px;">
                <div class="field">
                    <label for="examIcd">Diagnosis Utama / ICD (wajib)</label>
                    <input type="text" id="examIcd" list="icdList" placeholder="Ketik kode atau nama diagnosis..." required>
                    <datalist id="icdList">
                        <option value="J02.9 — Faringitis akut">
                        <option value="J06.9 — ISPA, tidak spesifik">
                        <option value="I10 — Hipertensi esensial">
                        <option value="K29.7 — Gastritis">
                        <option value="R50.9 — Demam">
                    </datalist>
                </div>
                <div class="field">
                    <label for="examAction">Tindakan / Edukasi</label>
                    <input type="text" id="examAction" placeholder="Contoh: Edukasi istirahat cukup, perbanyak minum">
                </div>
            </div>
            <div class="field">
                <label for="examRx">E-Resep ke Apotek (opsional)</label>
                <input type="text" id="examRx" placeholder="Contoh: Paracetamol 500 mg (3x1, 10 tab), Cetirizine 10 mg (1x1, 5 tab)">
            </div>
            <div class="form-actions">
                <a href="{{ route('history.index') }}" class="btn outline">Lihat Riwayat Medis</a>
                <button type="submit" class="btn primary" data-loading-text="Menyimpan Rekam Medis...">Simpan Rekam Medis &amp; Kirim Resep</button>
            </div>
        @endif
    </form>
</section>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const sel = document.getElementById('examPatient');
    const warn = document.getElementById('examAllergyWarn');
    sel.addEventListener('change', () => {
        warn.style.display = sel.value === 'A-002' ? 'block' : 'none';
    });

    document.getElementById('examForm').addEventListener('submit', (e) => {
        e.preventDefault();
        if (window.ClinicUX) {
            const msg = @json($role === 'perawat' ? 'Anamnesis awal berhasil disimpan.' : 'Rekam medis disimpan & e-resep terkirim ke Apoteker.');
            window.ClinicUX.showToast(msg, 'success');
        }
        e.target.reset();
    });
});
</script>
@endsection