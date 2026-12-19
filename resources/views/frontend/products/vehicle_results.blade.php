@extends('frontend.home.main_master')

@section('content')
<div class="container py-4">
    <!-- Seçilen Araç Başlığı -->
    <div class="alert alert-warning d-flex justify-content-between align-items-center mb-4 border-0 shadow-sm">
        <div>
            <h4 class="m-0 fw-bold text-dark">
            {{ $selectedEngine->parent->parent->name ?? $selectedEngine->brand->name ?? '' }} 
            {{ $selectedEngine->parent->name ?? '' }} 
            {{ $selectedEngine->name ?? '' }}
            </h4>
            <small class="text-secondary">Aracınız için uyumlu motor parçaları ve filtreler listelenmektedir.</small>
        </div>
        <a href="{{ url('/') }}" class="btn btn-sm btn-dark">Aracı Değiştir</a>
    </div>

    <!-- Ürün Listesi -->
    <div class="row">
        @forelse($products as $product)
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
        @empty
            <div class="col-12">
                <div class="alert alert-warning text-center">Bu araca uygun parça bulunamadı.</div>
            </div>
        @endforelse
    </div>
</div>
@endsection