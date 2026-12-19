@extends('frontend.home.main_master')

@section('content')
<div class="container mt-5 mb-5">
    <div class="row" style="background: #fff; padding: 30px; border-radius: 15px; box-shadow: 0 4px 20px rgba(0,0,0,0.1);">
        
        <!-- SOL TARAF: ÜRÜN GALERİSİ -->
        <div class="col-md-6">
            <div class="product-gallery">
                @if($product->images->count() > 0)
                    <!-- Ana Vitrin Resmi -->
                    <div class="main-image-box text-center mb-3">
                        <img src="{{ asset('storage/products/' . $product->images->first()->image_url) }}" 
                             id="currentMainImage" 
                             class="img-fluid rounded border" 
                             style="max-height: 450px; object-fit: contain; width: 100%;"
                             alt="{{ $product->name }}">
                    </div>

                    <!-- Alt Küçük Resimler (Thumbnail) -->
                    <div class="row g-2">
                        @foreach($product->images as $image)
                        <div class="col-3">
                            <div class="thumb-card border rounded p-1" style="cursor: pointer;">
                                <img src="{{ asset('storage/products/' . $image->image_url) }}" 
                                     class="img-fluid rounded" 
                                     style="height: 80px; width: 100%; object-fit: cover;"
                                     onclick="document.getElementById('currentMainImage').src = this.src">
                            </div>
                        </div>
                        @endforeach
                    </div>
                @else
                    <div class="text-center p-5 bg-light rounded">
                        <img src="{{ asset('upload/no_image.jpg') }}" class="img-fluid">
                        <p class="text-muted mt-2">Görsel bulunamadı.</p>
                    </div>
                @endif
            </div>
        </div>

        <!-- SAĞ TARAF: ÜRÜN BİLGİLERİ -->
        <div class="col-md-6">
            <div class="ps-md-4">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="/" class="text-decoration-none text-warning">Ana Sayfa</a></li>
                        <li class="breadcrumb-item active">{{ $product->name }}</li>
                    </ol>
                </nav>

                <h2 class="fw-bold text-dark mb-3">{{ $product->name }}</h2>
                
                <div class="d-flex align-items-center mb-4">
                    <h3 class="text-danger fw-bold mb-0 me-3">{{ number_format($product->price, 2) }} TL</h3>
                    <span class="badge bg-success">Stokta Var</span>
                </div>

                <div class="card bg-light border-0 mb-4">
                    <div class="card-body">
                        <h5 class="fw-bold text-dark"><i class="fa fa-wrench me-2 text-warning"></i>Usta Notu & Özellikler</h5>
                        <hr>
                        <div class="product-description text-muted">
                            {!! $product->description !!}
                        </div>
                    </div>
                </div>

                <form id="detail-add-to-cart-form" action="{{ route('cart.add', ['id' => $product->product_id ?? $product->id]) }}" method="POST">
                    @csrf
                    <div class="row g-2 align-items-center">
                        <div class="col-md-4">
                            <input type="number" name="quantity" value="1" min="1" class="form-control">
                        </div>
                        <div class="col-md-8">
                            <button type="submit" class="btn btn-warning w-100 fw-bold">
                                <i class="fa fa-shopping-cart me-2"></i>Sepete Ekle
                            </button>
                        </div>
                    </div>
                </form>

                <div class="mt-4 pt-3 border-top d-flex justify-content-between text-muted small">
                    <span><i class="fa fa-truck me-1"></i> Aynı Gün Kargo</span>
                    <span><i class="fa fa-check-circle me-1"></i> %100 Orijinal</span>
                    <span><i class="fa fa-lock me-1"></i> Güvenli Ödeme</span>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<!-- SweetAlert2 CSS & JS -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
$(document).ready(function () {
    $(document).on('submit', '#detail-add-to-cart-form', function (e) {
        e.preventDefault();

        let form = $(this);
        let submitBtn = form.find('button[type="submit"]');
        let originalContent = submitBtn.html();

        submitBtn.prop('disabled', true).html('<i class="fa fa-spinner fa-spin me-2"></i>Ekleniyor...');

        $.ajax({
    url: form.attr('action'), // ya da index için url: "{{ url('sepetim/ekle') }}/" + productId
    type: "POST",
    data: form.serialize(),
    headers: {
        'X-Requested-With': 'XMLHttpRequest'
    },
    success: function (response) {
        submitBtn.prop('disabled', false).html(originalContent);

        // Header sepet rozetini güncelle
        if (response.cartCount !== undefined) {
            let badgeContainer = $('#cart-badge-container');
            if (badgeContainer.length) {
                badgeContainer.html('<span class="badge bg-danger rounded-pill me-2">' + response.cartCount + '</span>');
            }
        }

        // --- ORTADA AÇILAN ŞIK ANİMASYON ---
        Swal.fire({
            title: 'Sepete Eklendi!',
            text: response.message || 'Ürün başarıyla sepetinize eklendi.',
            icon: 'success',
            iconColor: '#FFCE00', // Shell Sarısı onay ikonu
            showConfirmButton: true,
            confirmButtonText: 'Sepete Git',
            confirmButtonColor: '#DD1D21', // Shell Kırmızısı Buton
            showCancelButton: true,
            cancelButtonText: 'Alışverişe Devam Et',
            cancelButtonColor: '#333333',
            timer: 4000, // 4 saniye sonra kendiliğinden kapanır
            timerProgressBar: true,
            showClass: {
                popup: 'animate__animated animate__fadeInDown'
            },
            hideClass: {
                popup: 'animate__animated animate__fadeOutUp'
            }
        }).then((result) => {
            // Eğer "Sepete Git" butonuna basarsa sepet sayfasına yönlendir:
            if (result.isConfirmed) {
                window.location.href = "{{ route('cart.view') }}";
            }
        });
    },
    error: function (xhr) {
        submitBtn.prop('disabled', false).html(originalContent);
        
        let message = 'Ürün eklenirken bir hata oluştu.';
        if (xhr.responseJSON && xhr.responseJSON.message) {
            message = xhr.responseJSON.message;
        }

        // Hata durumunda açılan pop-up
        Swal.fire({
            title: 'Hata!',
            text: message,
            icon: 'error',
            confirmButtonColor: '#DD1D21',
            confirmButtonText: 'Tamam'
        });
    }
});
    });
});
</script>
@endsection