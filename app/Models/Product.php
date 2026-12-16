<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
/*el belongsTo es la otra parte de la reacion osea la
N de la 1:N */
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Product extends Model
{
    protected $fillable = [
        'category_id',
        'brand_id',
        'region_id',
        'name',
        'description',
        'price',
        'stock',
        'image',
        'is_active',
        'presentation',
        'roast_type',
        'intensity',
        'caffeine_type',
        'weight'
    ];

    /* Cada producto pertenece a una categoria */
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    /* Cada producto pertenece a una marca */
    public function brand(): BelongsTo
    {
        return $this->belongsTo(Brand::class);
    }

    /* Cada producto puede pertenecer a una region */
    public function region(): BelongsTo
    {
        return $this->belongsTo(Region::class);
    }
}
