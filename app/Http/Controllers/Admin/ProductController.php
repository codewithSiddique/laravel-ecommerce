<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ProductController extends Controller
{
    // Display all products
    public function index()
    {
        $products = Product::with('category')->latest()->get();
        return view('admin.products.index', compact('products'));
    }

    // Show add product form
    public function create()
    {
        $categories = Category::all();
        return view('admin.products.create', compact('categories'));
    }

    // Save new product
    public function store(Request $request){
    $validated = $request->validate([
        'name' => 'required|string|max:255',
        'category_id' => 'required|exists:categories,id',
        'description' => 'nullable|string',
        'price' => 'required|numeric|min:0.01',
        'stock' => 'required|integer|min:0',
        'image' => 'nullable|url|max:2048',
        'is_active' => 'required|boolean',
    ]);

    // Generate a unique slug
    $slug = Str::slug($validated['name']);
    $originalSlug = $slug;
    $count = 1;

    while (Product::where('slug', $slug)->exists()) {
        $slug = $originalSlug . '-' . $count;
        $count++;
    }

    $validated['slug'] = $slug;

    // Save product in database
    Product::create($validated);

    return redirect()
        ->route('admin.products.index')
        ->with('success', 'Product created successfully!');
}

    // Show edit product form
    public function edit(Product $product)
    {
        $categories = Category::all();

        return view('admin.products.edit', compact('product', 'categories'));
    }

    // Update product
   public function update(Request $request, Product $product)
{
    $validated = $request->validate([
        'name' => 'required|string|max:255',
        'category_id' => 'required|exists:categories,id',
        'description' => 'nullable|string',
        'price' => 'required|numeric|min:0.01',
        'stock' => 'required|integer|min:0',
        'image' => 'nullable|url|max:2048',
        'is_active' => 'required|boolean',
    ]);

    $slug = Str::slug($validated['name']);
    $originalSlug = $slug;
    $count = 1;

    while (
        Product::where('slug', $slug)
            ->where('id', '!=', $product->id)
            ->exists()
    ) {
        $slug = $originalSlug . '-' . $count;
        $count++;
    }

    $validated['slug'] = $slug;

    $product->update($validated);

    return redirect()
        ->route('admin.products.index')
        ->with('success', 'Product updated successfully!');
}

    // Delete product
    public function destroy(Product $product){
    
    $product->update([
        'is_active' => false
    ]);

    return redirect()
        ->route('admin.products.index')
        ->with('success', 'Product deactivated successfully!');
    }


}