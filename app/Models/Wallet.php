<?php

namespace App\Models;

use App\Domains\Wallet\Enums\WalletStatusEnum;
use App\SharedKernel\Enums\CurrencyEnums;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Wallet extends Model
{
    protected $fillable = [
        'user_id',
        'balance',
        'balance_lock',
        'currency',
        'status',
    ];

    protected $casts = [
        'status' => WalletStatusEnum::class,
        'currency' => CurrencyEnums::class,
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
