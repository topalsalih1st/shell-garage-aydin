@extends('frontend.home.main_master') {{-- Kendi ana layout dosyanın adı neyse onu yaz (örn: frontend.layout) --}}

@section('title', '"' . e($keyword) . '" Arama Sonuçları')

@section('content')
<div class="container py-5">
    
    {{-- Üst Bilgi / Breadcrumb & Başlık --}}
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center border-bottom pb-3 mb-4">
        <div>
            <h1 class="h3 fw-bold text-dark mb-1">
                Arama Sonuçları
            </h1>
            <p class="text-muted mb-0">
                <span class="text-dark fw-semibold">"{{ $keyword }}"</span> araması için 
                <span class="badge bg-danger rounded-pill px-2">{{ $products->count() }}</span> sonuç bulundu.
            </p>
        </div>
        <div class="mt-3 mt-md-0">
            <a href="{{ url('/') }}" class="btn btn-outline-secondary btn-sm rounded-pill px-3">
                <i class="fa-solid fa-arrow-left me-1"></i> Anasayfaya Dön
            </a>
        </div>
    </div>

    {{-- Ürün Listeleme Grid'i --}}
    @if($products->count() > 0)
        <div class="row">
            @foreach($products as $product)
                <div class="col-md-3 mb-4">
                    <div class="card h-100 bg-white border-0 shadow-sm rounded-4 overflow-hidden">
                        {{-- Stok Rozeti (Kartın Sağ Üst Köşesi) --}}
            <div class="position-absolute top-0 end-0 m-2">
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
                            <img src="{{ asset('storage/products/' . ($product->images->first()->image_url ?? 'default.jpg')) }}" class="img-fluid" alt="{{ $product->name }}">   
                        </div>

                        <div class="card-body text-center">
                            <h5 class="card-title">{{ $product->name }}</h5>
                            <p class="card-text">{{ $product->lead }}</p>

                            <div class="price-container">
                                @if(!empty($product->old_price) && $product->old_price > $product->price)
                                    <span class="card-old-price">{{ $product->old_price }} TL</span>
                                @endif

                                <span class="card-price">{{ $product->price }} TL</span>

                                @if(!empty($product->old_price) && $product->old_price > $product->price)
                                    <div class="discount-badge">SEZON<br>İNDİRİMİ</div>
                                @endif
                            </div>

                            <a href="{{ route('product.detail', $product->product_id) }}" class="btn btn-warning">İncele</a>
                            <a href="/sepetim/ekle/{{ $product->product_id }}" class="btn btn-primary">Sepete Ekle</a>
                        </div>

                    </div>
                </div>
            @endforeach
        </div>
    @else
        <div class="text-center py-5 bg-white rounded-4 shadow-sm my-4">
            <h5 class="fw-bold text-muted mb-2">Aradığınız kriterde ürün bulunamadı.</h5>
            <p class="text-muted small">Lütfen farklı bir arama kelimesi deneyin veya ana sayfadan araç seçimi yapın.</p>
            <a href="{{ url('/') }}" class="btn btn-primary mt-2">Alışverişe Başla</a>
        </div>
    @endif

</div>
@endsection