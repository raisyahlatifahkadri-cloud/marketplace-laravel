<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Payment;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    public function create($id)
    {
        $order = Order::findOrFail($id);

        return view(
            'payments.create', 
            compact('order')
        );
    }

    public function store(Request $request)
    {
        $order = Order::findOrFail($request->order_id);
    
        Payment::create([

            'order_id' => $order->id, 
            'metode_bayar' => $request->metode_bayar, 
            'tanggal_bayar' => now(), 
            'jumlah_bayar' => $order->total_harga, 
            'status_bayar' => 'Lunas'
        ]);

        $order->update([

            'status' => 'Lunas'

        ]);

        return redirect()
        ->route('orders.index')
        ->with(
            'success',
            'Pembayaran berhasil dilakukan'
        );
    }
}