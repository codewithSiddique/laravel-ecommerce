<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\product;
use App\Models\category;

class HomeController extends Controller
{
    public function index(){
        $products = product::where('is_active',true)->with('category')->latest()->get();
        $categories = Category::all();
        return view('home',compact('products', 'categories'));
    }
}
