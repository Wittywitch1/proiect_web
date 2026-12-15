<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Product;
use Illuminate\Http\Request;

class CartController extends Controller
{
    
    public function index()
    {
        $items = Cart::with('product')->where('user_id', auth()->id())->get();

        $total = 0;
        foreach ($items as $item) {
            $total = $total + $item->product->price * $item->quantity;
        }

        return view('cart', compact('items', 'total'));
    }

    
    public function add(Request $request)
    {
        
        $product = Product::findOrFail($request->product_id);
        $user_id = auth()->id();

        
        $exista = Cart::where('user_id', $user_id)->where('product_id', $product->id)->first();

        if ($exista) {
            
            $exista->quantity = $exista->quantity + 1;
            $exista->save();
        } else {
            
            Cart::create([
                'user_id' => $user_id,
                'product_id' => $product->id,
                'quantity' => 1,
            ]);
        }

        return redirect()->route('cart.index');
    }

    
    public function update(Request $request, $id)
    {
        $quantity = (int) $request->quantity;

        $item = Cart::where('id', $id)->where('user_id', auth()->id())->first();

        if ($item) {
            if ($quantity > 0) {
                $item->quantity = $quantity;
                $item->save();
            } else {
                
                $item->delete();
            }
        }

        return redirect()->route('cart.index');
    }

    
    public function remove($id)
    {
        Cart::where('id', $id)->where('user_id', auth()->id())->delete();

        return redirect()->route('cart.index');
    }

    
    public function empty()
    {
        Cart::where('user_id', auth()->id())->delete();

        return redirect()->route('cart.index');
    }
}