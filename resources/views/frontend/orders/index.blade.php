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
        font-size: 0.8rem;
        padding: 5px 12px;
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
</style>

<!-- Breadcrumb -->
<div class="border-bottom bg-white py-2 mb-4">
    <div class="container">
        <ol class="breadcrumb mb-0" style="font-size: 0.85rem;">
            <li class="breadcrumb-item"><a href="/" class="text-decoration-none text-muted">Anasayfa</a></li>
            <li class="breadcrumb-item active text-dark fw-semibold" aria-current="page">Siparişlerim</li>
        </ol>
    </div>
</div>

<div class="container pb-5">
    <div class="row g-5">
        
        <!-- SOL PANEL: Kullanıcı Kartı ve Menü -->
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
                    <a href="/siparislerim" class="account-sidebar-link active">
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

        <!-- SAĞ PANEL: Siparişler Listesi -->
        <div class="col-lg-9 col-md-8">
            <h3 class="fw-bold mb-4" style="color: var(--dash-text-dark); letter-spacing: -0.5px;">Siparişlerim</h3>

            @if(session('success'))
                <div class="alert alert-success border-0 rounded-3 py-3 px-4 mb-4 small d-flex align-items-center gap-2 shadow-sm" style="background-color: #ecfdf5; color: #065f46;">
                    <i class="fa-solid fa-circle-check fs-6"></i>
                    <span>{{ session('success') }}</span>
                </div>
            @endif

            @if($orders->isEmpty())
                <div class="text-center py-5 my-4 bg-white rounded-3 border p-5 shadow-sm" style="border-color: var(--dash-border) !important;">
                    <div class="mb-3 text-muted opacity-50" style="font-size: 3.5rem;">
                        <i class="fa-solid fa-box-open"></i>
                    </div>
                    <h5 class="fw-bold mb-2 text-dark">Henüz Verilmiş Bir Siparişiniz Yok</h5>
                    <p class="text-muted small mb-4">Aracınıza uygun madeni yağları ve yedek parçaları sepete ekleyerek hemen sipariş verebilirsiniz.</p>
                    <a href="/" class="btn fw-semibold px-4 py-2 rounded-pill shadow-sm" style="background-color: var(--shell-yellow); color: #000;">
                        Alışverişe Başla
                    </a>
                </div>
            @else
                <div class="d-flex flex-column gap-3">
                    @foreach($orders as $order)
                        <div class="bg-white p-4 rounded-3 border shadow-sm" style="border-color: var(--dash-border) !important;">
                            <div class="d-flex flex-wrap justify-content-between align-items-center border-bottom pb-3 mb-3 gap-2">
                                <div>
                                    <span class="text-muted small d-block">Sipariş Numarası</span>
                                    <span class="fw-bold font-monospace text-dark fs-6">#{{ $order->code }}</span>
                                </div>
                                <div>
                                    <span class="text-muted small d-block">Sipariş Tarihi</span>
                                    <span class="fw-semibold text-secondary small">
                                        {{ $order->created_at ? \Carbon\Carbon::parse($order->created_at)->format('d.m.Y H:i') : 'Bugün' }}
                                    </span>
                                </div>
                                <div>
                                    <span class="text-muted small d-block">Toplam Tutar</span>
                                    <span class="fw-bold text-dark fs-6">{{ number_format($order->total_amount, 2, ',', '.') }} TL</span>
                                </div>
                                <div>
                                    @php
                                        $statusClass = 'status-beklemede';
                                        if (strtolower($order->status) == 'tamamlandı' || strtolower($order->status) == 'teslim edildi') {
                                            $statusClass = 'status-tamamlandi';
                                        } elseif (strtolower($order->status) == 'iptal') {
                                            $statusClass = 'status-iptal';
                                        }
                                    @endphp
                                    <span class="status-badge {{ $statusClass }}">
                                        <i class="fa-solid fa-circle" style="font-size: 0.45rem;"></i>
                                        {{ $order->status ?? 'Beklemede' }}
                                    </span>
                                </div>
                            </div>

                            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
                                <div class="small text-muted d-flex align-items-center gap-2">
                                    <i class="fa-solid fa-truck text-warning"></i>
                                    <span>Kargo Durumu: <strong>{{ $order->cargo_code ?? 'Hazırlanıyor' }}</strong></span>
                                </div>
                                <div>
                                    <a href="{{ route('orders.show', $order->code) }}" class="btn btn-outline-secondary btn-sm rounded-pill px-3 py-1 fw-semibold" style="font-size: 0.8rem;">
                                        Sipariş Özeti <i class="fa-solid fa-arrow-right ms-1"></i>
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

@endsection