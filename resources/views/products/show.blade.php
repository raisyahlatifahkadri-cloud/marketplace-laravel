@extends('layouts.app')

@section('content')

<div class="container py-4">

    <div class="card shadow border-0">

        <div class="card-body">

            <div class="row">

                {{-- Gambar Produk --}}
                <div class="col-md-5 text-center">

                    @if($product->gambar)

                        <img src="{{ asset('storage/'.$product->gambar) }}"
                             class="img-fluid rounded shadow"
                             style="max-height:400px; object-fit:cover;">

                    @else

                        <img src="https://placehold.co/500x500?text=No+Image"
                             class="img-fluid rounded shadow">

                    @endif

                </div>


                {{-- Informasi Produk --}}
                <div class="col-md-7">

                    <span class="badge bg-info mb-2">
                        {{ $product->category->nama_kategori }}
                    </span>

                    <h2 class="fw-bold">
                        {{ $product->nama_produk }}
                    </h2>

                    <h3 class="text-success fw-bold mb-3">
                        Rp {{ number_format($product->harga,0,',','.') }}
                    </h3>

                    <hr>

                    {{-- Stok --}}
                    <p>
                        <strong>Stok :</strong>

                        @if($product->stok > 0)

                            <span class="badge bg-success">
                                {{ $product->stok }} tersedia
                            </span>

                        @else

                            <span class="badge bg-danger">
                                Stok Habis
                            </span>

                        @endif
                    </p>


                    {{-- Deskripsi --}}
                    <div class="mt-4">

                        <h5 class="fw-bold">
                            Deskripsi Produk
                        </h5>

                        <p class="text-muted">
                            {{ $product->deskripsi }}
                        </p>

                    </div>


                    {{-- Tombol --}}
                    <div class="mt-4 d-flex gap-2">

                        <a href="{{ route('products.index') }}"
                           class="btn btn-secondary">

                            Kembali

                        </a>

                        <a href="{{ route('products.edit',$product->id) }}"
                           class="btn btn-warning">

                            Edit Produk

                        </a>


                        <form action="{{ route('products.destroy',$product->id) }}"
                              method="POST">

                            @csrf
                            @method('DELETE')

                            <button class="btn btn-danger"
                                    onclick="return confirm('Yakin ingin menghapus produk ini?')">

                                Hapus

                            </button>

                        </form>

                    </div>

                </div>

            </div>

        </div>

    </div>

</div>

@endsection


