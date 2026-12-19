@extends('frontend.home.main_master')

@section('title', 'Hakkımızda | Shell Garage')

@section('content')
<style>
    .about-hero {
        background: linear-gradient(135deg, rgba(15, 23, 42, 0.92) 0%, rgba(20, 24, 33, 0.85) 100%), 
                    url('https://images.unsplash.com/photo-1613214149922-f1809c99b414?auto=format&fit=crop&w=1600&q=80') center/cover no-repeat;
        border-bottom: 3px solid #dc3545;
    }
    .feature-card {
        transition: transform 0.25s ease, box-shadow 0.25s ease;
        border: 1px solid rgba(0, 0, 0, 0.06);
    }
    .feature-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 12px 24px rgba(0, 0, 0, 0.08) !important;
        border-color: rgba(220, 53, 69, 0.3);
    }
    .stat-box {
        background: #ffffff;
        border-left: 4px solid #dc3545;
        border-radius: 8px;
    }
    .step-number {
        width: 44px;
        height: 44px;
        line-height: 44px;
        font-weight: 700;
        border-radius: 50%;
        background-color: #dc3545;
        color: #fff;
        display: inline-block;
        text-align: center;
    }
</style>

<!-- Hero Başlık Alanı -->
<section class="about-hero text-white py-5 mb-5">
    <div class="container py-4 text-center">
        <span class="badge bg-danger text-uppercase px-3 py-2 mb-3 fw-semibold">Kurumsal & Altyapı</span>
        <h1 class="display-5 fw-bold text-uppercase tracking-wide mb-3">Shell Garage</h1>
        <p class="lead text-light opacity-75 mx-auto" style="max-width: 680px;">
            Atölye tecrübesini akıllı araç-motor algoritmalarıyla birleştiren, doğru yedek parça ve bakım odaklı yeni nesil servis platformu.
        </p>
    </div>
</section>

<div class="container mb-5">
    <!-- Hikaye ve Görsel Alanı -->
    <div class="row align-items-center g-5 mb-5">
        <div class="col-lg-6">
            <h6 class="text-danger fw-bold text-uppercase mb-2">Mühendislik & Esnaf Ustalığı</h6>
            <h2 class="fw-bold mb-4 text-dark">Aracınızın Fabrika Değerlerine Sadık Kalıyoruz</h2>
            <p class="text-muted leading-relaxed mb-3">
                Shell Garage, geleneksel sanayi dinamiklerinin en büyük sorunu olan <em>"yanlış parça seçimi"</em> ve <em>"uyumsuz yağ viskozitesi"</em> problemlerini kökten çözmek için kuruldu. 
            </p>
            <p class="text-muted leading-relaxed mb-4">
                Platformumuzda her ürün doğrudan araç markası, üretim yılı ve motor koduna göre eşleştirilir. Kendi servis istasyonumuzda bizzat uyguladığımız ve arkasında durduğumuz onaylı markaları kullanıcılarımızla buluşturuyoruz.
            </p>
            
            <!-- İstatistik Bantları -->
            <div class="row g-3">
                <div class="col-sm-6">
                    <div class="stat-box p-3 shadow-sm">
                        <div class="h4 fw-bold text-dark mb-0">%100</div>
                        <small class="text-muted">Kasa & Motor Uyumluluğu</small>
                    </div>
                </div>
                <div class="col-sm-6">
                    <div class="stat-box p-3 shadow-sm">
                        <div class="h4 fw-bold text-dark mb-0">Orijinal</div>
                        <small class="text-muted">Filtre & Sıvı Standartları</small>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-6">
            <div class="position-relative">
                <img src="https://images.unsplash.com/photo-1486006920555-c77dce18193b?auto=format&fit=crop&w=800&q=80" 
                     alt="Shell Garage Atölye" 
                     class="img-fluid rounded-3 shadow-lg w-100 object-fit-cover" 
                     style="height: 380px;">
                <div class="position-absolute bottom-0 start-0 bg-dark text-white p-3 m-3 rounded-2 shadow-sm d-none d-sm-block bg-opacity-90">
                    <div class="d-flex align-items-center">
                        <i class="bi bi-gear-wide-connected text-danger fs-3 me-3"></i>
                        <div>
                            <div class="small fw-bold">Doğrudan Araç Kodu Eşleşmesi</div>
                            <small class="text-secondary">Usta onaylı bakım reçeteleri</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Sistem Nasıl İşliyor? (Operasyon Adımları) -->
    <div class="bg-light rounded-4 p-4 p-md-5 my-5 border">
        <div class="text-center mb-4">
            <h6 class="text-danger fw-bold text-uppercase">Çalışma Prensibimiz</h6>
            <h3 class="fw-bold">Doğru Bakım 3 Basit Adımda</h3>
        </div>
        <div class="row g-4 text-center">
            <div class="col-md-4">
                <div class="step-number mb-3">1</div>
                <h5 class="fw-bold">Aracını Tanımla</h5>
                <p class="text-muted small mb-0">Marka, model ve motor tipini seçerek sistemin yalnızca aracına tam uyumlu teknik listeyi filtrelemesini sağla.</p>
            </div>
            <div class="col-md-4">
                <div class="step-number mb-3">2</div>
                <h5 class="fw-bold">Parça & Paketi Belirle</h5>
                <p class="text-muted small mb-0">Üretici toleranslarına uygun motor yağları, filtre setleri ve periyodik bakım paketlerini sepetine ekle.</p>
            </div>
            <div class="col-md-4">
                <div class="step-number mb-3">3</div>
                <h5 class="fw-bold">Teslimat veya Servis Randevusu</h5>
                <p class="text-muted small mb-0">İster kapına kargolansın, ister doğrudan servisimize gelerek uzman montaj güvencesiyle bakımını tamamla.</p>
            </div>
        </div>
    </div>

    <!-- Neden Biz? Kartları -->
    <div class="row g-4 mt-2">
        <div class="col-md-4">
            <div class="card h-100 feature-card rounded-3 shadow-sm p-4 text-center">
                <div class="mb-3 text-danger fs-2">
                    <i class="bi bi-patch-check-fill"></i>
                </div>
                <h5 class="fw-bold">Resmi Tedarik & Orijinallik</h5>
                <p class="text-muted small mb-0">
                    Piyasadaki taklit veya standart dışı ürün riskine karşı yalnızca yetkili toptancı ağından temin edilmiş barkodlu ürünler sunuyoruz.
                </p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card h-100 feature-card rounded-3 shadow-sm p-4 text-center">
                <div class="mb-3 text-danger fs-2">
                    <i class="bi bi-diagram-3-fill"></i>
                </div>
                <h5 class="fw-bold">Özel Uyumluluk Veritabanı</h5>
                <p class="text-muted small mb-0">
                    Genel geçer e-ticaret şablonları yerine, her motor hacmi ve şasi kodu için özel hazırlanmış veritabanı eşleşmesiyle çalışırız.
                </p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card h-100 feature-card rounded-3 shadow-sm p-4 text-center">
                <div class="mb-3 text-danger fs-2">
                    <i class="bi bi-wrench-adjustable-circle-fill"></i>
                </div>
                <h5 class="fw-bold">Atölye Destekli Satış</h5>
                <p class="text-muted small mb-0">
                    Sadece dijital bir depo değiliz; arka planda liftleri, takımları ve tecrübesi olan aktif bir servis istasyonuyuz.
                </p>
            </div>
        </div>
    </div>
</div>
@endsection