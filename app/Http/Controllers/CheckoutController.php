<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use Illuminate\Support\Facades\DB;

class CheckoutController extends Controller
{
    public function index()
    {
        $cart = session()->get('cart', []);

        if (empty($cart)) {
            return redirect()->route('cart.index')
                ->with('error', 'Your shopping cart is empty.');
        }

        $total = 0;

        foreach ($cart as $item) {
            $total += $item['price'] * $item['quantity'];
        }

        return view('checkout.index', compact('cart', 'total'));
    }

    public function placeOrder(Request $request)
    {
        $request->validate([
            'customer_name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'required|string|max:20',
            'address' => 'required|string|max:1000',
        ]);

        $cart = session()->get('cart', []);

        if (empty($cart)) {
            return redirect()->route('cart.index')
                ->with('error', 'Your shopping cart is empty.');
        }

        DB::transaction(function () use ($request, $cart, &$order) {

            $total = 0;

            foreach ($cart as $id => $item) {
                $product = Product::whereKey($id)
                    ->lockForUpdate()
                    ->firstOrFail();

                if (!$product->is_active ||
                    $item['quantity'] > $product->stock) {
                    throw new \RuntimeException(
                        "Insufficient stock for {$product->name}."
                    );
                }

                $total += $product->price * $item['quantity'];
            }

            $order = Order::create([
                'customer_name' => $request->customer_name,
                'email' => $request->email,
                'phone' => $request->phone,
                'address' => $request->address,
                'total_amount' => $total,
                'payment_method' => 'COD',
                'status' => 'pending',
            ]);

            foreach ($cart as $id => $item) {
                $product = Product::whereKey($id)
                    ->lockForUpdate()
                    ->firstOrFail();

                $subtotal = $product->price * $item['quantity'];

                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $product->id,
                    'product_name' => $product->name,
                    'price' => $product->price,
                    'quantity' => $item['quantity'],
                    'subtotal' => $subtotal,
                ]);

                $product->decrement('stock', $item['quantity']);
            }

        });
            session()->forget('cart');
        // return redirect()->route('index')
        //     ->with('success', 'Your order has been placed successfully!');
        return redirect()->route('checkout.success', $order->id);
    }
        // order successfully page
    public function success($id){
        $order = Order::with('items')->findOrFail($id);
        return view('checkout.success',compact('order'));
    }

}
