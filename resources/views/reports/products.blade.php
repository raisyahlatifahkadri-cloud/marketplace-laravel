@extends('layouts.app')

@section('content')

<h2>Laporan Produk</h2>

<a href="{{ route('reports.products.pdf') }}"
class="btn btn-danger mb-3 me-3">

    Cetak product.PDF

</a>

<table class="table table-bordered">

<tr>

    <th>No</th>
    <th>Produk</th>
    <th>Harga</th>
    <th>Stok</th>

</tr>

@foreach($products as $product)

<tr>

    <td>{{ $loop->iteration }}</td>

    <td>{{ $product->nama_produk }}</td>

    <td>{{ $product->harga }}</td>

    <td>{{ $product->stok }}</td>

</tr>

@endforeach

</table>

@endsection

