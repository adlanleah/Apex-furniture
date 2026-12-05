<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DesignRevision extends Model
{
    protected $fillable = ['order_id', 'user_id', 'version', 'notes', 'file_path', 'original_name'];

    public function order() { return $this->belongsTo(Order::class); }
    public function author() { return $this->belongsTo(User::class, 'user_id'); }
}
