<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\product;
use App\Models\category;

class CartController extends Controller
{
    public function add(Request $request, $id)
    {
        $product = Product::findOrFail($id);
        $cart = session()->get('cart',[]);
        if(isset($cart[$id])){
            $cart[$id]['quantity']++;
        }else {
            $cart[$id] = [
                'name' => $product->name,
                'price' => $product->price,
                'image' => $product->image,
                'quantity' => 1,
            ];
        }
      

        session()->put('cart', $cart);
        return redirect()->back()->with('success','Product added to cart successfully');
    }

    public function index(){
        $cart = session()->get('cart',[]);
        return view('cart.index', compact('cart'));
    }

    // update cart
    public function update(Request $request, $id)
    {
        $request->validate([
            'quantity' => 'required|integer|min:1',
        ]);
        $product = product::findOrFail($id);
        $cart = session()->get('cart',[]);
        if(!isset($cart[$id])){
            return redirect()->back()->with('error', 'Product not found in the cart.');
        }
        if($request->quantity > $product->stock){
            return redirect()->back()->with('error', 'Requested quantity exceeds avaiable stock..');
        }
        $cart[$id]['quantity'] = $request->quantity;
        session()->put('cart', $cart);
        return redirect()->back()->with('success', 'cart quantity updated successfully');
    }

    // remove cart
    public function remove($id){
        $cart = session()->get('cart',[]);
        if(isset($cart[$id])){
            unset($cart[$id]);
        }
        session()->put('cart',$cart);
        return redirect()->back()->with('success', 'Product remove from the cart successfully');
    }
}
