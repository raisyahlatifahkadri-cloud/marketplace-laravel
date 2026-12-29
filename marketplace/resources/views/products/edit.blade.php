@extends('layouts.app')

@section('content')

<h2>Edit Produk</h2>

<form action="{{ route('products.update', $product->id) }}"
      method="POST"
      enctype="multipart/form-data">

    @csrf
    @method('PUT')

    <div class="mb-3">

        <label>Nama Produk</label>

        <input type="text"
               name="nama_produk"
               class="form-control"
               value="{{ $product->nama_produk }}">

    </div>


    <div class="mb-3">

        <label>Kategori</label>

        <select name="category_id"
                class="form-control">

            @foreach($categories as $category)

                <option value="{{ $category->id }}"
                    {{ $category->id == $product->category_id ? 'selected' : '' }}>

                    {{ $category->nama_kategori }}

                </option>

            @endforeach

        </select>

    </div>


    <div class="mb-3">

        <label>Harga</label>

        <input type="number"
               name="harga"
               class="form-control"
               value="{{ $product->harga }}">

    </div>


    <div class="mb-3">

        <label>Stok</label>

        <input type="number"
               name="stok"
               class="form-control"
               value="{{ $product->stok }}">

    </div>


    <div class="mb-3">

        <label>Deskripsi</label>

        <textarea name="deskripsi"
                  class="form-control"
                  rows="4">{{ $product->deskripsi }}</textarea>

    </div>

    @if($product->image)

    <div class="mb-3">

        <label class="form-label">
            Gambar Saat Ini
        </label>

        <br>

        <img src="{{ asset('storage/'.$product->image) }}"
            width="150"
            class="rounded shadow">

    </div>

    @endif

   <div class="mb-3">

        <label class="form-label">
            Ganti Gambar Produk
        </label>

        <input type="file"
            name="image"
            class="form-control">

        <small class="text-muted">
            Kosongkan jika tidak ingin mengganti gambar.
        </small>

    </div>


    <button class="btn btn-primary">

        Update

    </button>

    <a href="{{ route('products.index') }}"
       class="btn btn-secondary">

        Kembali

    </a>

</form>

@endsection