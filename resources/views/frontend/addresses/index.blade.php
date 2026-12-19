@extends('frontend.home.main_master')

@section('content')
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold mb-1">Kayıtlı Adreslerim</h4>
        <p class="text-muted small mb-0">Siparişlerinizde hızlı teslimat için Ev ve İş adreslerinizi yönetebilirsiniz.</p>
    </div>

    {{-- Sadece kayıtlı adres varsa sağ üstte buton çıksın --}}
    @if($addresses->isNotEmpty())
        <button class="btn btn-warning text-dark fw-bold px-3 shadow-sm" data-bs-toggle="modal" data-bs-target="#newAddressModal">
            <i class="fa-solid fa-plus me-1"></i> Yeni Adres Ekle
        </button>
    @endif
    </div>

    <!-- Başarı Mesajı -->
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show py-2" role="alert">
            <i class="fa-solid fa-circle-check me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close py-2" data-bs-dismiss="alert" aria-label="Kapat"></button>
        </div>
    @endif

    <!-- Validasyon Hata Mesajları -->
    @if ($errors->any())
        <div class="alert alert-danger shadow-sm mb-4">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @if($addresses->isEmpty())
        <div class="bg-white p-5 rounded-3 border text-center shadow-sm">
            <i class="fa-solid fa-map-location-dot fs-1 text-muted mb-3 d-block"></i>
            <h5 class="fw-bold text-dark">Kayıtlı Adresiniz Yok</h5>
            <p class="text-muted small">Sipariş verirken tekrar adres girmemek için hemen bir adres ekleyin.</p>
            <button class="btn btn-warning fw-bold text-dark shadow-sm" data-bs-toggle="modal" data-bs-target="#newAddressModal">Adres Ekle</button>
        </div>
    @else
        <div class="row g-3">
            @foreach($addresses as $addr)
                <div class="col-md-6 col-lg-4">
                    <div class="bg-white p-4 rounded-3 border {{ $addr->is_default ? 'border-warning shadow' : 'shadow-sm' }} h-100 d-flex flex-column justify-content-between position-relative">
                        <div>
                            <!-- Kart Üst Bar: Başlık, Düzenle ve Sil -->
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <span class="badge {{ strtolower($addr->title) == 'ev' ? 'bg-primary' : 'bg-secondary' }} px-3 py-2 rounded-pill">
                                    <i class="fa-solid {{ strtolower($addr->title) == 'ev' ? 'fa-house' : 'fa-briefcase' }} me-1"></i>
                                    {{ $addr->title ?? 'Adres' }}
                                </span>

                                <div class="d-flex align-items-center gap-2">
                                    <!-- Düzenle Butonu -->
                                    <button type="button" 
                                            class="btn btn-sm btn-link text-muted p-0 text-decoration-none" 
                                            onclick='openEditModal(@json($addr))'
                                            title="Düzenle">
                                        <i class="fa-solid fa-pen-to-square fs-6"></i>
                                    </button>

                                    <!-- Silme Formu -->
                                    <form action="{{ route('adreslerim.destroy', $addr->address_id) }}" method="POST" onsubmit="return confirm('Bu adresi silmek istediğinize emin misiniz?');" class="m-0">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-link text-danger p-0 text-decoration-none" title="Sil">
                                            <i class="fa-solid fa-trash fs-6"></i>
                                        </button>
                                    </form>
                                </div>
                            </div>

                            <!-- Adres İçeriği -->
                            <h6 class="fw-bold mb-1 text-dark">{{ $addr->district }} / {{ $addr->city }}</h6>
                            @if($addr->neighborhood)
                                <p class="text-muted small mb-1">{{ $addr->neighborhood }}</p>
                            @endif
                            <p class="text-secondary small mb-0">{{ $addr->address }}</p>
                        </div>

                        <!-- Kart Altı: Varsayılan Adres Durumu / Butonu -->
                        <div class="pt-3 mt-3 border-top d-flex justify-content-between align-items-center">
                            @if($addr->is_default)
                                <span class="text-success small fw-bold">
                                    <i class="fa-solid fa-circle-check me-1"></i> Varsayılan Adres
                                </span>
                            @else
                                <form action="{{ route('adreslerim.setDefault', $addr->address_id) }}" method="POST" class="m-0">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="btn btn-link btn-sm text-muted text-decoration-none p-0 small hover-warning">
                                        <i class="fa-regular fa-star me-1"></i> Varsayılan Yap
                                    </button>
                                </form>
                            @endif
                        </div>

                    </div>
                </div>
            @endforeach
        </div>
    @endif
</div>

<!-- Yeni Adres Modalı -->
<div class="modal fade" id="newAddressModal" tabindex="-1">
    <div class="modal-dialog">
        <form action="{{ route('adreslerim.store') }}" method="POST" class="modal-content">
            @csrf
            <div class="modal-header">
                <h5 class="modal-title fw-bold">Yeni Adres Ekle</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label class="form-label fw-bold small">Adres Başlığı</label>
                    <div class="d-flex gap-3">
                        <label class="btn btn-outline-dark btn-sm flex-fill">
                            <input type="radio" name="title" value="Ev" checked class="me-1"> Ev Adresi
                        </label>
                        <label class="btn btn-outline-dark btn-sm flex-fill">
                            <input type="radio" name="title" value="İş" class="me-1"> İş Adresi
                        </label>
                    </div>
                </div>
                <div class="row g-2 mb-2">
    <div class="col-6">
        <label class="form-label small fw-bold">İl</label>
        <select name="city" id="modal_city_select" class="form-select" required>
            <option value="">İl Seçiniz</option>
        </select>
    </div>
    <div class="col-6">
        <label class="form-label small fw-bold">İlçe</label>
        <select name="district" id="modal_district_select" class="form-select" required disabled>
            <option value="">Önce İl Seçiniz</option>
        </select>
    </div>
</div>

<div class="mb-2">
    <label class="form-label small fw-bold">Mahalle</label>
    <select name="neighborhood" id="modal_neighborhood_select" class="form-select" disabled>
        <option value="">Önce İlçe Seçiniz</option>
    </select>
</div>
                <div class="mb-2">
                    <label class="form-label small fw-bold">Açık Adres (Cadde/Sokak/No)</label>
                    <textarea name="address" rows="3" class="form-control" placeholder="Atatürk Bulvarı No:12 D:4" required></textarea>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-light" data-bs-dismiss="modal">Vazgeç</button>
                <button type="submit" class="btn btn-warning fw-bold text-dark">Adresi Kaydet</button>
            </div>
        </form>
    </div>
</div>

<!-- Adres Düzenleme Modalı -->
<div class="modal fade" id="editAddressModal" tabindex="-1">
    <div class="modal-dialog">
        <form id="editAddressForm" method="POST" class="modal-content">
            @csrf
            @method('PUT')
            <div class="modal-header">
                <h5 class="modal-title fw-bold">Adresi Güncelle</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label class="form-label fw-bold small">Adres Başlığı</label>
                    <div class="d-flex gap-3">
                        <label class="btn btn-outline-dark btn-sm flex-fill">
                            <input type="radio" name="title" id="edit_title_ev" value="Ev" class="me-1"> Ev Adresi
                        </label>
                        <label class="btn btn-outline-dark btn-sm flex-fill">
                            <input type="radio" name="title" id="edit_title_is" value="İş" class="me-1"> İş Adresi
                        </label>
                    </div>
                </div>
                <div class="row g-2 mb-2">
                    <div class="col-6">
                        <label class="form-label small fw-bold">İl</label>
                        <input type="text" name="city" id="edit_city" class="form-control" required>
                    </div>
                    <div class="col-6">
                        <label class="form-label small fw-bold">İlçe</label>
                        <input type="text" name="district" id="edit_district" class="form-control" required>
                    </div>
                </div>
                <div class="mb-2">
                    <label class="form-label small fw-bold">Mahalle</label>
                    <input type="text" name="neighborhood" id="edit_neighborhood" class="form-control">
                </div>
                <div class="mb-2">
                    <label class="form-label small fw-bold">Açık Adres (Cadde/Sokak/No)</label>
                    <textarea name="address" id="edit_address" rows="3" class="form-control" required></textarea>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-light" data-bs-dismiss="modal">Vazgeç</button>
                <button type="submit" class="btn btn-warning fw-bold text-dark">Güncellemeyi Kaydet</button>
            </div>
        </form>
    </div>
</div>

<script>
function openEditModal(address) {
    const form = document.getElementById('editAddressForm');
    form.action = `/adreslerim/${address.address_id}`;

    if (address.title && address.title.toLowerCase() === 'iş') {
        document.getElementById('edit_title_is').checked = true;
    } else {
        document.getElementById('edit_title_ev').checked = true;
    }

    document.getElementById('edit_city').value = address.city || '';
    document.getElementById('edit_district').value = address.district || '';
    document.getElementById('edit_neighborhood').value = address.neighborhood || '';
    document.getElementById('edit_address').value = address.address || '';

    const modal = new bootstrap.Modal(document.getElementById('editAddressModal'));
    modal.show();
}
document.addEventListener('DOMContentLoaded', function () {
    const citySelect = document.getElementById('modal_city_select');
    const districtSelect = document.getElementById('modal_district_select');
    const neighborhoodSelect = document.getElementById('modal_neighborhood_select');

    if (!citySelect) return;

    // 1. İlleri Çek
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

    // 2. İl Seçilince İlçeleri Getir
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

    // 3. İlçe Seçilince Mahalleleri Getir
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
});
</script>
@endsection