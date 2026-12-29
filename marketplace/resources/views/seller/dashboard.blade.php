@extends('layouts.app')

@section('content')

<div class="container py-4">

    {{-- Header --}}
    <div class="d-flex align-items-center justify-content-between mb-5">
        <div>
            <h1 class="fw-bold mb-1" style="color:#335534; font-size:2rem;">
                Dashboard Seller
            </h1>
            <p class="text-secondary mb-0">
                Selamat datang kembali, <strong>{{ auth()->user()->name }}</strong> 👋
            </p>
        </div>
        <div class="text-end d-none d-md-block">
            <small class="text-muted">{{ now()->translatedFormat('l, d F Y') }}</small>
        </div>
    </div>

    {{-- Stat Cards --}}
    <div class="row g-4 mb-5">

        {{-- Produk --}}
        <div class="col-6 col-md-4 col-lg-2-4">
            <div class="card border-0 rounded-4 h-100"
                 style="background: linear-gradient(135deg, #335534, #4e7d50); color:white;">
                <div class="card-body text-center py-4">
                    <div style="font-size:2.5rem;">📦</div>
                    <p class="mb-1 mt-2 small fw-semibold opacity-75">Produk Saya</p>
                    <h2 class="fw-bold mb-0">{{ $jumlahProduk }}</h2>
                </div>
            </div>
        </div>

        {{-- Pesanan --}}
        <div class="col-6 col-md-4 col-lg-2-4">
            <div class="card border-0 rounded-4 h-100"
                 style="background: linear-gradient(135deg, #1a6b4a, #2d9e6b); color:white;">
                <div class="card-body text-center py-4">
                    <div style="font-size:2.5rem;">🛒</div>
                    <p class="mb-1 mt-2 small fw-semibold opacity-75">Total Pesanan</p>
                    <h2 class="fw-bold mb-0">{{ $jumlahPesanan }}</h2>
                </div>
            </div>
        </div>

        {{-- Total Terjual --}}
        <div class="col-6 col-md-4 col-lg-2-4">
            <div class="card border-0 rounded-4 h-100"
                 style="background: linear-gradient(135deg, #0d6e6e, #1a9e9e); color:white;">
                <div class="card-body text-center py-4">
                    <div style="font-size:2.5rem;">📊</div>
                    <p class="mb-1 mt-2 small fw-semibold opacity-75">Item Terjual</p>
                    <h2 class="fw-bold mb-0">{{ $totalTerjual }}</h2>
                </div>
            </div>
        </div>

        {{-- Pendapatan --}}
        <div class="col-6 col-md-6 col-lg-2-4">
            <div class="card border-0 rounded-4 h-100"
                 style="background: linear-gradient(135deg, #7b4f12, #c47a1e); color:white;">
                <div class="card-body text-center py-4">
                    <div style="font-size:2.5rem;">💰</div>
                    <p class="mb-1 mt-2 small fw-semibold opacity-75">Total Pendapatan</p>
                    <h4 class="fw-bold mb-0">Rp {{ number_format($totalPendapatan) }}</h4>
                </div>
            </div>
        </div>

        {{-- Rata-rata --}}
        <div class="col-12 col-md-6 col-lg-2-4">
            <div class="card border-0 rounded-4 h-100"
                 style="background: linear-gradient(135deg, #5a3472, #8b52b3); color:white;">
                <div class="card-body text-center py-4">
                    <div style="font-size:2.5rem;">📈</div>
                    <p class="mb-1 mt-2 small fw-semibold opacity-75">Rata-rata / Pesanan</p>
                    <h4 class="fw-bold mb-0">Rp {{ number_format($rataPendapatan) }}</h4>
                </div>
            </div>
        </div>

    </div>

    {{-- Pesanan Terbaru --}}
    <div class="card border-0 rounded-4 shadow-sm">
        <div class="card-header bg-white border-0 rounded-top-4 pt-4 px-4 pb-0">
            <div class="d-flex align-items-center justify-content-between">
                <h5 class="fw-bold mb-0" style="color:#335534;">
                    🕐 Pesanan Terbaru
                </h5>
                <span class="badge rounded-pill"
                      style="background-color:#e8f5e9; color:#335534;">
                    5 Terakhir
                </span>
            </div>
            <hr class="mt-3 mb-0">
        </div>

        <div class="card-body px-4">
            @forelse($pesananTerbaru as $item)
            <div class="d-flex align-items-center justify-content-between py-3
                        {{ !$loop->last ? 'border-bottom' : '' }}">
                <div class="d-flex align-items-center gap-3">
                    <div class="rounded-3 d-flex align-items-center justify-content-center"
                         style="width:46px; height:46px;
                                background-color:#e8f5e9; font-size:1.3rem;">
                        🛍️
                    </div>
                    <div>
                        <p class="mb-0 fw-semibold text-dark" style="font-size:.95rem;">
                            {{ $item->product->name ?? 'Produk' }}
                        </p>
                        <small class="text-muted">
                            {{ $item->created_at->diffForHumans() }}
                            &bull; {{ $item->qty }} item
                        </small>
                    </div>
                </div>
                <div class="text-end">
                    <p class="mb-0 fw-bold" style="color:#335534;">
                        Rp {{ number_format($item->qty * $item->harga) }}
                    </p>
                    <small class="text-muted">
                        @ Rp {{ number_format($item->harga) }}
                    </small>
                </div>
            </div>
            @empty
            <div class="text-center py-5 text-muted">
                <div style="font-size:3rem;">🛒</div>
                <p class="mt-2 mb-0">Belum ada pesanan masuk.</p>
            </div>
            @endforelse
        </div>
    </div>

</div>

{{-- Custom CSS untuk 5 kolom --}}
<style>
    @media (min-width: 992px) {
        .col-lg-2-4 {
            flex: 0 0 auto;
            width: 20%;
        }
    }
</style>

@endsection