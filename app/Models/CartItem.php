<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CartItem extends Model
{

    /*cada item del carro le pertenece a un usuario*/
    public function user(): BelongsTo{
        return $this->belongsTo(User::class);
    }


    /*cada item del carro pertenece a un producto */
    public function product(): BelongsTo{
        return $this->belongsTo(Product::class);
    }
}
