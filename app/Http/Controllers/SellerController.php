<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\OrderDetail;

class SellerController extends Controller
{
    public function index()
    {
        $jumlahProduk = Product::where(
            'user_id',
            auth()->id()
        )->count();

        $orderDetails = OrderDetail::whereHas(
            'product',
            function($query) {
                $query->where(
                    'user_id',
                    auth()->id()
                );
            }
        )->get();

        $jumlahPesanan = $orderDetails->count();

        $totalPendapatan = $orderDetails->sum(function($detail) {
            return $detail->qty * $detail->harga;
        });

        $totalTerjual = $orderDetails->sum('qty');

        $rataPendapatan = 0;

        if($jumlahPesanan > 0)
        {
            $rataPendapatan =
            $totalPendapatan /
            $jumlahPesanan;
        }

        $pesananTerbaru = $orderDetails
                            ->sortByDesc('created_at')
                            ->take(5);

        return view(
            'seller.dashboard',
            compact(
                'jumlahProduk',
                'jumlahPesanan',
                'totalPendapatan',
                'totalTerjual',
                'rataPendapatan',
                'pesananTerbaru'
            )
        );
    }
}