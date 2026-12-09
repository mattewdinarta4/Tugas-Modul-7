<?php
namespace App\Http\Controllers;

use App\Models\Department;
use App\Models\Patient;
use App\Models\Visit;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class VisitController extends Controller
{
    public function create(Request $request)
    {
        $patients = Patient::orderBy('name')->get();
        $departments = Department::with('doctors')->orderBy('name')->get();
        $selected = $request->integer('patient');

        return view('visits.create', compact('patients', 'departments', 'selected'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'patient_id' => 'required|exists:patients,id',
            'department_id' => 'required|exists:departments,id',
            'doctor_id' => 'required|exists:doctors,id',
            'schedule' => 'required|date_format:H:i',
            'complaint' => 'nullable|string|max:500',
        ]);

        $today = Carbon::today();
        $last = Visit::whereDate('visit_date', $today)->max('queue_number') ?? 0;

        $data['visit_date'] = $today;
        $data['checked_in'] = $request->boolean('checked_in');
        $data['priority'] = $request->boolean('priority');
        $data['status'] = $data['checked_in'] ? 'Menunggu TTV' : 'Belum hadir';
        $data['queue_number'] = $last + 1;
        $data['checked_in_at'] = $data['checked_in'] ? now() : null;

        Visit::create($data);

        return redirect()->route('queue.index')->with('success', 'Kunjungan berhasil didaftarkan dan masuk ke antrean hari ini.');
    }

    public function checkIn(Visit $visit)
    {
        $visit->update([
            'checked_in' => true,
            'checked_in_at' => now(),
            'status' => 'Menunggu TTV',
        ]);

        return back()->with('success', 'Pasien ' . $visit->patient->name . ' berhasil check-in (Menunggu TTV).');
    }

    public function startExam(Visit $visit)
    {
        if (in_array($visit->status, ['Siap diperiksa', 'Dipanggil', 'Menunggu TTV'])) {
            $visit->update(['status' => 'Diperiksa']);
        }

        return redirect()
            ->route('exam.index', ['visit_id' => $visit->id])
            ->with('success', 'Memulai pemeriksaan untuk ' . $visit->patient->name . '.');
    }

    public function complete(Visit $visit)
    {
        $visit->update(['status' => 'Selesai']);

        return back()->with('success', 'Kunjungan ' . $visit->patient->name . ' ditandai Selesai.');
    }

    public function cancel(Visit $visit)
    {
        $visit->update(['status' => 'Batal']);

        return back()->with('success', 'Antrean ' . $visit->patient->name . ' dibatalkan.');
    }

    public function show(Visit $visit)
    {
        $visit->load(['patient', 'department', 'doctor', 'vitalSign', 'medicalRecord']);

        return view('visits.show', compact('visit'));
    }
}