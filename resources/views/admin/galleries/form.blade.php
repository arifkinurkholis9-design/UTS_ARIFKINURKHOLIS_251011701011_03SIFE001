@extends('admin.layout')
@section('title', $gallery->exists ? 'Ubah Galeri' : 'Tambah Galeri')
@section('content')
    <div class="card admin-card"><div class="card-body">
        <form method="POST" enctype="multipart/form-data" action="{{ $gallery->exists ? route('admin.galleries.update', $gallery) : route('admin.galleries.store') }}">
            @csrf @if($gallery->exists) @method('PUT') @endif
            <div class="mb-3"><label class="form-label" for="title">Judul</label><input id="title" class="form-control" name="title" value="{{ old('title', $gallery->title) }}" required>@error('title')<div class="text-danger small">{{ $message }}</div>@enderror</div>
            <div class="mb-3"><label class="form-label" for="description">Deskripsi</label><textarea id="description" class="form-control" name="description" rows="4">{{ old('description', $gallery->description) }}</textarea>@error('description')<div class="text-danger small">{{ $message }}</div>@enderror</div>
            @if($gallery->exists && $gallery->image)
                <div class="mb-3">
                    <span class="form-label d-block">Gambar saat ini</span>
                    <img
                        src="{{ str_starts_with($gallery->image, 'assets/') ? asset($gallery->image) : asset('storage/'.$gallery->image) }}"
                        alt="{{ $gallery->title }}"
                        width="160"
                        class="rounded"
                    >
                </div>
            @endif
            <div class="mb-4"><label class="form-label" for="image">Gambar {{ $gallery->exists ? '(kosongkan jika tidak diubah)' : '' }}</label><input id="image" class="form-control" type="file" name="image" accept="image/jpeg,image/png,image/webp,image/jfif" @if(!$gallery->exists) required @endif>@error('image')<div class="text-danger small">{{ $message }}</div>@enderror</div>
            <button class="btn btn-success" type="submit">Simpan</button>
            <a class="btn btn-outline-secondary" href="{{ route('admin.galleries.index') }}">Batal</a>
        </form>
    </div></div>
@endsection
