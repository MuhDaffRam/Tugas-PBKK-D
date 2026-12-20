<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\DosenModel;
use App\Models\KelasModel;
use App\Models\MahasiswaModel;
use App\Models\MataKuliahModel;

class DashboardController extends BaseController
{
    public function index(): string
    {
        return view('admin/dashboard', [
            'title'          => 'Dashboard Admin — SIAKAD',
            'totalMahasiswa' => (new MahasiswaModel())->countAllResults(),
            'totalDosen'     => (new DosenModel())->countAllResults(),
            'totalMatkul'    => (new MataKuliahModel())->countAllResults(),
            'totalKelas'     => (new KelasModel())->countAllResults(),
        ]);
    }
}
