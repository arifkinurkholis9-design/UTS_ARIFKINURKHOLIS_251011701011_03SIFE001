@extends('layouts.app')

@section('title', $product->name)

@section('content')
    <nav aria-label="breadcrumb" class="mb-4">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a class="text-success" href="{{ route('products.index') }}">Koleksi</a></li>
            <li class="breadcrumb-item active" aria-current="page">{{ $product->name }}</li>
        </ol>
    </nav>
    <div class="row g-4 g-lg-5 align-items-center">
        <div class="col-lg-6">
            <img class="detail-image" src="{{ str_starts_with($product->image, 'products/') ? asset('storage/'.$product->image) : asset('assets/images/'.$product->image) }}" alt="{{ $product->name }}">
        </div>
        <div class="col-lg-6">
            <span class="badge rounded-pill text-bg-light border px-3 py-2 mb-3">{{ $product->category }}</span>
            <h1 class="section-title display-5 mb-3">{{ $product->name }}</h1>
            <p class="product-price fs-3 mb-4">Rp{{ number_format((float) $product->price, 0, ',', '.') }}</p>
            <p class="text-secondary fs-5 lh-lg">{{ $product->description }}</p>

            <div class="row g-3 mb-4 text-start">
                <div class="col-md-4">
                    <div class="detail-spec">
                        <span class="detail-spec-label">Ukuran</span>
                        <strong>S - XL</strong>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="detail-spec">
                        <span class="detail-spec-label">Stok</span>
                        <strong>24 pcs</strong>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="detail-spec">
                        <span class="detail-spec-label">Pengiriman</span>
                        <strong>2-3 hari</strong>
                    </div>
                </div>
            </div>

            <div class="d-flex flex-wrap gap-3 align-items-center mb-4">
                <span class="small text-secondary"><span class="text-success me-1">&#10003;</span> Nyaman dipakai sehari-hari</span>
                <span class="small text-secondary"><span class="text-success me-1">&#10003;</span> Desain pilihan Arifki Fashion</span>
            </div>
            <div class="d-flex flex-wrap gap-3">
                <a class="btn btn-brand rounded-pill px-4 py-2" href="https://wa.me/6283835302610?text={{ rawurlencode('Halo Arifki Fashion, saya ingin bertanya tentang '.$product->name.'.') }}" target="_blank" rel="noopener noreferrer">Tanya via WhatsApp</a>
                <a href="{{ route('products.index') }}" class="btn btn-outline-dark rounded-pill px-4 py-2">Kembali ke koleksi</a>
            </div>
        </div>
    </div>

    @if ($relatedProducts->isNotEmpty())
        <section class="mt-5">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h2 class="section-title h3 mb-0">Produk serupa</h2>
                <a href="{{ route('products.index', ['category' => $product->category]) }}" class="text-success text-decoration-none">Lihat semua</a>
            </div>
            <div class="row row-cols-1 row-cols-sm-2 row-cols-lg-4 g-4">
                @foreach ($relatedProducts as $relatedProduct)
                    <div class="col">
                        <article class="card product-card">
                            <a href="{{ route('products.show', $relatedProduct) }}" class="text-decoration-none">
                                <img src="{{ str_starts_with($relatedProduct->image, 'products/') ? asset('storage/'.$relatedProduct->image) : asset('assets/images/'.$relatedProduct->image) }}" class="card-img-top" alt="{{ $relatedProduct->name }}">
                            </a>
                            <div class="card-body d-flex flex-column">
                                <span class="product-category mb-2">{{ $relatedProduct->category }}</span>
                                <h3 class="h5 card-title mb-2">
                                    <a href="{{ route('products.show', $relatedProduct) }}" class="text-decoration-none text-dark">{{ $relatedProduct->name }}</a>
                                </h3>
                                <p class="product-price mb-3">Rp{{ number_format((float) $relatedProduct->price, 0, ',', '.') }}</p>
                                <a href="{{ route('products.show', $relatedProduct) }}" class="btn btn-outline-dark rounded-pill mt-auto">Lihat detail</a>
                            </div>
                        </article>
                    </div>
                @endforeach
            </div>
        </section>
    @endif
@endsection
