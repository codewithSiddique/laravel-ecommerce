<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\product;
use App\Models\category;

class ProductController extends Controller
{
    public function show($slug)
    {
        $product = Product::where('slug',$slug)->where('is_active',true)->firstOrFail();
        return view('products.show', compact('product'));
    }
    // category
    public function category($slug){
           $category = Category::where('slug', $slug)->firstOrFail();

            $products = $category->products()
                ->where('is_active', true)
                ->get();

        return view('categories.show', compact('category', 'products'));
    }
    // search
    public function search(Request $request)
    {
        $query = $request->input('query');
        $products = Product::where('is_active', true)
            ->where(function ($q) use ($query) 
            {
                $q->where('name', 'LIKE', "%{$query}%")
                  ->orWhereHas('category', function ($categoryQuery) use ($query) {
                      $categoryQuery->where('name', 'LIKE', "%{$query}%");
                  });
    
            })
            ->get();
    
        return view('products.search', compact('products', 'query'));
    }


}

