<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function index()
    {
        $orders = auth()->user()->orders()
            ->with('items.product')
            ->latest()
            ->paginate(10);

        return view('store.orders', compact('orders'));
    }

    public function show(Order $order)
    {
        $this->authorize('view', $order);

        $order->load('items.product', 'payment');

        return view('store.order-show', compact('order'));
    }

    public function success(Order $order)
    {
        $this->authorize('view', $order);

        $order->load('items.product');

        return view('store.order-success', compact('order'));
    }
}
