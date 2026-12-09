@extends('admin.layout')
@section('title', $article->exists ? 'Ubah Artikel' : 'Tambah Artikel')
@section('content')
    <div class="card admin-card">
        <div class="card-body">
            <form method="POST" enctype="multipart/form-data" action="{{ $article->exists ? route('admin.articles.update', $article) : route('admin.articles.store') }}">
                @csrf
                @if($article->exists) @method('PUT') @endif
                <div class="mb-3">
                    <label class="form-label" for="title">Judul</label>
                    <input id="title" class="form-control" name="title" value="{{ old('title', $article->title) }}" required>
                    @error('title')<div class="text-danger small">{{ $message }}</div>@enderror
                </div>
                <div class="mb-3">
                    <label class="form-label" for="excerpt">Ringkasan</label>
                    <textarea id="excerpt" class="form-control" name="excerpt" rows="3" required>{{ old('excerpt', $article->excerpt) }}</textarea>
                    @error('excerpt')<div class="text-danger small">{{ $message }}</div>@enderror
                </div>
                <div class="mb-3">
                    <label class="form-label" for="content">Isi Artikel</label>
                    <textarea id="content" class="form-control" name="content" rows="10" required>{{ old('content', $article->content) }}</textarea>
                    @error('content')<div class="text-danger small">{{ $message }}</div>@enderror
                </div>
                <div class="mb-3">
                    <label class="form-label" for="image">Gambar</label>
                    <input id="image" class="form-control" type="file" name="image" accept="image/jpeg,image/png,image/webp">
                    @error('image')<div class="text-danger small">{{ $message }}</div>@enderror
                    @if($article->image)<img src="{{ str_starts_with($article->image, 'assets/') ? asset($article->image) : Storage::disk('public')->url($article->image) }}" alt="" class="mt-2 rounded" width="160">@endif
                </div>
                <div class="form-check mb-4">
                    <input id="is_published" class="form-check-input" type="checkbox" name="is_published" value="1" @checked(old('is_published', $article->is_published))>
                    <label class="form-check-label" for="is_published">Publikasikan artikel</label>
                </div>
                <button class="btn btn-success" type="submit">Simpan</button>
                <a class="btn btn-outline-secondary" href="{{ route('admin.articles.index') }}">Batal</a>
            </form>
        </div>
    </div>
@endsection
