<?php

namespace App\SharedKernel\DTOs;

use App\Domains\Wallet\Enums\WalletStatusEnum;
use Carbon\Carbon;
use Spatie\LaravelData\Data;

class WalletDTO extends Data
{
    public int $id;

    public int $uuid;

    public int $user_id;

    public int $balance;

    public WalletStatusEnum $status;

    public ?Carbon $created_at;

    public ?Carbon $updated_at;
}
