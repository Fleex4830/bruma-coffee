<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Order extends Model
{
    /*cada orden para un usuario */
    public function user():BelongsTo{
        return $this->belongsTo(User::class);
    }

    /* cada orden tiene al menos
    1 item y puede tener muchos  */
    public function orderItems():HasMany{
        return $this->hasMany(OrderItem::class);
    }
}
