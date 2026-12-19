@extends('frontend.home.main_master')

@section('content')
<div class="container py-4">
    <!-- Kategori Başlığı -->
    <div class="alert alert-warning d-flex justify-content-between align-items-center mb-4 border-0 shadow-sm">
        <div>
            <h4 class="m-0 fw-bold text-dark">{{ $category->name }}</h4>
            <small class="text-secondary">Bu kategoriye ait tüm yedek parça ve ürünler listelenmektedir.</small>
        </div>
        <a href="{{ url('/') }}" class="btn btn-sm btn-dark">Anasayfa</a>
    </div>

    <!-- Ürün Listesi -->
    <div class="row">
        @forelse($products as $product)
            <div class="col-md-3 mb-4">
                <div class="card h-100 bg-white border-0 shadow-sm rounded-4 overflow-hidden">
                    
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
                <div class="alert alert-warning text-center">Bu kategoride henüz ürün bulunmuyor.</div>
            </div>
        @endforelse
    </div>
</div>
@endsection