<?php

namespace App\Http\Controllers;

use App\Models\StallCategory;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class StallCategoryController extends Controller
{
    public function index(): View
    {
        return view('stall-categories.index', [
            'categories' => StallCategory::orderBy('name')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100', 'unique:stall_categories,name'],
        ]);

        $category = new StallCategory();
        $category->name = $data['name'];
        $category->save();

        return redirect()->route('stall-categories.index');
    }

    public function update(Request $request, StallCategory $category): RedirectResponse
    {
        $data = $request->validate([
            'name' => [
                'required',
                'string',
                'max:100',
                Rule::unique('stall_categories', 'name')->ignore($category),
            ],
        ]);

        $category->name = $data['name'];
        $category->save();

        return redirect()->route('stall-categories.index');
    }

    public function destroy(StallCategory $category): RedirectResponse
    {
        $category->delete();

        return redirect()->route('stall-categories.index');
    }
}