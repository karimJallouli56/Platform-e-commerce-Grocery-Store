<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Category;

class SubCategoryController extends Controller
{
    public function index()
    {
        $subcategories = Category::whereNotNull('parent_id')->with('parent')->paginate(10);
        return view('admin.subcategory.index', compact('subcategories'));
    }

    public function create()
    {
        $categories = Category::whereNull('parent_id')->get(); // only parents
        return view('admin.subcategory.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string',
            'parent_id' => 'required|exists:categories,id',
        ]);

        Category::create($request->only('name', 'parent_id'));

        return redirect()->route('admin.subcategory.index')->with('success', 'Sous-catégorie ajoutée.');
    }

    public function edit(Category $subcategory)
    {
        $categories = Category::whereNull('parent_id')->get();
        return view('admin.subcategory.edit', compact('subcategory', 'categories'));
    }

    public function update(Request $request, Category $subcategory)
    {
        $request->validate([
            'name' => 'required|string',
            'parent_id' => 'required|exists:categories,id',
        ]);

        $subcategory->update($request->only('name', 'parent_id'));

        return redirect()->route('admin.subcategory.index')->with('success', 'Sous-catégorie modifiée.');
    }

    public function destroy(Category $subcategory)
    {
        $subcategory->delete();
        return redirect()->route('admin.subcategory.index')->with('success', 'Sous-catégorie supprimée.');
    }
}
