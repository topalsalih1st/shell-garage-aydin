@extends('frontend.home.main_master')

@section('content')
<div class="container my-5">
    <div class="d-flex justify-content-between align-items-center mb-4 border-bottom pb-2">
        <h3 class="fw-bold text-dark">{{ $pageTitle }}</h3>
        <span class="text-muted small">Toplam {{ $products->total() }} ürün bulundu</span>
    </div>

    @if($products->count() > 0)
        <div class="row g-4">
            @foreach($products as $product)
                <div class="col-md-3">
                    <div class="card h-100 bg-white border-0 shadow-sm rounded-4 overflow-hidden position-relative">
                        <div class="product-image-wrapper bg-white text-center p-3">
                            <img src="{{ asset('storage/products/' . ($product->images->first()->image_url ?? 'default.jpg')) }}" 
                                 class="img-fluid" 
                                 style="max-height: 180px; object-fit: contain;" 
                                 alt="{{ $product->name }}">
                        </div>
                        <div class="card-body text-center d-flex flex-column justify-content-between">
                            <div>
                                <h6 class="card-title fw-bold text-truncate">{{ $product->name }}</h6>
                                <p class="card-text text-muted small text-truncate">{{ $product->lead }}</p>
                            </div>
                            
                            <div class="mt-3">
                                <h5 class="text-danger fw-bold mb-3">{{ number_format($product->price, 2) }} TL</h5>
                                <div class="d-grid gap-2">
                                    <a href="{{ route('product.detail', $product->product_id ?? $product->id) }}" class="btn btn-warning btn-sm fw-bold">İncele</a>
                                    <button type="button" class="btn btn-primary btn-sm add-to-cart-btn" data-id="{{ $product->product_id ?? $product->id }}">
                                        Sepete Ekle
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="mt-4 d-flex justify-content-center">
            {{ $products->links() }}
        </div>
    @else
        <div class="alert alert-warning text-center my-5 p-5 rounded-4">
            <i class="fa-solid fa-car-tunnel fs-1 text-warning mb-3"></i>
            <h4>Bu araca uygun ürün henüz eklenmemiş.</h4>
            <p class="text-muted">Farklı bir model seçebilir veya servisimizle iletişime geçebilirsiniz.</p>
            <a href="/" class="btn btn-dark rounded-pill px-4 mt-2">Ana Sayfaya Dön</a>
        </div>
    @endif
</div>
@endsection