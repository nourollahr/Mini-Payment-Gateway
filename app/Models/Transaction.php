<?php

namespace App\Models;

use App\Domains\Wallet\Enums\TransactionStatusEnum;
use App\Domains\Wallet\Enums\TransactionTypeEnum;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Transaction extends Model
{
    protected $fillable = [
        'invoice_id',
        'wallet_id',
        'type',
        'amount',
        'status',
        'confirmed',
        'confirmed_at',
    ];

    protected $casts = [
        'confirmed_at' => 'datetime',
        'type' => TransactionTypeEnum::class,
        'status' => TransactionStatusEnum::class,
        'confirmed' => 'boolean',
    ];

    public function invoice(): BelongsTo
    {
        return $this->belongsTo(Invoice::class);
    }

    public function wallet(): BelongsTo
    {
        return $this->belongsTo(Wallet::class);
    }
}
