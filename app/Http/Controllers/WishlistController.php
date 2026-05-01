<?php

namespace App\Http\Controllers;

use App\Models\Product;

class WishlistController extends Controller
{
    public function index()
    {
        $wishlist = session()->get('wishlist', []);

        return view('wishlist.index', compact('wishlist'));
    }

    public function add(Product $product)
    {
        $wishlist = session()->get('wishlist', []);

        $wishlist[$product->id] = [
            'name' => $product->name,
            'price' => $product->price,
            'image' => $product->image,
            'description' => $product->description,
        ];

        session()->put('wishlist', $wishlist);

        return redirect()->back()->with('success', 'Product added to wishlist!');
    }

    public function remove($id)
    {
        $wishlist = session()->get('wishlist', []);

        if (isset($wishlist[$id])) {
            unset($wishlist[$id]);
        }

        session()->put('wishlist', $wishlist);

        return redirect()->route('wishlist.index')->with('success', 'Product removed from wishlist!');
    }
}
