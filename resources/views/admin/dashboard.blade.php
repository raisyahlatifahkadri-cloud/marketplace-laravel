@extends('layouts.app')

@section('content')

<h2 class="mb-4">Dashboard Admin</h2>

<div class="row">

    <div class="col-md-3 mb-4">

        <div class="card border-0 shadow"
        style="border-radius:20px">

            <div class="card-body">

                <h5>Total User</h5>

                <h1 class="text-success">
                {{ $jumlahUser }}
                </h1>

            </div>

        </div>

    </div>


    <div class="col-md-3 mb-4">

        <div class="card text-center shadow">

            <div class="card-body">

                <h5>Total Seller</h5>

                <h1 class="text-success">
                {{ $jumlahSeller }}
                </h1>

            </div>

        </div>

    </div>


    <div class="col-md-3 mb-4">

        <div class="card text-center shadow">

            <div class="card-body">

                <h5>Total Customer</h5>

                <h1 class="text-success">
                {{ $jumlahCustomer }}
                </h1>

            </div>

        </div>

    </div>


    <div class="col-md-3 mb-4">

        <div class="card text-center shadow">

            <div class="card-body">

                <h5>Total Produk</h5>

                <h1 class="text-success">
                {{ $jumlahProduk }}
                </h1>

            </div>

        </div>

    </div>


    <div class="col-md-4 mb-4">

        <div class="card text-center shadow">

            <div class="card-body">

                <h5>Total Pesanan</h5>

                <h1 class="text-success">
                {{ $jumlahPesanan }}
                </h1>

            </div>

        </div>

    </div>


    <div class="col-md-4 mb-4">

        <div class="card text-center shadow">

            <div class="card-body">

                <h5>Total Pembayaran</h5>

                <h1 class="text-success">
                {{ $jumlahPembayaran }}
                </h1>

            </div>

        </div>

    </div>


    <div class="col-md-4 mb-4">

        <div class="card text-center shadow">

            <div class="card-body">

                <h5>Total Pendapatan</h5>

                <h3>

                    Rp {{ number_format($totalPendapatan) }}

                </h3>

            </div>

        </div>

    </div>

    <div class="card shadow mb-4">

        <div class="card-header">

            User Terbaru

        </div>

        <div class="card-body">

            <ul>

            @foreach($usersTerbaru as $user)

                <li>

                    {{ $user->name }}

                </li>

            @endforeach

            </ul>

        </div>

    </div>

    <div class="card shadow mb-4">

        <div class="card-header">

            Produk Terbaru

        </div>

        <div class="card-body">

            <ul>

            @foreach($productsTerbaru as $product)

                <li>

                    {{ $product->nama_produk }}

                </li>

            @endforeach

            </ul>

        </div>

    </div>

    <div class="card shadow mb-4">

        <div class="card-header">

            Pesanan Terbaru

        </div>

        <div class="card-body">

            <ul>

            @foreach($ordersTerbaru as $order)

                <li>

                    Order #{{ $order->id }}

                </li>

            @endforeach

            </ul>

        </div>

    </div>

    <div class="card shadow">

        <div class="card-header">

            Pembayaran Terbaru

        </div>

        <div class="card-body">

            <ul>

            @foreach($paymentsTerbaru as $payment)

                <li>

                    {{ $payment->metode_bayar }}

                    -
                    Rp {{ number_format($payment->jumlah_bayar) }}

                </li>

            @endforeach

            </ul>

        </div>

    </div>

</div>

@endsection

