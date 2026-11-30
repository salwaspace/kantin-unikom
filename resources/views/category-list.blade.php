<h1 class="mb-4">{{ $heading }}</h1>

<section class="card card-body mb-4">
    <form method="POST" action="{{ route($routePrefix . '.store') }}">
        @csrf

        <label for="new-category" class="form-label">Nama kategori</label>
        <div class="input-group">
            <input id="new-category" name="name" class="form-control"
                   maxlength="100" required>
            <button type="submit" class="btn btn-primary">Tambah</button>
        </div>
    </form>
</section>

<h2 class="h4 mb-3">Daftar Kategori</h2>

@forelse ($categories as $category)
    <article class="card card-body mb-3">
        <form method="POST" action="{{ route($routePrefix . '.update', $category) }}">
            @csrf
            @method('PATCH')

            <label for="category-{{ $category->id }}" class="form-label">Nama kategori</label>
            <div class="input-group">
                <input id="category-{{ $category->id }}" name="name" class="form-control"
                       value="{{ $category->name }}" maxlength="100" required>
                <button type="submit" class="btn btn-outline-primary">
                    Simpan Perubahan
                </button>
            </div>
        </form>

        <form method="POST" action="{{ route($routePrefix . '.destroy', $category) }}"
              class="mt-2" onsubmit="return confirm('Hapus kategori ini?')">
            @csrf
            @method('DELETE')

            <button type="submit" class="btn btn-outline-danger">Hapus</button>
        </form>
    </article>
@empty
    <p class="text-body-secondary">Belum ada kategori.</p>
@endforelse