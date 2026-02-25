<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function index()
    {
        $categories = Category::withCount('expenses')->orderBy('name')->get();
        return view('categories.index', compact('categories'));
    }

    public function create()
    {
        return view('categories.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'  => 'required|string|max:100|unique:categories,name',
            'icon'  => 'required|string|max:10',
            'color' => 'required|string|max:20',
        ]);

        Category::create($request->only('name', 'icon', 'color'));

        return redirect()->route('categories.index')->with('success', 'Category created successfully!');
    }

    public function edit(Category $category)
    {
        $category->loadCount('expenses');
        return view('categories.edit', compact('category'));
    }

    public function update(Request $request, Category $category)
    {
        $request->validate([
            'name'  => 'required|string|max:100|unique:categories,name,' . $category->id,
            'icon'  => 'required|string|max:10',
            'color' => 'required|string|max:20',
        ]);

        $category->update($request->only('name', 'icon', 'color'));

        return redirect()->route('categories.index')->with('success', 'Category updated successfully!');
    }

    public function destroy(Category $category)
    {
        if ($category->expenses()->count() > 0) {
            return redirect()->route('categories.index')
                ->with('error', 'Cannot delete "' . $category->name . '" — it has ' . $category->expenses()->count() . ' linked expense(s). Reassign them first.');
        }

        $category->delete();

        return redirect()->route('categories.index')->with('success', 'Category deleted.');
    }
}
