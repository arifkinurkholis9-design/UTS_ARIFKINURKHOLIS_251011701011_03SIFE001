@extends('admin.layout')
@section('title', $product->exists ? 'Ubah Produk' : 'Tambah Produk')
@section('content')
    <div class="card admin-card"><div class="card-body">
        <form method="POST" enctype="multipart/form-data" action="{{ $product->exists ? route('admin.products.update', $product) : route('admin.products.store') }}">
            @csrf @if($product->exists) @method('PUT') @endif
            <div class="mb-3"><label class="form-label" for="name">Nama Produk</label><input id="name" class="form-control" name="name" value="{{ old('name', $product->name) }}" required>@error('name')<div class="text-danger small">{{ $message }}</div>@enderror</div>
            <div class="mb-3"><label class="form-label" for="description">Deskripsi</label><textarea id="description" class="form-control" name="description" rows="5" required>{{ old('description', $product->description) }}</textarea>@error('description')<div class="text-danger small">{{ $message }}</div>@enderror</div>
            <div class="row">
                <div class="col-md-6 mb-3"><label class="form-label" for="price">Harga</label><input id="price" class="form-control" type="number" min="0" step="0.01" name="price" value="{{ old('price', $product->price) }}" required>@error('price')<div class="text-danger small">{{ $message }}</div>@enderror</div>
                <div class="col-md-6 mb-3"><label class="form-label" for="category">Kategori</label><input id="category" class="form-control" name="category" value="{{ old('category', $product->category) }}" required>@error('category')<div class="text-danger small">{{ $message }}</div>@enderror</div>
            </div>
            <div class="mb-4"><label class="form-label" for="image">Gambar {{ $product->exists ? '(kosongkan jika tidak diubah)' : '' }}</label><input id="image" class="form-control" type="file" name="image" accept="image/jpeg,image/png,image/webp" @if(!$product->exists) required @endif>@error('image')<div class="text-danger small">{{ $message }}</div>@enderror</div>
            <button class="btn btn-success" type="submit">Simpan</button>
            <a class="btn btn-outline-secondary" href="{{ route('admin.products.index') }}">Batal</a>
        </form>
    </div></div>
@endsection
