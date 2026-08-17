<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class StockIn extends Model
{
    protected $fillable = ['product_id', 'quantity', 'date', 'supplier'];

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }
}