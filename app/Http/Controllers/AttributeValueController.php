<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Attribute;
use App\Models\Category;
use App\Models\Product;
use App\Models\AttributeValue;
use Illuminate\Support\Str;



class AttributeValueController extends Controller
{
    public function store(Request $request)
    {
        $productId = $request->input('product_id');
        $attributes = $request->input('attribute');

        foreach ($attributes as $attributeId => $value) {
            if (is_array($value)) {
                $flatValues = collect($value)->flatten();
                $existingValues = AttributeValue::where('product_id', $productId)
                    ->where('attribute_id', $attributeId)
                    ->pluck('value')
                    ->toArray();

                $newValues = [];

                foreach ($flatValues as $val) {
                    if ($val !== null && $val !== '') {
                        $newValues[] = $val;
                    }
                }

                // Delete only if we have new values
                if (!empty($newValues)) {
                    AttributeValue::where('product_id', $productId)
                        ->where('attribute_id', $attributeId)
                        ->delete();

                    foreach ($newValues as $val) {
                        AttributeValue::create([
                            'product_id' => $productId,
                            'attribute_id' => $attributeId,
                            'value' => $val,
                        ]);
                    }
                }
            } else {
                if ($value !== null && $value !== '') {
                    // Delete old value for this attribute
                    AttributeValue::where('product_id', $productId)
                        ->where('attribute_id', $attributeId)
                        ->delete();

                    AttributeValue::create([
                        'product_id' => $productId,
                        'attribute_id' => $attributeId,
                        'value' => $value,
                    ]);
                }
                // Else: do nothing, keep the existing one(s)
            }
        }

        return redirect()->back()->with('success', 'Attribute values Added successfully!');
    }


    public function index()
    {
        $values = AttributeValue::with(['product', 'attribute'])->paginate(10);
        return view('admin.product.attributeValue.index', compact('values'));
    }

    public function edit($id)
    {
        $value = AttributeValue::with(['product', 'attribute'])->findOrFail($id);
        return view('admin.product.attributeValue.edit', compact('value'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'value' => 'required|string|max:255',
        ]);
        $attributeValue = AttributeValue::findOrFail($id);
        $attributeValue->update([
            'value' => $request->value,
        ]);

        return redirect()->route('admin.attributeValue.index')->with('success', 'Attribute value updated.');
    }


    public function destroy($id)
    {
        $attributeValue = AttributeValue::findOrFail($id);
        $attributeValue->delete();
        return redirect()->route('admin.attributeValue.index')->with('success', 'Attribute value deleted.');
    }


    public function create()
    {
        $categories = Category::whereNull('parent_id')->get(); // Catégories principales
        return view('admin.product.attributeValue.create', compact('categories'));
    }

    public function getSubcategories($parentId)
    {
        return Category::where('parent_id', $parentId)->get();
    }

    public function getProducts($subcategoryId)
    {
        return Product::where('subcategory_id', $subcategoryId)
            ->get();
    }


    public function getAvailableAttributes($subcategoryId)
    {
        // Get IDs of already used attributes (you can make this per product if needed)
        $usedAttributeIds = AttributeValue::pluck('attribute_id');

        // Get attributes for the given subcategory that are NOT in attribute_values
        $attributes = Attribute::where('category_id', $subcategoryId)
            ->whereNotIn('id', $usedAttributeIds)
            ->get(['id', 'name', 'value_type']);

        return response()->json($attributes);
    }



}
