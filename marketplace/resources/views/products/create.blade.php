@extends('layouts.app')

@section('content')

<h2>Tambah Produk</h2>

<form action="{{ route('products.store') }}"
      method="POST"
      enctype="multipart/form-data">

    @csrf

    <div class="mb-3">

        <label>Nama Produk</label>

        <input type="text"
               name="nama_produk"
               class="form-control">

    </div>


    <div class="mb-3">

        <label>Kategori</label>

        <select name="category_id"
                class="form-control">

            @foreach($categories as $category)

                <option value="{{ $category->id }}">

                    {{ $category->nama_kategori }}

                </option>

            @endforeach

        </select>

    </div>


    <div class="mb-3">

        <label>Harga</label>

        <input type="number"
               name="harga"
               class="form-control">

    </div>


    <div class="mb-3">

        <label>Stok</label>

        <input type="number"
               name="stok"
               class="form-control">

    </div>


    <div class="mb-3">

        <label>Deskripsi</label>

        <textarea name="deskripsi"
                  class="form-control"></textarea>

    </div>

    <div class="mb-3">

        <label>Gambar Produk</label>

        <input type="file"
            name="gambar"
            class="form-control">

    </div>

    <button class="btn btn-primary">

        Simpan

    </button>

</form>

@endsection