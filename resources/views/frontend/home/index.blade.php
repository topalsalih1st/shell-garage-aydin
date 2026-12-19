<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Shell Garage Aydın | Yedek Parça & Servis</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    @vite(['resources/css/app.css','resources/js/app.js'])
    <script src="https://cdn.jsdelivr.net/npm/feather-icons/dist/feather.min.js"></script>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-light bg-white pt-3 pb-2">
    <div class="container-fluid px-4 d-flex align-items-center">
        <a class="navbar-brand me-4" href="/">
            <img src="{{ asset('storage/products/shell-helix-logo-large.jpg') }}" alt="Shell Logo" class="navbar-logo">
        </a>
        
        <div class="flex-grow-1 mx-5 d-none d-md-block">
            <form action="{{ route('product.search') }}" method="GET" class="d-flex w-100">
                <div class="input-group">
                    <span class="input-group-text bg-white border-end-0">
                        <i class="fa-solid fa-magnifying-glass text-muted"></i>
                    </span>
                    <input type="text" 
                           name="q" 
                           value="{{ request('q') }}" 
                           class="form-control border-start-0" 
                           placeholder="Araç modeli, parça adı veya kategori ara..." 
                           required>
                    <button class="btn btn-warning fw-bold px-4" type="submit">Ara</button>
                </div>
            </form>
        </div>
        <ul class="navbar-nav d-flex flex-row align-items-center list-unstyled m-0">
            @auth()
            <li class="nav-item me-2">
                <button type="button" class="btn btn-outline-shell-red px-3" data-bs-toggle="offcanvas" data-bs-target="#userSideMenu" onclick="event.preventDefault();">
                    <i class="fa-solid fa-circle-user me-1"></i> Hoş geldin, {{ Str::words(Auth::user()->name, 1, '') }}
                </button>
            </li>
            <li class="nav-item">
                <a href="/cikis" class="btn btn-outline-shell-red px-3">
                    <i class="fa-solid fa-arrow-right-to-bracket me-1"></i> Çıkış
                </a>
            </li>
            @else()
            <li class="nav-item">
                <a href="/giris" class="btn btn-outline-shell-red px-3">
                    <i class="fa-solid fa-arrow-right-to-bracket me-1"></i> Giriş Yap
                </a>
            </li>
            <li class="nav-item ms-4">
                <a href="/uye-ol" class="btn btn-warning fw-bold rounded-pill-custom ms-2">
                    <i class="fa-solid fa-user-plus me-1"></i> Üye Ol
                </a>
            </li>
            @endauth
            <li class="nav-item ms-4">
                <a href="{{ route('cart.view') }}" id="cart-nav-link" class="btn btn-outline-dark btn-sm fw-bold px-3 d-inline-flex align-items-center">
                    <span data-feather="shopping-cart"></span>
                    
                    @php
                        $cart = session('cart', []);
                        $totalCount = is_array($cart) ? count($cart) : 0;
                    @endphp

                    <span id="cart-badge-container">
                        @if($totalCount > 0)
                            <span class="badge bg-danger rounded-pill me-2">
                                {{ $totalCount }}
                            </span>
                        @endif
                    </span>

                    <span>Sepetim</span>
                </a>
            </li>
        </ul>
    </div>
</nav>

<div class="container my-4">
    <div class="card p-4 shadow-sm border-0 rounded-4" style="background-color: #f8f9fa;">
        <h5 class="fw-bold mb-3 text-dark">
            <i class="fas fa-car text-warning me-2"></i>Aracınıza Uygun Yağ ve Parçaları Bulun
        </h5>

        <form action="{{ route('vehicle.filter') }}" method="GET" class="row g-3">
            <div class="col-md-3">
                <label class="form-label fw-bold small text-muted">Marka</label>
                <select id="filterBrand" class="form-select shadow-none">
                    <option value="">Marka Seçiniz</option>
                    @if(!empty($brands))
                        @foreach($brands as $brand)
                            <option value="{{ $brand->id }}">{{ $brand->name }}</option>
                        @endforeach
                    @endif
                </select>
            </div>

            <div class="col-md-3">
                <label class="form-label fw-bold small text-muted">Model</label>
                <select id="filterModel" class="form-select shadow-none" disabled>
                    <option value="">Önce Marka Seçin</option>
                </select>
            </div>

            <div class="col-md-3">
                <label class="form-label fw-bold small text-muted">Motor Tipi</label>
                <select id="filterEngine" name="engine_id" class="form-select shadow-none" disabled required>
                    <option value="">Önce Model Seçin</option>
                </select>
            </div>

            <div class="col-md-3 d-flex align-items-end">
                <button type="submit" id="btnFilter" class="btn btn-warning w-100 fw-bold py-2" disabled>
                    Parçaları Listele
                </button>
            </div>
        </form>
    </div>
</div>

<div class="bg-white border-bottom py-2">
    <div class="container-fluid px-4 d-flex align-items-center justify-content-between">
        <div class="category-dropdown" id="categoryDropdown">
            <button class="category-btn btn btn-dark rounded-pill px-4 fw-bold shadow-sm" onclick="toggleMenu()">
                <i class="fa-solid fa-bars me-2"></i> KATEGORİLER <i class="fa-solid fa-chevron-down ms-2"></i>
            </button>
            
            <ul class="category-menu list-unstyled shadow bg-white p-2 rounded-4 border-0 m-0" id="categoryMenu" style="min-width: 210px;">
                @foreach($categories as $category)
                    @php
                        $isActive = request()->is('kategori/' . ($category->id ?? $category->category_id));
                    @endphp
                    <li class="category-item mb-1">
                        <a href="{{ route('frontend.category.products', $category->id ?? $category->category_id) }}" 
                           class="category-link d-block text-dark text-decoration-none px-3 py-2 rounded-3 fw-medium {{ $isActive ? 'active' : '' }}">
                            {{ $category->name }}
                        </a>
                    </li>
                @endforeach
            </ul>
        </div>

        <div class="d-flex flex-wrap gap-2 align-items-center">
       @foreach($brands as $brand)
        <div class="brand-dropdown-container position-relative">
            
            <a href="{{ route('brand.products', $brand->id) }}" class="btn-shell-oval d-inline-block">
                @if($brand->logo)
                    <img src="{{ asset('assets/img/brands/' . $brand->logo) }}" alt="{{ $brand->name }}" style="width: 24px; height: 24px; object-fit: contain;">
                @endif
                <span>{{ $brand->name }}</span>
            </a>

            <ul class="brand-sub-menu shadow">
                @forelse($brand->childrens as $model)
                    <li>
                        <a href="{{ route('brand.products', $model->id) }}">{{ $model->name }}</a>
                    </li>
                @empty
                    <li class="no-model">Model eklenmemiş</li>
                @endforelse
            </ul>

        </div>
      @endforeach
    </div>

        <div>
            <a href="/randevu" class="btn btn-danger rounded-pill fw-bold px-4 shadow-sm animate-pulse">
                <i class="fa-solid fa-calendar-check me-2"></i> SERVİS RANDEVUSU AL
            </a>
        </div> 
    </div>
</div>    

<style>
    .btn-shell-oval {
        background-color: #FFCE00;
        color: #000;
        font-weight: 700;
        font-size: 13px;
        border-radius: 50px;
        padding: 8px 20px;
        border: none;
        transition: all 0.3s;
        text-decoration: none;
    }

    .btn-shell-oval:hover {
        background-color: #E3B900;
        color: #000;
        transform: translateY(-1px);
    }

    .btn-randevu {
        background-color: #DD1D21 !important;
        color: #fff !important;
    }

    .brand-sub-menu {
        display: none;
        position: absolute;
        top: 100%;
        left: 0;
        background-color: #ffffff;
        min-width: 160px;
        box-shadow: 0px 8px 16px 0px rgba(0, 0, 0, 0.15);
        z-index: 999;
        list-style: none;
        padding: 8px 0;
        margin: 0;
        border-radius: 6px;
        border: 1px solid #ddd;
    }

    .brand-sub-menu li a {
        color: #333;
        padding: 8px 16px;
        text-decoration: none;
        display: block;
        font-size: 14px;
    }

    .brand-sub-menu li a:hover {
        background-color: #FFCE00;
        color: #000;
    }

    .brand-sub-menu li.no-model {
        padding: 8px 16px;
        color: #999;
        font-size: 13px;
    }

    .brand-dropdown-container:hover .brand-sub-menu {
        display: block;
    }

    .category-menu {
        display: none;
        position: absolute;
        background: #fff;
        min-width: 220px;
        border-radius: 12px;
        padding: 10px 0;
        z-index: 1000;
        margin-top: 10px;
    }

    .category-menu.show {
        display: block;
    }

    .category-item {
        position: relative;
        padding: 0 10px;
    }

    .category-link {
        padding: 10px 15px;
        color: #333;
        text-decoration: none;
        display: block;
        border-radius: 8px;
        font-weight: 600;
        transition: 0.2s;
    }

    .category-link:hover {
        background-color: #FFCE00;
        color: #000;
    }

    .subcategory-menu {
        display: none;
        position: absolute;
        left: 100%;
        top: 0;
        background: #fdfdfd;
        min-width: 200px;
        list-style: none;
        padding: 10px;
        border-left: 3px solid #DD1D21;
        border-radius: 0 12px 12px 0;
        box-shadow: 5px 5px 15px rgba(0,0,0,0.1);
    }

    .category-item:hover .subcategory-menu {
        display: block;
    }

    .subcategory-link {
        padding: 8px 12px;
        display: block;
        color: #555;
        text-decoration: none;
        font-size: 13px;
        border-radius: 5px;
    }

    .subcategory-link:hover {
        background-color: #f1f1f1;
        color: #DD1D21;
    }

    .subcategory-item {
        position: relative;
    }

    .engine-menu {
        display: none;
        position: absolute;
        left: 100%;
        top: 0;
        background: #fff;
        min-width: 180px;
        list-style: none;
        padding: 10px;
        border-left: 3px solid #FFCE00;
        border-radius: 0 12px 12px 12px;
        box-shadow: 5px 5px 15px rgba(0,0,0,0.1);
        z-index: 1001;
    }

    .subcategory-item:hover .engine-menu {
        display: block;
    }

    .engine-link {
        padding: 8px 12px;
        display: block;
        color: #333;
        text-decoration: none;
        font-size: 13px;
        border-radius: 5px;
        font-weight: 500;
    }

    .engine-link:hover {
        background-color: #f8f9fa;
        color: #DD1D21;
    }

    .overflow-auto::-webkit-scrollbar {
        display: none;
    }
</style>

<header class="hero-section text-center">
    <div class="container">
        <h1 class="display-3 fw-bold">Aracınızın Uzman Ellerde</h1>
        <p class="lead mb-4">Orijinal Shell yağları ve kaliteli yedek parçalarla servis hizmeti.</p>
        <div class="d-grid gap-2 d-sm-flex justify-content-sm-center">
            <a href="#randevu" class="btn btn-warning btn-lg px-4 gap-3">Hemen Randevu Al</a>
            <a href="#urunler" class="btn btn-outline-light btn-lg px-4">Ürünleri İncele</a>
        </div>
    </div>
</header>

<section class="py-5 bg-light">
    <div class="container text-center">
        <h2 class="mb-5 fw-bold">Neden Shell Garage Aydın?</h2>
        <div class="row g-4">
            <div class="col-md-3">
                <div class="card h-100 border-0 shadow-sm service-card p-4">
                    <i data-feather="droplet" class="text-warning mx-auto mb-3" style="width: 40px; height: 40px;"></i>
                    <h5 class="fw-bold">Periyodik Bakım</h5>
                    <p class="text-muted small">Yağ ve filtre değişimleri yanında ön takım ve disk-balata kontrolü uzman ekibimizce yapılır.</p>
                </div>
            </div>

            <div class="col-md-3">
                <div class="card h-100 border-0 shadow-sm service-card p-4">
                    <i data-feather="tool" class="text-warning mx-auto mb-3" style="width: 40px; height: 40px;"></i>
                    <h5 class="fw-bold">Orijinal Parça</h5>
                    <p class="text-muted small">Aracınız için sadece onay kodlu ve garantili parçalar kullanıyoruz.</p>
                </div>
            </div>

            <div class="col-md-3">
                <div class="card h-100 border-0 shadow-sm service-card p-4">
                    <i data-feather="calendar" class="text-warning mx-auto mb-3" style="width: 40px; height: 40px;"></i>
                    <h5 class="fw-bold">Hızlı Randevu</h5>
                    <p class="text-muted small">Sıra beklemeden online randevu alarak zaman kazanın.</p>
                </div>
            </div>

            <div class="col-md-3">
                <div class="card h-100 border-0 shadow-sm service-card p-4">
                    <i data-feather="truck" class="text-warning mx-auto mb-3" style="width: 40px; height: 40px;"></i>
                    <h5 class="fw-bold">Hızlı Kargo</h5>
                    <p class="text-muted small">Verdiğiniz siparişler aynı gün kargoya teslim edilir.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<section id="urunler" class="py-5">
    <div class="container">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2>Öne Çıkan Parçalar</h2>
            <a href="#" class="text-decoration-none">Tümünü Gör →</a>
        </div>
        <div id="productSlider" class="carousel slide" data-bs-ride="carousel">
            <div class="carousel-inner">
                @foreach($featuredProducts->chunk(4) as $chunk) 
                    <div class="carousel-item {{ $loop->first ? 'active' : '' }}">
                        <div class="row">
                            @foreach($chunk as $product)
                                <div class="col-md-3">
                                    <div class="card h-100 bg-white border-0 shadow-sm rounded-4 overflow-hidden position-relative">
                                        <div class="position-absolute top-0 end-0 m-2" style="z-index: 2;">
                                            @if($product->stock > 10)
                                                <span class="badge bg-success-subtle text-success border border-success-subtle">
                                                    <i class="fa-solid fa-check me-1"></i> Stokta Var
                                                </span>
                                            @elseif($product->stock > 0)
                                                <span class="badge bg-warning-subtle text-warning border border-warning-subtle">
                                                    <i class="fa-solid fa-bolt me-1"></i> Son {{ $product->stock }} Ürün!
                                                </span>
                                            @else
                                                <span class="badge bg-danger-subtle text-danger border border-danger-subtle">
                                                    Tükendi
                                                </span>
                                            @endif
                                        </div>
                                        <div class="product-image-wrapper bg-white">
                                            <img src="{{ asset('storage/products/' . ($product->images->first()->image_url ?? 'default.jpg')) }}" class="img-fluid" alt="...">   
                                        </div>
                                        <div class="card-body text-center">
                                            <h5 class="card-title">{{ $product->name }}</h5>
                                            <p class="card-text">{{ $product->lead }}</p>
                                            <div class="price-container">
                                                <span class="card-old-price">{{ $product->old_price }} TL</span>
                                                <span class="card-price">{{ $product->price }} TL</span>
                                                <div class="discount-badge">SEZON<br>İNDİRİMİ</div>
                                            </div>

                                            <a href="{{ route('product.detail', $product->product_id ?? $product->id) }}" class="btn btn-warning">İncele</a>
                                            <button type="button" class="btn btn-primary add-to-cart-btn" data-id="{{ $product->product_id ?? $product->id }}">
                                                Sepete Ekle
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endforeach
            </div>

            <button class="carousel-control-prev" type="button" data-bs-target="#productSlider" data-bs-slide="prev">
                <span class="carousel-control-prev-icon" aria-hidden="true" style="background-color: black; border-radius: 50%;"></span>
            </button>
            <button class="carousel-control-next" type="button" data-bs-target="#productSlider" data-bs-slide="next">
                <span class="carousel-control-next-icon" aria-hidden="true" style="background-color: black; border-radius: 50%;"></span>
            </button>
        </div>
    </div>
</section>

<footer class="py-5 bg-dark text-white border-top border-warning" style="border-width: 3px !important;">
    <div class="container">
        <div class="row">
            <div class="col-md-3 mb-4">
                <h5 class="fw-bold text-warning mb-3">SHELL GARAGE AYDIN</h5>
                <p class="small text-secondary">
                    Aydın'ın güvenilir servis noktası. Orijinal Shell ürünleri ve uzman ekibimizle aracınız bize emanet.
                </p>
                <p class="small text-secondary">&copy; 2026 Shell Garage Aydın</p>
            </div>

            <div class="col-6 col-md-2 mb-4">
                <h6 class="fw-bold mb-3">Hızlı Menü</h6>
                <ul class="nav flex-column">
                    <li class="nav-item mb-2"><a href="#" class="nav-link p-0 text-secondary">Anasayfa</a></li>
                    <li class="nav-item mb-2"><a href="#urunler" class="nav-link p-0 text-secondary">Yedek Parça</a></li>
                    <li class="nav-item mb-2"><a href="#servis" class="nav-link p-0 text-secondary">Servis Bakım</a></li>
                    <li class="nav-item mb-2"><a class="nav-link {{ request()->routeIs('about') ? 'active' : '' }}" href="{{ route('about') }}">Hakkımızda</a></li>
                </ul>
            </div>

            <div class="col-md-4 mb-4">
                <h6 class="fw-bold mb-3">Bize Ulaşın</h6>
                <ul class="nav flex-column small text-secondary">
                    <li class="mb-2 d-flex align-items-center">
                        <i data-feather="map-pin" class="me-2 text-warning" style="width: 16px;"></i>
                        Aydın - Denizli Karayolu Üzeri, Efeler / AYDIN
                    </li>
                    <li class="mb-2 d-flex align-items-center">
                        <i data-feather="phone" class="me-2 text-warning" style="width: 16px;"></i>
                        0 850 305 0 222
                    </li>
                    <li class="mb-2 d-flex align-items-center">
                        <i data-feather="mail" class="me-2 text-warning" style="width: 16px;"></i>
                        info@shellgarageaydin.com
                    </li>
                </ul>
            </div>

            <div class="col-md-3 mb-4 text-md-end">
                <h6 class="fw-bold mb-3">Bizi Takip Edin & Bulun</h6>
                <div class="d-flex justify-content-md-end gap-3">
                    <a href="#" class="text-white hover-turkuaz"><i data-feather="facebook"></i></a>
                    <a href="#" class="text-white hover-turkuaz"><i data-feather="instagram"></i></a>
                    <a href="https://maps.google.com" target="_blank" class="text-white hover-turkuaz" title="Haritalarda Gör">
                        <i data-feather="map-pin"></i>
                    </a>
                </div>

                <div class="mt-4">
                    <h6 class="fw-bold mb-2">Çalışma Saatleri</h6>
                    <p class="small text-secondary mb-0">Pzt - Cmt: 08:30 - 19:00</p>
                    <p class="small text-secondary">Pazar: Kapalı</p>
                </div>
            </div>
        </div>
    </div>
</footer>

@auth
<div class="offcanvas offcanvas-end border-0 shadow" tabindex="-1" id="userSideMenu" style="width: 300px;">
    <div class="offcanvas-header border-bottom py-3 px-4">
        <div class="d-flex align-items-center gap-2">
            <div class="rounded-circle bg-light border d-flex align-items-center justify-content-center text-danger fw-bold" style="width: 38px; height: 38px;">
                {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
            </div>
            <div>
                <h6 class="mb-0 fw-bold text-dark">{{ Auth::user()->name }}</h6>
                <small class="text-muted d-block text-truncate" style="max-width: 170px;">{{ Auth::user()->email }}</small>
            </div>
        </div>
        <button type="button" class="btn-close text-reset shadow-none" data-bs-dismiss="offcanvas"></button>
    </div>

    <div class="offcanvas-body p-0">
        <nav class="list-group list-group-flush py-2">
            <a href="/garajim" class="list-group-item list-group-item-action d-flex align-items-center px-4 py-3 border-0">
                <i class="fa-solid fa-car-side text-secondary me-3 fs-5" style="width: 24px;"></i>
                <span class="fw-semibold text-dark">Garajım</span>
            </a>
            <a href="/siparislerim" class="list-group-item list-group-item-action d-flex align-items-center px-4 py-3 border-0">
                <i class="fa-solid fa-box text-secondary me-3 fs-5" style="width: 24px;"></i>
                <span class="fw-semibold text-dark">Siparişlerim</span>
            </a>
            <a href="/randevularim" class="list-group-item list-group-item-action d-flex align-items-center px-4 py-3 border-0">
                <i class="fa-solid fa-calendar-check text-secondary me-3 fs-5" style="width: 24px;"></i>
                <span class="fw-semibold text-dark">Servis Randevularım</span>
            </a>
            <a href="{{ route('adreslerim.index') }}" class="list-group-item list-group-item-action d-flex align-items-center px-4 py-3 border-0">
                <i class="fa-solid fa-location-dot text-secondary me-3 fs-5" style="width: 24px;"></i>
                <span class="fw-semibold text-dark">Adreslerim</span>
            </a>
            <a href="{{ route('profile.index') }}" class="list-group-item list-group-item-action d-flex align-items-center px-4 py-3 border-0">
                <i class="fa-solid fa-user-gear text-secondary me-3 fs-5" style="width: 24px;"></i>
                <span class="fw-semibold text-dark">Profil Bilgilerim</span>
            </a>
            
            <div class="my-2 border-top"></div>

            <div class="px-4 py-2">
                <a href="/cikis" class="btn btn-outline-danger w-100 rounded-pill py-2 fw-semibold d-flex align-items-center justify-content-center">
                    <i class="fa-solid fa-arrow-right-from-bracket me-2"></i> Çıkış Yap
                </a>
            </div>
        </nav>
    </div>
</div>
@endauth

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
    feather.replace();

    function toggleMenu() {
        const menu = document.getElementById('categoryMenu');
        menu.classList.toggle('show');
    }

    window.onclick = function(event) {
        if (!event.target.closest('#categoryDropdown')) {
            const menu = document.getElementById('categoryMenu');
            if (menu && menu.classList.contains('show')) {
                menu.classList.remove('show');
            }
        }
    }

    // Araç Modeli Filtresi
    document.addEventListener('DOMContentLoaded', () => {
        const brandSelect = document.getElementById('filterBrand');
        const modelSelect = document.getElementById('filterModel');
        const engineSelect = document.getElementById('filterEngine');
        const filterBtn = document.getElementById('btnFilter');

        if (brandSelect) {
            brandSelect.addEventListener('change', async function() {
                const brandId = this.value;
                modelSelect.innerHTML = '<option value="">Yükleniyor...</option>';
                modelSelect.disabled = true;
                engineSelect.innerHTML = '<option value="">Önce Model Seçin</option>';
                engineSelect.disabled = true;
                filterBtn.disabled = true;

                if (!brandId) return;

                try {
                    const res = await fetch(`/api/brands/${brandId}/models`);
                    const models = await res.json();

                    modelSelect.innerHTML = '<option value="">Model Seçiniz</option>';
                    models.forEach(m => {
                        modelSelect.innerHTML += `<option value="${m.id}">${m.name}</option>`;
                    });
                    modelSelect.disabled = false;
                } catch (error) {
                    console.error('Modeller yüklenemedi:', error);
                }
            });

            modelSelect.addEventListener('change', async function() {
                const modelId = this.value;
                engineSelect.innerHTML = '<option value="">Yükleniyor...</option>';
                engineSelect.disabled = true;
                filterBtn.disabled = true;

                if (!modelId) return;

                try {
                    const res = await fetch(`/api/models/${modelId}/engines`);
                    const engines = await res.json();

                    engineSelect.innerHTML = '<option value="">Motor Tipi Seçiniz</option>';
                    engines.forEach(e => {
                        engineSelect.innerHTML += `<option value="${e.id}">${e.name}</option>`;
                    });
                    engineSelect.disabled = false;
                } catch (error) {
                    console.error('Motor tipleri yüklenemedi:', error);
                }
            });

            engineSelect.addEventListener('change', function() {
                filterBtn.disabled = !this.value;
            });
        }
    });

    // AJAX Sepete Ekleme Fonksiyonu
    $(document).on('click', '.add-to-cart-btn', function (e) {
        e.preventDefault();
        
        let productId = $(this).data('id');
        let $btn = $(this);

        if (!productId) {
            console.error('Ürün ID bulunamadı!');
            return;
        }

        $btn.prop('disabled', true).text('Ekleniyor...');

        $.ajax({
            url: "{{ url('sepetim/ekle') }}/" + productId,
            type: "POST",
            data: {
                _token: "{{ csrf_token() }}",
                quantity: 1
            },
            success: function (response) {
                $btn.prop('disabled', false).text('Sepete Ekle');

                // Header rozetini dinamik güncelle
                let count = response.cartCount !== undefined ? response.cartCount : null;
                if (count !== null) {
                    $('#cart-badge-container').html('<span class="badge bg-danger rounded-pill me-2">' + count + '</span>');
                }

                alert('Ürün sepete başarıyla eklendi!');
            },
            error: function (xhr) {
                $btn.prop('disabled', false).text('Sepete Ekle');
                console.error('Sepete ekleme hatası:', xhr.status, xhr.responseText);
                alert('Ürün eklenirken bir hata oluştu.');
            }
        });
    });
</script>
</body>
</html>