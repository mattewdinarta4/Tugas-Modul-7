
@extends('layouts.app')

@section('content')

<style>
    /* OVERLAY */
    .patient-overlay {
        position: fixed;
        inset: 0;
        background: rgba(30, 41, 59, .60);
        z-index: 9998;
        opacity: 0;
        visibility: hidden;
        transition: .25s ease;
    }

    .patient-overlay.active {
        opacity: 1;
        visibility: visible;
    }

    /* SIDEBAR */
    .patient-sidebar {
        position: fixed;
        top: 0;
        left: 0;
        width: 350px;
        max-width: 90%;
        height: 100vh;
        background: white;
        z-index: 9999;
        transform: translateX(-100%);
        transition: transform .3s ease;
        overflow-y: auto;
        box-sizing: border-box;
    }

    .patient-sidebar.active {
        transform: translateX(0);
    }

    .patient-sidebar-header {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        padding: 18px 16px;
        border-bottom: 1px solid #e5e7eb;
    }

    .patient-sidebar-header h3 {
        font-size: 16px;
        margin: 0 0 10px;
        color: #243447;
    }

    .patient-sidebar-header p {
        font-size: 11px;
        color: #64748b;
        margin: 0;
    }

    .close-sidebar {
        padding: 7px 12px;
        background: white;
        border: 1px solid #cbd5e1;
        border-radius: 6px;
        cursor: pointer;
        font-size: 11px;
    }

    .patient-sidebar-body {
        padding: 14px 16px;
    }

    /* DETAIL PASIEN */
    .allergy-alert {
        background: #fee2e2;
        color: #b42318;
        padding: 9px;
        border-radius: 6px;
        font-size: 11px;
        margin-bottom: 12px;
    }

    .detail-row {
        display: flex;
        justify-content: space-between;
        gap: 12px;
        padding: 9px 0;
        border-bottom: 1px solid #e5e7eb;
        font-size: 11px;
    }

    .detail-row span {
        color: #64748b;
        flex-shrink: 0;
    }

    .detail-row strong {
        color: #243447;
        text-align: right;
        overflow-wrap: anywhere;
    }

    /* TOMBOL */
    .patient-detail-actions {
        display: flex;
        flex-direction: column;
        gap: 8px;
        margin-top: 20px;
    }

    .patient-detail-actions .btn {
        width: 100%;
        box-sizing: border-box;
        text-align: center;
        padding: 9px;
        font-size: 12px;
        border-radius: 6px;
        cursor: pointer;
        text-decoration: none;
    }

    /* FORM EDIT */
    .patient-edit-form .field {
        margin-bottom: 13px;
    }

    .patient-edit-form label {
        display: block;
        font-size: 12px;
        font-weight: 600;
        margin-bottom: 6px;
        color: #334155;
    }

    .patient-edit-form input,
    .patient-edit-form select,
    .patient-edit-form textarea {
        width: 100%;
        box-sizing: border-box;
    }

    .edit-error {
        color: #b42318;
        background: #fee2e2;
        padding: 9px;
        border-radius: 6px;
        font-size: 12px;
        margin-bottom: 12px;
        display: none;
    }

    body.patient-sidebar-open {
        overflow: hidden;
    }
</style>


{{-- HEADER --}}
<div class="page-head">
    <div>
        <div class="breadcrumb">
            <a href="{{ route('dashboard') }}">Dashboard</a>
            &rsaquo; Data Pasien
        </div>

        <h1>Data Pasien</h1>
        <p>Kelola dan cari data pasien terdaftar.</p>
    </div>

    <a class="btn primary" href="{{ route('patients.create') }}">
        + Pasien Baru
    </a>
</div>


{{-- PENCARIAN --}}
<form class="filter-bar"
      method="GET"
      action="{{ route('patients.index') }}"
      data-skeleton-target="#patientTableWrap">

    <input
        type="search"
        name="q"
        value="{{ $q }}"
        placeholder="Cari nama, NIK, atau No. RM...">

    <button class="btn outline" type="submit">
        Cari
    </button>

    @if($q)
        <a class="btn outline" href="{{ route('patients.index') }}">
            Reset
        </a>
    @endif
</form>


{{-- TABEL PASIEN --}}
<section class="panel">
    <div id="patientTableWrap" class="table-wrap">

        <table>
            <thead>
                <tr>
                    <th>No. RM</th>
                    <th>Pasien</th>
                    <th>NIK</th>
                    <th>Usia</th>
                    <th>Jenis kelamin</th>
                    <th>Alergi</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse($patients as $p)
                    <tr>
                        <td>
                            <b>{{ $p->medical_record_number }}</b>
                        </td>

                        <td>
                            <b>{{ $p->name }}</b>
                        </td>

                        <td>{{ $p->nik }}</td>

                        <td>{{ $p->age }} th</td>

                        <td>{{ $p->gender }}</td>

                        <td>
                            @if($p->drug_allergy)
                                <span class="allergy">
                                    &#9888; {{ $p->drug_allergy }}
                                </span>
                            @else
                                -
                            @endif
                        </td>

                        {{-- TOMBOL DETAIL --}}
                        <td>
                            <button
                                type="button"
                                class="btn outline small"
                                onclick="openPatientDetail(this)"

                                data-id="{{ $p->id }}"
                                data-name="{{ $p->name }}"
                                data-rm="{{ $p->medical_record_number }}"
                                data-nik="{{ $p->nik }}"
                                data-age="{{ $p->age }}"
                                data-gender="{{ $p->gender }}"
                                data-golongan="{{ $p->blood_type ?? '' }}"
                                data-phone="{{ $p->phone ?? '' }}"
                                data-alamat="{{ $p->address ?? '' }}"
                                data-kontak-darurat="{{ $p->emergency_contact ?? '' }}"
                                data-allergy="{{ $p->drug_allergy ?? '' }}"
                                data-guarantor="{{ $p->guarantor }}"
                                data-visit-url="{{ route('visits.create', ['patient' => $p->id]) }}"
                            >
                                Detail
                            </button>
                        </td>
                    </tr>

                @empty
                    <tr>
                        <td colspan="7">
                            <div class="empty-state">
                                <div class="empty-state-icon">
                                    &#128269;
                                </div>

                                <h3>Pasien tidak ditemukan</h3>

                                <p>
                                    @if($q)
                                        Tidak ada pasien yang cocok dengan kata kunci
                                        <strong>{{ $q }}</strong>.
                                    @else
                                        Belum ada data pasien yang terdaftar.
                                    @endif
                                </p>

                                <a class="btn primary"
                                   href="{{ route('patients.create') }}">
                                    + Pasien Baru
                                </a>
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- PAGINATION --}}
    <div style="margin-top:14px;">
        {{ $patients->links() }}
    </div>
</section>


{{-- OVERLAY --}}
<div
    id="patientOverlay"
    class="patient-overlay"
    onclick="closePatientDetail()">
</div>


{{-- SIDEBAR --}}
<aside id="patientSidebar" class="patient-sidebar">

    {{-- HEADER SIDEBAR --}}
    <div class="patient-sidebar-header">
        <div>
            <h3 id="detailName">Nama Pasien</h3>

            <p>
                <span id="detailRM"></span>
                &nbsp; | &nbsp;
                <span id="detailGender"></span>
            </p>
        </div>

        <button
            type="button"
            class="close-sidebar"
            onclick="closePatientDetail()">
            Tutup
        </button>
    </div>


    <div class="patient-sidebar-body">

        {{-- MODE DETAIL --}}
        <div id="patientViewMode">

            <div id="detailAllergyBox"
                 class="allergy-alert"
                 style="display:none;">

                &#9888; Alergi obat:
                <strong id="detailAllergy"></strong>
            </div>

            <div class="detail-row">
                <span>Usia / JK</span>
                <strong id="detailAgeGender"></strong>
            </div>

            <div class="detail-row">
                <span>Gol. darah</span>
                <strong id="detailGolongan">-</strong>
            </div>

            <div class="detail-row">
                <span>NIK</span>
                <strong id="detailNIK">-</strong>
            </div>

            <div class="detail-row">
                <span>Telepon</span>
                <strong id="detailPhone">-</strong>
            </div>

            <div class="detail-row">
                <span>Alamat</span>
                <strong id="detailAlamat">-</strong>
            </div>

            <div class="detail-row">
                <span>Kontak darurat</span>
                <strong id="detailEmergency">-</strong>
            </div>

            <div class="detail-row">
                <span>Penjamin</span>
                <strong id="detailGuarantor">-</strong>
            </div>

            <div class="patient-detail-actions">

                <button
                    type="button"
                    class="btn primary"
                    onclick="showPatientEdit()">
                    Edit Data
                </button>

                <a
                    href="#"
                    id="createVisitBtn"
                    class="btn outline">
                    Buat Kunjungan
                </a>

            </div>
        </div>


        {{-- MODE EDIT --}}
        <div id="patientEditMode" style="display:none;">

            <h3 style="margin-bottom:15px;">
                Edit Data Pasien
            </h3>

            <form
                id="patientEditForm"
                class="patient-edit-form">

                @csrf
                @method('PUT')

                <div id="editError" class="edit-error"></div>

                <div class="field">
                    <label for="editName">Nama Lengkap</label>
                    <input type="text" name="name" id="editName" required>
                </div>

                <div class="field">
                    <label for="editNik">NIK</label>
                    <input type="text" name="nik" id="editNik"
                           maxlength="16" inputmode="numeric" required>
                </div>

                <div class="field">
                    <label for="editAge">Usia</label>
                    <input type="number" name="age" id="editAge"
                           min="0" max="120" required>
                </div>

                <div class="field">
                    <label for="editGender">Jenis Kelamin</label>
                    <select name="gender" id="editGender" required>
                        <option value="Laki-laki">Laki-laki</option>
                        <option value="Perempuan">Perempuan</option>
                    </select>
                </div>

                <div class="field">
                    <label for="editBlood">Golongan Darah</label>
                    <select name="blood_type" id="editBlood">
                        <option value="">Belum diketahui</option>
                        <option value="A">A</option>
                        <option value="B">B</option>
                        <option value="AB">AB</option>
                        <option value="O">O</option>
                    </select>
                </div>

                <div class="field">
                    <label for="editPhone">Nomor Telepon</label>
                    <input type="text" name="phone" id="editPhone">
                </div>

                <div class="field">
                    <label for="editAddress">Alamat</label>
                    <textarea name="address" id="editAddress" rows="3"></textarea>
                </div>

                <div class="field">
                    <label for="editGuarantor">Penjamin</label>
                    <select name="guarantor" id="editGuarantor" required>
                        <option value="Umum">Umum</option>
                        <option value="BPJS">BPJS</option>
                        <option value="Asuransi">Asuransi</option>
                    </select>
                </div>

                <div class="field">
                    <label for="editAllergy">Alergi Obat</label>
                    <input type="text" name="drug_allergy" id="editAllergy">
                </div>

                <div class="field">
                    <label for="editEmergency">Kontak Darurat</label>
                    <input type="text" name="emergency_contact" id="editEmergency">
                </div>

                <div class="patient-detail-actions">

                    <button
                        type="submit"
                        class="btn primary"
                        id="savePatientBtn">
                        Simpan Perubahan
                    </button>

                    <button
                        type="button"
                        class="btn outline"
                        onclick="cancelPatientEdit()">
                        Batal
                    </button>

                </div>

            </form>
        </div>

    </div>
</aside>


{{-- JAVASCRIPT --}}
<script>
document.addEventListener('DOMContentLoaded', function () {

    let selectedPatientButton = null;

    const sidebar = document.getElementById('patientSidebar');
    const overlay = document.getElementById('patientOverlay');

    const viewMode = document.getElementById('patientViewMode');
    const editMode = document.getElementById('patientEditMode');

    const editForm = document.getElementById('patientEditForm');
    const errorBox = document.getElementById('editError');
    const saveButton = document.getElementById('savePatientBtn');


    // MEMBUKA SIDEBAR DETAIL
    window.openPatientDetail = function (button) {

        selectedPatientButton = button;

        const data = button.dataset;

        document.getElementById('detailName').textContent =
            data.name || '-';

        document.getElementById('detailRM').textContent =
            data.rm || '-';

        document.getElementById('detailGender').textContent =
            data.gender || '-';

        document.getElementById('detailAgeGender').textContent =
            (data.age || '-') + ' th · ' + (data.gender || '-');

        document.getElementById('detailGolongan').textContent =
            data.golongan || '-';

        document.getElementById('detailNIK').textContent =
            data.nik || '-';

        document.getElementById('detailPhone').textContent =
            data.phone || '-';

        document.getElementById('detailAlamat').textContent =
            data.alamat || '-';

        document.getElementById('detailEmergency').textContent =
            data.kontakDarurat || '-';

        document.getElementById('detailGuarantor').textContent =
            data.guarantor || '-';

        document.getElementById('detailAllergy').textContent =
            data.allergy || '';

        document.getElementById('detailAllergyBox').style.display =
            data.allergy ? 'block' : 'none';

        document.getElementById('createVisitBtn').href =
            data.visitUrl;

        viewMode.style.display = 'block';
        editMode.style.display = 'none';

        overlay.classList.add('active');
        sidebar.classList.add('active');

        document.body.classList.add('patient-sidebar-open');
    };


    // MEMBUKA FORM EDIT
    window.showPatientEdit = function () {

        if (!selectedPatientButton) return;

        const data = selectedPatientButton.dataset;

        document.getElementById('editName').value =
            data.name || '';

        document.getElementById('editNik').value =
            data.nik || '';

        document.getElementById('editAge').value =
            data.age || '';

        document.getElementById('editGender').value =
            data.gender || 'Laki-laki';

        document.getElementById('editBlood').value =
            data.golongan || '';

        document.getElementById('editPhone').value =
            data.phone || '';

        document.getElementById('editAddress').value =
            data.alamat || '';

        document.getElementById('editGuarantor').value =
            data.guarantor || 'Umum';

        document.getElementById('editAllergy').value =
            data.allergy || '';

        document.getElementById('editEmergency').value =
            data.kontakDarurat || '';

        errorBox.style.display = 'none';
        errorBox.textContent = '';

        viewMode.style.display = 'none';
        editMode.style.display = 'block';
    };


    // MEMBATALKAN EDIT
    window.cancelPatientEdit = function () {

        editMode.style.display = 'none';
        viewMode.style.display = 'block';

        errorBox.style.display = 'none';
        errorBox.textContent = '';
    };


    // MENAMPILKAN ERROR VALIDASI
    function showErrors(errors) {

        const messages = Object.values(errors).flat();

        errorBox.textContent = messages.join(' ');
        errorBox.style.display = 'block';
    }


    // MENYIMPAN PERUBAHAN
    editForm.addEventListener('submit', async function (event) {

        event.preventDefault();

        if (!selectedPatientButton) return;

        const patientId = selectedPatientButton.dataset.id;

        saveButton.disabled = true;
        saveButton.textContent = 'Menyimpan...';

        errorBox.style.display = 'none';
        errorBox.textContent = '';

        try {

            const formData = new FormData(editForm);

            const response = await fetch(
                `/patients/${patientId}`,
                {
                    method: 'POST',

                    headers: {
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest'
                    },

                    body: formData
                }
            );

            const result = await response.json();

            // JIKA VALIDASI GAGAL
            if (!response.ok) {

                if (result.errors) {
                    showErrors(result.errors);
                } else {
                    errorBox.textContent =
                        result.message || 'Gagal memperbarui data pasien.';

                    errorBox.style.display = 'block';
                }

                return;
            }

            // DATA TERBARU DARI DATABASE
            const p = result.patient;

            // PERBARUI DATA PADA TOMBOL DETAIL
            selectedPatientButton.dataset.name = p.name;
            selectedPatientButton.dataset.nik = p.nik;
            selectedPatientButton.dataset.age = p.age;
            selectedPatientButton.dataset.gender = p.gender;
            selectedPatientButton.dataset.golongan = p.blood_type || '';
            selectedPatientButton.dataset.phone = p.phone || '';
            selectedPatientButton.dataset.alamat = p.address || '';
            selectedPatientButton.dataset.kontakDarurat =
                p.emergency_contact || '';
            selectedPatientButton.dataset.allergy =
                p.drug_allergy || '';
            selectedPatientButton.dataset.guarantor =
                p.guarantor || '';

            // PERBARUI TABEL PASIEN
            const row = selectedPatientButton.closest('tr');

            if (row) {

                row.cells[1].textContent = p.name;
                row.cells[2].textContent = p.nik;
                row.cells[3].textContent = p.age + ' th';
                row.cells[4].textContent = p.gender;

                row.cells[5].textContent = p.drug_allergy
                    ? '⚠ ' + p.drug_allergy
                    : '-';
            }

            // KEMBALI KE MODE DETAIL
            openPatientDetail(selectedPatientButton);

            // NOTIFIKASI BERHASIL
            if (window.ClinicUX) {

                window.ClinicUX.showToast(
                    'Data pasien berhasil diperbarui.',
                    'success'
                );

            } else {

                alert('Data pasien berhasil diperbarui.');

            }

        } catch (error) {

            errorBox.textContent =
                'Terjadi kesalahan koneksi. Silakan coba kembali.';

            errorBox.style.display = 'block';

        } finally {

            saveButton.disabled = false;
            saveButton.textContent = 'Simpan Perubahan';

        }

    });


    // MENUTUP SIDEBAR
    window.closePatientDetail = function () {

        overlay.classList.remove('active');
        sidebar.classList.remove('active');

        document.body.classList.remove('patient-sidebar-open');
    };


    // MENUTUP SIDEBAR DENGAN TOMBOL ESC
    document.addEventListener('keydown', function (event) {

        if (event.key === 'Escape') {
            closePatientDetail();
        }

    });

});
</script>

@endsection
