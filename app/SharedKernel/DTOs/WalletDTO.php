<?php

namespace App\SharedKernel\DTOs;

use App\Domains\Wallet\Enums\WalletStatusEnum;
use App\SharedKernel\Enums\CurrencyEnums;
use Carbon\Carbon;
use Spatie\LaravelData\Data;

class WalletDTO extends Data
{
    public int $id;

    public string $uuid;

    public int $user_id;

    public int $balance;

    public int $balance_lock;

    public CurrencyEnums $currency;

    public WalletStatusEnum $status;

    public ?Carbon $created_at;

    public ?Carbon $updated_at;

    public ?UserDTO $user;
}
