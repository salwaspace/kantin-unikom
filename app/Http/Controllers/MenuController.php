<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use App\Models\MenuCategory;
use App\Models\Stall;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class MenuController extends Controller
{
    public function index(): View
    {
        return view('menus.index', [
            'menus' => Menu::orderBy('name')->get(),
            'stalls' => Stall::orderBy('name')->get(),
            'categories' => MenuCategory::orderBy('name')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        return $this->saveMenu($request, new Menu());
    }

    public function update(Request $request, Menu $menu): RedirectResponse
    {
        return $this->saveMenu($request, $menu);
    }

    public function destroy(Menu $menu): RedirectResponse
    {
        $menu->delete();

        return redirect()->route('menus.index');
    }

    private function saveMenu(Request $request, Menu $menu): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'price' => ['required', 'integer', 'min:1', 'max:4294967295'],
            'stall_id' => ['required', 'integer', 'exists:stalls,id'],
            'menu_category_id' => ['required', 'integer', 'exists:menu_categories,id'],
            'is_available' => ['required', 'boolean'],
        ]);

        $menu->name = $data['name'];
        $menu->price = $data['price'];
        $menu->stall_id = $data['stall_id'];
        $menu->menu_category_id = $data['menu_category_id'];
        $menu->is_available = $data['is_available'];
        $menu->save();

        return redirect()->route('menus.index');
    }
}