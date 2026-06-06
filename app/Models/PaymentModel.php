<?php

namespace App\Models;

use CodeIgniter\Model;

class PaymentModel extends Model
{
    protected $table = 'payments';

    protected $allowedFields = [
        'payment_id',
        'order_id',
        'amount_due',
        'tips',
        'discount',
        'total_paid',
        'payment_type',
        'payment_status'
    ];

    protected $returnType = 'array';
}