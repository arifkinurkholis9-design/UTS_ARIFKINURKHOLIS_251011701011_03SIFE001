@extends('admin.layout')

@section('title', 'Dashboard')

@section('content')
    <div class="row g-3">
        <div class="col-md-3">
            <div class="card admin-card">
                <div class="card-body"><span class="text-secondary">Artikel</span><h2 class="mb-0">{{ $articleCount }}</h2></div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card admin-card">
                <div class="card-body"><span class="text-secondary">Produk</span><h2 class="mb-0">{{ $productCount }}</h2></div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card admin-card">
                <div class="card-body"><span class="text-secondary">Galeri</span><h2 class="mb-0">{{ $galleryCount }}</h2></div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card admin-card">
                <div class="card-body"><span class="text-secondary">Profil</span><h2 class="mb-0">{{ $profileCount }}</h2></div>
            </div>
        </div>
    </div>

    <div class="card admin-card mt-4">
        <div class="card-body">
            <h2 class="h5 mb-3">Kelola Sistem</h2>
            <div class="d-flex flex-wrap gap-2">
                <a class="btn btn-success" href="{{ route('admin.articles.create') }}">Tambah Artikel</a>
                <a class="btn btn-outline-success" href="{{ route('admin.articles.report') }}">Cetak Laporan Artikel PDF</a>
                <a class="btn btn-outline-dark" href="{{ route('admin.products.create') }}">Tambah Produk</a>
                <a class="btn btn-outline-dark" href="{{ route('admin.galleries.create') }}">Tambah Galeri</a>
                <a class="btn btn-outline-dark" href="{{ route('admin.profile.edit') }}">Edit Profil</a>
            </div>
        </div>
    </div>
@endsection
