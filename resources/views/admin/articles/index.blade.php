@extends('admin.layout')
@section('title', 'Artikel')
@section('content')
    <div class="d-flex justify-content-between mb-3">
        <a class="btn btn-success" href="{{ route('admin.articles.create') }}">Tambah Artikel</a>
        <a class="btn btn-outline-danger" href="{{ route('admin.articles.report') }}">Cetak PDF</a>
    </div>
    <div class="card admin-card">
        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead><tr><th>Gambar</th><th>Judul</th><th>Status</th><th>Tanggal</th><th>Aksi</th></tr></thead>
                <tbody>
                    @forelse($articles as $article)
                        <tr>
                            <td>
                                @if($article->image)
                                    <img
                                        src="{{ str_starts_with($article->image, 'assets/') ? asset($article->image) : Storage::disk('public')->url($article->image) }}"
                                        alt="{{ $article->title }}"
                                    >
                                @else
                                    -
                                @endif
                            </td>
                            <td>{{ $article->title }}</td>
                            <td><span class="badge {{ $article->is_published ? 'text-bg-success' : 'text-bg-secondary' }}">{{ $article->is_published ? 'Publik' : 'Draft' }}</span></td>
                            <td>{{ $article->created_at->format('d/m/Y') }}</td>
                            <td>
                                <a class="btn btn-sm btn-outline-primary" href="{{ route('admin.articles.edit', $article) }}">Ubah</a>
                                <form class="d-inline" method="POST" action="{{ route('admin.articles.destroy', $article) }}" onsubmit="return confirm('Hapus artikel ini?')">@csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger">Hapus</button></form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="text-center py-4">Belum ada artikel.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="p-3">{{ $articles->links() }}</div>
    </div>
@endsection
