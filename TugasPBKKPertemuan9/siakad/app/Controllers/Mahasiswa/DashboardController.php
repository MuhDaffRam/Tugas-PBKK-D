<?php

namespace App\Controllers\Mahasiswa;

use App\Controllers\BaseController;
use App\Models\FrsDetailModel;
use App\Models\MahasiswaModel;

class DashboardController extends BaseController
{
    public function index(): string
    {
        $userId    = (int) session()->get('user_id');
        $mhs       = (new MahasiswaModel())->getWithRelations($userId);
        $frsModel  = new FrsDetailModel();
        $sksAktif  = $mhs ? $frsModel->getTotalSksSemester((int) $mhs['id'], (int) $mhs['semester_aktif']) : 0;
        $ipk       = $mhs ? $frsModel->getIpk((int) $mhs['id']) : 0.00;

        return view('mahasiswa/dashboard', [
            'title'     => 'Dashboard Mahasiswa — SIAKAD',
            'mahasiswa' => $mhs,
            'sksAktif'  => $sksAktif,
            'ipk'       => $ipk,
        ]);
    }
}
