@extends('layouts.app')

@section('content')

<div class="card shadow border-0">

```
<div class="card-header text-white"
     style="background-color:#335534">

    <h3 class="mb-0">

        ðŸ’³ Checkout Pesanan

    </h3>

</div>

<div class="card-body">

    <table class="table table-hover align-middle">

        <thead class="table-success">

            <tr>

                <th>Produk</th>
                <th>Qty</th>
                <th>Harga</th>
                <th>Subtotal</th>

            </tr>

        </thead>

        <tbody>

        @php
            $total = 0;
        @endphp

        @foreach($carts as $cart)

        <tr>

            <td>

                {{ $cart->product->nama_produk }}

            </td>

            <td>

                {{ $cart->qty }}

            </td>

            <td>

                Rp {{ number_format($cart->product->harga) }}

            </td>

            <td>

                Rp {{ number_format($cart->qty * $cart->product->harga) }}

            </td>

        </tr>

        @php

            $total += $cart->qty * $cart->product->harga;

        @endphp

        @endforeach

        </tbody>

    </table>

    <hr>

    <div class="text-end">

        <h3>

            Total Pembayaran :

            <span style="color:#335534">

                Rp {{ number_format($total) }}

            </span>

        </h3>

    </div>

    <form action="{{ route('checkout.store') }}"
          method="POST">

        @csrf

        <button class="btn btn-success btn-lg rounded-pill mt-3">

            ðŸ›’ Buat Pesanan

        </button>

    </form>

</div>
```

</div>

@endsection


