@extends('layouts.app')

@section('content')

<h2>Laporan Pesanan</h2>

<a href="{{ route('reports.orders.pdf') }}"
class="btn btn-danger mb-3">

    Cetak Order.PDF

</a>

<table class="table table-bordered">

<tr>

    <th>No</th>
    <th>User</th>
    <th>Tanggal</th>
    <th>Total</th>
    <th>Status</th>

</tr>

@foreach($orders as $order)

<tr>

    <td>{{ $loop->iteration }}</td>

    <td>{{ $order->user->name }}</td>

    <td>{{ $order->tanggal_pesan }}</td>

    <td>{{ $order->total_harga }}</td>

    <td>{{ $order->status }}</td>

</tr>

@endforeach

</table>

@endsection

