<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Shell Garage Aydın | Giriş Yap</title>
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome İkonlar -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        body {
            background-color: #f4f6f9;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            padding: 20px;
        }
        .login-card {
            width: 100%;
            max-width: 440px;
            background: #ffffff;
            border-radius: 16px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
            border: 1px solid #e9ecef;
            padding: 35px;
        }
        .nav-pills .nav-link {
            color: #6c757d;
            font-weight: 600;
            font-size: 14px;
            border-radius: 50rem;
            padding: 8px 16px;
            transition: all 0.2s ease;
        }
        .nav-pills .nav-link.active {
            background-color: #dd1d21 !important; /* Shell Kırmızısı */
            color: #ffffff !important;
            box-shadow: 0 4px 10px rgba(221, 29, 33, 0.25);
        }
        .btn-shell-red {
            background-color: #dd1d21;
            border-color: #dd1d21;
            color: #fff;
            font-weight: 600;
        }
        .btn-shell-red:hover {
            background-color: #b71317;
            border-color: #b71317;
            color: #fff;
        }
        .form-control:focus {
            border-color: #dd1d21;
            box-shadow: 0 0 0 0.25rem rgba(221, 29, 33, 0.15);
        }
    </style>
</head>
<body>

<div class="login-card">
    
    <!-- Logo / Başlık -->
    <div class="text-center mb-4">
        <h3 class="fw-bold text-dark mb-1">Shell Garage Aydın</h3>
        <p class="text-muted small mb-0">Lütfen giriş türünüzü seçiniz</p>
    </div>

    <!-- Hata Mesajları -->
    @if(session('error'))
        <div class="alert alert-danger py-2 small text-center rounded-3">
            {{ session('error') }}
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger py-2 small text-center rounded-3">
            {{ $errors->first() }}
        </div>
    @endif

    <!-- Sekmeler -->
    <ul class="nav nav-pills nav-fill mb-4 p-1 bg-light rounded-pill border" id="loginTab" role="tablist">
        <li class="nav-item" role="presentation">
            <button class="nav-link active" id="user-tab" data-bs-toggle="pill" data-bs-target="#user-login" type="button" role="tab">
                <i class="fas fa-user me-1"></i> Üye Girişi
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link" id="admin-tab" data-bs-toggle="pill" data-bs-target="#admin-login" type="button" role="tab">
                <i class="fas fa-shield-alt me-1"></i> Yönetici Girişi
            </button>
        </li>
    </ul>

    <!-- Sekme İçerikleri -->
    <div class="tab-content" id="loginTabContent">
        
        <!-- 1. Müşteri / Üye Girişi -->
        <div class="tab-pane fade show active" id="user-login" role="tabpanel">
            <form action="{{ route('login.post') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label class="form-label small fw-semibold text-secondary">E-posta Adresi</label>
                    <input type="email" name="email" value="{{ old('email') }}" class="form-control py-2" placeholder="ornek@ornek.com" required>
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-semibold text-secondary">Şifre</label>
                    <input type="password" name="password" class="form-control py-2" placeholder="••••••••" required>
                </div>
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <div class="form-check">
                        <input type="checkbox" name="remember-me" class="form-check-input" id="rememberUser">
                        <label class="form-check-label small text-muted" for="rememberUser">Beni Hatırla</label>
                    </div>
                </div>
                <button type="submit" class="btn btn-shell-red w-100 py-2 rounded-3 shadow-sm">
                    Giriş Yap
                </button>
            </form>
        </div>

        <!-- 2. Yönetici Girişi -->
        <div class="tab-pane fade" id="admin-login" role="tabpanel">
            <form action="{{ route('admin.login.post') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label class="form-label small fw-semibold text-secondary">Yönetici E-posta</label>
                    <input type="email" name="email" class="form-control py-2" placeholder="admin@shellgarage.com" required>
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-semibold text-secondary">Yönetici Şifre</label>
                    <input type="password" name="password" class="form-control py-2" placeholder="••••••••" required>
                </div>
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <div class="form-check">
                        <input type="checkbox" name="remember-me" class="form-check-input" id="rememberAdmin">
                        <label class="form-check-label small text-muted" for="rememberAdmin">Beni Hatırla</label>
                    </div>
                </div>
                <button type="submit" class="btn btn-dark w-100 py-2 rounded-3 shadow-sm">
                    Yönetici Paneline Gir
                </button>
            </form>
        </div>

    </div>
</div>

<!-- Bootstrap 5 JS Bundle (Sekmelerin çalışması için zorunlu) -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>