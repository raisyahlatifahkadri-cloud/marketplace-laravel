@extends('layouts.app')

@section('content')

{{-- Hero Banner --}}
<div class="position-relative overflow-hidden mb-5"
     style="border-radius:20px; height:340px;">

    <img src="{{ asset('images/home.jpg') }}"
         class="w-100 h-100"
         style="object-fit:cover; object-position:center;">

    <div class="position-absolute top-0 start-0 w-100 h-100"
         style="background:rgba(30,60,30,0.55); border-radius:20px;"></div>

    <div class="position-absolute top-50 start-50 translate-middle text-center text-white px-3">
        <p class="fw-semibold mb-2 small text-uppercase ls-wide"
           style="letter-spacing:.12em; opacity:.85;">
            Belanja Lebih Mudah
        </p>
        <h1 class="fw-bold mb-3" style="font-size:2.4rem; line-height:1.2;">
            🛒 MarketplaceKu
        </h1>
        <p class="mb-4" style="opacity:.9; font-size:1.05rem;">
            Temukan produk terbaik dengan harga terbaik!
        </p>
        <a href="#produk"
           class="btn px-5 py-2 fw-semibold"
           style="background:white; color:#335534; border-radius:50px;
                  font-size:.95rem; border:none;">
            Jelajahi Produk
        </a>
    </div>

</div>


{{-- Section Header --}}
<div class="d-flex align-items-center justify-content-between mb-4" id="produk">
    <div>
        <h2 class="fw-bold mb-1" style="color:#335534;">Produk Terbaru</h2>
        <p class="text-muted small mb-0">Temukan koleksi produk pilihan kami</p>
    </div>
    <span class="badge rounded-pill px-3 py-2"
          style="background:#f0f7f0; color:#335534; font-size:.8rem; font-weight:600;">
        {{ $products->count() }} Produk
    </span>
</div>


{{-- Product Grid --}}
<div class="row g-3">

    @forelse($products as $product)

    <div class="col-lg-3 col-md-4 col-sm-6">
        <div class="card border-0 h-100 overflow-hidden"
             style="border-radius:16px; border:1px solid #e8f0e8 !important;
                    transition:transform .2s, box-shadow .2s;"
             onmouseenter="this.style.transform='translateY(-4px)';this.style.boxShadow='0 8px 24px rgba(51,85,52,.12)'"
             onmouseleave="this.style.transform='';this.style.boxShadow=''">

            {{-- Gambar --}}
            @if($product->gambar)
                <img src="{{ asset('storage/'.$product->gambar) }}"
                     class="w-100"
                     style="height:190px; object-fit:cover;">
            @else
                <div class="d-flex align-items-center justify-content-center"
                     style="height:190px; background:#f0f7f0;">
                    <i class="ti ti-photo-off" style="font-size:2.5rem; color:#9bbf9b;"></i>
                </div>
            @endif

            <div class="card-body px-3 pt-3 pb-2">

                {{-- Kategori --}}
                @if($product->category)
                    <span class="badge rounded-pill mb-2"
                          style="background:#f0f7f0; color:#335534;
                                 font-size:.7rem; font-weight:600;">
                        {{ $product->category->name }}
                    </span>
                @endif

                {{-- Nama --}}
                <h6 class="fw-bold mb-1"
                    style="font-size:.9rem; color:var(--color-text-primary);
                           display:-webkit-box; -webkit-line-clamp:2;
                           -webkit-box-orient:vertical; overflow:hidden;">
                    {{ $product->nama_produk }}
                </h6>

                {{-- Harga --}}
                <p class="fw-bold mb-0" style="color:#335534; font-size:1rem;">
                    Rp {{ number_format($product->harga,0,',','.') }}
                </p>

            </div>

            <div class="card-footer border-0 bg-white px-3 pb-3 pt-1">
                <a href="{{ route('products.show',$product->id) }}"
                   class="btn w-100 fw-semibold"
                   style="background:#335534; color:white; border:none;
                          border-radius:10px; font-size:.85rem; padding:.5rem;">
                    <i class="ti ti-eye me-1"></i> Lihat Detail
                </a>
            </div>

        </div>
    </div>

    @empty

    <div class="col-12">
        <div class="text-center py-5 rounded-4"
             style="background:#f9fafb; border:1px dashed #ccc;">
            <i class="ti ti-mood-empty" style="font-size:3rem; color:#aaa;"></i>
            <p class="mt-3 text-muted mb-0 fw-semibold">Belum ada produk tersedia</p>
        </div>
    </div>

    @endforelse

</div>

@endsection