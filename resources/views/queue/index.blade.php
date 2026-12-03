@extends('layouts.app')

@section('content')

<div class="page-head">
    <div>
        <div class="breadcrumb">
            <a href="{{ route('dashboard') }}">Dashboard</a> › Antrean
        </div>

        <h1>Antrean Hari Ini</h1>

        <p>
            {{ $counts['Semua'] }} pasien ·
            {{ $counts['Menunggu TTV'] }} menunggu TTV ·
            {{ $counts['Siap diperiksa'] }} siap diperiksa ·
            diperbarui {{ now()->format('H:i') }}
        </p>
    </div>

    <div class="head-buttons">
        <a class="btn outline" href="{{ route('queue.index') }}">
            ↻ Segarkan
        </a>

        <a class="btn primary" href="{{ route('visits.create') }}">
            + Tambah ke Antrean
        </a>
    </div>
</div>


<div class="role-note">
    Peran <b>Resepsionis</b> dapat:
    check-in pasien, tambah pasien, prioritas, pindah poli,
    batalkan antrean, cetak nomor.
    Tidak dapat memanggil atau memeriksa pasien.
</div>


<div class="filter-bar queue-filter">

    <form method="GET" class="queue-form">

        <input
            name="q"
            value="{{ $q }}"
            placeholder="Cari nama atau nomor antrean"
        >

        <select name="department">
            <option>Semua</option>

            @foreach($departments as $d)
                <option
                    value="{{ $d->id }}"
                    {{ (string)$department === (string)$d->id ? 'selected' : '' }}
                >
                    {{ $d->name }}
                </option>
            @endforeach
        </select>


        <select name="status">
            <option>Semua</option>

            @foreach([
                'Dipanggil',
                'Diperiksa',
                'Siap diperiksa',
                'Menunggu TTV',
                'Belum hadir',
                'Selesai',
                'Batal'
            ] as $s)

                <option {{ $status === $s ? 'selected' : '' }}>
                    {{ $s }}
                </option>

            @endforeach
        </select>


        <button class="btn outline" type="submit">
            Filter
        </button>

    </form>


    <div class="status-tabs">

        @foreach($counts as $label => $count)

            <a
                class="tab {{ ($status === $label || (!$status && $label === 'Semua')) ? 'selected' : '' }}"
                href="{{ route('queue.index', array_filter([
                    'status' => $label === 'Semua' ? null : $label,
                    'q' => $q,
                    'department' => $department
                ])) }}"
            >
                {{ $label }} {{ $count }}
            </a>

        @endforeach

    </div>

</div>


<section class="panel queue-panel">

    <div class="table-wrap">

        <table class="queue-table">

            <thead>
                <tr>
                    <th>No.</th>
                    <th>Pasien</th>
                    <th>Poli / Dokter</th>
                    <th>Jadwal</th>
                    <th>Tunggu</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>


            <tbody>

                @forelse($visits as $visit)

                    <tr>

                        <td>
                            <b>
                                A-{{ str_pad($visit->queue_number, 3, '0', STR_PAD_LEFT) }}
                            </b>
                        </td>


                        <td>
                            <b>{{ $visit->patient->name }}</b>

                            <small>
                                {{ $visit->patient->age }} th ·
                                {{ $visit->patient->gender }} ·
                                {{ $visit->patient->guarantor }}

                                @if($visit->patient->drug_allergy)
                                    <em class="allergy">
                                        ⚠ {{ $visit->patient->drug_allergy }}
                                    </em>
                                @endif
                            </small>
                        </td>


                        <td>
                            {{ $visit->department->name }}

                            <small>
                                {{ $visit->doctor->name }}
                            </small>
                        </td>


                        <td>
                            {{ substr($visit->schedule, 0, 5) }}
                        </td>


                        <td>
                            {{
                                $visit->status === 'Belum hadir'
                                    ? '—'
                                    : (
                                        $visit->checked_in_at
                                            ? $visit->checked_in_at->diffInMinutes(now()) . ' mnt'
                                            : '—'
                                    )
                            }}
                        </td>


                        <td>
                            <span class="status status-{{ str($visit->status)->slug() }}">
                                {{ $visit->status }}
                            </span>
                        </td>


                        <td class="actions">

                            @if($visit->status === 'Belum hadir')

                                <form
                                    method="POST"
                                    action="{{ route('visits.checkin', $visit) }}"
                                >
                                    @csrf

                                    <button
                                        class="btn primary small"
                                        type="submit"
                                    >
                                        Check-in
                                    </button>
                                </form>

                            @endif


                            <a
                                class="btn outline small"
                                href="{{ route('visits.show', $visit) }}"
                            >
                                Detail
                            </a>

                        </td>

                    </tr>

                @empty

                    <tr>
                        <td colspan="7" class="empty">
                            Tidak ada antrean yang sesuai.
                        </td>
                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>

</section>

@endsection