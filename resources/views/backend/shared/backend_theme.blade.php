<!DOCTYPE html>
<html lang="tr" data-bs-theme="auto">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Yönetim Paneli - @yield("title")</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        .sidebar {
            min-height: 100vh;
            box-shadow: inset -1px 0 0 rgba(0, 0, 0, .1);
        }
        svg.bi {
            width: 16px !important;
            height: 16px !important;
        }
        .nav-link {
            padding: 0.5rem 1rem;
        }
    </style>
</head>
<body>

<div class="dropdown position-fixed bottom-0 end-0 mb-3 me-3 bd-mode-toggle">
    <button class="btn btn-primary py-2 dropdown-toggle d-flex align-items-center" id="bd-theme" type="button" data-bs-toggle="dropdown">
        <i data-feather="circle"></i>
    </button>
    <ul class="dropdown-menu dropdown-menu-end shadow">
        <li><button type="button" class="dropdown-item" data-bs-theme-value="light">Aydınlık</button></li>
        <li><button type="button" class="dropdown-item" data-bs-theme-value="dark">Karanlık</button></li>
        <li><button type="button" class="dropdown-item" data-bs-theme-value="auto">Otomatik</button></li>
    </ul>
</div>

<header class="navbar sticky-top bg-dark flex-md-nowrap py-2 px-3 shadow" data-bs-theme="dark">
    <a class="navbar-brand col-md-3 col-lg-2 me-0 px-3 fs-6 text-white" href="#">Shell Garage Aydın</a>
    <ul class="navbar-nav flex-row d-md-none">
        <li class="nav-item text-nowrap">
            <button class="nav-link px-3 text-white" type="button" data-bs-toggle="offcanvas" data-bs-target="#sidebarMenu">
                <i data-feather="menu"></i>
            </button>
        </li>
    </ul>
    <div class="navbar-nav ms-auto pe-3">
    <div class="nav-item text-nowrap">
        <a class="nav-link text-white d-flex align-items-center px-3 py-1 border border-white-50 rounded-pill small" 
           href="{{ route('logout') }}" 
           style="transition: opacity 0.2s; color: #ffffff !important;" 
           onmouseover="this.style.opacity='0.8'" 
           onmouseout="this.style.opacity='1'">
            <span data-feather="log-out" class="me-1" style="width: 14px; height: 14px;"></span> Çıkış Yap
        </a>
    </div>
    </div>
</header>

<div class="container-fluid">
    <div class="row">
        <div class="sidebar border border-right col-md-3 col-lg-2 p-0 bg-body-tertiary">
            <div class="offcanvas-md offcanvas-end bg-body-tertiary" id="sidebarMenu">
                <div class="offcanvas-header">
                    <h5 class="offcanvas-title">Menü</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="offcanvas" data-bs-target="#sidebarMenu"></button>
                </div>
                <div class="offcanvas-body d-md-flex flex-column p-0 pt-lg-3 overflow-y-auto">
                    @include("backend.shared.leftnav")
                </div>
            </div>
        </div>

        <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
            <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                <h1 class="h2">@yield("title")</h1>
                <div class="btn-toolbar mb-2 mb-md-0">
                    <div class="btn-group me-2">
                        <a href="@yield('btn_url')" class="btn btn-sm btn-outline-success">
                            <i data-feather="@yield('btn_icon')"></i> @yield("btn_label")
                        </a>
                    </div>
                </div>
            </div>
            
            <h3>@yield("subtitle")</h3>
            <div class="table-responsive">
                @yield("content")
            </div>
        </main>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/feather-icons/dist/feather.min.js"></script>
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

<script>
    // Feather ikonlarını render et
    feather.replace();
</script>

</body>
</html>