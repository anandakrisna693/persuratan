<?php

namespace App\Http\Controllers;

use App\Models\Jabatan;
use App\Models\Mahasiswa;
use App\Models\Pegawai;
use App\Models\Surat;
use App\Role;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        // Statistik khusus Admin
        if ($user->role === Role::Admin) {

            $totalMahasiswa = Mahasiswa::count();
            $totalPegawai = Pegawai::count();
            $totalJabatan = Jabatan::count();
            $totalSurat = Surat::count();

        } else {

            $totalMahasiswa = 0;
            $totalPegawai = 0;
            $totalJabatan = 0;
            $totalSurat = 0;
        }

        return view('dashboard', compact(
            'user',
            'totalMahasiswa',
            'totalPegawai',
            'totalJabatan',
            'totalSurat'
        ));
    }
}
