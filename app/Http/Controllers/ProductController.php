<?php

namespace App\Http\Controllers;

use App\Models\ProductAttribute;
use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Category;
use App\Models\ProductImage;
use App\Models\Supplier;
use App\Models\Review;
use App\Http\Controllers\CartController;
use Illuminate\Support\Arr;

class ProductController extends Controller
{
    // Show all products
    public function index()
    {
        $products = Product::with('category')->paginate(10);
        return view('admin.product.index', compact('products'));
    }

    // TEMPORARY TESTING: Show a hardcoded product

    public function show($id)
    {
        $product = Product::findOrFail($id);
        $inCart = CartController::getCartQuantity($product->id);
        $supplier = Supplier::findOrFail($product->suppliers->id);
        return view('admin.product.show', compact('product', 'inCart', 'supplier'));
    }
    public function showShop($id)
    {
        $product = Product::findOrFail($id);
        $inCart = CartController::getCartQuantity($product->id);
        $reviews = Review::where("product_id", $id)->orderBy("created_at", "desc")->paginate(5);

        return view('productUser.product', compact('product', 'inCart', 'reviews'));
    }
    public function create()
    {
        $categories = Category::whereNull('parent_id')->orderBy('name')->get();
        $subcategories = Category::whereNotNull('parent_id')->orderBy('name')->get();
        $suppliers = Supplier::all('id', 'name');
        return view('admin.product.create', compact('categories', 'subcategories', 'suppliers'));
    }

    // Store new product
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'old_price' => 'nullable|numeric|min:0',
            'sku' => 'required|string|max:255',
            'stock' => 'required|integer|min:0',
            'category_id' => 'nullable|exists:categories,id',
            'subcategory_id' => 'nullable|exists:categories,id',
            'supplier_id' => 'nullable|exists:suppliers,id',
            'qty_vendu' => 'nullable|integer|min:0',
            'description' => 'nullable|string|max:1000',
        ]);

        // Handle image uploads
        $images = [];
        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $image) {
                $filename = $image->getClientOriginalName();
                $path = $image->storeAs('products', $filename, 'public');
                $images[] = $path;
            }
        }

        // Create the product
        $product = Product::create([
            ...$validated,
        ]);
        // Save each image to product_images table
        foreach ($images as $imgPath) {
            ProductImage::create([
                'product_id' => $product->id,
                'image' => $imgPath,
            ]);
        }

        return redirect()->route('admin.product.index')->with('success', 'Product created successfully.');
    }

    // Show form to edit a product
    public function edit($id)
    {
        $product = Product::findOrFail($id);
        $categories = Category::whereNull('parent_id')->orderBy('name')->get();
        $subcategories = Category::whereNotNull('parent_id')->orderBy('name')->get();
        $suppliers = Supplier::all('id', 'name');
        return view('admin.product.edit', compact('product', 'categories', 'subcategories', 'suppliers'));
    }


    //Update product
    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'old_price' => 'nullable|numeric|min:0',
            'sku' => 'required|string|max:100|unique:products,sku,' . $id,
            'stock' => 'required|integer|min:0',
            'category_id' => 'required|exists:categories,id',
            'subcategory_id' => 'nullable|exists:categories,id',
            'rating' => 'nullable|numeric|min:0|max:5',
            'supplier_id' => 'nullable|exists:suppliers,id',
            'reviews_count' => 'nullable|integer|min:0',
            'qty_vendu' => 'nullable|integer|min:0',
            'description' => 'nullable|string|max:1000',
        ]);

        $product = Product::findOrFail($id);

        // Update product (excluding images)
        $product->update(Arr::except($validated, ['images']));

        // Handle image uploads
        if ($request->hasFile('images')) {
            // Optional: delete old images
            $product->images()->delete();

            foreach ($request->file('images') as $image) {
                $filename = $image->getClientOriginalName();
                $path = $image->storeAs('products', $filename, 'public');

                ProductImage::create([
                    'product_id' => $product->id,
                    'image' => $path,
                ]);
            }
        }
        return redirect()->route('admin.product.index')->with('success', 'Product updated.');
    }



    // Delete product
    public function destroy($id)
    {
        Product::destroy($id);
        return redirect()->route('admin.product.index')->with('success', 'Product deleted.');
    }
    public function userIndex(Request $request)
    {
        $query = Product::query();

        // Load categories with children for the sidebar filter
        $categories = Category::with('children')->whereNull('parent_id')->get();

        // Category/Subcategory filter
        if ($request->filled('categories')) {
            $selected = (array) $request->categories;

            // Get all selected IDs
            $categoryIds = [];
            $subcategoryIds = [];

            foreach ($selected as $catId) {
                $category = Category::with('children')->find($catId);
                if ($category) {
                    if (is_null($category->parent_id)) {
                        // It's a main category
                        $categoryIds[] = $category->id;

                        // Also include its subcategories
                        $subcategoryIds = array_merge(
                            $subcategoryIds,
                            $category->children->pluck('id')->toArray()
                        );
                    } else {
                        // It's a subcategory
                        $subcategoryIds[] = $category->id;
                    }
                }
            }

            $query->where(function ($q) use ($categoryIds, $subcategoryIds) {
                if (!empty($categoryIds)) {
                    $q->orWhereIn('category_id', $categoryIds);
                }
                if (!empty($subcategoryIds)) {
                    $q->orWhereIn('subcategory_id', $subcategoryIds);
                }
            });
        }

        // Price filter
        if ($request->filled('min') && $request->filled('max')) {
            $query->whereBetween('price', [$request->min, $request->max]);
        }

        $products = $query->with('category')->latest()->paginate(12)->appends($request->all());

        if ($request->ajax()) {
            return view('components.list', compact('products'))->render();
        }

        return view('productUser.product-list', compact('products', 'categories'));
    }



    public function search(Request $request)
    {
        $query = $request->get('q');

        $products = Product::where('name', 'LIKE', '%' . $query . '%')
            ->select('id', 'name')
            ->limit(10)
            ->get();

        return response()->json($products);
    }
}
