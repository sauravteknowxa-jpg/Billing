<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Product;
use App\Models\PurchaseOrderItem;
use App\Models\InvoiceItem;

class InventoryController extends Controller
{
    




public function index()
    {

        $products = Product::all();

        $stockData = [];

        foreach($products as $product){

            // $purchaseQty = PurchaseOrderItem::where('product_id',$product->id)->sum('qty');
            $purchaseQty = PurchaseOrderItem::where('product_id',$product->id)->sum('quantity');

            // $saleQty = InvoiceItem::where('product_id',$product->id)->sum('qty');
            $saleQty = InvoiceItem::where('product_id',$product->id)->sum('quantity');

            $stock = $purchaseQty - $saleQty;

            $stockData[] = [
                'product'=>$product->name,
                'purchase'=>$purchaseQty,
                'sale'=>$saleQty,
                'stock'=>$stock
            ];
        }

        return view('inventory.index',compact('stockData'));
    }















}
