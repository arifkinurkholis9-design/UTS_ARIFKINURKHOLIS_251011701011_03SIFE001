@extends('layouts.app')

@section('title', 'Koleksi pakaian')

@section('content')
    <section class="hero mb-5">
        <div class="row g-0 align-items-center">
            <div class="col-lg-7">
                <div class="hero-copy">
                    <p class="eyebrow mb-3">Ruang baru untuk gaya sehari-hari</p>
                    <h1 class="mb-4">Pakaian baik, untuk hari yang berarti.</h1>
                    <p class="text-secondary fs-5 mb-4">Temukan potongan nyaman dan desain yang bertahan lama. Pilihan sederhana untuk menemani cerita harianmu.</p>
                    <div class="d-flex flex-wrap gap-3 mb-4">
                        <a href="#produk" class="btn btn-brand rounded-pill px-4 py-2">Lihat koleksi <span aria-hidden="true">&rarr;</span></a>
                        <a href="{{ route('about') }}" class="btn btn-outline-dark rounded-pill px-4 py-2">Tentang kami</a>
                    </div>
                    <div class="d-flex flex-wrap gap-4 text-secondary small">
                        <span><strong class="text-dark">24 jam</strong> pengiriman kilat</span>
                        <span><strong class="text-dark">1.200+</strong> pelanggan puas</span>
                        <span><strong class="text-dark">4.9/5</strong> rating</span>
                    </div>
                </div>
            </div>
            <div class="col-lg-5">
                <img class="hero-image hero-logo" src="{{ asset('assets/images/new-life-logo.jpe') }}" alt="Logo New Life">
            </div>
        </div>
    </section>

    <section class="mb-5">
        <div class="row g-3">
            <div class="col-md-4">
                <div class="benefit-box h-100">
                    <div class="benefit-icon">🚚</div>
                    <h3>Pengiriman cepat</h3>
                    <p>Gratis ongkir untuk pembelian di atas Rp250 ribu.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="benefit-box h-100">
                    <div class="benefit-icon">✅</div>
                    <h3>Produk original</h3>
                    <p>Setiap item dipilih dengan kualitas terbaik untuk harian.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="benefit-box h-100 d-flex flex-column align-items-start">
                    <div class="benefit-icon">💬</div>
                    <h3>Customer care</h3>
                    <p class="mb-3">Tim kami siap bantu sebelum dan sesudah checkout.</p>
                    <a class="btn btn-brand rounded-pill mt-auto" href="https://wa.me/6283835302610?text={{ rawurlencode('Halo Arifki Fashion, saya ingin bertanya tentang produk.') }}" target="_blank" rel="noopener noreferrer">
                        Chat via WhatsApp
                    </a>
                </div>
            </div>
        </div>
    </section>

    <section id="produk" class="mb-5">
        <div class="d-flex flex-column flex-lg-row align-items-lg-end justify-content-between gap-3 mb-4">
            <div>
                <p class="eyebrow mb-2">Pilihan untukmu</p>
                <h2 class="section-title display-6 mb-1">Koleksi terbaru</h2>
                <p class="text-secondary mb-0">{{ $products->total() }} produk pilihan untuk melengkapi harimu.</p>
            </div>
            <form method="GET" action="{{ route('products.index') }}" class="row g-2 align-items-center">
                <div class="col-sm">
                    <label class="visually-hidden" for="search">Cari produk</label>
                    <input id="search" name="search" class="form-control rounded-pill px-3" type="search" placeholder="Cari pakaian..." value="{{ $search }}">
                </div>
                <div class="col-sm-auto">
                    <label class="visually-hidden" for="category">Kategori</label>
                    <select id="category" name="category" class="form-select rounded-pill px-3" onchange="this.form.submit()">
                        <option value="">Semua kategori</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category }}" @selected($selectedCategory === $category)>{{ $category }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-sm-auto">
                    <label class="visually-hidden" for="sort">Urutkan</label>
                    <select id="sort" name="sort" class="form-select rounded-pill px-3" onchange="this.form.submit()">
                        <option value="newest" @selected($sort === 'newest')>Terbaru</option>
                        <option value="price_asc" @selected($sort === 'price_asc')>Harga terendah</option>
                        <option value="price_desc" @selected($sort === 'price_desc')>Harga tertinggi</option>
                        <option value="name_asc" @selected($sort === 'name_asc')>Nama A-Z</option>
                    </select>
                </div>
                <div class="col-sm-auto"><button class="btn btn-outline-dark rounded-pill px-4" type="submit">Cari</button></div>
            </form>
        </div>

        @if ($products->isEmpty())
            <div class="text-center py-5 border rounded-4">
                <h3 class="section-title">Produk belum ditemukan</h3>
                <p class="text-secondary mb-3">Coba kata kunci atau kategori lainnya.</p>
                <a class="btn btn-outline-dark rounded-pill px-4" href="{{ route('products.index') }}">Tampilkan semua produk</a>
            </div>
        @else
            <div class="row row-cols-1 row-cols-sm-2 row-cols-lg-4 g-4">
                @foreach ($products as $product)
                    <div class="col">
                        <article class="card product-card">
                            <a href="{{ route('products.show', $product) }}" class="text-decoration-none">
                                <img src="{{ str_starts_with($product->image, 'products/') ? asset('storage/'.$product->image) : asset('assets/images/'.$product->image) }}" class="card-img-top" alt="{{ $product->name }}">
                            </a>
                            <div class="card-body d-flex flex-column">
                                <span class="product-category mb-2">{{ $product->category }}</span>
                                <h3 class="h5 card-title mb-2">
                                    <a href="{{ route('products.show', $product) }}" class="text-decoration-none text-dark">{{ $product->name }}</a>
                                </h3>
                                <p class="product-price mb-3">Rp{{ number_format((float) $product->price, 0, ',', '.') }}</p>
                                <a href="{{ route('products.show', $product) }}" class="btn btn-outline-dark rounded-pill mt-auto">Lihat detail</a>
                            </div>
                        </article>
                    </div>
                @endforeach
            </div>
            <div class="mt-4">{{ $products->links() }}</div>
        @endif
    </section>

    @if ($articles->isNotEmpty())
        <section id="artikel" class="mb-5">
            <div class="d-flex flex-column flex-lg-row align-items-lg-end justify-content-between gap-3 mb-4">
                <div>
                    <p class="eyebrow mb-2">Cerita & inspirasi</p>
                    <h2 class="section-title display-6 mb-1">Artikel terbaru</h2>
                </div>
            </div>
            <div class="row g-4">
                @foreach ($articles as $article)
                    <div class="col-lg-6">
                        <article class="card product-card h-100">
                            @if ($article->image)
                                <img
                                    src="{{ str_starts_with($article->image, 'assets/') ? asset($article->image) : asset('storage/'.$article->image) }}"
                                    class="card-img-top"
                                    alt="{{ $article->title }}"
                                >
                            @endif
                            <div class="card-body p-4">
                                <h3 class="h4 section-title">{{ $article->title }}</h3>
                                <p class="text-secondary mb-0">{{ $article->excerpt }}</p>
                            </div>
                        </article>
                    </div>
                @endforeach
            </div>
        </section>
    @endif

    @if ($galleries->isNotEmpty())
        <section id="galeri" class="mb-5">
            <div class="d-flex flex-column flex-lg-row align-items-lg-end justify-content-between gap-3 mb-4">
                <div>
                    <p class="eyebrow mb-2">Tampilan favorit</p>
                    <h2 class="section-title display-6 mb-1">Galeri gaya skena</h2>
                </div>
            </div>
            <div class="row g-3 gallery-grid">
                @foreach ($galleries as $gallery)
                    <div class="col-6 col-lg-3">
                        <figure class="gallery-card mb-0">
                            <img
                                src="{{ str_starts_with($gallery->image, 'assets/') ? asset($gallery->image) : asset('storage/'.$gallery->image) }}"
                                alt="{{ $gallery->title }}"
                            >
                            <figcaption>
                                <strong>{{ $gallery->title }}</strong>
                                @if ($gallery->description)
                                    <span>{{ $gallery->description }}</span>
                                @endif
                            </figcaption>
                        </figure>
                    </div>
                @endforeach
            </div>
        </section>
    @endif

    <section id="tentang" class="rounded-4 p-4 p-lg-5" style="background: var(--cream)">
        <div class="row align-items-center g-3">
            <div class="col-lg-8">
                <p class="eyebrow mb-2">Tentang Arifki Fashion</p>
                <h2 class="section-title h2 mb-2">Lebih sedikit, lebih bermakna.</h2>
                <p class="text-secondary mb-0">Kami percaya pakaian yang baik dimulai dari rasa nyaman, desain yang jujur, dan pilihan yang mudah dipakai berulang kali.</p>
            </div>
            <div class="col-lg-4 text-lg-end"><span class="badge text-bg-light border rounded-pill px-3 py-2">Dibuat untuk keseharian</span></div>
        </div>
    </section>
@endsection
