<?php

namespace App\Models;

use App\Domains\Wallet\Enums\DailyLimitTypeEnum;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class DailyLimit extends Model
{
    protected $fillable = [
        'scope_id',
        'scope_type',
        'type',
        'date',
        'limit_amount',
        'spent_amount',
    ];

    protected $casts = [
        'type' => DailyLimitTypeEnum::class,
        'date' => 'datetime:Y-m-d',
    ];

    public function scope(): MorphTo
    {
        return $this->morphTo();
    }
}
