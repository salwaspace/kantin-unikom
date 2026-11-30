<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title') | Kantin UNIKOM</title>
    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/css/bootstrap.min.css"
          integrity="sha384-yEPZ7jP9S0QKiUQ0m3jjsO4ProIW7wvR9gXkI7JOGa2XVsw53Yke2bsdkBbjmmiX"
          crossorigin="anonymous">
</head>
<body class="bg-body-tertiary">
    <div class="container py-4">
        @auth
            <div class="mb-4">
                @include('navigation')
            </div>
        @endauth

        <main>
            @foreach ($errors->all() as $error)
                <p class="alert alert-danger" role="alert">{{ $error }}</p>
            @endforeach

            @yield('content')
        </main>
    </div>
</body>
</html>