<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Dashboard') - Admin Arifki Fashion</title>
    <link href="{{ asset('Bootstrap/css/bootstrap.min.css') }}" rel="stylesheet">
    <style>
        body { background: #f4f6f5; }
        .sidebar { min-height: 100vh; background: #20352d; }
        .sidebar a { color: #dce7e1; text-decoration: none; }
        .sidebar a.active, .sidebar a:hover { color: #fff; background: rgba(255,255,255,.12); }
        .sidebar .nav-link { border-radius: .5rem; margin-bottom: .25rem; }
        .admin-card { border: 0; border-radius: .8rem; box-shadow: 0 .25rem 1rem rgba(32,43,39,.08); }
        .table img { width: 64px; height: 64px; object-fit: cover; }
    </style>
</head>
<body>
    <div class="container-fluid">
        <div class="row">
            <aside class="sidebar col-lg-2 p-3">
                <div class="d-flex align-items-center gap-2 text-white mb-4 px-2">
                    <img src="{{ asset('assets/images/logobaju.jpeg') }}" alt="" width="44" height="44" class="rounded-circle object-fit-cover">
                    <strong>ARIFKI ADMIN</strong>
                </div>
                <nav class="nav flex-column">
                    <a class="nav-link @if(request()->routeIs('admin.dashboard')) active @endif" href="{{ route('admin.dashboard') }}">Dashboard</a>
                    <a class="nav-link @if(request()->routeIs('admin.articles.*')) active @endif" href="{{ route('admin.articles.index') }}">Artikel</a>
                    <a class="nav-link @if(request()->routeIs('admin.profile.*')) active @endif" href="{{ route('admin.profile.edit') }}">Profil Perusahaan</a>
                    <a class="nav-link @if(request()->routeIs('admin.products.*')) active @endif" href="{{ route('admin.products.index') }}">Produk</a>
                    <a class="nav-link @if(request()->routeIs('admin.galleries.*')) active @endif" href="{{ route('admin.galleries.index') }}">Galeri</a>
                    <a class="nav-link" href="{{ route('products.index') }}" target="_blank">Lihat Website</a>
                </nav>
            </aside>
            <main class="col-lg-10 px-4 py-4">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h1 class="h3 mb-0">@yield('title', 'Dashboard')</h1>
                    <div class="d-flex align-items-center gap-3">
                        <span class="text-secondary">{{ session('admin_name') }}</span>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button class="btn btn-outline-danger btn-sm" type="submit">Logout</button>
                        </form>
                    </div>
                </div>

                @if (session('success'))
                    <div class="alert alert-success">{{ session('success') }}</div>
                @endif
                @yield('content')
            </main>
        </div>
    </div>
    <script src="{{ asset('Bootstrap/js/bootstrap.bundle.min.js') }}"></script>
</body>
</html>
