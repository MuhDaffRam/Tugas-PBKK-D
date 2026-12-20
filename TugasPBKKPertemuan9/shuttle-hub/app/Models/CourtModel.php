<?php

namespace App\Models;

use CodeIgniter\Model;

class CourtModel extends Model
{
    protected $table         = 'courts';
    protected $primaryKey    = 'id';
    protected $allowedFields = ['name', 'surface_type', 'price_per_hour', 'description', 'image', 'status'];
    protected $useTimestamps = true;
}
