<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SaleItem extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'sale_order_id',
        'product_id',
        'quantity',
        'unit_price',
        'total',
        'tax',
    ];

    protected function casts(): array
    {
        return [
            'quantity' => 'integer',
            'unit_price' => 'decimal:2',
            'total' => 'decimal:2',
            'tax' => 'decimal:2',
        ];
    }

    public function salesOrder()
    {
        return $this->belongsTo(SalesOrder::class, 'sale_order_id');
    }

    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}
