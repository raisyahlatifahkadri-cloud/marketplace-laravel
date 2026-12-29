<!DOCTYPE html>
<html>
<head>
    <title>MarketplaceKu</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@latest/tabler-icons.min.css">
    <style>
        body { background-color: #F7F6E3; }

        /* ===== FOOTER ===== */
        .site-footer {
            background: linear-gradient(135deg, #5c2d00 0%, #7b3f00 50%, #6b3500 100%);
            color: white;
            margin-top: 4rem;
            position: relative;
            overflow: hidden;
        }
        .site-footer::before {
            content: '';
            position: absolute;
            top: -40px;
            left: 0;
            right: 0;
            height: 40px;
            background: #F7F6E3;
            border-radius: 0 0 50% 50% / 0 0 40px 40px;
        }
        .footer-top {
            padding: 3rem 0 2rem;
            border-bottom: 1px solid rgba(255,255,255,.12);
        }
        .footer-brand-name {
            font-size: 1.4rem;
            font-weight: 900;
            letter-spacing: -.3px;
        }
        .footer-tagline {
            color: rgba(255,255,255,.65);
            font-size: .85rem;
            margin-top: .3rem;
        }
        .footer-divider-v {
            width: 1px;
            background: rgba(255,255,255,.15);
            align-self: stretch;
            margin: 0 1rem;
        }
        .footer-nav-title {
            font-size: .72rem;
            font-weight: 700;
            letter-spacing: 1.2px;
            text-transform: uppercase;
            color: #f5a623;
            margin-bottom: .75rem;
        }
        .footer-nav-link {
            display: block;
            color: rgba(255,255,255,.72);
            text-decoration: none;
            font-size: .85rem;
            padding: .2rem 0;
            transition: color .2s;
        }
        .footer-nav-link:hover { color: white; }
        .footer-badge {
            display: inline-block;
            background: rgba(245,166,35,.18);
            border: 1px solid rgba(245,166,35,.35);
            color: #f5c842;
            border-radius: 8px;
            padding: .6rem 1rem;
            font-size: .8rem;
            font-weight: 600;
        }
        .footer-bottom {
            padding: 1.1rem 0;
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: .5rem;
        }
        .footer-copy {
            color: rgba(255,255,255,.5);
            font-size: .78rem;
            margin: 0;
        }
        .footer-author {
            color: rgba(255,255,255,.65);
            font-size: .78rem;
        }
        .footer-author strong { color: #f5a623; }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark shadow" style="background: #7b3f00">
    <div class="container">
        <a class="navbar-brand fw-bold" href="{{ route('home') }}">
            <i class="ti ti-shopping-cart me-1"></i> MarketplaceKu
        </a>

        <form class="d-flex">
            <input class="form-control me-2" type="search" placeholder="Cari produk">
            <button class="btn btn-light">Cari</button>
        </form>

        <div class="collapse navbar-collapse">
            <ul class="navbar-nav me-auto">
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('home') }}">Home</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('about') }}">About</a>
                </li>

                @auth
                    @if(auth()->user()->role=='admin')
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('admin.dashboard') }}">Dashboard</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('categories.index') }}">Kategori</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('reports.products') }}">Laporan</a>
                        </li>
                    @elseif(auth()->user()->role=='seller')
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('seller.dashboard') }}">Dashboard Seller</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('products.index') }}">Produk Saya</a>
                        </li>
                    @elseif(auth()->user()->role=='customer')
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('shop.index') }}">Shop</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('carts.index') }}">Keranjang</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('orders.index') }}">Pesanan Saya</a>
                        </li>
                    @endif
                @endauth
            </ul>

            @auth
                <div class="dropdown">
                    <a class="btn text-white dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                        @if(auth()->user()->foto)
                            <img src="{{ asset('storage/'.auth()->user()->foto) }}" width="35" height="35" class="rounded-circle me-2">
                        @else
                            <img src="https://ui-avatars.com/api/?name={{ auth()->user()->name }}" width="35" height="35" class="rounded-circle me-2">
                        @endif
                        {{ auth()->user()->name }}
                    </a>
                    <ul class="dropdown-menu">
                        <li><h6 class="dropdown-header">{{ auth()->user()->role }}</h6></li>
                        <li><a class="dropdown-item" href="{{ route('profile.edit') }}"><i class="ti ti-user me-1"></i> Profile Saya</a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button class="dropdown-item"><i class="ti ti-logout me-1"></i> Logout</button>
                            </form>
                        </li>
                    </ul>
                </div>
            @endauth

            @guest
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a class="nav-link" href="{{ route('login') }}">Login</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('register') }}">Register</a></li>
                </ul>
            @endguest
        </div>
    </div>
</nav>

<div class="container-fluid px-4 mt-4">
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @yield('content')
</div>

{{-- FOOTER --}}
<footer class="site-footer">
    <div class="container">
        <div class="footer-top">
            <div class="row g-4 align-items-start">

                {{-- Brand --}}
                <div class="col-lg-4 col-md-12">
                    <div class="footer-brand-name">
                        <i class="ti ti-shopping-cart me-1"></i> MarketplaceKu
                    </div>
                    <p class="footer-tagline">Platform marketplace kue & makanan terpercaya.<br>Pesan mudah, dikirim cepat.</p>
                    <div class="mt-3 footer-badge">
                        <i class="ti ti-school me-1"></i> Final Year Project &middot; 2026 
                    </div>
                </div>

                <div class="footer-divider-v d-none d-lg-block"></div>

                {{-- Navigasi --}}
                <div class="col-lg-2 col-6">
                    <div class="footer-nav-title">Navigasi</div>
                    <a href="{{ route('home') }}" class="footer-nav-link"><i class="ti ti-home me-1"></i> Beranda</a>
                    <a href="{{ route('about') }}" class="footer-nav-link"><i class="ti ti-info-circle me-1"></i> Tentang Kami</a>
                    <a href="{{ route('shop.index') }}" class="footer-nav-link"><i class="ti ti-building-store me-1"></i> Toko</a>
                </div>

                {{-- Akun --}}
                <div class="col-lg-2 col-6">
                    <div class="footer-nav-title">Akun</div>
                    @guest
                        <a href="{{ route('login') }}" class="footer-nav-link"><i class="ti ti-lock me-1"></i> Login</a>
                        <a href="{{ route('register') }}" class="footer-nav-link"><i class="ti ti-pencil me-1"></i> Daftar</a>
                    @endguest
                    @auth
                        <a href="{{ route('profile.edit') }}" class="footer-nav-link"><i class="ti ti-user me-1"></i> Profil</a>
                        @if(auth()->user()->role=='customer')
                            <a href="{{ route('orders.index') }}" class="footer-nav-link"><i class="ti ti-package me-1"></i> Pesanan</a>
                            <a href="{{ route('carts.index') }}" class="footer-nav-link"><i class="ti ti-shopping-cart me-1"></i> Keranjang</a>
                        @endif
                    @endauth
                </div>

                {{-- Kontak --}}
                <div class="col-lg-3 col-md-12">
                    <div class="footer-nav-title">Informasi</div>
                    <p class="footer-nav-link" style="cursor:default;"><i class="ti ti-clock me-1"></i> Senin &ndash; Jumat, 08.00 &ndash; 17.00</p>
                    <p class="footer-nav-link" style="cursor:default;"><i class="ti ti-truck me-1"></i> Pre-order mulai Juli 2026</p>
                </div>

            </div>
        </div>

        {{-- Bottom Bar --}}
        <div class="footer-bottom">
            <p class="footer-copy">&copy; 2026 MarketplaceKu &middot; Semua hak dilindungi</p>
        </div>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>