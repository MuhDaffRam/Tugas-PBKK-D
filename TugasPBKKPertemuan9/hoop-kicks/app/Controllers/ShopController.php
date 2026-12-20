<?php

namespace App\Controllers;

use App\Models\CategoryModel;
use App\Models\ProductModel;

class ShopController extends BaseController
{
    public function index(): string
    {
        $q         = $this->request->getGet('q');
        $catId     = $this->request->getGet('category') ? (int) $this->request->getGet('category') : null;
        $courtType = $this->request->getGet('court');
        $sort      = $this->request->getGet('sort');

        return view('shop/index', [
            'title'      => 'HoopKicks — Basketball Footwear Store',
            'products'   => (new ProductModel())->getCatalog($q, $catId, $courtType, $sort),
            'categories' => (new CategoryModel())->findAll(),
            'q'          => $q,
            'catId'      => $catId,
            'courtType'  => $courtType,
            'sort'       => $sort,
        ]);
    }

    public function detail(int $id)
    {
        $product = (new ProductModel())->find($id);
        if (! $product) {
            return redirect()->to('/')->with('error', 'Sepatu tidak ditemukan.');
        }

        return view('shop/detail', [
            'title'   => $product['name'] . ' — HoopKicks',
            'product' => $product,
        ]);
    }
}
