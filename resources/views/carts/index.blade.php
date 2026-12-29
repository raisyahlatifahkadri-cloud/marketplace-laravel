@extends('layouts.app')

@section('content')

<div class="card shadow border-0">

```
<div class="card-header text-white"
     style="background-color:#335534">

    <h3 class="mb-0">

        ðŸ›’ Keranjang Belanja

    </h3>

</div>

<div class="card-body">

    <table class="table table-hover align-middle">

        <thead class="table-success">

            <tr>

                <th>No</th>
                <th>Produk</th>
                <th>Harga</th>
                <th>Qty</th>
                <th>Subtotal</th>
                <th>Aksi</th>

            </tr>

        </thead>

        <tbody>

        @php
            $total = 0;
        @endphp

        @foreach($carts as $cart)

        <tr>

            <td>{{ $loop->iteration }}</td>

            <td>

                {{ $cart->product->nama_produk }}

            </td>

            <td>

                Rp {{ number_format($cart->product->harga) }}

            </td>

            <td>

                <form action="{{ route('carts.update',$cart->id) }}"
                      method="POST">

                    @csrf
                    @method('PATCH')

                    <input type="number"
                           name="qty"
                           value="{{ $cart->qty }}"
                           min="1"
                           class="form-control">

                    <button class="btn btn-warning btn-sm mt-2">

                        Update

                    </button>

                </form>

            </td>

            <td>

                Rp {{ number_format($cart->qty * $cart->product->harga) }}

            </td>

            <td>

                <form action="{{ route('carts.destroy',$cart->id) }}"
                      method="POST">

                    @csrf
                    @method('DELETE')

                    <button class="btn btn-danger btn-sm">

                        Hapus

                    </button>

                </form>

            </td>

        </tr>

        @php

            $total += $cart->qty * $cart->product->harga;

        @endphp

        @endforeach

        </tbody>

    </table>

    <hr>

    <div class="d-flex justify-content-between align-items-center">

        <h4>

            Total Belanja :

            <span style="color:#335534">

                Rp {{ number_format($total) }}

            </span>

        </h4>

        <a href="{{ route('checkout.index') }}"
           class="btn btn-success rounded-pill">

            ðŸ›’ Checkout

        </a>

    </div>

</div>
```

</div>

@endsection


