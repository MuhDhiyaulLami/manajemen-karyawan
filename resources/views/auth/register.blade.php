<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<section class="vh-100 d-flex justify-content-center align-items-center py-5">
    <div class="col-md-6">
        <div class="card shadow-sm p-4">

            <h3 class="text-center mb-4">Daftar Akun</h3>

            <!-- Session Status -->
            @if (session('status'))
                <div class="alert alert-success">{{ session('status') }}</div>
            @endif

            <!-- Error -->
            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('register.process') }}">
                @csrf

                <!-- Name -->
                <div class="mb-3">
                    <label class="form-label">Nama Lengkap</label>
                    <input type="text"
                        name="name"
                        class="form-control"
                        value="{{ old('name') }}"
                        required autofocus>
                </div>

                <!-- Email -->
                <div class="mb-3">
                    <label class="form-label">Email</label>
                    <input type="email"
                        name="email"
                        class="form-control"
                        value="{{ old('email') }}"
                        required>
                </div>

                <!-- Tanggal Masuk -->
                <div class="mb-3">
                    <label class="form-label">Tanggal Masuk</label>
                    <input type="date"
                        name="tanggal_masuk"
                        class="form-control"
                        value="{{ old('tanggal_masuk') }}"
                        required>
                </div>

                <!-- Gaji -->
                <div class="mb-3">
                    <label class="form-label">Gaji</label>
                    <input type="number"
                        name="gaji"
                        class="form-control"
                        value="{{ old('gaji') }}"
                        min="0"
                        required>
                </div>

                <!-- Alamat -->
                <div class="mb-3">
                    <label class="form-label">Alamat</label>
                    <textarea name="alamat"
                        class="form-control"
                        rows="3">{{ old('alamat') }}</textarea>
                </div>

                <!-- Password -->
                <div class="mb-3">
                    <label class="form-label">Password</label>
                    <input type="password"
                        name="password"
                        class="form-control"
                        required>
                </div>

                <!-- Confirm Password -->
                <div class="mb-3">
                    <label class="form-label">Konfirmasi Password</label>
                    <input type="password"
                        name="password_confirmation"
                        class="form-control"
                        required>
                </div>

                <button type="submit" class="btn btn-success w-100">
                    Daftar
                </button>

                <p class="text-center mt-3">
                    Sudah punya akun? <a href="/login">Login</a>
                </p>
            </form>

        </div>
    </div>
</section>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>