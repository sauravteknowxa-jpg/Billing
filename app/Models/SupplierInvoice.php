<?php

namespace App\Models;


use Illuminate\Database\Eloquent\Model;

class SupplierInvoice extends Model

{
    

        protected $fillable = [
            'supplier_id',
            'total_amount',
            'invoice_date'
        ];

        public function items()
            {
                return $this->hasMany(SupplierInvoiceItem::class);
            }

        public function supplier()
            {
                return $this->belongsTo(Supplier::class);
            }





            
}












