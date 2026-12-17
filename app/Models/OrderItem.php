<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Model\Order;
use App\Model\Product;

class OrderItem extends Model
{
    protected $fillable = [
        'order_id',
        'product_id',
        'product_name',
        'price',
        'quantity',
        'subtotal',
    ];

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }
    public function product():BelongsTo{
        return $this->belongsTo(Product::class);
    }
}
