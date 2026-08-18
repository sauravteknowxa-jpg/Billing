<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Invoice extends Model
{
    


    protected $fillable = [
        'customer_id',
        'supplier_id',   // ✅ ye maine alag se add kiya hai supplier id ko 
        'invoice_date',
        'total_amount'
    ];



// One invoice has many items
    public function items()
    {
        return $this->hasMany(InvoiceItem::class);
    }




// One invoice belongs to one customer
    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }




// One invoice belongs to one supplier
    public function supplier()
    {
        return $this->belongsTo(Supplier::class);
    }



    
}
