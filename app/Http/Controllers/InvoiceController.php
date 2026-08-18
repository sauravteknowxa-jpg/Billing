<?php

namespace App\Http\Controllers;



use App\Models\PurchaseOrderItem;

use App\Models\Supplier;
use App\Models\Customer;
use App\Models\Product;
use App\Models\Invoice;
use App\Models\InvoiceItem;

use App\Models\StockHistory;

use Illuminate\Http\Request;


use Barryvdh\DomPDF\Facade\Pdf;


class InvoiceController extends Controller
{
    




public function downloadPDF($id)
{
    $invoice = Invoice::with('items.product','customer')->findOrFail($id);

    $pdf = Pdf::loadView('invoice.pdf', compact('invoice'));

    return $pdf->download('invoice-'.$invoice->id.'.pdf');
}






    










        public function create()
                {
                
                    $customers = Customer::all();
                    $products = Product::all();
                    $suppliers = Supplier::all();
            
                    return view('invoice.create', compact('customers','suppliers','products'));
                }


        public function index()
                {
                    $invoices = Invoice::latest()->get();
                    return view('invoice.index', compact('invoices'));
                }


        public function show($id)
            {
                $invoice = Invoice::with('items.product','customer')->findOrFail($id);
                return view('invoice.show', compact('invoice'));
            }







    



public function store(Request $request)
{

    $request->validate([
        'customer_id' => 'required',
        
        'product_id' => 'required|array',
        'quantity' => 'required|array',
    ]);

    $invoice = Invoice::create([
        'customer_id' => $request->customer_id,
        'supplier_id' => null,
        'invoice_date' => now(),
        'total_amount' => 0,
    ]);








foreach($request->product_id as $i => $pid){

    $product = Product::findOrFail($pid);
    $qty = $request->quantity[$i];

    // stock check
    if($qty > $product->stock){
        return back()->with('error','Not enough stock available for '.$product->name);
    }

}





    $grand = 0;

    foreach($request->product_id as $i => $pid)
        {

        $product = Product::findOrFail($pid);
        $qty = $request->quantity[$i];
        $total = $product->price * $qty;

        InvoiceItem::create([
            'invoice_id' => $invoice->id,
            'product_id' => $pid,
            'quantity' => $qty,
            'price' => $product->price,
            'total' => $total,
        ]);









        

// stock reduce

        $product->stock = $product->stock - $qty;
        $product->save();




        StockHistory::create([
            'product_id' => $product->id,
            'quantity' => -$qty,
            'type' => 'sale'
        ]);







        $grand += $total;
    }









    $invoice->update([
        'total_amount' => $grand
    ]);


    return redirect()->route('invoices.index')
           ->with('success','Invoice Created Successfully');


}




}
