<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Invoice extends Model
{
    protected $fillable = ['invoice_number', 'order_id', 'issue_date', 'due_date', 'total', 'amount_paid', 'status', 'created_by'];

    protected $casts = ['issue_date' => 'date', 'due_date' => 'date'];

    public function order() { return $this->belongsTo(Order::class); }
    public function payments() { return $this->hasMany(Payment::class)->latest('paid_at'); }
    public function creator() { return $this->belongsTo(User::class, 'created_by'); }

    public function getBalanceAttribute(): float
    {
        return max(0, $this->total - $this->amount_paid);
    }

    public function isOverdue(): bool
    {
        return $this->status !== 'Paid' && $this->due_date->isPast();
    }

    /** Recalculate paid amount and status from the payment ledger. */
    public function recalculate(): void
    {
        $paid = (float) $this->payments()->sum('amount');
        $this->amount_paid = $paid;
        $this->status = $paid >= (float) $this->total ? 'Paid' : ($paid > 0 ? 'Partial' : 'Unpaid');
        $this->save();
    }
}
