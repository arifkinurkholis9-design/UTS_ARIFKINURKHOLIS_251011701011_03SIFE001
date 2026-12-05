@extends('admin.layout')
@section('title', 'Produk')
@section('content')
    <a class="btn btn-success mb-3" href="{{ route('admin.products.create') }}">Tambah Produk</a>
    <div class="card admin-card">
        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead><tr><th>Gambar</th><th>Nama</th><th>Kategori</th><th>Harga</th><th>Aksi</th></tr></thead>
                <tbody>
                    @forelse($products as $product)
                        <tr>
                            <td>
                                @if(str_starts_with($product->image, 'products/'))
                                    <img src="{{ asset('storage/'.$product->image) }}" alt="">
                                @else
                                    <img src="{{ asset('assets/images/'.$product->image) }}" alt="">
                                @endif
                            </td>
                            <td>{{ $product->name }}</td><td>{{ $product->category }}</td>
                            <td>Rp{{ number_format((float) $product->price, 0, ',', '.') }}</td>
                            <td>
                                <a class="btn btn-sm btn-outline-primary" href="{{ route('admin.products.edit', $product) }}">Ubah</a>
                                <form class="d-inline" method="POST" action="{{ route('admin.products.destroy', $product) }}" onsubmit="return confirm('Hapus produk ini?')">@csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger">Hapus</button></form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="text-center py-4">Belum ada produk.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="p-3">{{ $products->links() }}</div>
    </div>
@endsection
