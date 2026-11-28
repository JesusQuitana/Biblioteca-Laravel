<?php

namespace App\Http\Controllers;

use App\Http\Requests\CategoriesRequest as CR;
use App\Models\Categories as C;

class CategoriesController extends Controller
{
    public function index() {
        $categories = C::all();
        return view('layouts.categories.categories_index', compact('categories'));
    }

    public function create() {
        $categories = C::all('id', 'name');
        return view('layouts.categories.categories_create', compact('categories'));
    }

    public function store(CR $request) {
        $validated = $request->validated();

        C::create($validated);

        return redirect()->route('categories.index');
    }

    public function edit(C $category) {
        return view('layouts.categories.categories_edit', compact('category'));
    }

    public function update(CR $request, C $category) {
        $validated = $request->validated();

        $category->update($validated);

        return redirect()->route('categories.index');
    }

    public function destroy(C $category) {
        $categoryToDelete = C::find($category->id);
        if($categoryToDelete != null) {
            $categoryToDelete->delete();
            return redirect()->route('categories.index')
            ->with('succes', 'Register Delete');
        }
    }
}
