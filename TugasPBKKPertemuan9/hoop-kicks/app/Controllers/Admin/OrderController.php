<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\OrderItemModel;
use App\Models\OrderModel;
use App\Models\ProductModel;

class OrderController extends BaseController
{
    public function index(): string
    {
        return view('admin/orders', [
            'title'  => 'Kelola Pesanan — HoopKicks',
            'orders' => (new OrderModel())->orderBy('id', 'DESC')->findAll(),
        ]);
    }

    public function updateStatus(int $id)
    {
        $orderModel = new OrderModel();
        $order      = $orderModel->find($id);
        $newStatus  = (string) $this->request->getPost('status');

        if (! $order) {
            return redirect()->to('/admin/orders')->with('error', 'Pesanan tidak ditemukan.');
        }

        // Restock automatically if transitioning into cancelled
        if ($newStatus === 'cancelled' && $order['status'] !== 'cancelled') {
            $items        = (new OrderItemModel())->where('order_id', $id)->findAll();
            $productModel = new ProductModel();
            foreach ($items as $item) {
                $p = $productModel->find($item['product_id']);
                if ($p) {
                    $productModel->update($p['id'], ['stock' => (int) $p['stock'] + (int) $item['quantity']]);
                }
            }
        }

        $orderModel->update($id, ['status' => $newStatus]);
        return redirect()->to('/admin/orders')->with('success', "Status pesanan {$order['order_code']} diubah ke {$newStatus}.");
    }
}
