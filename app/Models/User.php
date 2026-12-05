<?php

namespace App\Models;

use Illuminate\Auth\MustVerifyEmail as MustVerifyEmailTrait;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable implements MustVerifyEmail
{
    use HasFactory, Notifiable, HasRoles, MustVerifyEmailTrait;

    protected $fillable = [
        'name',
        'email',
        'password',
        'phone',
        'is_active',
        'max_active_orders',
        'specialty',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_active' => 'boolean',
            'is_primary' => 'boolean',
        ];
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function createdUsers()
    {
        return $this->hasMany(User::class, 'created_by');
    }

    public function client()
    {
        return $this->hasOne(Client::class);
    }

    public function activeOrdersCount(): int
    {
        return Order::where('craftsman_id', $this->id)
            ->whereNotIn('stage', Order::CLOSED)
            ->count();
    }

    public function roleLabel(): string
    {
        return ucwords(str_replace('_', ' ', $this->getRoleNames()->first() ?? 'no role'));
    }

    public function isPrimaryAdmin(): bool
    {
        return $this->is_primary && $this->hasRole('admin');
    }
}