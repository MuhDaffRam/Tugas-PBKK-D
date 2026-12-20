<?php

namespace App\Controllers\Mahasiswa;

use App\Controllers\BaseController;
use App\Models\FrsDetailModel;
use App\Models\KelasModel;
use App\Models\MahasiswaModel;

class FrsController extends BaseController
{
    private FrsDetailModel $frsModel;
    private KelasModel $kelasModel;
    private MahasiswaModel $mhsModel;

    public function __construct()
    {
        $this->frsModel   = new FrsDetailModel();
        $this->kelasModel = new KelasModel();
        $this->mhsModel   = new MahasiswaModel();
    }

    public function index(): string
    {
        $mhs = $this->mhsModel->getWithRelations((int) session()->get('user_id'));
        return view('mahasiswa/frs', [
            'title'      => 'Pengisian FRS — SIAKAD',
            'mahasiswa'  => $mhs,
            'kelasList'  => $this->kelasModel->getAvailableClasses(),
            'frsDiambil' => $this->frsModel->getTranscript((int) $mhs['id']),
            'sksAktif'   => $this->frsModel->getTotalSksSemester((int) $mhs['id'], (int) $mhs['semester_aktif']),
        ]);
    }

    public function ambil(int $kelasId)
    {
        $mhs   = $this->mhsModel->getWithRelations((int) session()->get('user_id'));
        $kelas = $this->kelasModel->getClassWithQuota($kelasId);
        if (! $mhs || ! $kelas) {
            return redirect()->to('/mahasiswa/frs')->with('error', 'Kelas tidak ditemukan.');
        }

        if ($this->frsModel->where('mahasiswa_id', $mhs['id'])->where('kelas_id', $kelasId)->first()) {
            return redirect()->to('/mahasiswa/frs')->with('error', 'Anda sudah mengambil kelas ini.');
        }

        if ((int) $kelas['terisi'] >= (int) $kelas['kuota']) {
            return redirect()->to('/mahasiswa/frs')->with('error', 'Kuota kelas sudah penuh.');
        }

        $sksAktif = $this->frsModel->getTotalSksSemester((int) $mhs['id'], (int) $mhs['semester_aktif']);
        if (($sksAktif + (int) $kelas['sks']) > (int) $mhs['batas_sks']) {
            return redirect()->to('/mahasiswa/frs')
                ->with('error', 'Gagal mengambil kelas: total SKS melebihi batas maksimal (' . $mhs['batas_sks'] . ' SKS).');
        }

        $this->frsModel->insert([
            'mahasiswa_id' => (int) $mhs['id'],
            'kelas_id'     => $kelasId,
            'semester'     => (int) $mhs['semester_aktif'],
        ]);

        return redirect()->to('/mahasiswa/frs')->with('success', 'Kelas ' . $kelas['nama_mk'] . ' berhasil ditambahkan ke FRS.');
    }

    public function drop(int $frsId)
    {
        $mhs = $this->mhsModel->getWithRelations((int) session()->get('user_id'));
        $row = $this->frsModel->find($frsId);
        if ($row && (int) $row['mahasiswa_id'] === (int) $mhs['id']) {
            $this->frsModel->delete($frsId);
            return redirect()->to('/mahasiswa/frs')->with('success', 'Mata kuliah berhasil di-drop dari FRS.');
        }
        return redirect()->to('/mahasiswa/frs')->with('error', 'Data FRS tidak ditemukan.');
    }

    public function nilai(): string
    {
        $mhs = $this->mhsModel->getWithRelations((int) session()->get('user_id'));
        return view('mahasiswa/nilai', [
            'title'      => 'Nilai & IPK — SIAKAD',
            'mahasiswa'  => $mhs,
            'transkrip'  => $this->frsModel->getTranscript((int) $mhs['id']),
            'ipk'        => $this->frsModel->getIpk((int) $mhs['id']),
        ]);
    }

    public function cetakFrs(): string
    {
        $mhs = $this->mhsModel->getWithRelations((int) session()->get('user_id'));
        return view('mahasiswa/cetak_frs', [
            'mahasiswa'  => $mhs,
            'frsDiambil' => $this->frsModel->getTranscript((int) $mhs['id']),
            'sksAktif'   => $this->frsModel->getTotalSksSemester((int) $mhs['id'], (int) $mhs['semester_aktif']),
        ]);
    }

    public function cetakTranskrip(): string
    {
        $mhs = $this->mhsModel->getWithRelations((int) session()->get('user_id'));
        return view('mahasiswa/cetak_transkrip', [
            'mahasiswa' => $mhs,
            'transkrip' => $this->frsModel->getTranscript((int) $mhs['id']),
            'ipk'       => $this->frsModel->getIpk((int) $mhs['id']),
        ]);
    }
}
