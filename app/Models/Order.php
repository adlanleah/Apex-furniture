<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Order extends Model
{
    public const STAGES = [
        'New',
        'Design In Progress',
        'Design Approved',
        'In Production',
        'Quality Check',
        'Ready for Delivery',
        'Delivered',
        'Cancelled',
    ];

    /** Stages that no longer occupy a craftsman's workshop capacity. */
    public const CLOSED = ['Ready for Delivery', 'Delivered', 'Cancelled'];

    public const DESIGN_STAGES = ['Design In Progress', 'Design Approved'];
    public const PRODUCTION_STAGES = ['In Production', 'Quality Check', 'Ready for Delivery'];

    protected $fillable = [
        'order_number', 'client_id', 'sales_manager_id', 'designer_id', 'craftsman_id', 'stage',
        'order_date', 'start_date', 'due_date', 'total_amount', 'specifications', 'materials_deducted',
    ];

    protected $casts = [
        'order_date' => 'date',
        'start_date' => 'date',
        'due_date' => 'date',
        'materials_deducted' => 'boolean',
    ];

    public function client() { return $this->belongsTo(Client::class); }
    public function salesManager() { return $this->belongsTo(User::class, 'sales_manager_id'); }
    public function designer() { return $this->belongsTo(User::class, 'designer_id'); }
    public function craftsman() { return $this->belongsTo(User::class, 'craftsman_id'); }
    public function items() { return $this->hasMany(OrderItem::class); }
    public function revisions() { return $this->hasMany(DesignRevision::class)->orderByDesc('version'); }
    public function logs() { return $this->hasMany(StageLog::class)->latest(); }
    public function invoice() { return $this->hasOne(Invoice::class); }

    public function getStageSlugAttribute(): string
    {
        return Str::slug($this->stage);
    }

    public function getProgressAttribute(): int
    {
        $flow = array_slice(self::STAGES, 0, 7);
        $i = array_search($this->stage, $flow);
        return $i === false ? 0 : (int) round(($i / (count($flow) - 1)) * 100);
    }

    public function isLate(): bool
    {
        return ! in_array($this->stage, ['Delivered', 'Cancelled']) && $this->due_date->isPast();
    }

    /** Row-level access: each role only sees the orders relevant to it. */
    public function scopeVisibleTo($q, User $u)
    {
        if ($u->can('view all orders')) return $q;
        if ($u->hasRole('designer')) return $q->where('designer_id', $u->id);
        if ($u->hasRole('craftsman')) return $q->where('craftsman_id', $u->id);
        if ($u->hasRole('client')) return $q->whereHas('client', fn ($c) => $c->where('user_id', $u->id));
        return $q->whereRaw('1 = 0');
    }

    public function isVisibleTo(User $u): bool
    {
        return self::visibleTo($u)->whereKey($this->id)->exists();
    }

    /** Which stages may this user move the order into? */
    public function allowedStagesFor(User $u): array
    {
        if ($u->can('create orders')) return self::STAGES;
        $stages = [];
        if ($u->can('update design')) $stages = array_merge($stages, self::DESIGN_STAGES);
        if ($u->can('update production')) $stages = array_merge($stages, self::PRODUCTION_STAGES);
        return $stages;
    }
}
