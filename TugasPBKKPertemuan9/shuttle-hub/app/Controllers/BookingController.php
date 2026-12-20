<?php

namespace App\Controllers;

use App\Models\BookingModel;
use App\Models\CourtModel;

class BookingController extends BaseController
{
    private CourtModel $courtModel;
    private BookingModel $bookingModel;

    public function __construct()
    {
        $this->courtModel   = new CourtModel();
        $this->bookingModel = new BookingModel();
    }

    public function create(int $courtId)
    {
        $court = $this->courtModel->find($courtId);
        if (! $court || $court['status'] !== 'available') {
            return redirect()->to('/')->with('error', 'Lapangan tidak tersedia untuk dipesan.');
        }

        return view('bookings/create', [
            'title' => 'Pesan ' . $court['name'],
            'court' => $court,
        ]);
    }

    public function store()
    {
        $courtId       = (int) $this->request->getPost('court_id');
        $bookingDate   = (string) $this->request->getPost('booking_date');
        $startHour     = (int) $this->request->getPost('start_hour');
        $durationHours = max(1, min(6, (int) $this->request->getPost('duration_hours')));
        $endHour       = $startHour + $durationHours;

        $court = $this->courtModel->find($courtId);
        if (! $court || $court['status'] !== 'available') {
            return redirect()->to('/')->with('error', 'Lapangan tidak valid.');
        }

        if ($bookingDate < date('Y-m-d')) {
            return redirect()->back()->withInput()->with('error', 'Tanggal booking tidak boleh di masa lalu.');
        }

        if ($startHour < 7 || $endHour > 22) {
            return redirect()->back()->withInput()
                ->with('error', 'Jam operasional GOR 07:00–22:00. Kurangi durasi atau pilih jam mulai lebih awal.');
        }

        $startTime = sprintf('%02d:00:00', $startHour);
        $endTime   = sprintf('%02d:00:00', $endHour);

        if ($this->bookingModel->isSlotBooked($courtId, $bookingDate, $startTime, $endTime)) {
            return redirect()->back()->withInput()
                ->with('error', 'Jadwal pada jam tersebut sudah dibooking. Silakan pilih jam atau lapangan lain.');
        }

        $proofName = $this->handleProofUpload();
        if ($proofName === false) {
            return redirect()->back()->withInput()
                ->with('error', 'File bukti transfer harus berupa gambar (JPG/PNG) maksimal 2MB.');
        }

        $bookingCode = 'SH-' . date('Ymd') . '-' . strtoupper(substr(bin2hex(random_bytes(3)), 0, 5));

        $this->bookingModel->insert([
            'booking_code'   => $bookingCode,
            'user_id'        => (int) session()->get('user_id'),
            'court_id'       => $courtId,
            'booking_date'   => $bookingDate,
            'start_time'     => $startTime,
            'end_time'       => $endTime,
            'duration_hours' => $durationHours,
            'total_price'    => (int) $court['price_per_hour'] * $durationHours,
            'payment_proof'  => $proofName,
            'status'         => 'pending',
            'notes'          => trim((string) $this->request->getPost('notes')),
        ]);

        return redirect()->to('/my-bookings')->with('success', "Booking {$bookingCode} berhasil dibuat!");
    }

    public function myBookings(): string
    {
        $userId = (int) session()->get('user_id');
        return view('bookings/my_bookings', [
            'title'    => 'Pesanan Saya — ShuttleHub',
            'bookings' => $this->bookingModel->getWithRelations($userId),
        ]);
    }

    public function uploadPayment(int $id)
    {
        $booking = $this->bookingModel->find($id);
        if (! $booking || (int) $booking['user_id'] !== (int) session()->get('user_id')) {
            return redirect()->to('/my-bookings')->with('error', 'Data booking tidak ditemukan.');
        }

        $proofName = $this->handleProofUpload(required: true);
        if ($proofName === false || $proofName === null) {
            return redirect()->to('/my-bookings')->with('error', 'Unggah gambar bukti pembayaran yang valid (maks 2MB).');
        }

        $this->bookingModel->update($id, ['payment_proof' => $proofName]);
        return redirect()->to('/my-bookings')->with('success', 'Bukti transfer berhasil diunggah.');
    }

    public function cancel(int $id)
    {
        $booking = $this->bookingModel->find($id);
        if (! $booking || (int) $booking['user_id'] !== (int) session()->get('user_id')) {
            return redirect()->to('/my-bookings')->with('error', 'Data booking tidak ditemukan.');
        }

        if ($booking['status'] !== 'pending') {
            return redirect()->to('/my-bookings')->with('error', 'Hanya booking berstatus pending yang dapat dibatalkan.');
        }

        $this->bookingModel->update($id, ['status' => 'cancelled']);
        return redirect()->to('/my-bookings')->with('success', 'Booking berhasil dibatalkan.');
    }

    /** @return string|null|false */
    private function handleProofUpload(bool $required = false): string|null|false
    {
        $file = $this->request->getFile('payment_proof');
        if (! $file || $file->getError() === UPLOAD_ERR_NO_FILE) {
            return $required ? false : null;
        }

        if (! $file->isValid() || $file->hasMoved() || $file->getSizeByUnit('kb') > 2048) {
            return false;
        }

        $allowedMime = ['image/jpeg', 'image/png', 'image/webp'];
        if (! in_array($file->getMimeType(), $allowedMime, true)) {
            return false;
        }

        $uploadDir = FCPATH . 'uploads/payments';
        if (! is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }

        $newName = $file->getRandomName();
        $file->move($uploadDir, $newName);
        return $newName;
    }
}
