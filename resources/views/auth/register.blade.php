<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - Management Inventaris</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('css/toast.css') }}">
</head>

<body class="auth-page">

    <div class="auth-container">
        <div class="auth-card">

            <h3>Buat Akun Baru</h3>
            <p class="text-muted mb-4">Daftar untuk menggunakan aplikasi</p>

            @if ($errors->any())
            <div class="alert alert-danger text-start">
                @foreach ($errors->all() as $error)
                <div>{{ $error }}</div>
                @endforeach
            </div>
            @endif

            <form action="{{ route('register.process') }}" method="POST">
                @csrf

                <div class="mb-3 text-start">
                    <label class="form-label">Nama Lengkap</label>
                    <input
                        type="text"
                        name="name"
                        class="form-control"
                        placeholder="Masukkan nama"
                        value="{{ old('name') }}"
                        required>
                </div>

                <div class="mb-3 text-start">
                    <label class="form-label">Email</label>
                    <input
                        type="email"
                        name="email"
                        class="form-control"
                        placeholder="Masukkan email"
                        value="{{ old('email') }}"
                        required>
                </div>

                <div class="mb-3 text-start">
                    <label class="form-label">Password</label>
                    <input
                        type="password"
                        name="password"
                        class="form-control"
                        placeholder="Minimal 8 karakter"
                        required>
                </div>

                <div class="mb-4 text-start">
                    <label class="form-label">Konfirmasi Password</label>
                    <input
                        type="password"
                        name="password_confirmation"
                        class="form-control"
                        placeholder="Ulangi password"
                        required>
                </div>

                <button type="submit" class="btn btn-primary w-100">
                    Daftar
                </button>
            </form>

            <p class="mt-4 mb-0">
                Sudah punya akun?
                <a href="{{ route('login') }}">Login sekarang</a>
            </p>

        </div>
    </div>

    <script src="{{ asset('js/script.js') }}"></script>
</body>

</html>