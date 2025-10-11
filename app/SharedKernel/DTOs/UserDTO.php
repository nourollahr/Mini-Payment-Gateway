<?php

namespace App\SharedKernel\DTOs;

use App\Domains\Account\Enums\UserStatusEnum;
use Carbon\Carbon;
use Spatie\LaravelData\Data;

class UserDTO extends Data
{
    public int $id;

    public string $name;

    public string $email;

    public UserStatusEnum $status;

    public ?Carbon $email_verified_at;

    public ?Carbon $created_at;

    public ?Carbon $updated_at;

    public ?WalletDTO $wallet;
}
