@extends('layouts.app')

@section('content')

<div class="row">

    <div class="col-md-5">

        @if($product->gambar)

            <img src="{{ asset('storage/'.$product->gambar) }}"
                 class="img-fluid">

        @else

            <img src="https://via.placeholder.com/500x350"
                 class="img-fluid">

        @endif

    </div>


    <div class="col-md-7">

        <h2>

            {{ $product->nama_produk }}

        </h2>

        <h3 class="text-success">

            Rp {{ number_format($product->harga) }}

        </h3>

        <p>

            Stok :

            {{ $product->stok }}

        </p>

        <hr>

        <h5>Deskripsi Produk</h5>

        <p>

            {{ $product->deskripsi }}

        </p>

        <form action="{{ route('carts.store') }}"
              method="POST">

            @csrf

            <input type="hidden"
                   name="product_id"
                   value="{{ $product->id }}">

            <button class="btn btn-success">

                Tambah ke Keranjang

            </button>

        </form>

    </div>

</div>

@endsection

