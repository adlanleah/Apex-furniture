<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StageLog extends Model
{
    protected $fillable = ['order_id', 'user_id', 'from_stage', 'to_stage', 'note'];

    public function user() { return $this->belongsTo(User::class); }
}
