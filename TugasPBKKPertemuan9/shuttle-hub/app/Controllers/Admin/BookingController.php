<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\BookingModel;

class BookingController extends BaseController
{
    public function index(): string
    {
        $bookingModel = new BookingModel();
        return view('admin/bookings', [
            'title'    => 'Verifikasi Booking — ShuttleHub',
            'bookings' => $bookingModel->getWithRelations(),
        ]);
    }

    public function updateStatus(int $id)
    {
        $status  = (string) $this->request->getPost('status');
        $allowed = ['pending', 'confirmed', 'completed', 'cancelled'];
        if (! in_array($status, $allowed, true)) {
            return redirect()->to('/admin/bookings')->with('error', 'Status tidak valid.');
        }

        $bookingModel = new BookingModel();
        $bookingModel->update($id, ['status' => $status]);
        return redirect()->to('/admin/bookings')->with('success', "Status booking diubah menjadi {$status}.");
    }
}
