@extends('layouts.app')

@section('content')

<div class="card shadow border-0">

```
<div class="card-header text-white"
     style="background-color:#335534">

    <h3 class="mb-0">

        ðŸ’³ Pembayaran Pesanan

    </h3>

</div>

<div class="card-body">

    <h4 class="mb-4">

        Total Tagihan :

        <span style="color:#335534">

            Rp {{ number_format($order->total_harga) }}

        </span>

    </h4>

    <form action="{{ route('payments.store') }}"
          method="POST">

        @csrf

        <input type="hidden"
               name="order_id"
               value="{{ $order->id }}">

        <div class="mb-3">

            <label class="form-label">

                Metode Pembayaran

            </label>

            <select name="metode_bayar"
                    class="form-select">

                <option value="Transfer Bank">

                    Transfer Bank

                </option>

                <option value="E-Wallet">

                    E-Wallet

                </option>

                <option value="COD">

                    COD

                </option>

            </select>

        </div>

        <button class="btn btn-success btn-lg rounded-pill">

            âœ… Konfirmasi Pembayaran

        </button>

    </form>

</div>
```

</div>

@endsection


