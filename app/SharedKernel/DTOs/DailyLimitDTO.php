<?php

namespace App\SharedKernel\DTOs;

use App\Domains\Wallet\Enums\DailyLimitTypeEnum;
use Carbon\Carbon;
use Spatie\LaravelData\Data;

class DailyLimitDTO extends Data
{
    public int $id;

    public ?int $scope_id;

    public ?string $scope_type;

    public DailyLimitTypeEnum $type;

    public ?Carbon $date;

    public int $limit_amount;

    public int $spent_amount;

    public ?Carbon $created_at;

    public ?Carbon $updated_at;
}
