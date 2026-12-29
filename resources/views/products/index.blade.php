@extends('layouts.app')

@section('content')
<div class="container py-4">

    {{-- Header --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold mb-1" style="color:#335534;">Produk Saya</h2>
            <p class="text-muted mb-0 small">Kelola seluruh produk yang dijual di toko Anda</p>
        </div>
        <a href="{{ route('products.create') }}"
           class="btn btn-sm fw-semibold px-4 py-2"
           style="background:#335534; color:white; border-radius:10px; border:none;">
            <i class="ti ti-plus me-1"></i> Tambah Produk
        </a>
    </div>


    {{-- Statistik --}}
    <div class="row g-3 mb-4">

        <div class="col-md-4">
            <div class="rounded-4 p-4" style="background:#f0f7f0; border:1px solid #90c295;">
                <p class="small fw-semibold mb-1" style="color:#335534;">Total Produk</p>
                <h2 class="fw-bold mb-0" style="color:#335534;">
                    {{ $products->count() }}
                </h2>
            </div>
        </div>

        <div class="col-md-4">
            <div class="rounded-4 p-4" style="background:#f0faf4; border:1px solid #90c295;">
                <p class="small fw-semibold mb-1" style="color:#1a6b4a;">Produk Aktif</p>
                <h2 class="fw-bold mb-0" style="color:#1a6b4a;">
                    {{ $products->where('stok','>',0)->count() }}
                </h2>
            </div>
        </div>

        <div class="col-md-4">
            <div class="rounded-4 p-4" style="background:#fff5f5; border:1px solid #f5c6c6;">
                <p class="small fw-semibold mb-1" style="color:#c0392b;">Stok Habis</p>
                <h2 class="fw-bold mb-0" style="color:#c0392b;">
                    {{ $products->where('stok',0)->count() }}
                </h2>
            </div>
        </div>

    </div>


    {{-- Pesan sukses --}}
    @if(session('success'))
        <div class="alert alert-success rounded-4 border-0 shadow-sm mb-4">
            <i class="ti ti-circle-check me-2"></i>{{ session('success') }}
        </div>
    @endif


    {{-- Daftar Produk --}}
    <div class="row g-3">

        @forelse($products as $product)

        <div class="col-lg-3 col-md-4 col-sm-6">
            <div class="card border-0 rounded-4 h-100 shadow-sm overflow-hidden">

                {{-- Gambar --}}
                <div style="position:relative;">
                    @if($product->gambar)
                        <img src="{{ asset('storage/'.$product->gambar) }}"
                             class="w-100"
                             style="height:180px; object-fit:cover;">
                    @else
                        <div class="d-flex align-items-center justify-content-center"
                             style="height:180px; background:#f0f7f0;">
                            <i class="ti ti-photo-off" style="font-size:2.5rem; color:#9bbf9b;"></i>
                        </div>
                    @endif

                    {{-- Badge stok --}}
                    <div style="position:absolute; top:10px; right:10px;">
                        @if($product->stok > 0)
                            <span class="badge rounded-pill fw-semibold"
                                  style="background:#e8f5e9; color:#2e7d32; font-size:.7rem;">
                                Stok {{ $product->stok }}
                            </span>
                        @else
                            <span class="badge rounded-pill fw-semibold"
                                  style="background:#fdecea; color:#c0392b; font-size:.7rem;">
                                Stok Habis
                            </span>
                        @endif
                    </div>
                </div>

                <div class="card-body px-3 pt-3 pb-2">

                    <span class="badge rounded-pill mb-2"
                          style="background:#e8f5e9; color:#335534; font-size:.7rem; font-weight:600;">
                        {{ $product->category->name }}
                    </span>

                    <h6 class="fw-bold mb-1 lh-sm" style="color:#1a1a1a; font-size:.9rem;">
                        {{ $product->nama_produk }}
                    </h6>

                    <p class="fw-bold mb-2" style="color:#335534; font-size:1rem;">
                        Rp {{ number_format($product->harga,0,',','.') }}
                    </p>

                    <p class="text-muted mb-0" style="font-size:.78rem; line-height:1.5;">
                        {{ Str::limit($product->deskripsi, 70) }}
                    </p>

                </div>

                <div class="card-footer bg-white border-0 px-3 pb-3 pt-1">
                    <div class="d-flex gap-2">

                        <a href="{{ route('products.show',$product->id) }}"
                           class="btn btn-sm flex-fill"
                           style="background:#f0f7f0; color:#335534; border:1px solid #cde5cd;
                                  border-radius:8px; font-size:.78rem; font-weight:600;">
                            <i class="ti ti-eye me-1"></i>Detail
                        </a>

                        <a href="{{ route('products.edit',$product->id) }}"
                           class="btn btn-sm flex-fill"
                           style="background:#fffbec; color:#7a5c00; border:1px solid #f5e09a;
                                  border-radius:8px; font-size:.78rem; font-weight:600;">
                            <i class="ti ti-edit me-1"></i>Edit
                        </a>

                        <form action="{{ route('products.destroy',$product->id) }}"
                              method="POST" class="flex-fill">
                            @csrf
                            @method('DELETE')
                            <button onclick="return confirm('Hapus produk ini?')"
                                    class="btn btn-sm w-100"
                                    style="background:#fdecea; color:#c0392b;
                                           border:1px solid #f5c6c6; border-radius:8px;
                                           font-size:.78rem; font-weight:600;">
                                <i class="ti ti-trash me-1"></i>Hapus
                            </button>
                        </form>

                    </div>
                </div>

            </div>
        </div>

        @empty

        <div class="col-12">
            <div class="text-center py-5 rounded-4" style="background:#f9fafb; border:1px dashed #ccc;">
                <i class="ti ti-package-off" style="font-size:3rem; color:#aaa;"></i>
                <p class="mt-3 text-muted mb-1 fw-semibold">Belum ada produk</p>
                <p class="text-muted small mb-3">Mulai tambahkan produk pertama Anda</p>
                <a href="{{ route('products.create') }}"
                   class="btn btn-sm px-4 fw-semibold"
                   style="background:#335534; color:white; border-radius:8px;">
                    + Tambah Produk
                </a>
            </div>
        </div>

        @endforelse

    </div>

</div>
@endsection


