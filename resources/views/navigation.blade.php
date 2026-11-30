@php
    $navigationItems = [
        'menus.index' => 'Menu',
        'stalls.index' => 'Stan',
        'menu-categories.index' => 'Kategori Menu',
        'stall-categories.index' => 'Kategori Stan',
    ];
@endphp

<nav class="bg-white border rounded-3 shadow-sm px-3 py-2"
     aria-label="Navigasi admin">
    <div class="d-flex flex-wrap align-items-center gap-3">
        <a href="{{ route('menus.index') }}"
           class="fw-bold text-dark text-decoration-none">
            Kantin UNIKOM
        </a>

        <ul class="nav nav-pills flex-wrap gap-1">
            @foreach ($navigationItems as $routeName => $label)
                <li class="nav-item">
                    <a href="{{ route($routeName) }}"
                       class="nav-link px-3 py-2 @if (request()->routeIs($routeName)) active @else text-body-secondary @endif"
                       @if (request()->routeIs($routeName)) aria-current="page" @endif>
                        {{ $label }}
                    </a>
                </li>
            @endforeach
        </ul>

        <form method="POST" action="{{ route('logout') }}" class="ms-auto mb-0">
            @csrf
            <button type="submit" class="btn btn-outline-secondary btn-sm px-3">
                Keluar
            </button>
        </form>
    </div>
</nav>