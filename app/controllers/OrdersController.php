<?php

namespace Controllers;

use Core\Controller;
use Models\Order;

class OrdersController extends Controller
{
    public function index(): void
    {
        $orders = Order::getAll();
        $this->render('orders', [
            'title' => 'Orders',
            'description' => 'This is the orders page',
            'orders' => $orders
        ]);
    }
}

