<?php

namespace App\Models;

use CodeIgniter\Model;

class ProductModel extends Model
{
    protected $table         = 'products';
    protected $primaryKey    = 'id';
    protected $allowedFields = ['category_id', 'sku', 'brand', 'name', 'court_type', 'price', 'stock', 'description', 'is_featured'];

    public function getCatalog(?string $q = null, ?int $categoryId = null, ?string $courtType = null, ?string $sort = null): array
    {
        $builder = $this->select('products.*, categories.name AS category_name')
            ->join('categories', 'categories.id = products.category_id');

        if (! empty($q)) {
            $builder->groupStart()
                ->like('products.name', $q)
                ->orLike('products.brand', $q)
                ->orLike('products.sku', $q)
                ->groupEnd();
        }
        if ($categoryId) {
            $builder->where('products.category_id', $categoryId);
        }
        if (! empty($courtType)) {
            $builder->where('products.court_type', $courtType);
        }

        match ($sort) {
            'price_asc'  => $builder->orderBy('products.price', 'ASC'),
            'price_desc' => $builder->orderBy('products.price', 'DESC'),
            default      => $builder->orderBy('products.is_featured', 'DESC')->orderBy('products.id', 'DESC'),
        };

        return $builder->findAll();
    }
}
