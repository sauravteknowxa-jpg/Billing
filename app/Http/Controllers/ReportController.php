<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Invoice;
use App\Models\Supplierinvoice;

use App\Models\PurchaseOrder;

use App\Models\Product;

class ReportController extends Controller

{

    public function salesReport()
      {
        $sales = Invoice::with('customer')->get();
        return view('reports.sales', compact('sales'));
      }



    // public function purchaseReport()
    //   {
    //     $purchases = Supplierinvoice::with('supplier')->get();
    //     return view('reports.purchase', compact('purchases'));
    //   }


      public function purchaseReport()
        {
          $purchases = PurchaseOrder::with('supplier')->get();
          return view('reports.purchase', compact('purchases'));
        }




    public function stockReport()
      {
        $products = Product::all();
        return view('reports.stock', compact('products'));
      }


}