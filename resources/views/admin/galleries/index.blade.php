@extends('admin.layout')
@section('title', 'Galeri')
@section('content')
    <a class="btn btn-success mb-3" href="{{ route('admin.galleries.create') }}">Tambah Galeri</a>
    <div class="card admin-card">
        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead><tr><th>Gambar</th><th>Judul</th><th>Deskripsi</th><th>Aksi</th></tr></thead>
                <tbody>
                    @forelse($galleries as $gallery)
                        <tr>
                            <td>
                                <img
                                    src="{{ str_starts_with($gallery->image, 'assets/') ? asset($gallery->image) : asset('storage/'.$gallery->image) }}"
                                    alt="{{ $gallery->title }}"
                                >
                            </td>
                            <td>{{ $gallery->title }}</td><td>{{ $gallery->description }}</td>
                            <td>
                                <a class="btn btn-sm btn-outline-primary" href="{{ route('admin.galleries.edit', $gallery) }}">Ubah</a>
                                <form class="d-inline" method="POST" action="{{ route('admin.galleries.destroy', $gallery) }}" onsubmit="return confirm('Hapus foto ini?')">@csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger">Hapus</button></form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="text-center py-4">Belum ada galeri.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="p-3">{{ $galleries->links() }}</div>
    </div>
@endsection
