<ul class="nav flex-column">
    <li class="nav-item">
        <a class="nav-link" aria-current="page" href="">
            <span data-feather="home"></span>
            Yönetim Paneli
        </a>
    </li>
    <li class="nav-item">
        <a class="nav-link {{ Str::of(url()->current())->contains("/users") ? "active" : ""}}" 
            href="{{ route('admin.users.index') }}">
            <span data-feather="users"></span>
            Kullanıcılar
        </a>
    </li>
    <li class="nav-item">
        <a class="nav-link {{ Str::of(url()->current())->contains("/categories") ? "active" : ""}}" 
            href="{{ route('admin.categories.index') }}">
            <span data-feather="grid"></span>
            Kategoriler
        </a>
    </li>
    <li class="nav-item">
        <a class="nav-link {{ Str::of(url()->current())->contains("/products") ? "active" : ""}}" 
            href="{{ route('admin.products.index') }}">
            <span data-feather="grid"></span>
            Ürünler
        </a>
    </li>
    <li class="nav-item">
        <a class="nav-link" href="{{ route('admin.appointments.index') }}">
            <span data-feather="calendar"></span>
            Randevular
        </a>
    </li>
    <li class="nav-item">
        <a class="nav-link" href="{{ route('admin.orders.index') }}">
            <span data-feather="package"></span>
            Siparişler
        </a>
    </li>
</ul>