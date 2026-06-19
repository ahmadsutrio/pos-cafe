<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Payment extends Model
{
    protected $fillable = [
        'order_id',
        'payment_method',
        'total_bil',
        'amount_paid',
        'change_amount',
        'paid_at'
    ];
    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }
}
