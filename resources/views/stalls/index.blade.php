@extends('layouts.app')

@section('title', 'Stan')

@section('content')
    <h1 class="mb-4">Stan Kantin UNIKOM</h1>

    @if ($categories->isEmpty())
        <p class="alert alert-info">
            Tambahkan <a href="{{ route('stall-categories.index') }}">kategori stan</a> dulu.
        </p>
    @else
        <section class="card card-body mb-4">
            <h2 class="h5 mb-3">Tambah Stan</h2>

            <form action="{{ route('stalls.store') }}" method="POST">
                @csrf

                <div class="row g-3 align-items-end">
                    <div class="col-md-5">
                        <label for="name" class="form-label">Nama stan</label>
                        <input id="name" name="name" class="form-control"
                               maxlength="100" required>
                    </div>

                    <div class="col-md-5">
                        <label for="stall_category_id" class="form-label">Kategori stan</label>
                        <select id="stall_category_id" name="stall_category_id"
                                class="form-select" required>
                            <option value="">Pilih kategori</option>
                            @foreach ($categories as $category)
                                <option value="{{ $category->id }}">{{ $category->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-auto">
                        <button type="submit" class="btn btn-primary">Tambah</button>
                    </div>
                </div>
            </form>
        </section>
    @endif

    <h2 class="h4 mb-3">Daftar Stan</h2>

    @forelse ($stalls as $stall)
        <article class="card card-body mb-3">
            <form action="{{ route('stalls.update', $stall) }}" method="POST">
                @csrf
                @method('PATCH')

                <div class="row g-3 align-items-end">
                    <div class="col-md-4">
                        <label for="stall-name-{{ $stall->id }}" class="form-label">Nama stan</label>
                        <input id="stall-name-{{ $stall->id }}" name="name" class="form-control"
                               value="{{ $stall->name }}" maxlength="100" required>
                    </div>

                    <div class="col-md-4">
                        <label for="stall-category-{{ $stall->id }}" class="form-label">Kategori stan</label>
                        <select id="stall-category-{{ $stall->id }}" name="stall_category_id"
                                class="form-select" required>
                            @foreach ($categories as $category)
                                <option value="{{ $category->id }}"
                                        @selected($stall->stall_category_id == $category->id)>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-auto">
                        <button type="submit" class="btn btn-outline-primary">Simpan Perubahan</button>
                    </div>
                </div>
            </form>

            <form action="{{ route('stalls.destroy', $stall) }}" method="POST"
                  class="mt-2" onsubmit="return confirm('Hapus stan ini?')">
                @csrf
                @method('DELETE')

                <button type="submit" class="btn btn-outline-danger">Hapus</button>
            </form>
        </article>
    @empty
        <p class="text-body-secondary">Belum ada stan.</p>
    @endforelse
@endsection