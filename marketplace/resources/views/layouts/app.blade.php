<!DOCTYPE html>
<html>
<head>

    <title>MarketplaceKu</title>

    <link
    href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
    rel="stylesheet">

</head>
<body style="background-color: #F7F6E3">

<nav class="navbar navbar-expand-lg navbar-dark shadow"
style="background: #335534">

<div class="container">

<a class="navbar-brand" href="{{ route('home') }}">

🛒 MarketplaceKu

</a>

<form class="d-flex">

<input
class="form-control me-2"
type="search"
placeholder="Cari produk">

<button
class= "btn btn-light">

Cari

</button>

</form>


<div class="collapse navbar-collapse">

<ul class="navbar-nav me-auto">

<li class="nav-item">

<a class="nav-link"
href="{{ route('home') }}">

Home

</a>

</li>

<li class="nav-item">

<a class="nav-link"
href="{{ route('about') }}">

About

</a>

</li>

@auth

    @if(auth()->user()->role=='admin')

        <li class="nav-item">
            <a class="nav-link"
               href="{{ route('admin.dashboard') }}">
                Dashboard
            </a>
        </li>

        <li class="nav-item">
            <a class="nav-link"
               href="{{ route('categories.index') }}">
                Kategori
            </a>
        </li>

        <li class="nav-item">
            <a class="nav-link"
               href="{{ route('reports.products') }}">
                Laporan
            </a>
        </li>

    @elseif(auth()->user()->role=='seller')

        <li class="nav-item">
            <a class="nav-link"
               href="{{ route('seller.dashboard') }}">
                Dashboard Seller
            </a>
        </li>

        <li class="nav-item">
            <a class="nav-link"
               href="{{ route('products.index') }}">
                Produk Saya
            </a>
        </li>

    @elseif(auth()->user()->role=='customer')

        <li class="nav-item">
            <a class="nav-link"
               href="{{ route('shop.index') }}">
                Shop
            </a>
        </li>

        <li class="nav-item">
            <a class="nav-link"
               href="{{ route('carts.index') }}">
                Keranjang
            </a>
        </li>

        <li class="nav-item">
            <a class="nav-link"
               href="{{ route('orders.index') }}">
                Pesanan Saya
            </a>
        </li>

    @endif

@endauth

</ul>

@auth

<form method="POST"
      action="{{ route('logout') }}">

    @csrf

@auth

<div class="dropdown">

    <a class="btn text-white dropdown-toggle"
       href="#"
       role="button"
       data-bs-toggle="dropdown">

        @if(auth()->user()->foto)

            <img src="{{ asset('storage/'.auth()->user()->foto) }}"
                 width="35"
                 height="35"
                 class="rounded-circle me-2">

        @else

            <img src="https://ui-avatars.com/api/?name={{ auth()->user()->name }}"
                 width="35"
                 height="35"
                 class="rounded-circle me-2">

        @endif

        {{ auth()->user()->name }}

    </a>

    <ul class="dropdown-menu">

        <li>

            <h6 class="dropdown-header">

                {{ auth()->user()->role }}

            </h6>

        </li>

        <li>

            <a class="dropdown-item"
               href="{{ route('profile.edit') }}">

                👤 Profile Saya

            </a>

        </li>

        <li>

            <hr class="dropdown-divider">

        </li>

        <li>

            <form method="POST"
                  action="{{ route('logout') }}">

                @csrf

                <button class="dropdown-item">

                    🚪 Logout

                </button>

            </form>

        </li>

    </ul>

</div>

@endauth

</form>

@endauth

@guest

<ul class="navbar-nav ms-auto">

    <li class="nav-item">

        <a class="nav-link"
           href="{{ route('login') }}">

            Login

        </a>

    </li>

    <li class="nav-item">

        <a class="nav-link"
           href="{{ route('register') }}">

            Register

        </a>

    </li>

</ul>

@endguest

</div>

</div>

</nav>


<div class="container mt-4">

@if(session('success'))

<div class="alert alert-success alert-dismissible fade show">

    {{ session('success') }}

    <button
    type="button"
    class="btn-close"
    data-bs-dismiss="alert">

    </button>

</div>

@endif

@yield('content')

</div>

<footer
class="text-center text-white mt-5 p-4"
style="background-color: #335534; font-family: Comic Sans MS">

    <h5>

        🛒 MarketplaceKu 

    </h5>

    <p>
        Sistem Marketplace Berbasis Web Laravel
    </p>

    <p1>
        Najla Mutiara Thamrin(25343024)
    </p1>

    <p>
        Universitas Negeri Padang
    </p>

    <small>

        © 2026

    </small>

</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>