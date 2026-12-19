<!doctype html>
<html lang="tr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Shell Garage Aydın | Üye Ol</title>

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    
</head>
<body>

<form action="{{ url('uye-ol') }}" method="POST">
    @csrf
    

    <!-- Ad Soyad -->
    <div class="mb-3">
        <label class="form-label small fw-bold text-muted text-uppercase">Ad Soyad</label>
        <input type="text" name="name" class="form-control" value="{{ old('name') }}" placeholder="Örn: Salih Topal" required>
    </div>

    <!-- E-Posta & Telefon -->
    <div class="row g-2 mb-3">
    <div class="col-md-6">
        <label class="form-label small fw-bold text-muted text-uppercase">E-Posta Adresi</label>
        <input type="email" 
               name="email" 
               class="form-control @error('email') is-invalid @enderror" 
               value="{{ old('email') }}" 
               placeholder="ornek@mail.com" 
               required>
        @error('email')
            <div class="invalid-feedback fw-semibold">
                {{ $message }}
            </div>
        @enderror
    </div>

    <div class="col-md-6">
        <label class="form-label small fw-bold text-muted text-uppercase">Telefon Numarası</label>
        <input type="text" 
               name="phone" 
               class="form-control @error('phone') is-invalid @enderror" 
               value="{{ old('phone') }}" 
               placeholder="05XXXXXXXXX" 
               required>
        @error('phone')
            <div class="invalid-feedback fw-semibold">
                {{ $message }}
            </div>
        @enderror
    </div>
</div>

    <!-- Şifre & Şifre Tekrar -->
    <div class="row g-2 mb-3">
    <div class="col-md-6">
        <label class="form-label small fw-bold text-muted text-uppercase">Şifre</label>
        <input type="password" 
               name="password" 
               class="form-control @error('password') is-invalid @enderror" 
               placeholder="••••••" 
               required>
        @error('password')
            <div class="invalid-feedback fw-semibold">
                {{ $message }}
            </div>
        @enderror
    </div>

    <div class="col-md-6">
        <label class="form-label small fw-bold text-muted text-uppercase">Şifre Tekrar</label>
        <input type="password" 
               name="password_confirmation" 
               class="form-control @error('password') is-invalid @enderror" 
               placeholder="••••••" 
               required>
    </div>
</div>

    <hr class="my-3 text-muted">
    <div class="small fw-bold text-danger text-uppercase mb-2">
        <i class="fa-solid fa-location-dot me-1"></i> Teslimat Adresi Bilgileri
    </div>

    <!-- İl, İlçe, Mahalle Seçimi -->
<div class="row g-2 mb-3">
    <!-- İL -->
    <div class="col-md-4">
        <label class="form-label small fw-bold text-muted text-uppercase">İl</label>
        <select name="city" id="city_select" class="form-select @error('city') is-invalid @enderror" required>
            <option value="">İl Seçiniz</option>
        </select>
        @error('city')
            <div class="invalid-feedback fw-semibold">{{ $message }}</div>
        @enderror
    </div>

    <!-- İLÇE -->
    <div class="col-md-4">
        <label class="form-label small fw-bold text-muted text-uppercase">İlçe</label>
        <select name="district" id="district_select" class="form-select @error('district') is-invalid @enderror" required disabled>
            <option value="">Önce İl Seçiniz</option>
        </select>
        @error('district')
            <div class="invalid-feedback fw-semibold">{{ $message }}</div>
        @enderror
    </div>

    <!-- MAHALLE -->
    <div class="col-md-4">
        <label class="form-label small fw-bold text-muted text-uppercase">Mahalle</label>
        <select name="neighborhood" id="neighborhood_select" class="form-select @error('neighborhood') is-invalid @enderror" required disabled>
            <option value="">Önce İlçe Seçiniz</option>
        </select>
        @error('neighborhood')
            <div class="invalid-feedback fw-semibold">{{ $message }}</div>
        @enderror
    </div>
</div>

<!-- AÇIK ADRES (Cadde, Sokak, No, Daire) -->
<div class="mb-3">
    <label class="form-label small fw-bold text-muted text-uppercase">Cadde, Sokak, Bina No, Daire</label>
    <textarea name="address" class="form-control @error('address') is-invalid @enderror" rows="2" placeholder="Örn: Kurtuluş Mah. Atatürk Cad. No: 15 D: 4" required>{{ old('address') }}</textarea>
    @error('address')
        <div class="invalid-feedback fw-semibold">{{ $message }}</div>
    @enderror
</div>
    <!-- Posta Kodu -->
    <div class="mb-4">
        <label class="form-label small fw-bold text-muted text-uppercase">Posta Kodu (İsteğe Bağlı)</label>
        <input type="text" name="zipcode" class="form-control" value="{{ old('zipcode') }}" placeholder="09100">
    </div>

    <!-- Buton -->
    <button type="submit" class="btn btn-danger w-100 py-3 fw-bold text-uppercase shadow-sm">
        <i class="fa-solid fa-user-plus me-2"></i> Üyeliği Tamamla
    </button>
</form>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const citySelect = document.getElementById('city_select');
    const districtSelect = document.getElementById('district_select');
    const neighborhoodSelect = document.getElementById('neighborhood_select');

    // 1. İlleri yükle (Güncel v2 endpoint)
    fetch('https://api.turkiyeapi.dev/v2/provinces')
        .then(res => res.json())
        .then(response => {
            const provinces = response.data;
            // İsim sırasına göre dizelim
            provinces.sort((a, b) => a.name.localeCompare(b.name, 'tr'));

            provinces.forEach(province => {
                const opt = document.createElement('option');
                opt.value = province.name;
                opt.dataset.id = province.id;
                opt.textContent = province.name;
                citySelect.appendChild(opt);
            });
        })
        .catch(err => console.error('İller çekilemedi:', err));

    // 2. İl seçilince ilçeleri getir
    citySelect.addEventListener('change', function () {
        districtSelect.innerHTML = '<option value="">Yükleniyor...</option>';
        districtSelect.disabled = true;
        neighborhoodSelect.innerHTML = '<option value="">Önce İlçe Seçiniz</option>';
        neighborhoodSelect.disabled = true;

        const selectedOption = this.options[this.selectedIndex];
        const provinceId = selectedOption.dataset.id;

        if (!provinceId) {
            districtSelect.innerHTML = '<option value="">Önce İl Seçiniz</option>';
            return;
        }

        fetch(`https://api.turkiyeapi.dev/v2/provinces/${provinceId}/districts`)
            .then(res => res.json())
            .then(response => {
                const districts = response.data;
                districtSelect.innerHTML = '<option value="">İlçe Seçiniz</option>';
                districts.forEach(district => {
                    const opt = document.createElement('option');
                    opt.value = district.name;
                    opt.dataset.id = district.id;
                    opt.textContent = district.name;
                    districtSelect.appendChild(opt);
                });
                districtSelect.disabled = false;
            })
            .catch(err => {
                console.error('İlçeler çekilemedi:', err);
                districtSelect.innerHTML = '<option value="">Hata oluştu</option>';
            });
    });

    // 3. İlçe seçilince mahalleleri getir
    districtSelect.addEventListener('change', function () {
        neighborhoodSelect.innerHTML = '<option value="">Yükleniyor...</option>';
        neighborhoodSelect.disabled = true;

        const selectedOption = this.options[this.selectedIndex];
        const districtId = selectedOption.dataset.id;

        if (!districtId) {
            neighborhoodSelect.innerHTML = '<option value="">Önce İlçe Seçiniz</option>';
            return;
        }

        fetch(`https://api.turkiyeapi.dev/v2/districts/${districtId}/neighborhoods`)
            .then(res => res.json())
            .then(response => {
                const neighborhoods = response.data;
                neighborhoodSelect.innerHTML = '<option value="">Mahalle Seçiniz</option>';
                neighborhoods.forEach(n => {
                    const opt = document.createElement('option');
                    opt.value = n.name;
                    opt.textContent = n.name;
                    neighborhoodSelect.appendChild(opt);
                });
                neighborhoodSelect.disabled = false;
            })
            .catch(err => {
                console.error('Mahalleler çekilemedi:', err);
                neighborhoodSelect.innerHTML = '<option value="">Hata oluştu</option>';
            });
    });
});
</script>

</body>
</html>