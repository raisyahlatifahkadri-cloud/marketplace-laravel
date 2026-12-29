<h2>Laporan Produk</h2>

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


