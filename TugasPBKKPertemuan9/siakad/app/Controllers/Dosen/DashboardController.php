<?php

namespace App\Controllers\Dosen;

use App\Controllers\BaseController;
use App\Models\DosenModel;
use App\Models\KelasModel;
use App\Models\MahasiswaModel;

class DashboardController extends BaseController
{
    public function index(): string
    {
        $userId     = (int) session()->get('user_id');
        $dosen      = (new DosenModel())->where('user_id', $userId)->first();
        $dosenId    = (int) ($dosen['id'] ?? 0);
        $kelasList  = array_values(array_filter((new KelasModel())->getAvailableClasses(), fn ($k) => (int) $k['dosen_id'] === $dosenId));
        $perwalian  = (new MahasiswaModel())->where('dosen_wali_id', $dosenId)->findAll();

        return view('dosen/dashboard', [
            'title'     => 'Dashboard Dosen — SIAKAD',
            'dosen'     => $dosen,
            'kelasList' => $kelasList,
            'perwalian' => $perwalian,
        ]);
    }
}
