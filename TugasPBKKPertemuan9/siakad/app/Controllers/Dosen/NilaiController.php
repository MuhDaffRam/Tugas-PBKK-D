<?php

namespace App\Controllers\Dosen;

use App\Controllers\BaseController;
use App\Models\FrsDetailModel;
use App\Models\KelasModel;

class NilaiController extends BaseController
{
    public function kelas(int $kelasId): string
    {
        $kelas = (new KelasModel())->getClassWithQuota($kelasId);
        $peserta = (new FrsDetailModel())
            ->select('frs_detail.*, mahasiswa.nrp, mahasiswa.nama')
            ->join('mahasiswa', 'mahasiswa.id = frs_detail.mahasiswa_id')
            ->where('frs_detail.kelas_id', $kelasId)
            ->findAll();

        return view('dosen/nilai', [
            'title'   => 'Input Nilai — SIAKAD',
            'kelas'   => $kelas,
            'peserta' => $peserta,
        ]);
    }

    public function update(int $frsId)
    {
        $nilaiAngka = max(0, min(100, (float) $this->request->getPost('nilai_angka')));
        $konversi   = FrsDetailModel::konversiNilai($nilaiAngka);

        $frsModel = new FrsDetailModel();
        $row      = $frsModel->find($frsId);
        if (! $row) {
            return redirect()->to('/dosen/dashboard')->with('error', 'Data peserta tidak ditemukan.');
        }

        $frsModel->update($frsId, [
            'nilai_angka' => $nilaiAngka,
            'nilai_huruf' => $konversi['huruf'],
            'bobot_mutu'  => $konversi['bobot'],
        ]);

        return redirect()->to('/dosen/nilai/' . $row['kelas_id'])
            ->with('success', "Nilai {$nilaiAngka} ({$konversi['huruf']}) berhasil disimpan.");
    }
}
