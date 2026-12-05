<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Client extends Model
{
    protected $fillable = ['user_id', 'company_name', 'contact_person', 'email', 'phone', 'address'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function orders()
    {
        return $this->hasMany(Order::class);
    }

    public function scopeSearch($q, ?string $term)
    {
        return $q->when($term, fn ($q) => $q->where(function ($w) use ($term) {
            $w->where('company_name', 'like', "%$term%")
              ->orWhere('contact_person', 'like', "%$term%")
              ->orWhere('email', 'like', "%$term%")
              ->orWhere('phone', 'like', "%$term%");
        }));
    }
}
