<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = ['category_id', 'name', 'sku', 'base_price', 'production_days', 'description', 'is_active'];

    protected $casts = ['is_active' => 'boolean'];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    /** Bill of materials: materials consumed per unit produced. */
    public function materials()
    {
        return $this->belongsToMany(Material::class)->withPivot('qty_per_unit');
    }
}
