<?php

namespace App\Controllers;

use App\Models\CourtModel;

class Home extends BaseController
{
    public function index(): string
    {
        $courtModel = new CourtModel();
        return view('home', [
            'title'  => 'ShuttleHub — Booking Lapangan Badminton',
            'courts' => $courtModel->orderBy('id', 'ASC')->findAll(),
        ]);
    }
}
