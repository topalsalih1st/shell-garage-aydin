@extends('frontend.home.main_master')

@section('content')
<div class="container py-5">
    <div class="row g-4">
        
        <!-- SOL MENÜ (Kullanıcı Özeti & Sekmeler) -->
        <div class="col-lg-3">
            <div class="card border-0 shadow-sm rounded-3 p-3 mb-3 text-center">
                <div class="my-3">
                    <i class="fa-solid fa-circle-user text-secondary" style="font-size: 4rem;"></i>
                </div>
                <h6 class="fw-bold mb-0 text-dark">{{ Auth::user()->name }}</h6>
                <small class="text-muted">{{ Auth::user()->email }}</small>
            </div>

            <div class="list-group shadow-sm border-0 rounded-3" id="accountTabs" role="tablist">
                <button class="list-group-item list-group-item-action active py-3 border-0 fw-semibold" id="orders-tab" data-bs-toggle="tab" data-bs-target="#orders-pane" type="button" role="tab">
                    <i class="fa-solid fa-box-archive me-2 text-danger"></i> Siparişlerim
                </button>
                <button class="list-group-item list-group-item-action py-3 border-0 fw-semibold" id="appointments-tab" data-bs-toggle="tab" data-bs-target="#appointments-pane" type="button" role="tab">
                    <i class="fa-solid fa-calendar-check me-2 text-danger"></i> Servis Randevularım
                </button>
                <button class="list-group-item list-group-item-action py-3 border-0 fw-semibold" id="addresses-tab" data-bs-toggle="tab" data-bs-target="#addresses-pane" type="button" role="tab">
                    <i class="fa-solid fa-location-dot me-2 text-danger"></i> Adreslerim
                </button>
                <button class="list-group-item list-group-item-action py-3 border-0 fw-semibold" id="profile-tab" data-bs-toggle="tab" data-bs-target="#profile-pane" type="button" role="tab">
                    <i class="fa-solid fa-user-gear me-2 text-danger"></i> Profil Bilgileri
                </button>
                <a href="/cikis" class="list-group-item list-group-item-action py-3 border-0 fw-semibold text-danger">
                    <i class="fa-solid fa-arrow-right-from-bracket me-2"></i> Çıkış Yap
                </a>
            </div>
        </div>

        <!-- SAĞ İÇERİK ALANI -->
        <div class="col-lg-9">
            <div class="tab-content bg-white p-4 shadow-sm rounded-3 border-0">
                
                <!-- 1. SİPARİŞLERİM -->
                <div class="tab-pane fade show active" id="orders-pane" role="tabpanel">
                    <h5 class="fw-bold text-dark border-bottom pb-3 mb-4">Sipariş Geçmişi</h5>
                    @if(isset($orders) && count($orders) > 0)
                        <div class="table-responsive">
                            <table class="table table-hover align-middle">
                                <thead class="table-light">
                                    <tr>
                                        <th>Sipariş Kodu</th>
                                        <th>Tarih</th>
                                        <th>Tutar</th>
                                        <th>Durum</th>
                                        <th></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($orders as $order)
                                    <tr>
                                        <td class="fw-bold">#{{ $order->order_code }}</td>
                                        <td class="text-muted small">{{ $order->created_at->format('d.m.Y H:i') }}</td>
                                        <td class="fw-bold text-danger">{{ number_format($order->total_amount, 2) }} TL</td>
                                        <td>
                                            <span class="badge bg-warning text-dark">{{ $order->status ?? 'Hazırlanıyor' }}</span>
                                        </td>
                                        <td>
                                            <button class="btn btn-sm btn-outline-dark">Detay</button>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="text-center py-5">
                            <i class="fa-solid fa-box-open text-muted fs-1 mb-3"></i>
                            <p class="text-muted">Henüz verilmiş bir siparişiniz bulunmuyor.</p>
                        </div>
                    @endif
                </div>

                <!-- 2. SERVİS RANDEVULARIM -->
                <div class="tab-pane fade" id="appointments-pane" role="tabpanel">
                    <h5 class="fw-bold text-dark border-bottom pb-3 mb-4">Servis Randevuları</h5>
                    @if(isset($appointments) && count($appointments) > 0)
                        <!-- Randevu listesi tablosu -->
                    @else
                        <div class="text-center py-5">
                            <i class="fa-regular fa-calendar-xmark text-muted fs-1 mb-3"></i>
                            <p class="text-muted">Aktif bir randevunuz bulunmamaktadır.</p>
                            <a href="/randevu" class="btn btn-danger btn-sm px-4">Randevu Al</a>
                        </div>
                    @endif
                </div>

                <!-- 3. ADRESLERİM -->
                <div class="tab-pane fade" id="addresses-pane" role="tabpanel">
                    <div class="d-flex justify-content-between align-items-center border-bottom pb-3 mb-4">
                        <h5 class="fw-bold text-dark mb-0">Kayıtlı Adresler</h5>
                        <button class="btn btn-outline-danger btn-sm fw-semibold" data-bs-toggle="modal" data-bs-target="#newAddressModal">
                            <i class="fa-solid fa-plus me-1"></i> Yeni Adres Ekle
                        </button>
                    </div>

                    <div class="row g-3">
                        @if(isset($addresses) && count($addresses) > 0)
                            @foreach($addresses as $addr)
                            <div class="col-md-6">
                                <div class="border rounded-3 p-3 position-relative bg-light">
                                    <div class="fw-bold mb-1">{{ $addr->title ?? 'Adresim' }}</div>
                                    <div class="small text-muted mb-2">{{ $addr->neighborhood }} {{ $addr->address }}</div>
                                    <div class="small fw-semibold text-secondary">{{ $addr->district }} / {{ $addr->city }}</div>
                                </div>
                            </div>
                            @endforeach
                        @else
                            <div class="text-center py-4">
                                <p class="text-muted mb-0">Henüz kayıtlı bir adresiniz yok.</p>
                            </div>
                        @endif
                    </div>
                </div>

                <!-- 4. PROFİL BİLGİLERİ -->
                <div class="tab-pane fade" id="profile-pane" role="tabpanel">
                    <h5 class="fw-bold text-dark border-bottom pb-3 mb-4">Kişisel Bilgiler</h5>
                    <form action="#" method="POST">
                        @csrf
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label small fw-bold">Ad Soyad</label>
                                <input type="text" class="form-control" value="{{ Auth::user()->name }}">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-bold">E-posta</label>
                                <input type="email" class="form-control" value="{{ Auth::user()->email }}" disabled>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-bold">Telefon</label>
                                <input type="text" class="form-control" value="{{ Auth::user()->phone ?? '' }}">
                            </div>
                            <div class="col-12 mt-4">
                                <button type="submit" class="btn btn-danger px-4 fw-semibold">Bilgileri Güncelle</button>
                            </div>
                        </div>
                    </form>
                </div>

            </div>
        </div>

    </div>
</div>
@endsection