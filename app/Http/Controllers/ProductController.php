<?php

namespace App\Http\Controllers;

use App\Models\Supplier;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    



    public function index()
    {
        $products = Product::with('supplier')->get();
        return view('products.index', compact('products'));
    }
    





    


    // public function store(Request $request)
    //   {
    //         Product::create([
    //             'name' => $request->name,
    //             'price' => $request->price,
    //             'stock' => $request->stock
    //         ]);
        
    //         return redirect()->back();
    //   }




    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'price' => 'required|numeric',
            'stock' => 'required|numeric'
        ]);
    
        Product::create($request->all());
    
        return redirect()->route('products.index');
    }
  




















    public function create()
    {
        $suppliers = Supplier::all();   // pura supplier table
        return view('products.create', compact('suppliers'));
    }




    

   

    public function edit($id)
    {
        $product = Product::findOrFail($id);
        $suppliers = Supplier::all(); // ye important hai
    
        return view('products.edit', compact('product','suppliers'));
    }
    


    public function update(Request $request, $id)
    {
        $product = Product::findOrFail($id);
    
        $product->update([
            'name' => $request->name,
            'price' => $request->price,
            'stock' => $request->stock,
            'supplier_id' => $request->supplier_id, // ye add kiya hu 
        ]);
    
        return redirect()->route('products.index');
    }
    



    public function destroy(Product $product){
        $product->delete();
        return back();
    }

















}
