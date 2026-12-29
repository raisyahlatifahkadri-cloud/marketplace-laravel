<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function index()
    {
        $orders = Order::where('user_id', auth()->id())->get();

        return view('orders.index', compact('orders'));
    }

    public function show($id)
    {
        $order = Order::with('details.product')
        ->findOrFail($id);

        return view(
            'orders.show',
            compact('order')
        );
    }

    public function destroy($id)
    {
        $order = Order::where(
                    'user_id',
                    auth()->id()
                )->findOrFail($id);

        if($order->status != 'Pending')
        {
            return back()->with(
                'error',
                'Pesanan tidak dapat dibatalkan'
            );
        }

        $order->delete();

        return back()->with(
            'success',
            'Pesanan berhasil dibatalkan'
        );
    }
}