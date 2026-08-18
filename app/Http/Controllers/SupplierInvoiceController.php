<?php

namespace App\Http\Controllers;

use App\Models\Supplier;
use App\Models\Product;
use App\Models\SupplierInvoice;
use App\Models\SupplierInvoiceItem;
use Illuminate\Http\Request;


class SupplierInvoiceController extends Controller
{


                public function create()
                
                {
                    $suppliers = Supplier::all();
                    $products = Product::all();
                
                    return view('supplier_invoice.create', compact('suppliers','products'));
                }
                




                public function store(Request $request)
                {
                    $total = 0;
                
                    foreach ($request->products as $product) {
                        $total += $product['quantity'] * $product['price'];
                    }
                
                    $invoice = SupplierInvoice::create([
                        'supplier_id' => $request->supplier_id,
                        'total_amount' => $total,
                        'invoice_date' => now()
                    ]);
                
                    foreach ($request->products as $product) {
                        SupplierInvoiceItem::create([
                            'supplier_invoice_id' => $invoice->id,
                            'product_id' => $product['product_id'],
                            'quantity' => $product['quantity'],
                            'price' => $product['price'],
                            'subtotal' => $product['quantity'] * $product['price'],
                        ]);
                    }
                
                    return redirect()->back()->with('success','Supplier Bill Created!');
                }
                



}







