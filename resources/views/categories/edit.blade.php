@extends('layouts.app')

@section('content')

<h2>Edit Kategori</h2>

<form action="{{ route('categories.update', $category->id) }}"
      method="POST">

    @csrf
    @method('PUT')

    <div class="mb-3">

        <label class="form-label">

            Nama Kategori

        </label>

        <input type="text"
               name="nama_kategori"
               class="form-control"
               value="{{ $category->nama_kategori }}">

    </div>


    <div class="mb-3">

        <label class="form-label">

            Deskripsi

        </label>

        <textarea name="deskripsi"
                  class="form-control"
                  rows="4">{{ $category->deskripsi }}</textarea>

    </div>


    <button type="submit"
            class="btn btn-primary">

        Update

    </button>

    <a href="{{ route('categories.index') }}"
       class="btn btn-secondary">

        Kembali

    </a>

</form>

@endsection

