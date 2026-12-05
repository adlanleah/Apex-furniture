<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    protected $fillable = ['name', 'description', 'color'];

    public function products()
    {
        return $this->hasMany(Product::class);
    }
}
