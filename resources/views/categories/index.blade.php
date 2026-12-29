@extends('layouts.app')

@section('content')

<h2>Daftar Kategori</h2>

<a href="{{ route('categories.create') }}"
class="btn text-white mb-3"
style="background-color: #335534">

    Tambah Kategori

</a>

<table class="table table-bordered">

    <thead>

        <tr>
            <th>No</th>
            <th>Nama Kategori</th>
            <th>Deskripsi</th>
            <th>Aksi</th>
        </tr>

    </thead>

    <tbody>

        @foreach($categories as $category)

        <tr>

            <td>{{ $loop->iteration }}</td>

            <td>{{ $category->nama_kategori }}</td>

            <td>{{ $category->deskripsi }}</td>

            <td>

                <a href="{{ route('categories.edit',$category->id) }}"
                class="btn btn-warning btn-sm">

                    Edit

                </a>

                <form action="{{ route('categories.destroy',$category->id) }}"
                      method="POST"
                      style="display:inline">

                    @csrf
                    @method('DELETE')

                    <button class="btn btn-danger btn-sm">

                        Hapus

                    </button>

                </form>

            </td>

        </tr>

        @endforeach

    </tbody>

</table>

@endsection

