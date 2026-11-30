<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Menu Kantin UNIKOM</title>
    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/css/bootstrap.min.css"
          integrity="sha384-yEPZ7jP9S0QKiUQ0m3jjsO4ProIW7wvR9gXkI7JOGa2XVsw53Yke2bsdkBbjmmiX"
          crossorigin="anonymous">
</head>
<body class="bg-body-tertiary">
    <div class="container py-4">
        <div class="mb-4">
            @include('navigation')
        </div>

        <main>
            <h1 class="mb-4">Menu Kantin UNIKOM</h1>

            @foreach ($errors->all() as $error)
                <div class="alert alert-danger" role="alert">{{ $error }}</div>
            @endforeach

            @if ($stalls->isEmpty() || $categories->isEmpty())
                <p class="alert alert-info">
                    Siapkan data di halaman <a href="{{ route('stalls.index') }}">Stan</a>
                    dan <a href="{{ route('menu-categories.index') }}">Kategori Menu</a> dulu.
                </p>
            @else
                <section class="card card-body mb-4">
                    <h2 class="h5 mb-3">Tambah Menu</h2>

                    <form action="{{ route('menus.store') }}" method="POST">
                        @csrf

                        <div class="d-flex flex-wrap gap-3 align-items-end mb-3">
                            @include('menus.fields', ['menu' => null])
                        </div>

                        <button type="submit" class="btn btn-primary">Tambah</button>
                    </form>
                </section>
            @endif

            <h2 class="h4 mb-3">Daftar Menu</h2>

            @forelse ($menus as $menu)
                <article class="card card-body mb-3">
                    <h3 class="h5 mb-3">
                        {{ $menu->name }} · Rp{{ number_format($menu->price, 0, ',', '.') }}
                    </h3>

                    <form action="{{ route('menus.update', $menu) }}" method="POST">
                        @csrf
                        @method('PATCH')

                        <div class="d-flex flex-wrap gap-3 align-items-end mb-3">
                            @include('menus.fields', ['menu' => $menu])
                        </div>

                        <button type="submit" class="btn btn-outline-primary">
                            Simpan Perubahan
                        </button>
                    </form>

                    <form action="{{ route('menus.destroy', $menu) }}" method="POST"
                          class="mt-2" onsubmit="return confirm('Hapus menu ini?')">
                        @csrf
                        @method('DELETE')

                        <button type="submit" class="btn btn-outline-danger">Hapus</button>
                    </form>
                </article>
            @empty
                <p class="text-body-secondary">Belum ada menu.</p>
            @endforelse
        </main>
    </div>
</body>
</html>