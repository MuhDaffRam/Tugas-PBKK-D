<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\OrderModel;
use App\Models\ProductModel;

class DashboardController extends BaseController
{
    public function index(): string
    {
        $productModel = new ProductModel();
        $orderModel   = new OrderModel();

        $rev = $orderModel->selectSum('total_amount')->where('status !=', 'cancelled')->first();

        return view('admin/dashboard', [
            'title'         => 'Admin Dashboard — HoopKicks',
            'totalProducts' => $productModel->countAllResults(),
            'lowStockCount' => $productModel->where('stock <=', 5)->countAllResults(),
            'totalOrders'   => $orderModel->countAllResults(),
            'revenue'       => (int) ($rev['total_amount'] ?? 0),
        ]);
    }
}
