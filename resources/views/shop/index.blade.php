@extends('layouts.app')

@section('content')

<h1>

        ðŸ›’ MarketplaceKu

</h1>

<h4>

        Promo Spesial Hari Ini!

</h4>

<div class="p-5 mb-4 rounded shadow text-white"
style="
background-image:url('{{ asset('images/banner.jpg') }}');
background-size:cover;
background-position:center;
height:350px;
">

</div>

<a href="#produk"
class="btn btn-warning rounded-pill">

Belanja Sekarang

</a>

<p>

    Dapatkan Diskon hingga 50% untuk berbagai produk pilihan.

</p>

<form action="{{ route('shop.index') }}"
      method="GET"
      class="mb-4">

<div class="row">

    <div class="col-md-5">

        <input type="text"
               name="keyword"
               class="form-control"
               value="{{ $keyword }}"
               placeholder="Cari produk">

    </div>


    <div class="col-md-4">

        <select name="category_id"
                class="form-control">

            <option value="">

                Semua Kategori

            </option>

            @foreach($categories as $category)

            <option value="{{ $category->id }}"
            {{ $category_id==$category->id ? 'selected' : '' }}>

                {{ $category->nama_kategori }}

            </option>

            @endforeach

        </select>

    </div>


    <div class="col-md-3">

        <button class="btn btn-success rounded-pill w-100">

            Cari

        </button>

    </div>

</div>

</form>

<div class="row">

@foreach($products as $product)

<div class="col-md-3 mb-4 ">

<div class="card border-0 shadow"
style="border-radius:15px; width:16rem;">

@if($product->gambar)

<img src="{{ asset('storage/'.$product->gambar) }}"
     class="card-img-top"
     height="180"
     style="object-fit:cover">

@else

<img src="https://via.placeholder.com/250x250"
     class="card-img-top">

@endif

<div class="card-body">

<h5>

{{ $product->nama_produk }}

</h5>

<h6 style="color: #335534">

Rp {{ number_format($product->harga) }}

</h6>

<p class="text-muted">

Stok : {{ $product->stok }}

</p>

<p>

{{ $product->deskripsi }}

</p>

<form action="{{ route('carts.store') }}"
method="POST">

<a href="{{ route('shop.show',$product->id) }}"
class="btn text-white btn-sm w-100 mb-2"
style="background-color: #335534">

    Detail Produk

</a>

@csrf

<input type="hidden"
       name="product_id"
       value="{{ $product->id }}">

<button
class="btn btn-outline-success btn-sm rounded-pill w-100">

+ Keranjang

</button>

</form>

</div>

</div>

</div>

@endforeach

</div>

@endsection

