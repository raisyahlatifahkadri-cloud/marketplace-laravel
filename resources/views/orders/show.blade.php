@extends('layouts.app')

@section('content')

<div class="card shadow border-0">

```
<div class="card-header text-white"
     style="background-color:#335534">

    <h3>

        ðŸ“¦ Detail Pesanan

    </h3>

</div>

<div class="card-body">

    <p>

        <b>Tanggal Pesan :</b>

        {{ $order->tanggal_pesan }}

    </p>

    <p>

        <b>Status :</b>

        {{ $order->status }}

    </p>

    <table class="table table-bordered">

        <thead class="table-success">

            <tr>

                <th>No</th>
                <th>Produk</th>
                <th>Qty</th>
                <th>Harga</th>
                <th>Subtotal</th>

            </tr>

        </thead>

        <tbody>

            @foreach($order->details as $detail)

            <tr>

                <td>{{ $loop->iteration }}</td>

                <td>

                    {{ $detail->product->nama_produk }}

                </td>

                <td>

                    {{ $detail->qty }}

                </td>

                <td>

                    Rp {{ number_format($detail->harga) }}

                </td>

                <td>

                    Rp {{ number_format($detail->qty * $detail->harga) }}

                </td>

            </tr>

            @endforeach

        </tbody>

    </table>

    <h4 class="text-end">

        Total :

        <span style="color:#335534">

            Rp {{ number_format($order->total_harga) }}

        </span>

    </h4>

    <a href="{{ route('orders.index') }}"
       class="btn btn-secondary rounded-pill">

        â† Kembali

    </a>

</div>
```

</div>

@endsection


