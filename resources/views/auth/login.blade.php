<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login Administrator</title>
    <link href="{{ asset('Bootstrap/css/bootstrap.min.css') }}" rel="stylesheet">
</head>
<body class="bg-light">
    <main class="container min-vh-100 d-flex align-items-center justify-content-center">
        <div class="card shadow-sm border-0" style="width: 420px; max-width: 100%">
            <div class="card-body p-4">
                <div class="text-center mb-4">
                    <img src="{{ asset('assets/images/logobaju.jpeg') }}" alt="Arifki Fashion" width="64" height="64" class="rounded-circle object-fit-cover mb-3">
                    <h1 class="h4">Login Administrator</h1>
                    <p class="text-secondary mb-0">Arifki Fashion</p>
                </div>

                @if ($errors->any())
                    <div class="alert alert-danger">
                        {{ $errors->first() }}
                    </div>
                @endif

                <form method="POST" action="{{ route('login.store') }}">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label" for="email">Email</label>
                        <input id="email" type="email" name="email" value="{{ old('email') }}" class="form-control" required autofocus>
                        @error('email') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                    </div>
                    <div class="mb-4">
                        <label class="form-label" for="password">Password</label>
                        <input id="password" type="password" name="password" class="form-control" required>
                        @error('password') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                    </div>
                    <button class="btn btn-success w-100" type="submit">Masuk</button>
                </form>
                <a class="d-block text-center text-decoration-none mt-3" href="{{ route('products.index') }}">Kembali ke website</a>
            </div>
        </div>
    </main>
</body>
</html>
