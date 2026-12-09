<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Temukan pakaian pilihan dengan desain nyaman dan gaya yang bertahan lama.">
    <title>@yield('title', 'Arifki Fashion') | Arifki Fashion</title>
    <link href="{{ asset('Bootstrap/css/bootstrap.min.css') }}" rel="stylesheet">
    <style>
        :root { --ink: #202b27; --muted: #6c7771; --cream: #f5f4ef; --green: #315746; --line: #e5e8e3; }
        body {
            color: var(--ink);
            background-color: #20304a;
            background-image: linear-gradient(rgba(255,255,255,.86), rgba(255,255,255,.86)), url("{{ asset('assets/images/denim-background.jpe') }}");
            background-position: center;
            background-size: cover;
            background-attachment: fixed;
            font-family: Inter, "Segoe UI", sans-serif;
        }
        .navbar { border-bottom: 1px solid var(--line); }
        .brand-mark { letter-spacing: .12em; font-weight: 800; }
        .brand-logo { width: 52px; height: 52px; object-fit: contain; vertical-align: middle; }
        .footer-brand { display: inline-flex; align-items: center; gap: .5rem; }
        .nav-link { color: var(--ink); }
        .hero { background: var(--cream); border-radius: 1.25rem; overflow: hidden; }
        .hero-copy { padding: clamp(2rem, 6vw, 5rem); }
        .eyebrow { color: var(--green); font-size: .76rem; font-weight: 700; letter-spacing: .16em; text-transform: uppercase; }
        .hero h1 { max-width: 620px; font-family: Georgia, serif; font-size: clamp(2.7rem, 5.5vw, 4.7rem); line-height: 1.04; letter-spacing: -.04em; }
        .hero-image { width: 100%; height: 100%; min-height: 300px; object-fit: cover; }
        .hero-logo { display: block; width: 100%; height: auto; max-height: 500px; min-height: 0; object-fit: contain; background: #fff; padding: 1.5rem; }
        .btn-brand { color: #fff; background: var(--green); border-color: var(--green); }
        .btn-brand:hover, .btn-brand:focus { color: #fff; background: #244435; border-color: #244435; }
        .section-title { font-family: Georgia, serif; letter-spacing: -.025em; }
        .product-card { height: 100%; border: 1px solid var(--line); border-radius: .9rem; overflow: hidden; transition: transform .2s ease, box-shadow .2s ease; }
        .product-card:hover { transform: translateY(-4px); box-shadow: 0 1rem 2rem rgba(32,43,39,.08); }
        .product-card img { width: 100%; aspect-ratio: 4 / 4.35; object-fit: cover; background: var(--cream); }
        .product-card .card-body { padding: 1.15rem; }
        .product-category { color: var(--muted); font-size: .78rem; }
        .product-price { color: var(--green); font-weight: 700; }
        .benefit-box { background: #fff; border: 1px solid var(--line); border-radius: 1rem; padding: 1.5rem; }
        .benefit-icon { width: 48px; height: 48px; border-radius: 12px; display: grid; place-items: center; background: rgba(49,87,70,.1); font-size: 1.5rem; margin-bottom: 1rem; }
        .benefit-box h3 { font-size: 1.05rem; margin-bottom: .6rem; }
        .benefit-box p { margin-bottom: 0; color: var(--muted); }
        .form-control, .form-select { border-color: var(--line); }
        .form-control:focus, .form-select:focus { border-color: #8aa695; box-shadow: 0 0 0 .2rem rgba(49,87,70,.12); }
        .detail-image { width: 100%; max-height: 620px; object-fit: cover; border-radius: 1rem; background: var(--cream); }
        .detail-spec { background: var(--cream); border: 1px solid var(--line); border-radius: .9rem; padding: .9rem 1rem; }
        .detail-spec-label { display: block; color: var(--muted); font-size: .75rem; text-transform: uppercase; letter-spacing: .08em; margin-bottom: .25rem; }
        .gallery-card { position: relative; height: 100%; min-height: 260px; overflow: hidden; border-radius: 1rem; background: var(--cream); }
        .gallery-card img { width: 100%; height: 100%; min-height: 260px; object-fit: cover; transition: transform .35s ease; }
        .gallery-card:hover img { transform: scale(1.04); }
        .gallery-card figcaption { position: absolute; left: 0; right: 0; bottom: 0; display: flex; flex-direction: column; gap: .15rem; padding: 2.5rem 1rem 1rem; color: #fff; background: linear-gradient(transparent, rgba(20, 25, 23, .88)); }
        .gallery-card figcaption span { font-size: .78rem; opacity: .85; }
        footer { border-top: 1px solid var(--line); color: var(--muted); }
    </style>
    @stack('styles')
</head>
<body>
    <nav class="navbar navbar-expand-lg bg-white sticky-top">
        <div class="container py-2">
            <a class="navbar-brand brand-mark d-inline-flex align-items-center gap-2" href="{{ route('products.index') }}">
                <img class="brand-logo" src="{{ asset('assets/images/logobaju.jpeg') }}" alt="Logo Arifki Fashion">
                <span>ARIFKI<span class="text-success">.</span>FASHION</span>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavigation" aria-controls="mainNavigation" aria-expanded="false" aria-label="Buka navigasi">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="mainNavigation">
                <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-3">
                    <li class="nav-item"><a class="nav-link" href="{{ route('products.index') }}">Koleksi</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('products.index') }}#artikel">Artikel</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('products.index') }}#galeri">Galeri</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('about') }}">Tentang</a></li>
                    @if(session('admin_logged_in'))
                        <li class="nav-item"><a class="nav-link" href="{{ route('admin.dashboard') }}">Admin</a></li>
                    @else
                        <li class="nav-item"><a class="nav-link" href="{{ route('login') }}">Login Admin</a></li>
                    @endif
                    <li class="nav-item"><a class="btn btn-brand rounded-pill px-4 mt-2 mt-lg-0" href="{{ route('products.index') }}#produk">Jelajahi produk</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <main class="container py-4 py-lg-5">
        @yield('content')
    </main>

    <footer class="mt-5 py-4">
        <div class="container d-flex flex-column flex-md-row justify-content-between gap-2">
            <span class="brand-mark footer-brand">
                <img class="brand-logo" src="{{ asset('assets/images/logobaju.jpeg') }}" alt="">
                <span>ARIFKI.FASHION</span>
            </span>
            <span>Pakaian esensial, dibuat untuk menemani hari.</span>
            <span>&copy; {{ date('Y') }} Arifki Fashion</span>
        </div>
    </footer>

    <script src="{{ asset('Bootstrap/js/bootstrap.bundle.min.js') }}"></script>
    @stack('scripts')
</body>
</html>
