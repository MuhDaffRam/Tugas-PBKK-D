<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\BookingModel;
use App\Models\CourtModel;
use App\Models\UserModel;

class DashboardController extends BaseController
{
    public function index(): string
    {
        $courtModel   = new CourtModel();
        $bookingModel = new BookingModel();
        $userModel    = new UserModel();

        $revenueRow = $bookingModel->selectSum('total_price')
            ->whereIn('status', ['confirmed', 'completed'])
            ->first();

        return view('admin/dashboard', [
            'title'          => 'Dashboard Admin — ShuttleHub',
            'totalCourts'    => $courtModel->countAllResults(),
            'totalBookings'  => $bookingModel->countAllResults(),
            'pendingCount'   => $bookingModel->where('status', 'pending')->countAllResults(),
            'totalCustomers' => $userModel->where('role', 'customer')->countAllResults(),
            'revenue'        => (int) ($revenueRow['total_price'] ?? 0),
            'recentBookings' => array_slice($bookingModel->getWithRelations(), 0, 5),
        ]);
    }
}
