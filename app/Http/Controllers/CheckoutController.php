<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Order;
use App\Models\OrderDetail;
use Illuminate\Http\Request;

class CheckoutController extends Controller
{
    public function index()
    {
        $carts = Cart::where('user_id', auth()->id())->get();

        return view('checkout.index', compact('carts'));
    }

    public function store()
    {
        $carts = Cart::where('user_id', auth()->id())->get();

        $total = 0;

        foreach($carts as $cart)
        {
            $total += $cart->qty * $cart->product->harga;
        }

        $order = Order::create([

            'user_id' => auth()->id(),
            'tanggal_pesan' => now(),
            'total_harga' => $total,
            'status' => 'Pending'

        ]);

        foreach($carts as $cart)
        {
            OrderDetail::create([

                'order_id' => $order->id,
                'product_id' => $cart->product_id,
                'qty' => $cart->qty,
                'harga' => $cart->product->harga,
                'subtotal' => $cart->qty * $cart->product->harga

            ]);
        }

        Cart::where('user_id', auth()->id())->delete();

        return redirect()->route('orders.index')
                        ->with('success', 'Pesanan berhasil dibuat');
    }
}