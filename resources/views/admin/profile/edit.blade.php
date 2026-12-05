@extends('admin.layout')
@section('title', 'Profil Perusahaan')
@section('content')
    <div class="card admin-card"><div class="card-body">
        <form method="POST" enctype="multipart/form-data" action="{{ route('admin.profile.update') }}">
            @csrf @method('PUT')
            <div class="mb-3"><label class="form-label" for="name">Nama Perusahaan</label><input id="name" class="form-control" name="name" value="{{ old('name', $profile->name) }}" required>@error('name')<div class="text-danger small">{{ $message }}</div>@enderror</div>
            <div class="mb-3"><label class="form-label" for="description">Deskripsi</label><textarea id="description" class="form-control" name="description" rows="5" required>{{ old('description', $profile->description) }}</textarea>@error('description')<div class="text-danger small">{{ $message }}</div>@enderror</div>
            <div class="mb-3"><label class="form-label" for="address">Alamat</label><input id="address" class="form-control" name="address" value="{{ old('address', $profile->address) }}" required>@error('address')<div class="text-danger small">{{ $message }}</div>@enderror</div>
            <div class="row">
                <div class="col-md-4 mb-3"><label class="form-label" for="phone">Telepon</label><input id="phone" class="form-control" name="phone" value="{{ old('phone', $profile->phone) }}" required>@error('phone')<div class="text-danger small">{{ $message }}</div>@enderror</div>
                <div class="col-md-4 mb-3"><label class="form-label" for="email">Email</label><input id="email" class="form-control" type="email" name="email" value="{{ old('email', $profile->email) }}" required>@error('email')<div class="text-danger small">{{ $message }}</div>@enderror</div>
                <div class="col-md-4 mb-3"><label class="form-label" for="whatsapp">WhatsApp</label><input id="whatsapp" class="form-control" name="whatsapp" value="{{ old('whatsapp', $profile->whatsapp) }}">@error('whatsapp')<div class="text-danger small">{{ $message }}</div>@enderror</div>
            </div>
            <div class="mb-4"><label class="form-label" for="logo">Logo Perusahaan</label><input id="logo" class="form-control" type="file" name="logo" accept="image/jpeg,image/png,image/webp">@error('logo')<div class="text-danger small">{{ $message }}</div>@enderror</div>
            <button class="btn btn-success" type="submit">Simpan Profil</button>
        </form>
    </div></div>
@endsection
