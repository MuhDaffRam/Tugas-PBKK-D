<?php

namespace App\Controllers;

use App\Models\ProductModel;

class CartController extends BaseController
{
    public function index(): string
    {
        $cart         = session()->get('cart') ?? [];
        $productModel = new ProductModel();
        $items        = [];
        $total        = 0;

        foreach ($cart as $key => $entry) {
            $product = $productModel->find($entry['product_id']);
            if (! $product) {
                continue;
            }
            $qty      = min((int) $entry['qty'], (int) $product['stock']);
            $subtotal = (int) $product['price'] * $qty;
            $total   += $subtotal;

            $items[] = [
                'key'      => $key,
                'product'  => $product,
                'size'     => $entry['size'],
                'qty'      => $qty,
                'subtotal' => $subtotal,
            ];
        }

        return view('shop/cart', [
            'title' => 'Keranjang — HoopKicks',
            'items' => $items,
            'total' => $total,
        ]);
    }

    public function add()
    {
        $productId = (int) $this->request->getPost('product_id');
        $size      = trim((string) ($this->request->getPost('size') ?: 'EU 42'));
        $qty       = max(1, (int) $this->request->getPost('qty'));

        $product = (new ProductModel())->find($productId);
        if (! $product || (int) $product['stock'] < $qty) {
            return redirect()->back()->with('error', 'Stok sepatu tidak mencukupi.');
        }

        $cart = session()->get('cart') ?? [];
        $key  = $productId . '_' . preg_replace('/\s+/', '', $size);

        $cart[$key] = [
            'product_id' => $productId,
            'size'       => $size,
            'qty'        => ($cart[$key]['qty'] ?? 0) + $qty,
        ];

        session()->set('cart', $cart);
        return redirect()->to('/cart')->with('success', $product['name'] . ' ditambahkan ke keranjang.');
    }

    public function remove(string $key)
    {
        $cart = session()->get('cart') ?? [];
        unset($cart[$key]);
        session()->set('cart', $cart);
        return redirect()->to('/cart')->with('success', 'Item dihapus dari keranjang.');
    }
}
