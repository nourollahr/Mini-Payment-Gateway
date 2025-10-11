<?php

namespace App\SharedKernel\DTOs;

use Carbon\Carbon;
use Spatie\LaravelData\Data;

class InvoiceDTO extends Data
{
    public int $id;

    public ?string $code;

    public int $user_id;

    public int $amount;

    public ?Carbon $confirmed_at;

    public ?Carbon $expires_at;

    public ?Carbon $paid_at;

    public ?Carbon $created_at;

    public ?Carbon $updated_at;

    public ?UserDTO $user;
}
