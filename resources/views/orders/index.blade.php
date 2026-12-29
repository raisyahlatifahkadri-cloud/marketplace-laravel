@extends('layouts.app')

@section('content')

<div class="card shadow border-0">

```
<div class="card-header text-white"
     style="background-color:#335534">

    <h3 class="mb-0">

        ðŸ“¦ Riwayat Pesanan

    </h3>

</div>

<div class="card-body">

    <table class="table table-hover align-middle">

        <thead class="table-success">

            <tr>

                <th>No</th>
                <th>Tanggal</th>
                <th>Total Harga</th>
                <th>Status</th>
                <th>Aksi</th>

            </tr>

        </thead>

        <tbody>

        @foreach($orders as $order)

        <tr>

            <td>{{ $loop->iteration }}</td>

            <td>

                {{ $order->tanggal_pesan }}

            </td>

            <td>

                Rp {{ number_format($order->total_harga) }}

            </td>

            <td>

                @if($order->status=='Pending')

                    <span class="badge bg-warning">

                        Pending

                    </span>

                @else

                    <span class="badge bg-success">

                        Lunas

                    </span>

                @endif

            </td>

            <td>

                <a href="{{ route('orders.show',$order->id) }}"
                   class="btn btn-primary btn-sm rounded-pill">

                    Detail

                </a>

                @if($order->status=='Pending')

                <a href="{{ route('payments.create',$order->id) }}"
                   class="btn btn-success btn-sm rounded-pill">

                    Bayar

                </a>

                @endif

                @if($order->status=='Pending')

                <form action="{{ route('orders.destroy',$order->id) }}"
                    method="POST"
                    class="d-inline">

                    @csrf
                    @method('DELETE')

                    <button class="btn btn-danger btn-sm rounded-pill"
                            onclick="return confirm('Batalkan pesanan ini?')">

                        âŒ Batalkan

                    </button>

                </form>

                @endif

            </td>

        </tr>

        @endforeach

        </tbody>

    </table>

</div>
```

</div>

@endsection


