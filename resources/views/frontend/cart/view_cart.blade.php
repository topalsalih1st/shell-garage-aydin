@extends('frontend.home.main_master')
@section('content')

<div class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold">Alışveriş Sepetim</h2>
        {{-- Mavi Sayaçlı Sepet Özeti --}}
        <span class="badge bg-primary fs-6 p-2" id="cart-count-badge">
            Sepette {{ count(session('cart', [])) }} Çeşit Ürün Var
        </span>
    </div>

    <div class="row">
        @if(session('cart') && count(session('cart')) > 0)
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm p-3">
                <table class="table align-middle">
                    <thead>
                        <tr>
                            <th>Ürün</th>
                            <th class="text-center">Fiyat</th>
                            <th class="text-center">Adet</th>
                            <th class="text-end">Toplam</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        @php $total = 0; @endphp
                        @foreach(session('cart') as $id => $details)
                            @php $total += $details['price'] * $details['quantity']; @endphp
                            <tr data-id="{{ $id }}">
                                <td>
                                    <div class="d-flex align-items-center">
                                        <img src="{{ asset('storage/products/' . $details['image']) }}" class="rounded border me-3" style="width: 70px; height: 70px; object-fit: cover;">
                                        <div>
                                            <h6 class="mb-0 fw-bold">{{ $details['name'] }}</h6>
                                            <small class="text-muted">Parça Kodu: #{{ $id }}</small>
                                        </div>
                                    </div>
                                </td>
                                <td class="text-center item-price">{{ number_format($details['price'], 2, '.', '') }} TL</td>
                                <td class="text-center">
                                    <div class="input-group input-group-sm m-auto" style="width: 100px;">
                                        <button class="btn btn-outline-secondary changeQuantity" data-type="minus">-</button>
                                        <input type="text" class="form-control text-center quantity-input" value="{{ $details['quantity'] }}" readonly>
                                        <button class="btn btn-outline-secondary changeQuantity" data-type="plus">+</button>
                                    </div>
                                </td>
                                <td class="text-end fw-bold row-total">
                                    {{ number_format($details['price'] * $details['quantity'], 2, '.', '') }} TL
                                </td>
                                <td class="text-center">
                                    <button class="btn btn-sm btn-outline-danger btn-remove-item"><i class="fa fa-trash"></i></button>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card border-0 shadow-sm p-4">
                <h5 class="fw-bold mb-3">Sipariş Özeti</h5>
                <div class="d-flex justify-content-between mb-3">
                    <span>Genel Toplam</span>
                    <span class="h5 fw-bold text-primary" id="grand-total">
                        {{ number_format($total, 2, '.', '') }} TL
                    </span>
                </div>
                <a href="{{ route('checkout.index') }}" class="btn btn-warning w-100 fw-bold py-3 text-uppercase d-block text-center">
    Ödemeye Geç
</a>
            </div>
        </div>
        @else
        <div class="col-12 text-center py-5">
            <h4>Sepetiniz henüz boş.</h4>
            <a href="{{ url('/') }}" class="btn btn-primary mt-3">Parça Ara</a>
        </div>
        @endif
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
// Sayı Formatlama Fonksiyonu
function formatCurrency(amount) {
    return amount.toFixed(2) + " TL";
}

// Genel Toplamı Hesaplayan Fonksiyon
function updateGrandTotal() {
    let grandTotal = 0;
    $(".row-total").each(function() {
        let val = parseFloat($(this).text().replace(" TL", ""));
        if(!isNaN(val)) grandTotal += val;
    });
    $("#grand-total").text(formatCurrency(grandTotal));
}

// Miktar Değiştirme (Artı/Eksi) - Sayfa Yenilemesiz
$(document).on('click', '.changeQuantity', function() {
    let type = $(this).data('type');
    let row = $(this).closest("tr");
    let id = row.data("id");
    let input = row.find(".quantity-input");
    let price = parseFloat(row.find(".item-price").text().replace(" TL", ""));
    let currentQty = parseInt(input.val());

    if (type === 'plus') { currentQty++; } 
    else if (type === 'minus' && currentQty > 1) { currentQty--; }

    $.ajax({
        url: '{{ route("update.cart") }}',
        method: "PATCH",
        data: { _token: '{{ csrf_token() }}', id: id, quantity: currentQty },
        success: function () {
            // Arayüzü anlık güncelle
            input.val(currentQty);
            row.find(".row-total").text(formatCurrency(price * currentQty));
            updateGrandTotal();
        }
    });
});

// Ürün Silme - Sayfa Yenilemesiz
$(document).on('click', '.btn-remove-item', function() {
    let row = $(this).closest("tr");
    let id = row.data("id");
    
    if(confirm("Parçayı sepetten çıkarıyoruz usta?")) {
        $.ajax({
            url: '{{ route("remove.from.cart") }}',
            method: "DELETE",
            data: { _token: '{{ csrf_token() }}', product_id: id },
            success: function () {
                row.fadeOut(300, function() { 
                    $(this).remove(); 
                    updateGrandTotal();
                    
                    // Mavi sayacı güncelle
                    let count = $("tbody tr").length;
                    if(count > 0) {
                        $("#cart-count-badge").text("Sepette " + count + " Çeşit Ürün Var");
                    } else {
                        location.reload(); // Sepet tamamen boşaldıysa "Boş" uyarısı için yenile
                    }
                });
            }
        });
    }
});
</script>
@endsection