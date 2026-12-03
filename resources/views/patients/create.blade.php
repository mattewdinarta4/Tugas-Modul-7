@extends('layouts.app')
@section('content')
<div class="breadcrumb"><a href="{{ route('dashboard') }}">Dashboard</a> › Pasien Baru</div>
<div class="page-title"><h1>Daftarkan Pasien Baru</h1><p>Isi data identitas sesuai KTP.</p></div>
<form action="{{ route('patients.store') }}" method="POST" class="form-panel">@csrf
    <div class="form-grid">
        <div class="field"><label>NIK (16 digit)</label><input name="nik" value="{{ old('nik') }}" maxlength="16" placeholder="Masukkan NIK" required></div>
        <div class="field"><label>Nama lengkap</label><input name="name" value="{{ old('name') }}" placeholder="Nama sesuai KTP" required></div>
        <div class="field"><label>Usia (tahun)</label><input type="number" name="age" value="{{ old('age') }}" min="0" max="120" required></div>
        <div class="field"><label>Jenis kelamin</label><select name="gender" required><option value="">Pilih jenis kelamin</option><option>Laki-laki</option><option>Perempuan</option></select></div>
        <div class="field"><label>Golongan darah</label><select name="blood_type"><option value="">Pilih</option><option>A</option><option>B</option><option>AB</option><option>O</option></select></div>
        <div class="field"><label>Nomor HP</label><input name="phone" value="{{ old('phone') }}" placeholder="08xxxxxxxxxx"></div>
        <div class="field full-field"><label>Alamat</label><textarea name="address" rows="3" placeholder="Alamat lengkap">{{ old('address') }}</textarea></div>
        <div class="field"><label>Penjamin</label><select name="guarantor" required><option>Umum</option><option>BPJS</option><option>Asuransi</option></select></div>
        <div class="field"><label>Alergi obat</label><input name="drug_allergy" value="{{ old('drug_allergy') }}" placeholder="Kosongkan jika tidak ada"></div>
        <div class="field full-field"><label>Kontak darurat</label><input name="emergency_contact" value="{{ old('emergency_contact') }}" placeholder="Nama · 08xx"></div>
    </div>
    <div class="form-actions"><a class="btn outline" href="{{ route('dashboard') }}">Batal</a><button class="btn outline" name="create_visit" value="1">Simpan dan Buat Kunjungan</button><button class="btn primary" type="submit">Simpan</button></div>
</form>
@endsection
