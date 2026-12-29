@extends('layouts.app')

@section('content')

{{-- Hero Slider --}}
<div class="hero-wrapper mb-4">
<div id="heroSlider" class="hero-slider">

{{-- Slide 1 --}}
<div class="hero-slide active-slide">
<div class="hero-inner">
<img src="https://images.unsplash.com/photo-1578985545062-69928b1d9587?w=1200&q=80" class="hero-img" alt="Kue Lezat">
<div class="hero-overlay" style="background:linear-gradient(to right, rgba(123,63,0,.93) 50%, rgba(123,63,0,.3) 80%, transparent);"></div>
<div class="hero-content">
<span class="hero-badge"><i class="ti ti-star-filled me-1"></i> FRESH EVERY DAY</span>
<h1 class="hero-title">Pesan Kue &<br><span class="hero-accent">Makanan</span> Lezat</h1>
<p class="hero-sub">Dikirim langsung ke pintu rumahmu</p>
<p class="hero-note"><i class="ti ti-gift me-1"></i> Gratis ongkir untuk order pertama!</p>
<div class="hero-btns">
<a href="#produk" class="btn-hero-primary"><i class="ti ti-shopping-cart me-1"></i> Pesan Sekarang</a>
<a href="#kategori" class="btn-hero-ghost">Lihat Menu</a>
</div>
</div>
</div>
</div>

{{-- Slide 2 --}}
<div class="hero-slide">
<div class="hero-inner">
<img src="https://images.unsplash.com/photo-1464349095431-e9a21285b5f3?w=1200&q=80" class="hero-img" alt="Promo Kue">
<div class="hero-overlay" style="background:linear-gradient(to right, rgba(110,31,107,.93) 50%, rgba(110,31,107,.3) 80%, transparent);"></div>
<div class="hero-content">
<span class="hero-badge" style="background:#f39c12;"><i class="ti ti-tag me-1"></i> PROMO SPESIAL</span>
<h1 class="hero-title">Diskon <span class="hero-accent">30%</span><br>Kue Ulang Tahun</h1>
<p class="hero-sub">Untuk semua varian kue custom</p>
<p class="hero-note"><i class="ti ti-calendar me-1"></i> Berlaku 01 - 30 Juni 2026</p>
<div class="hero-btns">
<a href="#produk" class="btn-hero-primary" style="background:#f39c12;"><i class="ti ti-cake me-1"></i> Order Sekarang</a>
</div>
</div>
</div>
</div>

{{-- Slide 3 --}}
<div class="hero-slide">
<div class="hero-inner">
<img src="https://images.unsplash.com/photo-1495474472287-4d71bcdd2085?w=1200&q=80" class="hero-img" alt="Minuman Segar">
<div class="hero-overlay" style="background:linear-gradient(to right, rgba(26,107,58,.93) 50%, rgba(26,107,58,.3) 80%, transparent);"></div>
<div class="hero-content">
<span class="hero-badge"><i class="ti ti-coffee me-1"></i> MINUMAN SEGAR</span>
<h1 class="hero-title">Minuman &<br><span class="hero-accent">Jus Buah</span> Segar</h1>
<p class="hero-sub">Pilihan minuman sehat dan segar</p>
<p class="hero-note"><i class="ti ti-check me-1"></i> Tersedia setiap hari!</p>
<div class="hero-btns">
<a href="#produk" class="btn-hero-primary"><i class="ti ti-shopping-bag me-1"></i> Lihat Produk</a>
</div>
</div>
</div>
</div>

</div>

<button class="hero-nav hero-prev" onclick="slideHero(-1)">&#8249;</button>
<button class="hero-nav hero-next" onclick="slideHero(1)">&#8250;</button>

<div class="hero-dots">
<span class="hero-dot active-dot" onclick="goToSlide(0)"></span>
<span class="hero-dot" onclick="goToSlide(1)"></span>
<span class="hero-dot" onclick="goToSlide(2)"></span>
</div>
</div>

{{-- Stats Bar --}}
<div class="stats-bar mb-4">
<div class="stat-item">
<i class="ti ti-clipboard-list stat-icon"></i>
<div>
<div class="stat-num">500+</div>
<div class="stat-label">Pesanan</div>
</div>
</div>
<div class="stat-divider"></div>
<div class="stat-item">
<i class="ti ti-star stat-icon"></i>
<div>
<div class="stat-num">4.9</div>
<div class="stat-label">Rating</div>
</div>
</div>
<div class="stat-divider"></div>
<div class="stat-item">
<i class="ti ti-box stat-icon"></i>
<div>
<div class="stat-num">50+</div>
<div class="stat-label">Produk</div>
</div>
</div>
<div class="stat-divider"></div>
<div class="stat-item">
<i class="ti ti-truck stat-icon"></i>
<div>
<div class="stat-num">Gratis</div>
<div class="stat-label">Ongkir Pertama</div>
</div>
</div>
</div>

{{-- Promo Bar --}}
<div class="promo-bar mb-5">
<i class="ti ti-flame promo-fire"></i>
<div class="promo-text">
<span class="promo-title">PRE-ORDER DIBUKA</span>
<span class="promo-sub">Tersedia untuk pengiriman mulai Juli 2026</span>
</div>
<a href="#produk" class="promo-btn">Order Now!</a>
</div>

{{-- Category --}}
<div class="mb-5" id="kategori">
<div class="section-header mb-3">
<h5 class="section-title">Kategori</h5>
<a href="{{ route('products.index') }}" class="section-link">Lihat Semua &rsaquo;</a>
</div>
<div class="cat-scroll">
@php
$categories = \App\Models\Category::take(10)->get();
$foodIcons = ['ti-cake','ti-coffee','ti-bread','ti-meat','ti-salad','ti-pizza','ti-bottle','ti-ice-cream','ti-cookie','ti-soup'];
$foodColors = ['#e67e22','#c0392b','#d35400','#8e44ad','#27ae60','#e74c3c','#2980b9','#16a085','#d35400','#7f8c8d'];
@endphp
@forelse($categories as $i => $cat)
<a href="{{ route('products.index', ['category' => $cat->id]) }}" class="cat-item">
<div class="cat-icon-wrap" style="--cat-color:{{ $foodColors[$i % count($foodColors)] }};">
<i class="ti {{ $foodIcons[$i % count($foodIcons)] }} cat-icon"></i>
</div>
<p class="cat-label">{{ $cat->name }}</p>
</a>
@empty
@php $fallback = [
['label'=>'Kue & Cake','icon'=>'ti-cake','color'=>'#e67e22'],
['label'=>'Minuman','icon'=>'ti-coffee','color'=>'#c0392b'],
['label'=>'Roti','icon'=>'ti-bread','color'=>'#d35400'],
['label'=>'Makanan','icon'=>'ti-meat','color'=>'#8e44ad'],
['label'=>'Salad','icon'=>'ti-salad','color'=>'#27ae60'],
['label'=>'Pizza','icon'=>'ti-pizza','color'=>'#e74c3c'],
['label'=>'Jus','icon'=>'ti-bottle','color'=>'#2980b9'],
['label'=>'Es Krim','icon'=>'ti-ice-cream','color'=>'#16a085'],
]; @endphp
@foreach($fallback as $f)
<div class="cat-item">
<div class="cat-icon-wrap" style="--cat-color:{{ $f['color'] }};">
<i class="ti {{ $f['icon'] }} cat-icon"></i>
</div>
<p class="cat-label">{{ $f['label'] }}</p>
</div>
@endforeach
@endforelse
</div>
</div>

{{-- Product Section --}}
<div class="d-flex align-items-center justify-content-between mb-4" id="produk">
<div>
<h2 class="fw-bold mb-1" style="color:#7b3f00; font-size:1.5rem;">Produk Terbaru</h2>
<p class="text-muted small mb-0">Temukan kue & makanan pilihan kami</p>
</div>
<span class="product-badge">{{ $products->count() }} Produk</span>
</div>

{{-- Product Grid --}}
<div class="row g-3">
@forelse($products as $product)
<div class="col-lg-3 col-md-4 col-sm-6">
<div class="product-card">
<div class="product-img-wrap">
@if($product->gambar)
<img src="{{ asset('storage/'.$product->gambar) }}" class="product-img" alt="{{ $product->nama_produk }}">
@else
<div class="product-img-placeholder">
<i class="ti ti-cake" style="font-size:3rem; color:#f5a623;"></i>
</div>
@endif
@if($product->category)
<span class="product-cat-badge">{{ $product->category->name }}</span>
@endif
</div>
<div class="product-body">
<h6 class="product-name">{{ $product->nama_produk }}</h6>
<div class="product-footer">
<p class="product-price">Rp {{ number_format($product->harga,0,',','.') }}</p>
<a href="{{ route('products.show',$product->id) }}" class="product-btn">
<i class="ti ti-eye"></i> Detail
</a>
</div>
</div>
</div>
</div>
@empty
<div class="col-12">
<div class="empty-state">
<i class="ti ti-cake empty-icon"></i>
<h5 class="empty-title">Belum ada produk tersedia</h5>
<p class="empty-sub">Produk sedang disiapkan, pantau terus ya!</p>
<a href="#kategori" class="empty-btn">Lihat Kategori</a>
</div>
</div>
@endforelse
</div>

<style>
.hero-wrapper { position:relative; border-radius:20px; overflow:hidden; }
.hero-slider { position:relative; }
.hero-slide { display:none; }
.active-slide { display:block; }
.hero-inner { height:380px; position:relative; overflow:hidden; border-radius:20px; }
.hero-img { position:absolute; inset:0; width:100%; height:100%; object-fit:cover; }
.hero-overlay { position:absolute; inset:0; z-index:1; }
.hero-content { position:absolute; top:50%; left:0; transform:translateY(-50%); padding:0 3rem; max-width:480px; z-index:2; }
.hero-badge { background:#f5a623; color:#1a1a1a; font-size:.72rem; font-weight:700; border-radius:6px; padding:.28rem .75rem; display:inline-block; margin-bottom:.75rem; letter-spacing:.5px; }
.hero-title { color:white; font-size:2.6rem; font-weight:900; line-height:1.1; margin-bottom:.5rem; }
.hero-accent { color:#f5c842; }
.hero-sub { color:rgba(255,255,255,.88); margin-bottom:.3rem; font-size:.95rem; }
.hero-note { color:rgba(255,255,255,.7); font-size:.82rem; margin-bottom:1.4rem; }
.hero-btns { display:flex; gap:.7rem; flex-wrap:wrap; }
.btn-hero-primary { background:#f5a623; color:#1a1a1a; font-weight:700; border-radius:50px; padding:.55rem 1.5rem; text-decoration:none; font-size:.88rem; transition:transform .15s, box-shadow .15s; display:inline-block; }
.btn-hero-primary:hover { transform:translateY(-2px); box-shadow:0 6px 18px rgba(245,166,35,.45); color:#1a1a1a; }
.btn-hero-ghost { background:rgba(255,255,255,.15); color:white; font-weight:600; border:2px solid rgba(255,255,255,.45); border-radius:50px; padding:.55rem 1.5rem; text-decoration:none; font-size:.88rem; transition:background .2s; display:inline-block; }
.btn-hero-ghost:hover { background:rgba(255,255,255,.25); color:white; }
.hero-nav { position:absolute; top:50%; transform:translateY(-50%); z-index:10; background:rgba(255,255,255,.18); backdrop-filter:blur(6px); border:none; border-radius:50%; width:42px; height:42px; font-size:1.4rem; color:white; cursor:pointer; transition:background .2s; display:flex; align-items:center; justify-content:center; }
.hero-nav:hover { background:rgba(255,255,255,.32); }
.hero-prev { left:14px; }
.hero-next { right:14px; }
.hero-dots { position:absolute; bottom:14px; left:50%; transform:translateX(-50%); display:flex; gap:6px; z-index:10; }
.hero-dot { width:8px; height:6px; border-radius:3px; background:rgba(255,255,255,.4); cursor:pointer; transition:all .3s; }
.active-dot { width:24px; background:white; }
.stats-bar { display:flex; align-items:center; justify-content:center; background:white; border-radius:16px; padding:1rem 1.5rem; box-shadow:0 2px 16px rgba(123,63,0,.08); border:1px solid #f0e0cc; }
.stat-item { display:flex; align-items:center; gap:.7rem; flex:1; justify-content:center; }
.stat-icon { font-size:1.5rem; color:#f5a623; }
.stat-num { font-size:1.1rem; font-weight:800; color:#7b3f00; line-height:1.1; }
.stat-label { font-size:.7rem; color:#999; }
.stat-divider { width:1px; height:36px; background:#f0e0cc; margin:0 .5rem; }
.promo-bar { display:flex; align-items:center; gap:.9rem; background:linear-gradient(135deg, #fff3e0, #ffe0b2); border-radius:14px; border-left:4px solid #f5a623; padding:.85rem 1.2rem; }
.promo-fire { font-size:1.4rem; color:#f5a623; }
.promo-text { flex:1; }
.promo-title { font-weight:800; color:#7b3f00; display:block; font-size:.92rem; }
.promo-sub { color:#a0522d; font-size:.82rem; }
.promo-btn { background:#7b3f00; color:white; border-radius:20px; padding:.4rem 1.1rem; font-size:.82rem; font-weight:700; text-decoration:none; white-space:nowrap; }
.promo-btn:hover { background:#5c2d00; color:white; }
.section-header { display:flex; align-items:center; justify-content:space-between; }
.section-title { font-weight:800; color:#7b3f00; margin:0; font-size:1.05rem; }
.section-link { font-size:.82rem; color:#e67e22; text-decoration:none; font-weight:600; }
.cat-scroll { display:flex; gap:.75rem; overflow-x:auto; padding-bottom:.5rem; scrollbar-width:none; }
.cat-scroll::-webkit-scrollbar { display:none; }
.cat-item { text-decoration:none; text-align:center; flex-shrink:0; width:88px; }
.cat-icon-wrap { width:72px; height:72px; border-radius:50%; background:color-mix(in srgb, var(--cat-color) 15%, white); border:2px solid color-mix(in srgb, var(--cat-color) 40%, white); display:flex; align-items:center; justify-content:center; margin:0 auto .5rem; transition:all .2s; }
.cat-item:hover .cat-icon-wrap { background:var(--cat-color); }
.cat-item:hover .cat-icon { color:white !important; }
.cat-icon { font-size:1.8rem; color:var(--cat-color); transition:color .2s; }
.cat-label { font-size:.7rem; font-weight:600; color:#666; margin:0; overflow:hidden; white-space:nowrap; text-overflow:ellipsis; }
.product-badge { background:#fff3e0; color:#7b3f00; font-size:.78rem; font-weight:700; padding:.4rem .9rem; border-radius:20px; border:1px solid #f5ddb5; }
.product-card { border-radius:16px; overflow:hidden; background:white; border:1px solid #f0e0cc; transition:transform .2s, box-shadow .2s; height:100%; display:flex; flex-direction:column; }
.product-card:hover { transform:translateY(-5px); box-shadow:0 12px 28px rgba(123,63,0,.13); }
.product-img-wrap { position:relative; overflow:hidden; }
.product-img { width:100%; height:190px; object-fit:cover; display:block; transition:transform .3s; }
.product-card:hover .product-img { transform:scale(1.04); }
.product-img-placeholder { height:190px; background:linear-gradient(135deg,#fff3e0,#ffe0b2); display:flex; align-items:center; justify-content:center; }
.product-cat-badge { position:absolute; top:10px; left:10px; background:rgba(255,255,255,.92); color:#7b3f00; font-size:.65rem; font-weight:700; padding:.25rem .6rem; border-radius:20px; }
.product-body { padding:.9rem; flex:1; display:flex; flex-direction:column; }
.product-name { font-size:.88rem; font-weight:700; color:#2d2d2d; margin-bottom:.5rem; flex:1; display:-webkit-box; -webkit-line-clamp:2; -webkit-box-orient:vertical; overflow:hidden; }
.product-footer { display:flex; align-items:center; justify-content:space-between; margin-top:auto; }
.product-price { font-weight:800; color:#e67e22; font-size:.95rem; margin:0; }
.product-btn { background:#7b3f00; color:white; border:none; border-radius:8px; padding:.35rem .8rem; font-size:.78rem; font-weight:600; text-decoration:none; display:flex; align-items:center; gap:.3rem; transition:background .2s; white-space:nowrap; }
.product-btn:hover { background:#5c2d00; color:white; }
.empty-state { text-align:center; padding:4rem 2rem; background:linear-gradient(135deg,#fff8f0,#fff3e0); border-radius:20px; border:1.5px dashed #f5a623; }
.empty-icon { font-size:3.5rem; color:#f5a623; margin-bottom:1rem; display:block; }
.empty-title { font-weight:700; color:#7b3f00; margin-bottom:.4rem; }
.empty-sub { color:#aaa; font-size:.88rem; margin-bottom:1.2rem; }
.empty-btn { background:#7b3f00; color:white; border-radius:20px; padding:.5rem 1.5rem; font-size:.88rem; font-weight:600; text-decoration:none; display:inline-block; }
.empty-btn:hover { background:#5c2d00; color:white; }
@media(max-width:576px) {
.hero-inner { height:280px; }
.hero-content { padding:0 1.5rem; max-width:100%; }
.hero-title { font-size:1.8rem; }
.stats-bar { padding:.75rem; }
.stat-num { font-size:.95rem; }
.stat-label { font-size:.62rem; }
}
</style>

<script>
let currentSlide = 0;
const slides = document.querySelectorAll('.hero-slide');
const dots = document.querySelectorAll('.hero-dot');
function updateSlider() {
    slides.forEach((s, i) => s.classList.toggle('active-slide', i === currentSlide));
    dots.forEach((d, i) => d.classList.toggle('active-dot', i === currentSlide));
}
function slideHero(dir) { currentSlide = (currentSlide + dir + slides.length) % slides.length; updateSlider(); }
function goToSlide(n) { currentSlide = n; updateSlider(); }
setInterval(() => slideHero(1), 4500);
</script>

@endsection
