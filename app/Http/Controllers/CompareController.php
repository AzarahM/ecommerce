<?php

namespace App\Http\Controllers;

use App\Models\Product;

class CompareController extends Controller
{
    public function index()
    {
        $compare = session()->get('compare', []);

        return view('compare.index', compact('compare'));
    }

    public function add(Product $product)
    {
        $compare = session()->get('compare', []);

        if (count($compare) >= 3 && !isset($compare[$product->id])) {
            return redirect()->back()->with('success', 'You can compare up to 3 products only.');
        }

        $compare[$product->id] = [
            'id' => $product->id,
            'name' => $product->name,
            'category' => $product->category,
            'price' => $product->price,
            'description' => $product->description,
            'cultural_story' => $product->cultural_story,
            'image' => $product->image,
            'country' => $product->country->name ?? 'N/A',
        ];

        session()->put('compare', $compare);

        return redirect()->route('compare.index')->with('success', 'Product added to comparison.');
    }

    public function remove($id)
    {
        $compare = session()->get('compare', []);

        if (isset($compare[$id])) {
            unset($compare[$id]);
        }

        session()->put('compare', $compare);

        return redirect()->route('compare.index')->with('success', 'Product removed from comparison.');
    }

    public function clear()
    {
        session()->forget('compare');

        return redirect()->route('compare.index')->with('success', 'Comparison cleared.');
    }
}
