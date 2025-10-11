<?php

namespace App\Models;

use App\Domains\Invoice\Enums\InvoiceStatusEnum;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Invoice extends Model
{
    protected $fillable = [
        'code',
        'user_id',
        'amount',
        'status',
        'expires_at',
        'paid_at',
        'confirmed_at',
    ];

    protected $casts = [
        'expires_at' => 'datetime',
        'paid_at' => 'datetime',
        'status' => InvoiceStatusEnum::class,
        'confirmed_at' => 'datetime',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
