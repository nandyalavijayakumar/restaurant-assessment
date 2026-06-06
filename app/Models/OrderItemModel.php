<?php

namespace App\Models;

use CodeIgniter\Model;

class OrderItemModel extends Model
{
    protected $table = 'order_items';

    protected $allowedFields = [
        'order_id',
        'item_id',
        'size',
        'price',
        'qty',
        'total'
    ];

    protected $returnType = 'array';
}