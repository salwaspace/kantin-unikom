<?php

namespace App\Http\Controllers;

use App\Models\MenuCategory;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Validation\Rule;

class MenuCategoryController extends Controller
{
    public function index(): View
    {
        return view('menu-categories.index', [
            'categories' => MenuCategory::orderBy('name')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100', 'unique:menu_categories,name'],
        ]);

        $category = new MenuCategory();
        $category->name = $data['name'];
        $category->save();

        return redirect()->route('menu-categories.index');
        
    }
    public function update(Request $request, MenuCategory $category): RedirectResponse
{
    $data = $request->validate([
        'name' => [
            'required',
            'string',
            'max:100',
            Rule::unique('menu_categories', 'name')->ignore($category),
        ],
    ]);

    $category->name = $data['name'];
    $category->save();

    return redirect()->route('menu-categories.index');
}

public function destroy(MenuCategory $category): RedirectResponse
{
    $category->delete();

    return redirect()->route('menu-categories.index');
}

}