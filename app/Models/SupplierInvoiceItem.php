<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SupplierInvoiceItem extends Model

{
    

    protected $fillable = [
        'supplier_invoice_id',
        'product_id',
        'quantity',
        'price',
        'subtotal'
    ];

    public function product()
         {
            return $this->belongsTo(Product::class);
         }
}




