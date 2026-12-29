<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Product;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function index()
    {
        $carts = Cart::where('user_id', auth()->id())->get();

        return view('carts.index', compact('carts'));
    }

    public function store(Request $request)
    {
        $cart = Cart::where('user_id', auth()->id())
                    ->where('product_id', $request->product_id)
                    ->first();

        if($cart)
        {
            $cart->qty += 1;

            $cart->save();
        }
        else
        {
            Cart::create([

                'user_id' => auth()->id(),

                'product_id' => $request->product_id,

                'qty' => 1

            ]);
        }

        return redirect()->route('carts.index');
    }

    public function destroy(string $id)
    {
        Cart::findOrFail($id)->delete();

        return redirect()->route('carts.index');
    }

    public function update(Request $request, Cart $cart)
    {
        $cart->update([

            'qty' => $request->qty

        ]);

        return redirect()->route('carts.index')
                        ->with('success', 'Produk berhasil ditambahkan ke keranjang');
    }
}
