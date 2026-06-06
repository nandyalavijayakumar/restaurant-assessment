<?php

namespace App\Controllers\Api;

use App\Controllers\BaseController;
use App\Models\OrderModel;
use App\Models\OrderItemModel;
use App\Models\PaymentModel;

class Orders extends BaseController
{
    public function index()
    {
        $orderModel = new OrderModel();
        $itemModel = new OrderItemModel();
        $paymentModel = new PaymentModel();

        $orders = $orderModel->findAll();

        $result = [];

        foreach ($orders as $order) {

            $items = $itemModel
                ->where('order_id', $order['order_id'])
                ->findAll();

            $payments = $paymentModel
                ->where('order_id', $order['order_id'])
                ->findAll();

            $result[] = [
                'order_id' => $order['order_id'],
                'order_date' => $order['order_date'],
                'status' => $order['order_status'],
                'items' => $items,
                'payments' => $payments
            ];
        }

        return $this->response->setJSON([
            'success' => true,
            'data' => $result
        ]);
    }
}