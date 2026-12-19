@extends('frontend.home.main_master')
@section('content')

<style>
    :root {
        --dash-bg: #f8fafc;
        --dash-card-bg: #ffffff;
        --dash-border: #e2e8f0;
        --dash-text-dark: #0f172a;
        --dash-text-muted: #64748b;
        --shell-blue: #003399;
        --shell-yellow: #fbce07;
    }

    body {
        background-color: var(--dash-bg);
    }

    .account-sidebar-link {
        color: #475569;
        font-size: 0.925rem;
        font-weight: 500;
        padding: 14px 20px;
        border-radius: 10px;
        transition: all 0.2s ease;
        display: flex;
        align-items: center;
        text-decoration: none;
    }

    .account-sidebar-link:hover {
        background-color: #f1f5f9;
        color: var(--shell-blue);
    }

    .account-sidebar-link.active {
        background-color: var(--shell-blue);
        color: #ffffff;
        font-weight: 600;
    }

    .account-sidebar-link.active i {
        color: var(--shell-yellow);
    }

    .empty-state-icon {
        color: #cbd5e1;
        font-size: 5rem;
        line-height: 1;
    }

    .btn-action-primary {
        background-color: var(--shell-yellow);
        color: #0f172a;
        font-weight: 600;
        font-size: 0.95rem;
        padding: 10px 24px;
        border-radius: 8px;
        border: none;
        transition: all 0.2s ease;
    }

    .btn-action-primary:hover {
        background-color: #eab308;
        color: #000000;
    }

    .btn-shell-blue {
        background-color: var(--shell-blue);
        color: #ffffff;
        border: none;
        transition: all 0.2s ease;
    }

    .btn-shell-blue:hover {
        background-color: #002266;
        color: #ffffff;
    }
</style>

<!-- Breadcrumb -->
<div class="border-bottom bg-white py-2 mb-4">
    <div class="container">
        <ol class="breadcrumb mb-0" style="font-size: 0.85rem;">
            <li class="breadcrumb-item"><a href="/" class="text-decoration-none text-muted">Anasayfa</a></li>
            <li class="breadcrumb-item active text-dark fw-semibold" aria-current="page">Garajım</li>
        </ol>
    </div>
</div>

<div class="container pb-5">
    <div class="row g-5">
        
        <!-- SOL PANEL: Kullanıcı Kartı ve Navigasyon Menüsü -->
        <div class="col-lg-3 col-md-4">
            <div class="bg-white p-3 rounded-3 border" style="border-color: var(--dash-border) !important;">
                <div class="d-flex align-items-center gap-3 p-2 mb-3 border-bottom pb-3">
                    <div class="rounded-circle d-flex align-items-center justify-content-center text-white fw-bold shadow-sm" 
                         style="width: 44px; height: 44px; background-color: var(--shell-blue); font-size: 1rem;">
                        {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                    </div>
                    <div class="overflow-hidden">
                        <span class="text-uppercase fw-semibold" style="font-size: 10px; color: #94a3b8; letter-spacing: 0.5px;">Hesabım</span>
                        <div class="fw-bold text-dark text-truncate" style="font-size: 0.95rem;">{{ Auth::user()->name }}</div>
                    </div>
                </div>

                <nav class="d-flex flex-column gap-1">
                    <a href="{{ route('garage.index') }}" class="account-sidebar-link active">
                        <i class="fa-solid fa-car-side me-3" style="width: 18px;"></i> Garajım
                    </a>
                    <a href="/siparislerim" class="account-sidebar-link">
                        <i class="fa-solid fa-box-open me-3" style="width: 18px;"></i> Siparişlerim
                    </a>
                    <a href="/randevularim" class="account-sidebar-link">
                        <i class="fa-regular fa-calendar-check me-3" style="width: 18px;"></i> Servis Randevularım
                    </a>
                    <a href="/adreslerim" class="account-sidebar-link">
                        <i class="fa-solid fa-location-dot me-3" style="width: 18px;"></i> Adreslerim
                    </a>
                    <a href="/profil" class="account-sidebar-link">
                        <i class="fa-regular fa-user me-3" style="width: 18px;"></i> Profil Bilgilerim
                    </a>
                    <div class="my-2 border-top"></div>
                    <a href="/cikis" class="account-sidebar-link text-danger">
                        <i class="fa-solid fa-arrow-right-from-bracket me-3" style="width: 18px;"></i> Çıkış Yap
                    </a>
                </nav>
            </div>
        </div>

        <!-- SAĞ PANEL: Garaj İçeriği -->
        <div class="col-lg-9 col-md-8">
            <div class="d-flex align-items-center justify-content-between mb-4">
                <h3 class="fw-bold mb-0" style="color: var(--dash-text-dark); letter-spacing: -0.5px;">Garajım</h3>
                @if(!$vehicles->isEmpty())
                    <button class="btn btn-action-primary d-flex align-items-center gap-2 shadow-sm" data-bs-toggle="modal" data-bs-target="#addVehicleModal">
                        <i class="fa-solid fa-plus small"></i> Yeni Araç Ekle
                    </button>
                @endif
            </div>

            @if(session('success'))
                <div class="alert alert-success border-0 rounded-3 py-3 px-4 mb-4 small d-flex align-items-center gap-2 shadow-sm" style="background-color: #ecfdf5; color: #065f46;">
                    <i class="fa-solid fa-circle-check fs-6"></i>
                    <span>{{ session('success') }}</span>
                </div>
            @endif

            <!-- Boş Garaj Durumu -->
            @if($vehicles->isEmpty())
                <div class="text-center py-5 my-4">
                    <div class="mb-4 empty-state-icon">
                        <i class="fa-solid fa-car-rear"></i>
                    </div>
                    <h4 class="fw-bold mb-2" style="color: var(--dash-text-dark);">Henüz hiç aracınız yok</h4>
                    <p class="mx-auto mb-4" style="max-width: 440px; color: var(--dash-text-muted); font-size: 0.95rem; line-height: 1.6;">
                        Aracınıza uyumlu, doğru motor yağlarına ve yedek parçalara kolayca ulaşabilmek için hemen aracınızı ekleyin.
                    </p>
                    <button class="btn btn-action-primary px-4 py-2 shadow-sm" data-bs-toggle="modal" data-bs-target="#addVehicleModal">
                        + Yeni Araç Ekle
                    </button>
                </div>
            @else
                <!-- Kayıtlı Araç Kartları -->
                <div class="row g-4">
                    @foreach($vehicles as $item)
                        <div class="col-lg-6">
                            <div class="bg-white p-4 rounded-3 border h-100 d-flex flex-column justify-content-between shadow-sm" style="border-color: var(--dash-border) !important;">
                                <div>
                                    <!-- Üst Satır: Plaka ve Sil Butonu -->
                                    <div class="d-flex justify-content-between align-items-center mb-3">
                                        @if(!empty($item->plate))
                                            <div class="d-inline-flex align-items-center border border-dark rounded bg-white px-2 py-0 shadow-xs" style="font-family: monospace; font-size: 0.825rem; letter-spacing: 0.5px;">
                                                <span class="bg-primary text-white fw-bold px-1 rounded-1 me-2" style="font-size: 0.65rem; padding-top: 1px; padding-bottom: 1px;">TR</span>
                                                <span class="fw-bold text-dark text-uppercase">{{ $item->plate }}</span>
                                            </div>
                                        @else
                                            <span class="text-muted small d-inline-flex align-items-center" style="font-size: 0.75rem;">
                                                <i class="fa-solid fa-car-side me-1 opacity-50"></i> Kayıtlı Araç
                                            </span>
                                        @endif

                                        <form action="{{ route('garage.destroy', $item->vehicle_id) }}" method="POST" onsubmit="return confirm('Bu aracı garajdan silmek istediğinize emin misiniz?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-link text-muted p-0 text-decoration-none" title="Aracı Kaldır">
                                                <i class="fa-regular fa-trash-can text-danger"></i>
                                            </button>
                                        </form>
                                    </div>

                                    <!-- Marka, Model ve Motor Tipi (Aynı Font ve Boyutta Yan Yana) -->
                                    <h5 class="fw-bold mb-3" style="color: var(--dash-text-dark);">
                                        {{ $item->brand }} {{ $item->model }} {{ $item->engine ?? '' }}
                                    </h5>
                                </div>

                                <!-- Filtreleme Butonu -->
                                <div class="pt-3 border-top mt-2">
                                    <a href="/arac-filtrele?engine_id={{ $item->engine_id }}" class="btn btn-shell-blue btn-sm w-100 rounded-2 fw-semibold py-2">
                                        <i class="fa-solid fa-filter me-1 text-warning"></i> Uyumlu Parçaları Listele
                                    </a>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>

    </div>
</div>

<!-- Modal: Yeni Araç Ekle -->
<div class="modal fade" id="addVehicleModal" tabindex="-1" aria-labelledby="addVehicleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow rounded-4">
            <div class="modal-header border-bottom py-3 px-4">
                <h6 class="modal-title fw-bold text-dark" id="addVehicleModalLabel">
                    <i class="fa-solid fa-car me-2" style="color: var(--shell-blue);"></i> Garaja Araç Ekle
                </h6>
                <button type="button" class="btn-close shadow-none" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('garage.store') }}" method="POST">
                @csrf
                <div class="modal-body p-4">
                    <div class="row g-3">
                        
                        <!-- Marka Seçimi -->
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold text-secondary">Marka *</label>
                            <select name="brand" id="garage_brand" class="form-select rounded-3" required>
                                <option value="">Marka Seçiniz</option>
                                @if(isset($brands))
                                    @foreach($brands as $brand)
                                        <option value="{{ $brand->brand_name ?? $brand->name }}" data-children="{{ json_encode($brand->childrens ?? []) }}">
                                            {{ $brand->brand_name ?? $brand->name }}
                                        </option>
                                    @endforeach
                                @endif
                            </select>
                        </div>

                        <!-- Model Seçimi -->
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold text-secondary">Model *</label>
                            <select name="model" id="garage_model" class="form-select rounded-3" required disabled>
                                <option value="">Önce Marka Seçin</option>
                            </select>
                        </div>

                        <!-- Motor Tipi Seçimi -->
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold text-secondary">Motor Tipi *</label>
                            <select name="engine_id" id="garage_engine" class="form-select rounded-3" required disabled>
                                <option value="">Önce Model Seçin</option>
                            </select>
                            <input type="hidden" name="engine" id="garage_engine_name">
                        </div>

                        <!-- Plaka -->
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold text-secondary">Plaka <span class="text-muted fw-normal">(Opsiyonel)</span></label>
                            <input type="text" name="plate" class="form-control rounded-3 text-uppercase font-monospace" placeholder="Örn: 09 SLX 96">
                        </div>

                    </div>
                </div>
                <div class="modal-footer border-top py-3 px-4">
                    <button type="button" class="btn btn-light rounded-pill px-3" data-bs-dismiss="modal">İptal</button>
                    <button type="submit" class="btn btn-shell-blue rounded-pill px-4 fw-semibold shadow-sm">Garaja Kaydet</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Dinamik Dropdown ve Form Gönderim Scripti -->
<script>
document.addEventListener('DOMContentLoaded', function () {
    const brandSelect = document.getElementById('garage_brand');
    const modelSelect = document.getElementById('garage_model');
    const engineSelect = document.getElementById('garage_engine');
    const engineNameInput = document.getElementById('garage_engine_name');
    const form = engineSelect ? engineSelect.closest('form') : null;

    // 1. Marka seçildiğinde modelleri yükle
    if (brandSelect && modelSelect) {
        brandSelect.addEventListener('change', function () {
            const selectedOption = this.options[this.selectedIndex];
            const childrenData = selectedOption.getAttribute('data-children');

            modelSelect.innerHTML = '<option value="">Model Seçiniz</option>';
            if (engineSelect) {
                engineSelect.innerHTML = '<option value="">Önce Model Seçin</option>';
                engineSelect.disabled = true;
            }

            if (childrenData) {
                try {
                    const models = JSON.parse(childrenData);
                    if (models.length > 0) {
                        models.forEach(model => {
                            const opt = document.createElement('option');
                            const mName = model.brand_name ?? model.name;
                            opt.value = mName;
                            opt.textContent = mName;
                            opt.setAttribute('data-engines', JSON.stringify(model.childrens || []));
                            modelSelect.appendChild(opt);
                        });
                        modelSelect.disabled = false;
                        return;
                    }
                } catch (e) {
                    console.error('Model parse hatası:', e);
                }
            }
            modelSelect.disabled = true;
        });
    }

    // 2. Model seçildiğinde motor tiplerini yükle
    if (modelSelect && engineSelect) {
        modelSelect.addEventListener('change', function () {
            const selectedOption = this.options[this.selectedIndex];
            const enginesData = selectedOption.getAttribute('data-engines');

            engineSelect.innerHTML = '<option value="">Motor Tipi Seçiniz</option>';

            if (enginesData) {
                try {
                    const engines = JSON.parse(enginesData);
                    if (engines.length > 0) {
                        engines.forEach(engine => {
                            const opt = document.createElement('option');
                            const eName = engine.brand_name ?? engine.name;
                            opt.value = engine.id ?? engine.brand_id;
                            opt.textContent = eName;
                            opt.setAttribute('data-name', eName);
                            engineSelect.appendChild(opt);
                        });
                        engineSelect.disabled = false;
                        return;
                    }
                } catch (e) {
                    console.error('Motor parse hatası:', e);
                }
            }
            engineSelect.disabled = true;
            engineSelect.innerHTML = '<option value="">Uyumlu Motor Bulunamadı</option>';
        });
    }

    // 3. Form gönderilirken seçili motorun adını gizli inputa garanti aktar
    if (form && engineSelect && engineNameInput) {
        form.addEventListener('submit', function () {
            if (engineSelect.selectedIndex >= 0) {
                const selectedOpt = engineSelect.options[engineSelect.selectedIndex];
                if (selectedOpt) {
                    engineNameInput.value = selectedOpt.getAttribute('data-name') || selectedOpt.textContent.trim();
                }
            }
        });
    }
});
</script>

@endsection