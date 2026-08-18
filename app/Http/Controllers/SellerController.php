<?php

namespace App\Http\Controllers;

use App\Models\Seller;
use Illuminate\Http\Request;

class SellerController extends Controller
{
    public function index()
    {
        $sellers = Seller::with('products')->get();

        return view('seller.index', compact('sellers'));
    }

    public function create()
    {
        return view('seller.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([

            'name' => 'required|string|max:255',

            'email' => 'required|email|unique:sellers,email',

        ]);

        Seller::create($data);

        return redirect()->route('sellers.index');
    }

    public function edit($id)
    {
        $seller = Seller::findOrFail($id);

        return view('seller.edit', compact('seller'));
    }

    public function update(Request $request, $id)
    {
        $seller = Seller::findOrFail($id);

        $data = $request->validate([

            'name' => 'required|string|max:255',

            'email' => 'required|email|unique:sellers,email,' . $seller->id,

        ]);

        $seller->update($data);

        return redirect()->route('sellers.index');
    }

    public function destroy($id)
    {
        $seller = Seller::findOrFail($id);

        $seller->delete();

        return redirect()->route('sellers.index');
    }
}