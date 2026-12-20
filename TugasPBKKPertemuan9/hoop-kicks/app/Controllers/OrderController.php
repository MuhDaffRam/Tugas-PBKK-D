<?php

namespace App\Controllers;

use App\Models\OrderItemModel;
use App\Models\OrderModel;
use App\Models\ProductModel;

class OrderController extends BaseController
{
    public function checkout()
    {
        $cart = session()->get('cart') ?? [];
        if (empty($cart)) {
            return redirect()->to('/cart')->with('error', 'Keranjang belanja masih kosong.');
        }

        return view('shop/checkout', ['title' => 'Checkout — HoopKicks']);
    }

    public function placeOrder()
    {
        $cart = session()->get('cart') ?? [];
        if (empty($cart)) {
            return redirect()->to('/cart')->with('error', 'Keranjang belanja kosong.');
        }

        $productModel   = new ProductModel();
        $orderModel     = new OrderModel();
        $orderItemModel = new OrderItemModel();

        // Aggregate qty per product_id across multiple sizes
        $qtyByProduct = [];
        foreach ($cart as $entry) {
            $pid = (int) $entry['product_id'];
            $qtyByProduct[$pid] = ($qtyByProduct[$pid] ?? 0) + (int) $entry['qty'];
        }

        $products = [];
        foreach ($qtyByProduct as $pid => $neededQty) {
            $p = $productModel->find($pid);
            if (! $p || (int) $p['stock'] < $neededQty) {
                return redirect()->to('/cart')->with('error', 'Stok tidak mencukupi untuk salah satu produk.');
            }
            $products[$pid] = $p;
        }

        $db = \Config\Database::connect();
        $db->transStart();

        $totalAmount = 0;
        foreach ($cart as $entry) {
            $p = $products[(int) $entry['product_id']];
            $totalAmount += (int) $p['price'] * (int) $entry['qty'];
        }

        $orderCode = 'HK-' . date('Ymd') . '-' . strtoupper(substr(bin2hex(random_bytes(3)), 0, 5));
        $orderId   = $orderModel->insert([
            'order_code'       => $orderCode,
            'user_id'          => (int) session()->get('user_id'),
            'recipient_name'   => trim((string) $this->request->getPost('recipient_name')),
            'phone'            => trim((string) $this->request->getPost('phone')),
            'shipping_address' => trim((string) $this->request->getPost('shipping_address')),
            'total_amount'     => $totalAmount,
            'status'           => 'pending',
            'created_at'       => date('Y-m-d H:i:s'),
        ]);

        foreach ($cart as $entry) {
            $p   = $products[(int) $entry['product_id']];
            $qty = (int) $entry['qty'];
            $orderItemModel->insert([
                'order_id'     => $orderId,
                'product_id'   => (int) $p['id'],
                'product_name' => $p['name'],
                'size_label'   => $entry['size'],
                'unit_price'   => (int) $p['price'],
                'quantity'     => $qty,
                'subtotal'     => (int) $p['price'] * $qty,
            ]);
        }

        foreach ($qtyByProduct as $pid => $neededQty) {
            $productModel->update($pid, ['stock' => (int) $products[$pid]['stock'] - $neededQty]);
        }

        $db->transComplete();
        session()->remove('cart');

        return redirect()->to('/my-orders')->with('success', "Pesanan {$orderCode} berhasil dibuat!");
    }

    public function myOrders(): string
    {
        $orders = (new OrderModel())
            ->where('user_id', (int) session()->get('user_id'))
            ->orderBy('id', 'DESC')
            ->findAll();

        return view('shop/my_orders', [
            'title'  => 'Pesanan Saya — HoopKicks',
            'orders' => $orders,
        ]);
    }
}
