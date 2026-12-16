<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class OrderItem extends Model
{

    /*cada elemento de la orden pertenece 
    a una unica orden */
    public function order():BelongsTo{
        return $this->belongsTo(Order::class);
    }
    
    /*cada elemento de la orden corresponde a un producto */
    public function product(): BelongsTo{
        return $this->belongsTo(Product::class);
    }
}
