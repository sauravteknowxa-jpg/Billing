<?php

namespace App\Http\Controllers;



use App\Models\Supplier;
use App\Models\Product;
use App\Models\Invoice;
use App\Models\InvoiceItem;

use App\Models\StockHistory;

use Barryvdh\DomPDF\Facade\Pdf;

use Illuminate\Http\Request;



class PurchaseInvoiceController extends Controller
{
    




public function downloadPdf($id)
{
    $invoice = Invoice::with('supplier','items.product')
                ->findOrFail($id);

    $pdf = Pdf::loadView('purchase.pdf', compact('invoice'));

    return $pdf->download('purchase_invoice_'.$invoice->id.'.pdf');
}













        public function create()

        {
            $suppliers = Supplier::all();
            $products = Product::all();

            return view('purchase.create', compact('suppliers','products'));
        }


        public function index()

        {
            $invoices = Invoice::whereNotNull('supplier_id')->latest()->get();
            return view('purchase.index', compact('invoices'));
        }



        public function show($id)
        {
            $invoice = Invoice::with('items.product','supplier')
                        ->findOrFail($id);
        
            return view('purchase.show', compact('invoice'));
        }
    








    public function store(Request $request)
        
        {






            $request->validate([
                'supplier_id' => 'required',
                'product_id' => 'required|array',
                'quantity' => 'required|array',
            ]);

            $invoice = Invoice::create([
                'supplier_id' => $request->supplier_id,
                'customer_id' => null,
                'invoice_date' => now(),
                'total_amount' => 0,
            ]);

            $grand = 0;












            foreach($request->product_id as $i => $pid){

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

                // Stock increase (kyunki purchase hai)
                $product->stock += $qty;
                $product->save();



                
                StockHistory::create([
                    'product_id' => $product->id,
                    'quantity' => $qty,
                    'type' => 'purchase'
                ]);



                $grand += $total;
            }

            $invoice->update(['total_amount' => $grand]);

            return redirect()->route('purchase.index')
                ->with('success','Purchase Invoice Created Successfully');
        }






}
