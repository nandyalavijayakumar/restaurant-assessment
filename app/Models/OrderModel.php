<?php

namespace App\Models;

use CodeIgniter\Model;

class OrderModel extends Model
{
    protected $table = 'orders';

    protected $allowedFields = [
        'order_id',
        'order_date',
        'order_status'
    ];

    protected $returnType = 'array';
}