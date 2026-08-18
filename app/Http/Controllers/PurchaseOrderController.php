<?php

namespace App\Http\Controllers;

use App\Models\PurchaseOrder;
use App\Models\PurchaseOrderItem;
use App\Models\Supplier;
use App\Models\Product;
use Illuminate\Http\Request;

use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf;


class PurchaseOrderController extends Controller
{

    public function index()
    {
        $purchaseOrders = PurchaseOrder::latest()->get();
        return view('purchase_order.index', compact('purchaseOrders'));
    }



    public function create()
    {
        $suppliers = Supplier::all();
        $products = Product::all();

        return view('purchase_order.create', compact('suppliers', 'products'));
    }







    public function downloadPdf($id)
{
    $purchase = PurchaseOrder::with('items.product','supplier')->findOrFail($id);

    $pdf = Pdf::loadView('purchase_order.pdf', compact('purchase'));

    return $pdf->download('purchase_order.pdf');
}





public function show($id)
{
    $purchase = PurchaseOrder::with('items.product','supplier')->findOrFail($id);

    return view('purchase_order.show', compact('purchase'));
}








public function edit($id)
{

$purchase = PurchaseOrder::with('items.product')->findOrFail($id);

$products = Product::all();

$suppliers = Supplier::all();

return view('purchase_order.edit', compact('purchase','products','suppliers'));

}







public function deleteItem($id)
{
    DB::table('purchase_order_items')->where('id',$id)->delete();

    return back()->with('success','Item deleted successfully');
}











public function update(Request $request, $id)
{

    $purchase = PurchaseOrder::findOrFail($id);

    $purchase->supplier_id = $request->supplier_id;
    $purchase->order_date = $request->order_date;

    $purchase->save();


    // Old items delete
    PurchaseOrderItem::where('purchase_order_id',$purchase->id)->delete();


    $totalAmount = 0;

    foreach ($request->products as $productId => $data) {

        if (!isset($data['selected'])) {
            continue;
        }

        $qty = (int) $data['quantity'];
        $price = (float) $data['price'];

        if ($qty <= 0 || $price <= 0) {
            continue;
        }

        $itemTotal = $qty * $price;

        $totalAmount += $itemTotal;

        PurchaseOrderItem::create([
            'purchase_order_id' => $purchase->id,
            'product_id' => $productId,
            'quantity' => $qty,
            'price' => $price,
            'total' => $itemTotal,
        ]);
    }

    $purchase->update([
        'total_amount' => $totalAmount
    ]);

    return redirect()->route('purchase-order.show',$purchase->id)
        ->with('success','Purchase Order Updated Successfully');

}










































    public function store(Request $request)

    {

        $request->validate([
            'supplier_id' => 'required',
            'order_date' => 'required|date',
        ]);

        // Step 1: Create Purchase Order
        $purchaseOrder = PurchaseOrder::create([
            'supplier_id' => $request->supplier_id,
            'order_date' => $request->order_date,
            'total_amount' => 0
        ]);



        $totalAmount = 0;

        foreach ($request->products as $productId => $data) {
        
            // Sirf selected products lo
            if (!isset($data['selected'])) {
                continue;
            }
        
            $qty = (int) $data['quantity'];
            $price = (float) $data['price'];
        
            if ($qty <= 0 || $price <= 0) {
                continue;
            }
        
            $itemTotal = $qty * $price;
        
            $totalAmount += $itemTotal;
        
            PurchaseOrderItem::create([
                'purchase_order_id' => $purchaseOrder->id,
                'product_id' => $productId,
                'quantity' => $qty,
                'price' => $price,
                'total' => $itemTotal,
            ]);
        }
        
        $purchaseOrder->update([
            'total_amount' => $totalAmount
        ]);







            return redirect()->route('purchase-order.show', $purchaseOrder->id);






    }
}