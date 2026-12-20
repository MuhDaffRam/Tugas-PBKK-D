<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\CategoryModel;
use App\Models\ProductModel;

class ProductController extends BaseController
{
    public function index(): string
    {
        return view('admin/products', [
            'title'      => 'Kelola Sepatu — HoopKicks',
            'products'   => (new ProductModel())->getCatalog(),
            'categories' => (new CategoryModel())->findAll(),
        ]);
    }

    public function store()
    {
        (new ProductModel())->insert([
            'category_id' => (int) $this->request->getPost('category_id'),
            'sku'         => strtoupper(trim((string) $this->request->getPost('sku'))),
            'brand'       => trim((string) $this->request->getPost('brand')),
            'name'        => trim((string) $this->request->getPost('name')),
            'court_type'  => (string) ($this->request->getPost('court_type') ?: 'All-Court'),
            'price'       => (int) $this->request->getPost('price'),
            'stock'       => (int) $this->request->getPost('stock'),
            'description' => trim((string) $this->request->getPost('description')),
            'is_featured' => $this->request->getPost('is_featured') ? 1 : 0,
        ]);

        return redirect()->to('/admin/products')->with('success', 'Produk sepatu baru ditambahkan.');
    }

    public function delete(int $id)
    {
        (new ProductModel())->delete($id);
        return redirect()->to('/admin/products')->with('success', 'Produk dihapus.');
    }
}
