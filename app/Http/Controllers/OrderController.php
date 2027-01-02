<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreOrderRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    public function store(StoreOrderRequest $request)
    {
        $data = $request->validated();

        $order = DB::transaction(function () use ($request, $data) {
            $order = $request->user()->orders()->create([
                'address' => $data['address'],
                'payment_method' => $data['payment_method'],
            ]);

            foreach ($data['books'] as $item) {
                $order->books()->attach($item['book_id'], [
                    'quantity' => $item['quantity'],
                    'return_date' => $item['return_date'],
                ]);
            }

            return $order;
        });

        return response()->json([
            'order' => $order->refresh()->load('books'),
        ], 201);
    }

    public function index(Request $request)
    {
        $orders = $request->user()->orders()->with('books')->latest()->get();

        return response()->json(['orders' => $orders]);
    }
}
