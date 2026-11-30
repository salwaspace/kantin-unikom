<?php

namespace App\Http\Controllers;

use App\Models\Stall;
use App\Models\StallCategory;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class StallController extends Controller
{
    public function index(): View
    {
        return view('stalls.index', [
            'stalls' => Stall::orderBy('name')->get(),
            'categories' => StallCategory::orderBy('name')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        return $this->saveStall($request, new Stall());
    }

    public function update(Request $request, Stall $stall): RedirectResponse
    {
        return $this->saveStall($request, $stall);
    }

    public function destroy(Stall $stall): RedirectResponse
    {
        $stall->delete();

        return redirect()->route('stalls.index');
    }

    private function saveStall(Request $request, Stall $stall): RedirectResponse
    {
        $uniqueName = Rule::unique('stalls', 'name');

        if ($stall->exists) {
            $uniqueName->ignore($stall);
        }

        $data = $request->validate([
            'name' => ['required', 'string', 'max:100', $uniqueName],
            'stall_category_id' => ['required', 'integer', 'exists:stall_categories,id'],
        ]);

        $stall->name = $data['name'];
        $stall->stall_category_id = $data['stall_category_id'];
        $stall->save();

        return redirect()->route('stalls.index');
    }
}