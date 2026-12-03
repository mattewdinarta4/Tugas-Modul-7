<?php
namespace App\Http\Controllers;
use App\Models\ClinicNotification;
use App\Models\Visit;
use Illuminate\Support\Carbon;
class DashboardController extends Controller
{
    public function index(){
        $today=Carbon::today();
        $todayVisits=Visit::with(['patient','department','doctor'])->whereDate('visit_date',$today)->orderBy('schedule')->get();
        $stats=[
            'patients'=>$todayVisits->count(),
            'waiting'=>$todayVisits->where('status','Menunggu TTV')->count(),
            'online'=>$todayVisits->where('status','Belum hadir')->count(),
            'not_checked_in'=>$todayVisits->where('status','Belum hadir')->count(),
            'done'=>$todayVisits->where('status','Selesai')->count(),
        ];
        $registrations=collect([
            ['name'=>'Eka Wulandari','department'=>'Umum','time'=>'10:30'],
            ['name'=>'Doni Saputra','department'=>'Gigi','time'=>'11:00'],
        ]);
        $notifications=ClinicNotification::latest()->take(3)->get();
        return view('dashboard.index',compact('todayVisits','stats','registrations','notifications'));
    }
}
