<!doctype html>
<html lang="tr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Shell Garage Aydın | Üye Ol</title>

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <style>
        body {
            font-family: 'Inter', sans-serif;
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
        }

        .signup-card {
            border: none;
            border-radius: 25px;
            box-shadow: 0 15px 35px rgba(0,0,0,0.1);
            overflow: hidden;
            background: #fff;
        }

        .signup-header {
            background: #e31b23; /* Shell Kırmızısı */
            color: #fff;
            padding: 40px;
            text-align: center;
            position: relative;
        }

        .signup-header::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 100%;
            height: 6px;
            background: #ffcc00; /* Shell Sarısı */
        }

        .signup-header h1 {
            font-weight: 800;
            letter-spacing: -1px;
            margin-bottom: 5px;
        }

        .signup-body {
            padding: 40px;
        }

        .form-label {
            font-weight: 700;
            color: #444;
            font-size: 0.85rem;
            margin-bottom: 8px;
            text-transform: uppercase;
        }

        /* x-input component'ine stil vermek için */
        .mt-3 input {
            border-radius: 12px !important;
            padding: 12px 15px !important;
            border: 2px solid #eee !important;
            transition: all 0.3s;
        }

        .mt-3 input:focus {
            border-color: #e31b23 !important;
            box-shadow: 0 0 0 0.25rem rgba(227, 27, 35, 0.1) !important;
        }

        .btn-register {
            background: #e31b23;
            border: none;
            border-radius: 12px;
            padding: 15px;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 1px;
            transition: all 0.3s;
            margin-top: 10px;
        }

        .btn-register:hover {
            background: #be161c;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(227, 27, 35, 0.3);
        }

        .garage-logo {
            font-size: 2.5rem;
            margin-bottom: 10px;
            color: #ffcc00;
        }

        .login-link {
            text-align: center;
            margin-top: 20px;
            font-size: 0.9rem;
            color: #666;
        }

        .login-link a {
            color: #e31b23;
            text-decoration: none;
            font-weight: 700;
        }
    </style>
</head>
<body>
<title>SEPETİM</title>
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-5">
            <div class="card signup-card">
                <div class="signup-header">
                    <i class="fas fa-tools garage-logo"></i>
                    <h1>Burada sepetim içeriği görüntülecektir.</h1>
                </div>
            </div>
            <p class="text-center mt-4 text-muted small">
                &copy; 2026 Shell Garage Aydın. Tüm Hakları Saklıdır.
            </p>
        </div>
    </div>
</div>

</body>
</html>