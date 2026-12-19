@extends('frontend.home.main_master')

@section('content')
<div class="container py-4">
    <h4 class="fw-bold mb-4">Siparişi Tamamla</h4>

    @if ($errors->any())
        <div class="alert alert-danger shadow-sm mb-4">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger mb-4 shadow-sm">
            <i class="fa-solid fa-triangle-exclamation me-2"></i>{{ session('error') }}
        </div>
    @endif

    @if(session('success'))
        <div class="alert alert-success mb-4 shadow-sm">
            <i class="fa-solid fa-circle-check me-2"></i>{{ session('success') }}
        </div>
    @endif

    <div class="row g-4">
        <!-- SOL TARAF: Adres ve Ödeme Bilgileri -->
        <div class="col-lg-7">

            @guest
                <!-- GİRİŞ YAPMAMIŞ KULLANICI İÇİN GİRİŞ / KAYIT KUTUSU -->
                <div class="card border-0 shadow-sm p-4" style="border-radius: 12px;">
                    <div class="alert alert-warning py-2 small mb-3">
                        <i class="fa-solid fa-circle-info me-1"></i> Siparişi tamamlamak için lütfen giriş yapın veya hızlıca hesap oluşturun.
                    </div>

                    <ul class="nav nav-pills nav-justified mb-3 bg-light p-1 rounded" id="authTab" role="tablist">
                        <li class="nav-item" role="presentation">
                            <button class="nav-link active fw-bold py-2" id="login-tab" data-bs-toggle="pill" data-bs-target="#login-panel" type="button" role="tab">
                                Giriş Yap
                            </button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link fw-bold py-2 text-dark" id="register-tab" data-bs-toggle="pill" data-bs-target="#register-panel" type="button" role="tab">
                                Hızlı Üye Ol
                            </button>
                        </li>
                    </ul>

                    <div class="tab-content" id="authTabContent">
                        <!-- Giriş Yap Formu -->
                        <div class="tab-pane fade show active" id="login-panel" role="tabpanel">
                            <form action="{{ url('/giris') }}" method="POST">
                                @csrf
                                <div class="mb-3">
                                    <label class="form-label small fw-semibold">E-posta</label>
                                    <input type="email" name="email" class="form-control" placeholder="ornek@ornek.com" required>
                                </div>
                                <div class="mb-2">
                                    <label class="form-label small fw-semibold">Şifre</label>
                                    <input type="password" name="password" class="form-control" placeholder="••••••••" required>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label small fw-semibold">Şifre Tekrar</label>
                                    <input type="password" name="password_confirmation" class="form-control" placeholder="••••••••" required>
                                </div>
                                <button type="submit" class="btn btn-dark w-100 fw-bold">Giriş Yap ve Devam Et</button>
                            </form>
                        </div>

                        <!-- Hızlı Üye Ol Formu -->
                        <div class="tab-pane fade" id="register-panel" role="tabpanel">
                            <form action="{{ url('/uye-ol') }}" method="POST">
                                @csrf
                                <div class="mb-2">
                                    <label class="form-label small fw-semibold">Ad Soyad</label>
                                    <input type="text" name="name" class="form-control" required>
                                </div>
                                <div class="mb-2">
                                    <label class="form-label small fw-semibold">E-posta</label>
                                    <input type="email" name="email" class="form-control" required>
                                </div>
                                <div class="mb-2">
                                    <label class="form-label small fw-semibold">Telefon</label>
                                    <input type="text" name="phone" class="form-control" placeholder="05XXXXXXXXX" required>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label small fw-semibold">Şifre</label>
                                    <input type="password" name="password" class="form-control" required>
                                </div>
                                <button type="submit" class="btn btn-danger w-100 fw-bold">Kayıt Ol ve Devam Et</button>
                            </form>
                        </div>
                    </div>
                </div>
            @endguest

            @auth
                <!-- GİRİŞ YAPMIŞ KULLANICI İÇİN FORM (PaymentController'a bağlı) -->
                <form id="checkout-form" action="{{ route('checkout.process') }}" method="POST">
                    @csrf
                    
                    <!-- TESLİMAT ADRESİ SEÇİMİ -->
                    <div class="mb-4">
                        <h5 class="fw-bold mb-3"><i class="fa-solid fa-location-dot text-warning me-2"></i>Teslimat Adresi Seçin</h5>
                        
                        <div class="row g-2 mb-3">
                            @if(isset($userAddresses) && $userAddresses->isNotEmpty())
                                @foreach($userAddresses as $key => $savedAddr)
                                    <div class="col-md-6">
                                        <label class="border rounded p-3 d-block cursor-pointer position-relative address-select-card h-100 {{ $key == 0 ? 'border-warning bg-light' : '' }}" style="cursor: pointer;">
                                            <div class="d-flex align-items-center mb-1">
                                                <input type="radio" name="selected_address_id" value="{{ $savedAddr->address_id }}" class="form-check-input me-2 address-radio" {{ $key == 0 ? 'checked' : '' }}>
                                                <span class="badge {{ strtolower($savedAddr->title) == 'ev' ? 'bg-primary' : 'bg-secondary' }} me-2">{{ $savedAddr->title ?? 'Adres' }}</span>
                                                <strong class="text-dark">{{ $savedAddr->district }} / {{ $savedAddr->city }}</strong>
                                            </div>
                                            <small class="text-muted d-block ps-4">{{ $savedAddr->neighborhood }} {{ $savedAddr->address }}</small>
                                        </label>
                                    </div>
                                @endforeach
                            @endif

                            <!-- Yeni Adres Seçeneği -->
                            <div class="col-md-6">
                                <label class="border rounded p-3 d-block cursor-pointer h-100 bg-white" style="cursor: pointer; border-style: dashed !important;">
                                    <div class="d-flex align-items-center h-100">
                                        <input type="radio" name="selected_address_id" value="new" class="form-check-input me-2 address-radio" {{ (isset($userAddresses) && $userAddresses->isEmpty()) ? 'checked' : '' }}>
                                        <strong class="text-dark"><i class="fa-solid fa-plus text-warning me-2"></i>Yeni Adres Kullan</strong>
                                    </div>
                                </label>
                            </div>
                        </div>
                    </div>

                    <!-- YENİ ADRES FORMU (Varsayılan olarak kayıtlı adres varsa gizli) -->
                    <div id="manualAddressWrapper" class="card border-0 shadow-sm p-4 mb-4" style="border-radius: 12px; {{ (isset($userAddresses) && $userAddresses->isNotEmpty()) ? 'display: none;' : '' }}">
                        <h6 class="fw-bold mb-3 text-dark border-bottom pb-2">
                            <i class="fa-solid fa-location-dot text-danger me-2"></i>Yeni Teslimat Adresi Bilgileri
                        </h6>

                        <div class="row g-2 mb-2">
                            <div class="col-md-4">
                                <label class="form-label small fw-semibold">İl</label>
                                <select name="city" id="city_select" class="form-select">
                                    <option value="">İl Seçiniz</option>
                                </select>
                            </div>

                            <div class="col-md-4">
                                <label class="form-label small fw-semibold">İlçe</label>
                                <select name="district" id="district_select" class="form-select" disabled>
                                    <option value="">Önce İl Seçiniz</option>
                                </select>
                            </div>

                            <div class="col-md-4">
                                <label class="form-label small fw-semibold">Mahalle</label>
                                <select name="neighborhood" id="neighborhood_select" class="form-select" disabled>
                                    <option value="">Önce İlçe Seçiniz</option>
                                </select>
                            </div>
                        </div>

                        <div class="mb-2">
                            <label class="form-label small fw-semibold">Açık Adres (Cadde, Sokak, No, Daire)</label>
                            <textarea name="address" id="address_textarea" class="form-control" rows="2" placeholder="Cadde, bina no, kat vb."></textarea>
                        </div>

                        <div class="mb-2">
                            <label class="form-label small fw-semibold">Posta Kodu (Opsiyonel)</label>
                            <input type="text" name="zipcode" class="form-control" placeholder="09000">
                        </div>
                    </div>

                    <!-- ÖDEME YÖNTEMLERİ -->
                    <div class="mt-4">
                        <h5 class="fw-bold mb-3 text-dark">
                            <i class="fa-solid fa-credit-card text-warning me-2"></i>Ödeme Yöntemi
                        </h5>

                        <div class="row g-3">
                            <!-- 1. Kredi Kartı -->
                            <div class="col-md-4">
                                <label class="payment-method-card card p-3 h-100 border text-center cursor-pointer" for="paymentCard">
                                    <input class="form-check-input visually-hidden" type="radio" name="payment_method" id="paymentCard" value="credit_card" checked>
                                    <div class="card-body p-0">
                                        <i class="fa-solid fa-credit-card fs-3 text-warning mb-2"></i>
                                        <h6 class="fw-bold mb-1">Kredi Kartı</h6>
                                        <small class="text-muted d-block">iyzico Güvenli Ödeme</small>
                                    </div>
                                </label>
                            </div>

                            <!-- 2. Havale / EFT -->
                            <div class="col-md-4">
                                <label class="payment-method-card card p-3 h-100 border text-center cursor-pointer" for="paymentHavale">
                                    <input class="form-check-input visually-hidden" type="radio" name="payment_method" id="paymentHavale" value="bank_transfer">
                                    <div class="card-body p-0">
                                        <i class="fa-solid fa-building-columns fs-3 text-muted mb-2"></i>
                                        <h6 class="fw-bold mb-1">Havale / EFT</h6>
                                        <small class="text-muted d-block">Banka Hesap Transferi</small>
                                    </div>
                                </label>
                            </div>

                            <!-- 3. Kapıda Ödeme -->
                            <div class="col-md-4">
                                <label class="payment-method-card card p-3 h-100 border text-center cursor-pointer" for="paymentKapida">
                                    <input class="form-check-input visually-hidden" type="radio" name="payment_method" id="paymentKapida" value="cash_on_delivery">
                                    <div class="card-body p-0">
                                        <i class="fa-solid fa-truck-ramp-box fs-3 text-muted mb-2"></i>
                                        <h6 class="fw-bold mb-1">Kapıda Ödeme</h6>
                                        <small class="text-muted d-block">Nakit / POS ile</small>
                                    </div>
                                </label>
                            </div>
                        </div>

                        <!-- DİNAMİK AÇILAN ÖDEME ALANLARI -->
                        <div class="payment-details-box mt-3 p-4 bg-light rounded-4 border">
                            
                            <!-- Kredi Kartı Formu -->
                            <div id="creditCardForm">
                                <h6 class="fw-bold mb-3"><i class="fa-solid fa-lock text-success me-2"></i>Kart Bilgileri (Sandbox Test)</h6>
                                <div class="row g-3">
                                    <div class="col-md-12">
                                        <label class="form-label small fw-semibold text-muted">Kart Üzerindeki İsim</label>
                                        <input type="text" name="card_name" class="form-control" placeholder="Ad Soyad" value="Salih Topal">
                                    </div>
                                    <div class="col-md-12">
                                        <label class="form-label small fw-semibold text-muted">Kart Numarası</label>
                                        <div class="input-group">
                                            <input type="text" id="card_number_input" name="card_number" class="form-control" placeholder="5890 0400 0000 0016" maxlength="19" value="5890 0400 0000 0016">
                                            <span class="input-group-text bg-white">
                                                <i class="fa-brands fa-cc-mastercard text-danger me-1"></i>
                                                <i class="fa-brands fa-cc-visa text-primary"></i>
                                            </span>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label small fw-semibold text-muted">Son Kullanma Tarihi</label>
                                        <input type="text" id="card_expiry_input" name="card_expiry" class="form-control" placeholder="12/28" maxlength="5" value="12/28">
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label small fw-semibold text-muted">CVV / Güvenlik Kodu</label>
                                        <input type="password" name="card_cvv" class="form-control" placeholder="123" maxlength="3" value="123">
                                    </div>
                                </div>
                            </div>

                            <!-- Havale / EFT Bilgileri -->
                            <div id="bankTransferInfo" style="display: none;">
                                <h6 class="fw-bold mb-2"><i class="fa-solid fa-info-circle text-primary me-2"></i>Banka Hesap Bilgilerimiz</h6>
                                <p class="small text-muted mb-3">Siparişi verdikten sonra sipariş numaranızı açıklama kısmına yazarak ödemeyi gönderiniz.</p>
                                <div class="p-3 bg-white border rounded-3">
                                    <div class="d-flex justify-content-between mb-1">
                                        <span class="fw-bold small">Garanti BBVA</span>
                                        <span class="badge bg-light text-dark border">TR Vadesiz TL</span>
                                    </div>
                                    <div class="small text-secondary mb-1">Hesap Sahibi: Shell Garage Aydın Ltd. Şti.</div>
                                    <code class="fs-6 fw-bold text-dark user-select-all">TR12 0006 2000 0001 2345 6789 01</code>
                                </div>
                            </div>

                            <!-- Kapıda Ödeme Bilgisi -->
                            <div id="codInfo" style="display: none;">
                                <div class="d-flex align-items-center">
                                    <i class="fa-solid fa-hand-holding-dollar fs-2 text-warning me-3"></i>
                                    <div>
                                        <h6 class="fw-bold mb-1">Kapıda Ödeme Hizmeti</h6>
                                        <p class="small text-muted mb-0">Ürününüz teslim edilirken kargo personeline nakit ya da kredi kartı ile ödeme yapabilirsiniz.</p>
                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>
                </form>
            @endauth

        </div>

        <!-- SAĞ TARAF: Sipariş Özeti -->
        <div class="col-lg-5">
            <div class="card border-0 shadow-sm p-4 sticky-top" style="border-radius: 12px; top: 20px;">
                <h6 class="fw-bold mb-3 text-dark border-bottom pb-2">Sipariş Özeti</h6>

                <ul class="list-group list-group-flush mb-3">
                    @foreach($cart as $item)
                        <li class="list-group-item d-flex justify-content-between align-items-center px-0">
                            <div>
                                <div class="fw-bold small text-dark">{{ $item['name'] }}</div>
                                <small class="text-muted">{{ $item['quantity'] }} adet x {{ number_format($item['price'], 2) }} TL</small>
                            </div>
                            <span class="fw-bold text-dark">{{ number_format($item['price'] * $item['quantity'], 2) }} TL</span>
                        </li>
                    @endforeach
                </ul>

                <div class="d-flex justify-content-between mb-2">
                    <span class="text-muted small">Ara Toplam</span>
                    <span class="fw-bold text-dark">{{ number_format($subtotal, 2) }} TL</span>
                </div>
                <div class="d-flex justify-content-between mb-3">
                    <span class="text-muted small">Kargo Ücreti</span>
                    <span class="text-success fw-bold small">Ücretsiz Kargo</span>
                </div>
                <hr>
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <span class="fw-bold text-dark">Toplam:</span>
                    <span class="fs-4 fw-bold text-danger">{{ number_format($subtotal, 2) }} TL</span>
                </div>

                @auth
                    <!-- FORM NİTELİĞİ İLE SOLDAKİ FORMU TETİKLER -->
                    <button type="submit" form="checkout-form" class="btn btn-danger w-100 py-3 fw-bold">
                        <i class="fa-solid fa-lock me-2"></i>Siparişi Tamamla ve Öde
                    </button>
                @else
                    <button type="button" class="btn btn-secondary btn-lg w-100 fw-bold" disabled>
                        Sipariş İçin Giriş Yapın
                    </button>
                @endauth
            </div>
        </div>
    </div>
</div>

<style>
    .cursor-pointer { cursor: pointer; }
    .payment-method-card {
        transition: all 0.2s ease-in-out;
        border-radius: 12px;
        background-color: #fff;
    }
    .payment-method-card:hover {
        border-color: #FFCE00 !important;
        background-color: #fffdf5;
    }
    .payment-method-card.active {
        border: 2px solid #FFCE00 !important;
        background-color: #fffdf2;
        box-shadow: 0 4px 12px rgba(255, 206, 0, 0.15);
    }
</style>

<script>
document.addEventListener('DOMContentLoaded', function () {
    // 1. Ödeme Metodu Geçişleri
    const radios = document.querySelectorAll('input[name="payment_method"]');
    const cards = document.querySelectorAll('.payment-method-card');
    const ccForm = document.getElementById('creditCardForm');
    const havaleInfo = document.getElementById('bankTransferInfo');
    const codInfo = document.getElementById('codInfo');

    function updatePaymentView(selectedVal) {
        cards.forEach(card => {
            const input = card.querySelector('input');
            if (input && input.checked) {
                card.classList.add('active');
            } else {
                card.classList.remove('active');
            }
        });

        if (ccForm) ccForm.style.display = (selectedVal === 'credit_card') ? 'block' : 'none';
        if (havaleInfo) havaleInfo.style.display = (selectedVal === 'bank_transfer') ? 'block' : 'none';
        if (codInfo) codInfo.style.display = (selectedVal === 'cash_on_delivery') ? 'block' : 'none';
    }

    radios.forEach(radio => {
        radio.addEventListener('change', function () {
            updatePaymentView(this.value);
        });
    });

    const initialSelected = document.querySelector('input[name="payment_method"]:checked');
    if (initialSelected) {
        updatePaymentView(initialSelected.value);
    }

    // 2. Kart Numarası ve SKT Input Formatlama (Masking)
    const cardInput = document.getElementById('card_number_input');
    if (cardInput) {
        cardInput.addEventListener('input', function (e) {
            let val = e.target.value.replace(/\D/g, '').substring(0, 16);
            let formatted = val.match(/.{1,4}/g)?.join(' ') || val;
            e.target.value = formatted;
        });
    }

    const expiryInput = document.getElementById('card_expiry_input');
    if (expiryInput) {
        expiryInput.addEventListener('input', function (e) {
            let val = e.target.value.replace(/\D/g, '').substring(0, 4);
            if (val.length >= 3) {
                e.target.value = val.substring(0, 2) + '/' + val.substring(2, 4);
            } else {
                e.target.value = val;
            }
        });
    }

    // 3. Adres Değiştirme ve Türkiye API Entegrasyonu
    const addressRadios = document.querySelectorAll('.address-radio');
    const manualWrapper = document.getElementById('manualAddressWrapper');
    const citySelect = document.getElementById('city_select');
    const districtSelect = document.getElementById('district_select');
    const neighborhoodSelect = document.getElementById('neighborhood_select');
    const addressTextarea = document.getElementById('address_textarea');

    function handleAddressToggle() {
        const checkedRadio = document.querySelector('.address-radio:checked');
        const isNewAddress = checkedRadio && checkedRadio.value === 'new';

        if (manualWrapper) {
            if (isNewAddress) {
                manualWrapper.style.display = 'block';
                if (citySelect) citySelect.required = true;
                if (districtSelect) districtSelect.required = true;
                if (neighborhoodSelect) neighborhoodSelect.required = true;
                if (addressTextarea) addressTextarea.required = true;
            } else {
                manualWrapper.style.display = 'none';
                if (citySelect) citySelect.required = false;
                if (districtSelect) districtSelect.required = false;
                if (neighborhoodSelect) neighborhoodSelect.required = false;
                if (addressTextarea) addressTextarea.required = false;
            }
        }
    }

    addressRadios.forEach(radio => {
        radio.addEventListener('change', function() {
            document.querySelectorAll('.address-select-card').forEach(card => {
                card.classList.remove('border-warning', 'bg-light');
            });
            if (this.value !== 'new') {
                this.closest('.address-select-card')?.classList.add('border-warning', 'bg-light');
            }
            handleAddressToggle();
        });
    });

    handleAddressToggle();

    if (citySelect) {
        fetch('https://api.turkiyeapi.dev/v2/provinces')
            .then(res => res.json())
            .then(response => {
                const provinces = response.data || [];
                provinces.sort((a, b) => a.name.localeCompare(b.name, 'tr'));

                citySelect.innerHTML = '<option value="">İl Seçiniz</option>';
                provinces.forEach(province => {
                    const opt = document.createElement('option');
                    opt.value = province.name;
                    opt.dataset.id = province.id;
                    opt.textContent = province.name;
                    citySelect.appendChild(opt);
                });
            })
            .catch(err => console.error('İller alınamadı:', err));

        citySelect.addEventListener('change', function () {
            districtSelect.innerHTML = '<option value="">Yükleniyor...</option>';
            districtSelect.disabled = true;
            neighborhoodSelect.innerHTML = '<option value="">Önce İlçe Seçiniz</option>';
            neighborhoodSelect.disabled = true;

            const selectedOption = this.options[this.selectedIndex];
            const provinceId = selectedOption ? selectedOption.dataset.id : null;

            if (!provinceId) {
                districtSelect.innerHTML = '<option value="">Önce İl Seçiniz</option>';
                return;
            }

            fetch(`https://api.turkiyeapi.dev/v2/provinces/${provinceId}/districts`)
                .then(res => res.json())
                .then(response => {
                    const districts = response.data || [];
                    districts.sort((a, b) => a.name.localeCompare(b.name, 'tr'));

                    districtSelect.innerHTML = '<option value="">İlçe Seçiniz</option>';
                    districts.forEach(dist => {
                        const opt = document.createElement('option');
                        opt.value = dist.name;
                        opt.dataset.id = dist.id;
                        opt.textContent = dist.name;
                        districtSelect.appendChild(opt);
                    });
                    districtSelect.disabled = false;
                })
                .catch(err => {
                    console.error('İlçeler alınamadı:', err);
                    districtSelect.innerHTML = '<option value="">İlçeler yüklenemedi</option>';
                });
        });

        districtSelect.addEventListener('change', function () {
            neighborhoodSelect.innerHTML = '<option value="">Yükleniyor...</option>';
            neighborhoodSelect.disabled = true;

            const selectedOption = this.options[this.selectedIndex];
            const districtId = selectedOption ? selectedOption.dataset.id : null;

            if (!districtId) {
                neighborhoodSelect.innerHTML = '<option value="">Önce İlçe Seçiniz</option>';
                return;
            }

            fetch(`https://api.turkiyeapi.dev/v2/districts/${districtId}/neighborhoods`)
                .then(res => res.json())
                .then(response => {
                    const neighborhoods = response.data || [];
                    neighborhoods.sort((a, b) => a.name.localeCompare(b.name, 'tr'));

                    if (neighborhoods.length === 0) {
                        neighborhoodSelect.innerHTML = '<option value="Merkez">Merkez</option>';
                    } else {
                        neighborhoodSelect.innerHTML = '<option value="">Mahalle Seçiniz</option>';
                        neighborhoods.forEach(neigh => {
                            const opt = document.createElement('option');
                            opt.value = neigh.name;
                            opt.textContent = neigh.name;
                            neighborhoodSelect.appendChild(opt);
                        });
                    }
                    neighborhoodSelect.disabled = false;
                })
                .catch(err => {
                    console.error('Mahalleler alınamadı:', err);
                    neighborhoodSelect.innerHTML = '<option value="Merkez">Merkez (Yüklenemedi)</option>';
                    neighborhoodSelect.disabled = false;
                });
        });
    }
});
</script>
@endsection