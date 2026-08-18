<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Product;
use App\Models\Invoice;
use Illuminate\Http\Request;


use App\Models\Supplier;
use App\Models\PurchaseOrderItem;
use App\Models\InvoiceItem;




class DashboardController extends Controller
{
    

        public function index()
        {
            $totalCustomers = Customer::count();
            $totalProducts = Product::count();

            $totalSuppliers = Supplier::count();


            $totalSales = Invoice::sum('total_amount');




            // LOW STOCK CALCULATION

            $products = Product::all();
            $lowStock = 0;

        foreach($products as $product)
            {

                    $purchase = PurchaseOrderItem::where('product_id',$product->id)->sum('quantity');
                    $sale = InvoiceItem::where('product_id',$product->id)->sum('quantity');

                    $stock = $purchase - $sale;

                    if($stock < 5)
                        {
                           $lowStock++;
                        }

            }








            return view('dashboard', compact(
                'totalCustomers',
                'totalProducts',
                'totalSales',


                'totalSuppliers',
                'lowStock'



            ));


        }








}
