<?php

namespace App\Models;

use CodeIgniter\Model;

class BookingModel extends Model
{
    protected $table         = 'bookings';
    protected $primaryKey    = 'id';
    protected $allowedFields = [
        'booking_code',
        'user_id',
        'court_id',
        'booking_date',
        'start_time',
        'end_time',
        'duration_hours',
        'total_price',
        'payment_proof',
        'status',
        'notes',
    ];
    protected $useTimestamps = true;

    public function isSlotBooked(int $courtId, string $date, string $startTime, string $endTime): bool
    {
        return $this->where('court_id', $courtId)
            ->where('booking_date', $date)
            ->where('status !=', 'cancelled')
            ->where('start_time <', $endTime)
            ->where('end_time >', $startTime)
            ->countAllResults() > 0;
    }

    public function getWithRelations(?int $userId = null): array
    {
        $builder = $this->select('bookings.*, courts.name AS court_name, courts.surface_type, users.name AS customer_name, users.phone AS customer_phone')
            ->join('courts', 'courts.id = bookings.court_id')
            ->join('users', 'users.id = bookings.user_id')
            ->orderBy('bookings.booking_date', 'DESC')
            ->orderBy('bookings.start_time', 'DESC');

        if ($userId !== null) {
            $builder->where('bookings.user_id', $userId);
        }

        return $builder->findAll();
    }
}
