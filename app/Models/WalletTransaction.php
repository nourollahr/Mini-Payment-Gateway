<?php

namespace App\Models;

use App\Domains\Wallet\Enums\WalletTransactionStatusEnum;
use App\Domains\Wallet\Enums\WalletTransactionTypeEnum;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class WalletTransaction extends Model
{
    protected $fillable = [
        'wallet_uuid',
        'invoice_id',
        'owner_id',
        'owner_type',
        'type',
        'amount',
        'status',
        'tracking_code',
        'paid_at',
    ];

    protected $casts = [
        'status' => WalletTransactionStatusEnum::class,
        'type' => WalletTransactionTypeEnum::class,
        'paid_at' => 'datetime',
    ];

    public function owner(): MorphTo
    {
        return $this->morphTo();
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function invoice(): BelongsTo
    {
        return $this->belongsTo(Invoice::class);
    }

    public function wallet(): BelongsTo
    {
        return $this->belongsTo(Wallet::class, 'wallet_uuid');
    }
}
