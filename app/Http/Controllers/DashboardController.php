<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index() {
        $totalUser         = User::count();
        $totalAdmin        = User::where('jabatan','Admin')->count();
        $totalKaryawan     = User::where('jabatan','Karyawan')->count();
        $totalDitugaskan   = User::where('jabatan','Karyawan')
                                ->where('is_tugas',True)
                                ->count();
        $kuota_Etos_Sesi1        = 200;
        $peserta_Etos_Sesi1        = 132;
        // $Kuota_Etos_Sesi2        = 100;

        $data = [
            "title"                 => "Dashboard",
            "menuDashboard"         => "active",
            "totalUser"             => $totalUser,
            "totalAdmin"            => $totalAdmin,
            "totalKaryawan"         => $totalKaryawan,
            "totalDitugaskan"       => $totalDitugaskan,
            "totalBelumDitugaskan"  => max($totalKaryawan - $totalDitugaskan, 0),
            "kuota_Etos_Sesi1"      => $kuota_Etos_Sesi1,
            "peserta_Etos_Sesi1"    => $peserta_Etos_Sesi1,
            "sisaKuota_Etos_Sesi1"  => max($kuota_Etos_Sesi1 - $peserta_Etos_Sesi1, 0),
            


            // "totalBelumDitugaskan"   => User::where('jabatan','Karyawan')->where('is_tugas',False)->count(),
        ];

        return view('dashboard', $data);
    }
}
