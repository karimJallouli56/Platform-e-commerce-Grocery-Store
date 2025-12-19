<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Attribute;
use App\Models\Category;
class ProductAttributeController extends Controller
{
    public function index()
    {
        $attributes = Attribute::whereHas('category', function ($query) {
            $query->whereNotNull('parent_id');
        })
            ->with('category') // pour charger les infos catégorie
            ->paginate(10);


        return view('admin.product.productAttribute.index', compact('attributes'));
    }
    public function create()
    {
        $attributes = Attribute::orderBy('id', 'desc')->paginate(10);
        $subcategories = Category::whereNotNull('parent_id')->get();

        return view('admin.product.productAttribute.create', compact('attributes', 'subcategories'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'value_type' => 'required|string|max:255',
            'category_id' => 'nullable|integer|min:0',
        ]);

        $attribute = Attribute::create([
            'name' => $validated['name'],
            'value_type' => $validated['value_type'],
            'category_id' => $validated['category_id'],
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Attribute added successfully',
            'data' => $attribute
        ]);
    }

    public function edit(Attribute $attribute)
    {
        $subcategories = Category::whereNotNull('parent_id')->get();
        return view('admin.product.productAttribute.edit', compact('attribute', 'subcategories'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'value_type' => 'required|string|max:255',
        ]);

        $attribute = Attribute::findOrFail($id);
        $attribute->update([
            'name' => $request->name,
            'value_type' => $request->value_type,
        ]);

        return redirect()->route('admin.attribute.index')->with('success', 'Attribut mis à jour.');
    }

    public function destroy($id)
    {
        $attribute = Attribute::findOrFail($id);
        $attribute->delete();
        return redirect()->route('admin.attribute.index')->with('success', 'Attribut supprimé.');
    }

    public function getAttributesByProduct($id)
    {
        $attributes = Attribute::where('category_id', $id)->get([
            'id',
            'name',
            'value_type',

        ]);

        return response()->json($attributes);
    }
}
