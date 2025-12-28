<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Item extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'name',
        'description',
        'category_id',
        'quantity',
        'unit_price',
        'status'
    ];

    protected $casts = [
        'unit_price' => 'decimal:2',
        'quantity' => 'integer',
    ];

    protected $appends = ['total_stock_value'];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function getTotalStockValueAttribute()
    {
        return $this->quantity * $this->unit_price;
    }
}
