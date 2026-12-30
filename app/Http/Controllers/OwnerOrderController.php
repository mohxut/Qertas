<?php

namespace App\Http\Controllers;

use App\Http\Requests\UpdateOrderStatusRequest;
use App\Http\Requests\UpdatePaymentStatusRequest;
use App\Models\Order;

class OwnerOrderController extends Controller
{
    public function index()
    {
        $orders = Order::with(['user:id,name,phone', 'books'])
            ->latest()
            ->get();

        return response()->json(['orders' => $orders]);
    }

    public function updateStatus(UpdateOrderStatusRequest $request, Order $order)
    {
        $status = $request->validated()['status'];

        // TODO: لما B يخلص OrderService::markAsSent استبدل السطر الجاي بـ:
        // if ($status === 'sent') { app(OrderService::class)->markAsSent($order); } else { ... }
        $order->update(['status' => $status]);

        return response()->json([
            'message' => 'Order status updated',
            'order' => $order->load(['user:id,name,phone', 'books']),
        ]);
    }

    public function updatePaymentStatus(UpdatePaymentStatusRequest $request, Order $order)
    {
        $order->update($request->validated());

        return response()->json([
            'message' => 'Payment status updated',
            'order' => $order->load(['user:id,name,phone', 'books']),
        ]);
    }
}
