<h2>Laporan Pembayaran</h2>

<table class="table table-bordered">

<tr>

    <th>No</th>
    <th>Metode Bayar</th>
    <th>Tanggal Bayar</th>
    <th>Jumlah Bayar</th>
    <th>Status</th>

</tr>

@foreach($payments as $payment)

<tr>

    <td>{{ $loop->iteration }}</td>

    <td>{{ $payment->metode_bayar }}</td>

    <td>{{ $payment->tanggal_bayar }}</td>

    <td>{{ $payment->jumlah_bayar }}</td>

    <td>{{ $payment->status_bayar }}</td>

</tr>

@endforeach

</table>


