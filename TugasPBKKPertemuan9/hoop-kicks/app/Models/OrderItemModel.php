<?php

namespace App\Models;

use CodeIgniter\Model;

class OrderItemModel extends Model
{
    protected $table         = 'order_items';
    protected $primaryKey    = 'id';
    protected $allowedFields = ['order_id', 'product_id', 'product_name', 'size_label', 'unit_price', 'quantity', 'subtotal'];
}
