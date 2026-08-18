<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{


        protected $fillable = [
            'name',
            'price',
            'stock',
            'supplier_id'
        ];


        public function supplier()
        {
            return $this->belongsTo(Supplier::class);
        }
        


        public function stockHistories()
        {
            return $this->hasMany(StockHistory::class);
        }
                
        
}
