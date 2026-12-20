<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\CourtModel;

class CourtController extends BaseController
{
    private CourtModel $courtModel;

    public function __construct()
    {
        $this->courtModel = new CourtModel();
    }

    public function index(): string
    {
        return view('admin/courts', [
            'title'  => 'Kelola Lapangan — ShuttleHub',
            'courts' => $this->courtModel->orderBy('id', 'ASC')->findAll(),
        ]);
    }

    public function store()
    {
        $this->courtModel->insert([
            'name'           => trim((string) $this->request->getPost('name')),
            'surface_type'   => trim((string) $this->request->getPost('surface_type')),
            'price_per_hour' => (int) $this->request->getPost('price_per_hour'),
            'description'    => trim((string) $this->request->getPost('description')),
            'status'         => (string) ($this->request->getPost('status') ?: 'available'),
        ]);

        return redirect()->to('/admin/courts')->with('success', 'Lapangan baru berhasil ditambahkan.');
    }

    public function update(int $id)
    {
        $this->courtModel->update($id, [
            'name'           => trim((string) $this->request->getPost('name')),
            'surface_type'   => trim((string) $this->request->getPost('surface_type')),
            'price_per_hour' => (int) $this->request->getPost('price_per_hour'),
            'description'    => trim((string) $this->request->getPost('description')),
            'status'         => (string) ($this->request->getPost('status') ?: 'available'),
        ]);

        return redirect()->to('/admin/courts')->with('success', 'Data lapangan diperbarui.');
    }

    public function delete(int $id)
    {
        $this->courtModel->delete($id);
        return redirect()->to('/admin/courts')->with('success', 'Lapangan berhasil dihapus.');
    }
}
