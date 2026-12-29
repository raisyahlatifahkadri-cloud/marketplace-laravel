@extends('layouts.app')

@section('content')

<h2>Tambah Kategori</h2>

<form action="{{ route('categories.store') }}"
      method="POST">

    @csrf

    <div class="mb-3">

        <label class="form-label">

            Nama Kategori

        </label>

        <input type="text"
               name="nama_kategori"
               class="form-control">

    </div>


    <div class="mb-3">

        <label class="form-label">

            Deskripsi

        </label>

        <textarea name="deskripsi"
                  class="form-control"
                  rows="4"></textarea>

    </div>


    <button type="submit"
            class="btn btn-primary">

        Simpan

    </button>

    <a href="{{ route('categories.index') }}"
       class="btn btn-secondary">

        Kembali

    </a>

</form>

@endsection

