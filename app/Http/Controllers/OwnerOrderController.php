<?php

namespace App\Http\Controllers;

use App\Http\Requests\UpdateOrderStatusRequest;
use App\Http\Requests\UpdatePaymentStatusRequest;
use App\Models\Order;
use Illuminate\Support\Facades\DB;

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

        DB::transaction(function () use ($order, $status) {
            $locked = Order::lockForUpdate()->findOrFail($order->id);

            $allowed = ['preparing' => 'sent', 'sent' => 'received'];
            abort_if(($allowed[$locked->status] ?? null) !== $status, 422, 'Invalid status change.');

            if ($status === 'sent') {
                foreach ($locked->books()->lockForUpdate()->get() as $book) {
                    abort_if($book->quantity < $book->pivot->quantity, 422, "Not enough copies of {$book->name}.");

                    $book->decrement('quantity', $book->pivot->quantity);
                }
            }

            $locked->update(['status' => $status]);
        });

        return response()->json([
            'message' => 'Order status updated',
            'order' => $order->fresh()->load(['user:id,name,phone', 'books']),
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
