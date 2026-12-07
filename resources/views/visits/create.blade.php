@extends('layouts.app')

@section('content')

<div class="breadcrumb">
    <a href="{{ route('dashboard') }}">Dashboard</a> &rsaquo; Daftarkan Kunjungan
</div>

<div class="page-title">
    <h1>Daftarkan Kunjungan</h1>
    <p>Buat kunjungan untuk pasien terdaftar dan masukkan ke antrean hari ini.</p>
</div>

<form action="{{ route('visits.store') }}" method="POST" class="form-panel" data-validate="true">
    @csrf

    <div class="form-grid">
        <div class="field full-field">
            <label for="patient_id">Pasien</label>
            <select id="patient_id" name="patient_id" class="@error('patient_id') is-invalid @enderror" required>
                <option value="">Pilih pasien...</option>
                @foreach ($patients as $patient)
                    <option value="{{ $patient->id }}"
                        {{ (string) old('patient_id', $selected) === (string) $patient->id ? 'selected' : '' }}>
                        {{ $patient->medical_record_number }} &mdash; {{ $patient->name }} &mdash; {{ $patient->nik }}
                    </option>
                @endforeach
            </select>
            @error('patient_id')
                <span class="field-error">{{ $message }}</span>
            @enderror
        </div>

        <div class="field">
            <label for="department">Poli</label>
            <select name="department_id" id="department" class="@error('department_id') is-invalid @enderror" required>
                <option value="">Pilih poli...</option>
                @foreach ($departments as $department)
                    <option value="{{ $department->id }}"
                        {{ (string) old('department_id') === (string) $department->id ? 'selected' : '' }}>
                        {{ $department->name }}
                    </option>
                @endforeach
            </select>
            @error('department_id')
                <span class="field-error">{{ $message }}</span>
            @enderror
        </div>

        <div class="field">
            <label for="schedule">Jadwal</label>
            <select id="schedule" name="schedule" class="@error('schedule') is-invalid @enderror" required>
                @foreach ([
                    '07:30','07:50','08:00','08:10','08:25','08:40','08:55',
                    '09:10','09:25','09:40','09:50','10:00','10:30','11:00','11:30','13:00'
                ] as $time)
                    <option value="{{ $time }}" {{ old('schedule') === $time ? 'selected' : '' }}>
                        {{ $time }}
                    </option>
                @endforeach
            </select>
            @error('schedule')
                <span class="field-error">{{ $message }}</span>
            @enderror
        </div>

        <div class="field full-field">
            <label for="doctor">Dokter</label>
            <select name="doctor_id" id="doctor" class="@error('doctor_id') is-invalid @enderror" required>
                <option value="">Pilih dokter...</option>
                @foreach ($departments as $department)
                    @foreach ($department->doctors as $doctor)
                        <option value="{{ $doctor->id }}"
                            data-department="{{ $department->id }}"
                            {{ (string) old('doctor_id') === (string) $doctor->id ? 'selected' : '' }}>
                            {{ $doctor->name }} &mdash; {{ $department->name }}
                        </option>
                    @endforeach
                @endforeach
            </select>
            @error('doctor_id')
                <span class="field-error">{{ $message }}</span>
            @enderror
        </div>

        <div class="field full-field">
            <label for="complaint">Keluhan singkat</label>
            <input
                id="complaint"
                type="text"
                name="complaint"
                value="{{ old('complaint') }}"
                placeholder="Mis. batuk 3 hari, demam ringan"
                class="@error('complaint') is-invalid @enderror">
            @error('complaint')
                <span class="field-error">{{ $message }}</span>
            @enderror
        </div>

        <div class="field full-field check-list">
            <label>
                <input type="checkbox" name="checked_in" value="1" {{ old('checked_in') ? 'checked' : '' }}>
                Pasien sudah hadir (langsung check-in)
            </label>
            <label>
                <input type="checkbox" name="priority" value="1" {{ old('priority') ? 'checked' : '' }}>
                Prioritas (darurat, lansia, ibu hamil)
            </label>
        </div>
    </div>

    <div class="form-actions">
        <a class="btn outline" href="{{ route('queue.index') }}">Batal</a>
        <button class="btn primary" type="submit" data-loading-text="Mendaftarkan...">
            Daftarkan Kunjungan
        </button>
    </div>
</form>

<script>
const dept = document.getElementById('department');
const doctor = document.getElementById('doctor');
const initialDoctor = "{{ old('doctor_id') }}";

function filterDoctors(keepOld = false) {
    const id = dept.value;
    let matched = false;

    Array.from(doctor.options).forEach((o, i) => {
        if (i === 0) {
            o.hidden = false;
            return;
        }
        const visible = o.dataset.department === id;
        o.hidden = !visible;
        if (keepOld && visible && o.value === initialDoctor) {
            o.selected = true;
            matched = true;
        } else {
            o.selected = false;
        }
    });

    if (!matched) doctor.value = '';
}

dept.addEventListener('change', () => filterDoctors(false));
filterDoctors(true);
</script>

@endsection