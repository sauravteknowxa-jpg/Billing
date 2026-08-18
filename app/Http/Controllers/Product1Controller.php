<?php

namespace App\Http\Controllers;

use App\Models\Product1;
use App\Models\Seller;
use Illuminate\Http\Request;

class Product1Controller extends Controller
{
    public function index()
    {
        $products = Product1::with('seller')->get();

        return view('index', ['products' => $products]);
    }

    public function create()
    {
        $sellers = Seller::all();

        return view('create', compact('sellers'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',

            'price' => 'required|numeric|min:1',

            'seller_id' => 'required|exists:sellers,id',
        ]);

        Product1::create($data);

        return redirect()->route('product1.index');
    }

    public function edit($id)
    {
        $product = Product1::findOrFail($id);

        $sellers = Seller::all();

        return view('edit', compact('product', 'sellers'));
    }

    public function update(Request $request, $id)
    {
        $product = Product1::findOrFail($id);

        $data = $request->validate([
            'name' => 'required|string|max:255',

            'price' => 'required|numeric|min:1',

            'seller_id' => 'required|exists:sellers,id',
        ]);

        $product->update($data);

        return redirect()->route('products.index');
    }

    public function destroy($id)
    {
        $product = Product1::findOrFail($id);

        $product->delete();

        return redirect()->route('products.index');
    }
}