<?php

namespace App\Models;

use CodeIgniter\Model;

class OrderModel extends Model
{
    protected $table         = 'orders';
    protected $primaryKey    = 'id';
    protected $allowedFields = ['order_code', 'user_id', 'recipient_name', 'phone', 'shipping_address', 'total_amount', 'status', 'created_at'];
}
