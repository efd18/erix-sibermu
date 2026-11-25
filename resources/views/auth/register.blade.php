<!doctype html>
<html lang="id">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Daftar UMKM - Kopi Rakyat</title>

        <link
            href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css"
            rel="stylesheet">
    </head>
    <body class="bg-body-tertiary">
        <main class="container py-5">
            <div class="row justify-content-center">
                <div class="col-12 col-md-8 col-lg-6">
                    <div class="card border-0 shadow-sm">
                        <div class="card-body p-4 p-md-5">
                            <h1 class="h3 mb-2">Daftar sebagai UMKM</h1>
                            <p class="text-body-secondary mb-4">
                                Ayo, tumbuh bersama "Kopi Rakyat", Ajukan produkmu untuk menemani kebersamaan pengunjung di Kopi Rakyat.
                            </p>

                            @if ($errors->any())
                                <div class="alert alert-danger">
                                    <ul class="mb-0">
                                        @foreach ($errors->all() as $error)
                                            <li>{{ $error }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                            @endif

                            <form method="POST" action="{{ route('register.store') }}">
                                @csrf

                                <div class="mb-3">
                                    <label for="name" class="form-label">Nama Pemilik atau Kontak</label>
                                    <input
                                        type="text"
                                        id="name"
                                        name="name"
                                        class="form-control"
                                        value="{{ old('name') }}"
                                        required>
                                </div>

                                <div class="mb-3">
                                    <label for="business_name" class="form-label">Nama Usaha/Brand</label>
                                    <input
                                        type="text"
                                        id="business_name"
                                        name="business_name"
                                        class="form-control"
                                        value="{{ old('business_name') }}"
                                        required>
                                </div>

                                <div class="mb-3">
                                    <label for="email" class="form-label">Email</label>
                                    <input
                                        type="email"
                                        id="email"
                                        name="email"
                                        class="form-control"
                                        value="{{ old('email') }}"
                                        required>
                                </div>

                                <div class="mb-3">
                                    <label for="phone" class="form-label">Nomor Telepon (opsional)</label>
                                    <input
                                        type="text"
                                        id="phone"
                                        name="phone"
                                        class="form-control"
                                        value="{{ old('phone') }}">
                                </div>

                                <div class="mb-3">
                                    <label for="password" class="form-label">Kata Sandi</label>
                                    <input
                                        type="password"
                                        id="password"
                                        name="password"
                                        class="form-control"
                                        required>
                                </div>

                                <div class="mb-4">
                                    <label for="password_confirmation" class="form-label">
                                        Ulangi kata sandi</label>
                                    <input
                                        type="password"
                                        id="password_confirmation"
                                        name="password_confirmation"
                                        class="form-control"
                                        required>
                                </div>

                                <button type="submit" class="btn btn-success w-100">
                                    DAFTAR
                                </button>
                            </form>

                            <p class="text-center mt-4 mb-0">
                                Sudah punya akun?
                                <a href="{{ route('login') }}">Masuk</a>
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </body>
</html>