<?php

use Illuminate\Support\Facades\Route;

// Route::get('/', function () {
//     return view('welcome');
// });


use App\Http\Controllers\SupplierController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\InvoiceController;
use App\Http\Controllers\SupplierInvoiceController;
use App\Http\Controllers\LoginController;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;

use App\Http\Controllers\PurchaseInvoiceController;
use App\Http\Controllers\PurchaseOrderController;

use App\Http\Controllers\InventoryController;
use App\Http\Controllers\Product1Controller;
use App\Http\Controllers\StockHistoryController;


use App\Http\Controllers\ReportController;
use App\Http\Controllers\SellerController;

Route::get('/reports/sales', [ReportController::class, 'salesReport'])->name('reports.sales');
Route::get('/reports/purchase', [ReportController::class, 'purchaseReport'])->name('reports.purchase');
Route::get('/reports/stock', [ReportController::class, 'stockReport'])->name('reports.stock');




//Stock history ke liye

Route::get('/stock-history', [StockHistoryController::class, 'index'])->name('stock.history');












// Inventory module hai ye 

Route::get('/inventory',[InventoryController::class,'index'])->name('inventory.index');













// PurchaseOrderController  ke liye hai ye


Route::get('/purchase-order', [PurchaseOrderController::class, 'index'])->name('purchase-order.index');
Route::get('/purchase-order/create', [PurchaseOrderController::class, 'create'])->name('purchase-order.create');
Route::post('/purchase-order/store', [PurchaseOrderController::class, 'store'])->name('purchase-order.store');





// update and edit ke liye ye hai

Route::get('/purchase-order/{id}/edit', [PurchaseOrderController::class, 'edit'])->name('purchase-order.edit');
Route::put('purchase-order/{id}',[PurchaseOrderController::class,'update'])->name('purchase-order.update');




//ye show ke liye hai

Route::get('/purchase-order/{id}', [PurchaseOrderController::class, 'show'])->name('purchase-order.show');
Route::get('/purchase-order/{id}/pdf', [PurchaseOrderController::class, 'downloadPdf'])->name('purchase-order.pdf');







//edit page me jo remove button hai uske liye hai ye 

// Route::delete('/purchase-order-item/{id}', [PurchaseOrderController::class, 'deleteItem'])->name('purchase.item.delete');

Route::get('/purchase-order-item-delete/{id}', [PurchaseOrderController::class,'deleteItem']);





//ye dashboard ke liye hai


Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard')->middleware('auth');


// Route::get('/dashboard', function () 
//     {
//             return view('dashboard');
//     })->name('dashboard')->middleware('auth');
    


Route::post('/logout', [LoginController::class, 'logout'])->name('logout');


Route::get('/login', [LoginController::class, 'showLogin'])->name('login');

Route::post('/login', [LoginController::class, 'login']);




Route::get('/profile', function () 
    {
        return view('profile');
    })->name('profile');













//pdf ke liye hai ye
    
Route::get('/invoice/{id}/pdf', [InvoiceController::class, 'downloadPDF'])->name('invoice.pdf');
Route::get('/purchase-invoice/{id}/pdf', [InvoiceController::class, 'purchasePdf'])->name('purchase.invoice.pdf');
Route::get('/purchase/{id}/pdf', [PurchaseInvoiceController::class, 'downloadPdf'])->name('purchase.pdf');













// Purchase invoice (supplier ke liye bill generate)

Route::get('/purchase-invoices', [PurchaseInvoiceController::class,'index'])->name('purchase.index');
Route::get('/purchase-invoices/create', [PurchaseInvoiceController::class,'create'])->name('purchase.create');
Route::post('/purchase-invoices/store', [PurchaseInvoiceController::class,'store'])->name('purchase.store');
Route::get('/purchase-invoices/{id}', [PurchaseInvoiceController::class,'show'])->name('purchase.show');





// Supplier ke liye

Route::get('/suppliers', [SupplierController::class,'index'])->name('suppliers.index');
Route::get('/suppliers/create', [SupplierController::class,'create'])->name('suppliers.create');
Route::post('/suppliers', [SupplierController::class,'store'])->name('suppliers.store');


Route::get('/suppliers/{supplier}/edit', [SupplierController::class,'edit']);
Route::put('/suppliers/{supplier}', [SupplierController::class,'update']);
Route::delete('/suppliers/{supplier}', [SupplierController::class,'destroy']);



Route::get('/invoices', [InvoiceController::class, 'index']) ->name('invoice.index');




Route::get('supplier-invoice/create',[SupplierInvoiceController::class,'create'])->name('supplier.invoice.create');
Route::post('supplier-invoice/store',[SupplierInvoiceController::class,'store'])->name('supplier.invoice.store');
Route::get('supplier-invoice/{id}',[SupplierInvoiceController::class,'show'])->name('supplier.invoice.show');













// Product ke liye 


Route::get('/products', [ProductController::class,'index'])->name('products.index');
Route::get('/products/create', [ProductController::class,'create'])->name('products.create');


Route::post('/products', [ProductController::class,'store'])->name('products.store');

Route::get('/products/{product}/edit', [ProductController::class,'edit'])->name('products.edit');
Route::put('/products/{product}', [ProductController::class,'update'])->name('products.update');
Route::delete('/products/{product}', [ProductController::class,'destroy'])->name('products.destroy');






// Customer ke liye 

Route::get('/customers', [CustomerController::class,'index'])->name('customers.index');
Route::get('/customers/create', [CustomerController::class,'create'])->name('customers.create');
Route::post('/customers', [CustomerController::class,'store'])->name('customers.store');



Route::get('/customers/{customer}/edit', [CustomerController::class,'edit'])->name('customers.edit');
Route::put('/customers/{customer}', [CustomerController::class,'update'])->name('customers.update');
Route::delete('/customers/{customer}', [CustomerController::class,'destroy'])->name('customers.destroy');







//Invoice ke liye



Route::post('/invoices', [InvoiceController::class, 'store'])->name('invoices.store');

Route::get('/invoices', [InvoiceController::class, 'index'])->name('invoices.index');
Route::get('/invoices/{id}', [InvoiceController::class, 'show'])->name('invoices.show');

Route::get('/invoice/create', [InvoiceController::class, 'create']) ->name('invoices.create');

Route::get('invoice/{id}', [InvoiceController::class, 'show'])->name('invoice.show');





Route::get('/sellers',[SellerController::class,'index'])->name('seller.index');
Route::get('/sellers/create',[SellerController::class,'create'])->name('seller.create');
Route::post('/sellers/store',[SellerController::class,'store'])->name('seller.store');
Route::get('/sellers/edit/{id}',[SellerController::class,'edit'])->name('seller.edit');
Route::put('/sellers/update/{id}',[SellerController::class,'update'])->name('seller.update');
Route::delete('/sellers/delete/{id}',[SellerController::class,'destroy'])->name('seller.delete');


Route::get('/products1',[Product1Controller::class,'index'])->name('product1.index');
Route::get('/products1/create',[Product1Controller::class,'create'])->name('product1.create');
Route::post('/products1/store',[Product1Controller::class,'store'])->name('product1.store');
Route::get('/products1/edit/{id}',[Product1Controller::class,'edit'])->name('product1.edit');
Route::put('/products1/update/{id}',[Product1Controller::class,'update'])->name('product1.update');
Route::delete('/products1/delete/{id}',[Product1Controller::class,'destroy'])->name('product1.delete');


