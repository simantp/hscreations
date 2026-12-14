<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;

class OrderConfirmationController extends Controller
{
    public function show(string $orderNumber)
    {
        $order = Order::with(['items', 'shippingAddress'])
            ->where('order_number', $orderNumber)
            ->firstOrFail();

        return view('pages.order-confirmation', compact('order'));
    }
}
