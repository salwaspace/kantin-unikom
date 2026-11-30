<label>
    Nama menu
    <input name="name" value="{{ $menu?->name }}" maxlength="100" required>
</label>

<label>
    Harga (Rp)
    <input type="number" name="price" value="{{ $menu?->price }}"
           min="1" max="4294967295" step="1" required>
</label>

<label>
    Stan
    <select name="stall_id" required>
        <option value="">Pilih stan</option>
        @foreach ($stalls as $stall)
            <option value="{{ $stall->id }}" @selected($menu?->stall_id == $stall->id)>
                {{ $stall->name }}
            </option>
        @endforeach
    </select>
</label>

<label>
    Kategori menu
    <select name="menu_category_id" required>
        <option value="">Pilih kategori</option>
        @foreach ($categories as $category)
            <option value="{{ $category->id }}" @selected($menu?->menu_category_id == $category->id)>
                {{ $category->name }}
            </option>
        @endforeach
    </select>
</label>

<label>
    Status
    <select name="is_available" required>
        <option value="1" @selected($menu === null || $menu->is_available)>Tersedia</option>
        <option value="0" @selected($menu !== null && !$menu->is_available)>Habis</option>
    </select>
</label>