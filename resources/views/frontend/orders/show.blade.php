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

    .status-badge {
        font-size: 0.85rem;
        padding: 6px 14px;
        border-radius: 20px;
        font-weight: 600;
        display: inline-flex;
        align-items: center;
        gap: 6px;
    }

    .status-beklemede {
        background-color: #fffbeb;
        color: #b45309;
        border: 1px solid #fde68a;
    }
    .status-onaylandi {
    background-color: #ecfdf5;
    color: #047857;
    border: 1px solid #a7f3d0;
    }

    .status-tamamlandi {
        background-color: #ecfdf5;
        color: #047857;
        border: 1px solid #a7f3d0;
    }

    .status-iptal {
        background-color: #fef2f2;
        color: #b91c1c;
        border: 1px solid #fecaca;
    }

    .product-thumb-box {
        width: 60px;
        height: 60px;
        min-width: 60px;
        border-radius: 8px;
        background-color: #ffffff;
        border: 1px solid #e2e8f0;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 4px;
        overflow: hidden;
    }

    .product-thumb-box img {
        max-width: 100%;
        max-height: 100%;
        object-fit: contain;
    }
</style>

<!-- Breadcrumb -->
<div class="border-bottom bg-white py-2 mb-4">
    <div class="container">
        <ol class="breadcrumb mb-0" style="font-size: 0.85rem;">
            <li class="breadcrumb-item"><a href="/" class="text-decoration-none text-muted">Anasayfa</a></li>
            <li class="breadcrumb-item"><a href="{{ route('orders.index') }}" class="text-decoration-none text-muted">Siparişlerim</a></li>
            <li class="breadcrumb-item active text-dark fw-semibold" aria-current="page">#{{ $order->code }}</li>
        </ol>
    </div>
</div>

<div class="container pb-5">
    <div class="row g-5">
        
        <!-- Sol Menü Paneli -->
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
                    <a href="{{ route('garage.index') }}" class="account-sidebar-link">
                        <i class="fa-solid fa-car-side me-3" style="width: 18px;"></i> Garajım
                    </a>
                    <a href="{{ route('orders.index') }}" class="account-sidebar-link active">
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

        <!-- Sağ İçerik Paneli: Sipariş Detayı -->
        <div class="col-lg-9 col-md-8">
            <div class="d-flex align-items-center justify-content-between mb-4 flex-wrap gap-2">
                <div>
                    <a href="{{ route('orders.index') }}" class="text-decoration-none small text-muted d-inline-flex align-items-center mb-1">
                        <i class="fa-solid fa-arrow-left me-1"></i> Siparişlerime Dön
                    </a>
                    <h3 class="fw-bold mb-0 text-dark" style="letter-spacing: -0.5px;">
                        Sipariş Detayı <span class="text-muted fw-normal font-monospace fs-5">#{{ $order->code }}</span>
                    </h3>
                </div>
                <div>
                    @php
                        $statusClass = 'status-beklemede';
                        $statusLower = mb_strtolower($order->status, 'UTF-8');

                        if (in_array($statusLower, ['onaylandı', 'tamamlandı', 'teslim edildi'])) {
                            $statusClass = 'status-onaylandi';
                        } elseif ($statusLower == 'iptal') {
                           $statusClass = 'status-iptal';
                        }
                    @endphp
                    <span class="status-badge {{ $statusClass }}">
                        <i class="fa-solid fa-circle" style="font-size: 0.45rem;"></i>
                        {{ $order->status ?? 'Beklemede' }}
                    </span>
                </div>
            </div>

            <!-- Bilgi Kartları -->
            <div class="row g-4 mb-4">
                <!-- Teslimat Adresi Kartı -->
<div class="col-md-6">
    <div class="bg-white p-4 rounded-3 border h-100 shadow-sm" style="border-color: var(--dash-border) !important;">
        <h6 class="fw-bold text-dark mb-3 d-flex align-items-center">
            <i class="fa-solid fa-location-dot me-2 text-warning fs-5"></i> Teslimat Adresi
        </h6>
        <p class="mb-1 fw-bold text-dark">{{ Auth::user()->name }}</p>
        
        @if(!empty($address))
            <p class="text-muted small mb-1">
                {{ $address->address }}
            </p>
            <p class="text-muted small mb-0">
                @if(!empty($address->neighborhood))
                    {{ $address->neighborhood }} Mah.
                @endif
                {{ $address->district ?? '' }} {{ !empty($address->city) ? '/ ' . $address->city : '' }}
                @if(!empty($address->zipcode))
                    ({{ $address->zipcode }})
                @endif
            </p>
        @else
            <p class="text-muted small mb-0">Adres bilgisi girilmedi</p>
        @endif
    </div>
</div>

                <!-- Ödeme Özeti -->
                <div class="col-md-6">
                    <div class="bg-white p-4 rounded-3 border h-100 shadow-sm" style="border-color: var(--dash-border) !important;">
                        <h6 class="fw-bold text-dark mb-3 d-flex align-items-center">
                            <i class="fa-solid fa-receipt me-2 text-warning fs-5"></i> Ödeme ve Kargo Özeti
                        </h6>
                        <div class="d-flex justify-content-between text-muted small mb-2">
                            <span>Sipariş Tarihi:</span>
                            <span class="text-dark fw-semibold">
                                {{ $order->created_at ? \Carbon\Carbon::parse($order->created_at)->format('d.m.Y - H:i') : 'Bugün' }}
                            </span>
                        </div>
                        <div class="d-flex justify-content-between text-muted small mb-2">
                            <span>Kargo Durumu:</span>
                            <span class="text-dark fw-semibold">{{ $order->cargo_code ?? 'Hazırlanıyor' }}</span>
                        </div>
                        <div class="d-flex justify-content-between text-dark fw-bold border-top pt-2 mt-2">
                            <span>Toplam Tutar:</span>
                            <span class="fs-5" style="color: var(--shell-blue);">{{ number_format($order->total_amount, 2, ',', '.') }} TL</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Satın Alınan Ürünler Listesi -->
            <div class="bg-white rounded-3 border overflow-hidden shadow-sm" style="border-color: var(--dash-border) !important;">
                <div class="p-3 bg-light border-bottom d-flex justify-content-between align-items-center">
                    <h6 class="fw-bold text-dark mb-0">Siparişteki Ürünler</h6>
                    <span class="badge bg-secondary rounded-pill small">{{ count($items) }} Kalem</span>
                </div>
                <div class="table-responsive">
                    <table class="table align-middle mb-0">
                        <thead class="text-muted small bg-light">
                            <tr>
                                <th class="ps-4" style="width: 55%;">Ürün Bilgisi</th>
                                <th class="text-center" style="width: 20%;">Adet</th>
                                <th class="text-end pe-4" style="width: 25%;">Toplam Fiyat</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($items as $item)
                                <tr>
                                    <td class="ps-4 py-3">
                                        <div class="d-flex align-items-center gap-3">
                                            <!-- Ürün Küçük Görseli -->
                                            <div class="product-thumb-box shadow-xs">
                                                @php
                                                    $img = $item->product_image ?? null;
                                                    $finalUrl = null;

                                                    if ($img) {
                                                        if (str_starts_with($img, 'http')) {
                                                            $finalUrl = $img;
                                                        } elseif (!str_contains($img, '/')) {
                                                            $finalUrl = asset('storage/products/' . $img);
                                                        } elseif (!str_starts_with($img, 'storage/')) {
                                                            $finalUrl = asset('storage/' . ltrim($img, '/'));
                                                        } else {
                                                            $finalUrl = asset(ltrim($img, '/'));
                                                        }
                                                    }
                                                @endphp

                                                @if(!empty($finalUrl))
                                                    <img src="{{ $finalUrl }}" alt="{{ $item->product_name }}">
                                                @else
                                                    <i class="fa-solid fa-oil-can text-warning fs-4"></i>
                                                @endif
                                            </div>
                                            <!-- Ürün Adı ve Birim Fiyatı -->
                                            <div>
                                                <div class="fw-bold text-dark mb-1" style="font-size: 0.95rem;">
                                                    {{ $item->product_name }}
                                                </div>
                                                <span class="text-muted small">
                                                    Birim Fiyat: <strong>{{ number_format($item->price, 2, ',', '.') }} TL</strong>
                                                </span>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="text-center">
                                        <span class="badge rounded-pill bg-light text-dark border px-3 py-2 fw-semibold">
                                            {{ $item->quantity }} Adet
                                        </span>
                                    </td>
                                    <td class="text-end pe-4 fw-bold text-dark fs-6">
                                        {{ number_format(($item->price * $item->quantity), 2, ',', '.') }} TL
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="text-center py-5 text-muted small">
                                        <i class="fa-solid fa-box-open fs-2 mb-2 d-block text-secondary opacity-50"></i>
                                        Bu siparişe ait ürün kaydı detay tablosunda listelenemedi.<br>
                                        (Genel Sipariş Tutarı: <strong class="text-dark">{{ number_format($order->total_amount, 2, ',', '.') }} TL</strong>)
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

        </div>

    </div>
</div>

@endsection