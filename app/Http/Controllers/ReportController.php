<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Order;
use App\Models\Payment;
use Barryvdh\DomPDF\Facade\Pdf;

class ReportController extends Controller
{
    public function products()
    {
        $products = Product::all();

        return view(
            'reports.products',
            compact('products')
        );
    }

    public function orders()
    {
        $orders = Order::all();

        return view(
            'reports.orders',
            compact('orders')
        );
    }

    public function payments()
    {
        $payments = Payment::all();

        return view(
            'reports.payments',
            compact('payments')
        );
    }

    public function productsPdf()
    {
        $products = Product::all();

        $pdf = Pdf::loadView(
            'reports.products_pdf',
            compact('products')
        );

        return $pdf->download('laporan_produk.pdf');
    }

    public function ordersPdf()
    {
        $orders = Order::all();

        $pdf = Pdf::loadView(
            'reports.orders_pdf',
            compact('orders')
        );

        return $pdf->download('laporan_pesanan.pdf');
    }

    public function paymentsPdf()
    {
        $payments = Payment::all();

        $pdf = Pdf::loadView(
            'reports.payments_pdf',
            compact('payments')
        );

        return $pdf->download('laporan_pembayaran.pdf');
    }
}