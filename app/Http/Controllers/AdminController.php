<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Product;
use App\Models\Order;
use App\Models\Payment;

class AdminController extends Controller
{
    public function index()
    {
        $jumlahUser = User::count();

        $jumlahSeller = User::where('role','seller')->count();

        $jumlahCustomer = User::where('role','customer')->count();

        $jumlahProduk = Product::count();

        $jumlahPesanan = Order::count();

        $jumlahPembayaran = Payment::count();

        $totalPendapatan = Payment::sum('jumlah_bayar');

        //Data terbaru
        $usersTerbaru = User::latest()->take(5)->get();

        $productsTerbaru = Product::latest()->take(5)->get();

        $ordersTerbaru = Order::latest()->take(5)->get();

        $paymentsTerbaru = Payment::latest()->take(5)->get();

        return view(
            'admin.dashboard',
            compact(
                'jumlahUser',
                'jumlahSeller',
                'jumlahCustomer',
                'jumlahProduk',
                'jumlahPesanan',
                'jumlahPembayaran',
                'totalPendapatan',
                'usersTerbaru',
                'productsTerbaru',
                'ordersTerbaru',
                'paymentsTerbaru'
            )
        );
    }
}