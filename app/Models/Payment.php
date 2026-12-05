<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    public const METHODS = ['Mobile Money', 'Bank Transfer', 'Cash', 'Cheque', 'Card'];

    protected $fillable = ['invoice_id', 'receipt_number', 'amount', 'method', 'reference', 'paid_at', 'recorded_by', 'notes'];

    protected $casts = ['paid_at' => 'date'];

    public function invoice() { return $this->belongsTo(Invoice::class); }
    public function recorder() { return $this->belongsTo(User::class, 'recorded_by'); }
}
