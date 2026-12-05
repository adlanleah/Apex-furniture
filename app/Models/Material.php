<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Material extends Model
{
    protected $fillable = ['name', 'unit', 'stock_qty', 'reorder_level', 'unit_cost'];

    public function products()
    {
        return $this->belongsToMany(Product::class)->withPivot('qty_per_unit');
    }

    public function isLow(): bool
    {
        return $this->stock_qty <= $this->reorder_level;
    }
}
