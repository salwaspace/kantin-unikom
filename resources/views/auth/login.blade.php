<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login Admin | Kantin UNIKOM</title>

    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/css/bootstrap.min.css"
          integrity="sha384-yEPZ7jP9S0QKiUQ0m3jjsO4ProIW7wvR9gXkI7JOGa2XVsw53Yke2bsdkBbjmmiX"
          crossorigin="anonymous">

    <style>
        .login-page {
            min-height: 100vh;
            display: grid;
            place-items: center;
            padding: 24px;
            background: linear-gradient(145deg, #e4edff, #f8faff 55%, #e6edf9);
        }

        .login-card {
            width: 100%;
            max-width: 440px;
            padding: clamp(24px, 6vw, 40px);
            background: #fff;
            border: 1px solid #dce5f3;
            border-top: 5px solid #174cb5;
            border-radius: 20px;
            box-shadow: 0 20px 60px rgba(23, 45, 86, .12);
        }

        .login-title {
            color: #132c55;
        }

        .login-button {
            --bs-btn-bg: #174cb5;
            --bs-btn-border-color: #174cb5;
            --bs-btn-hover-bg: #123f98;
            --bs-btn-hover-border-color: #123f98;
        }
    </style>
</head>
<body>
    <main class="login-page">
        <section class="login-card" aria-labelledby="login-title">
            <header class="mb-4">
                <p class="small fw-semibold text-primary mb-2">Kantin UNIKOM</p>
                <h1 id="login-title" class="login-title h2 fw-bold mb-2">Masuk Admin</h1>
                <p class="text-body-secondary mb-0">
                    Masuk untuk mengelola menu, stan, dan kategori.
                </p>
            </header>

            @if ($errors->any())
                <div class="alert alert-danger" role="alert">
                    <ul class="mb-0 ps-3">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('login.store') }}">
                @csrf

                <div class="mb-3">
                    <label for="email" class="form-label fw-semibold">Email</label>
                    <input id="email" name="email" type="email"
                           class="form-control py-2"
                           value="{{ old('email') }}"
                           autocomplete="username" required>
                </div>

                <div class="mb-4">
                    <label for="password" class="form-label fw-semibold">Kata sandi</label>
                    <input id="password" name="password" type="password"
                           class="form-control py-2"
                           autocomplete="current-password" required>
                </div>

                <button type="submit" class="btn btn-primary login-button w-100 py-2 fw-semibold">
                    Masuk
                </button>
            </form>
        </section>
    </main>
</body>
</html>