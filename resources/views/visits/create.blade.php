@extends('layouts.app')

@section('content')

<div class="breadcrumb">
    <a href="{{ route('dashboard') }}">Dashboard</a> › Daftarkan Kunjungan
</div>

<div class="page-title">
    <h1>Daftarkan Kunjungan</h1>
    <p>Buat kunjungan untuk pasien terdaftar.</p>
</div>

<form action="{{ route('visits.store') }}" method="POST" class="form-panel">
    @csrf

    <div class="form-grid">

        <div class="field full-field">
            <label>Pasien</label>

            <select name="patient_id" required>
                <option value="">Pilih pasien...</option>

                @foreach ($patients as $patient)
                    <option value="{{ $patient->id }}"
                        {{ old('patient_id', $selected) == $patient->id ? 'selected' : '' }}>
                        {{ $patient->medical_record_number }} — {{ $patient->name }} — {{ $patient->nik }}
                    </option>
                @endforeach

            </select>
        </div>


        <div class="field">
            <label>Poli</label>

            <select name="department_id" id="department" required>
                <option value="">Pilih poli...</option>

                @foreach ($departments as $department)
                    <option value="{{ $department->id }}">
                        {{ $department->name }}
                    </option>
                @endforeach

            </select>
        </div>


        <div class="field">
            <label>Jadwal</label>

            <select name="schedule" required>
                @foreach ([
                    '07:30',
                    '07:50',
                    '08:00',
                    '08:10',
                    '08:25',
                    '08:40',
                    '08:55',
                    '09:10',
                    '09:25',
                    '09:40',
                    '09:50',
                    '10:00',
                    '10:30',
                    '11:00',
                    '11:30',
                    '13:00'
                ] as $time)

                    <option value="{{ $time }}">{{ $time }}</option>

                @endforeach
            </select>
        </div>


        <div class="field full-field">
            <label>Dokter</label>

            <select name="doctor_id" id="doctor" required>
                <option value="">Pilih dokter...</option>

                @foreach ($departments as $department)

                    @foreach ($department->doctors as $doctor)

                        <option value="{{ $doctor->id }}"
                            data-department="{{ $department->id }}">
                            {{ $doctor->name }} — {{ $department->name }}
                        </option>

                    @endforeach

                @endforeach

            </select>
        </div>


        <div class="field full-field">
            <label>Keluhan singkat</label>

            <input
                name="complaint"
                value="{{ old('complaint') }}"
                placeholder="Mis. batuk 3 hari">
        </div>


        <div class="field full-field check-list">

            <label>
                <input type="checkbox" name="checked_in" value="1">
                Pasien sudah hadir (langsung check-in)
            </label>

            <label>
                <input type="checkbox" name="priority" value="1">
                Prioritas (darurat, lansia, ibu hamil)
            </label>

        </div>

    </div>


    <div class="form-actions">
        <a class="btn outline" href="{{ route('dashboard') }}">Batal</a>

        <button class="btn primary" type="submit">
            Daftarkan Kunjungan
        </button>
    </div>

</form>


<script>
const dept = document.getElementById('department');
const doctor = document.getElementById('doctor');

function filterDoctors() {
    const id = dept.value;

    Array.from(doctor.options).forEach((o, i) => {
        if (i === 0) {
            o.hidden = false;
            return;
        }

        o.hidden = o.dataset.department !== id;
        o.selected = false;
    });

    doctor.value = '';
}

dept.addEventListener('change', filterDoctors);
filterDoctors();
</script>

@endsection