<?php
namespace App\Http\Controllers;
use App\Models\Patient;
use Illuminate\Http\Request;
class PatientController extends Controller
{
    public function create(){ return view('patients.create'); }

 public function store(Request $request)
{
    // Validasi data pasien
    $data = $request->validate([
        'nik' => 'required|digits:16|unique:patients,nik',
        'name' => 'required|string|max:100',
        'age' => 'required|integer|min:0|max:120',
        'gender' => 'required|in:Laki-laki,Perempuan',
        'blood_type' => 'nullable|in:A,B,AB,O',
        'phone' => 'nullable|string|max:20',
        'address' => 'nullable|string',
        'guarantor' => 'required|in:Umum,BPJS,Asuransi',
        'drug_allergy' => 'nullable|string|max:150',
        'emergency_contact' => 'nullable|string|max:150',
    ], [
        'nik.unique' => 'NIK sudah terdaftar.',
        'nik.digits' => 'NIK harus 16 digit.',
        'name.required' => 'Nama lengkap wajib diisi.',
    ]);

    // Membuat nomor rekam medis
    $last = Patient::latest('id')->first();

    $next = $last ? $last->id + 1 : 1;

    $data['medical_record_number'] =
        'RM-' . str_pad((string) $next, 5, '0', STR_PAD_LEFT);

    // Menyimpan pasien ke database
    $patient = Patient::create($data);

    // Jika memilih "Simpan dan Buat Kunjungan"
    if ($request->boolean('create_visit')) {
        return redirect()
            ->route('visits.create', [
                'patient' => $patient->id
            ])
            ->with(
                'success',
                'Pasien berhasil disimpan. Silakan buat kunjungannya.'
            );
    }

    // Jika hanya memilih "Simpan"
    return redirect()
        ->route('dashboard')
        ->with(
            'success',
            'Pasien baru berhasil disimpan. Nomor rekam medis: '
            . $patient->medical_record_number
        );
}
   
    public function index(Request $request)
{
    // Mengambil kata pencarian dari URL
    $q = $request->get('q');

    // Mengambil data pasien
    $patients = Patient::when($q, function ($query) use ($q) {

        $query->where('name', 'like', "%{$q}%")
              ->orWhere('nik', 'like', "%{$q}%")
              ->orWhere('medical_record_number', 'like', "%{$q}%");

    })
    ->latest()
    ->paginate(15)
    ->withQueryString();

    // Mengirim data ke halaman daftar pasien
    return view('patients.index', compact('patients', 'q'));
}
}
