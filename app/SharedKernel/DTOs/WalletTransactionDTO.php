<?php

namespace App\SharedKernel\DTOs;

use App\Domains\Wallet\Enums\WalletTransactionStatusEnum;
use App\Domains\Wallet\Enums\WalletTransactionTypeEnum;
use Carbon\Carbon;
use Spatie\LaravelData\Data;

class WalletTransactionDTO extends Data
{
    public int $id;

    public int $wallet_uuid;

    public int $invoice_id;

    public int $owner_id;

    public string $owner_type;

    public WalletTransactionTypeEnum $type;

    public int $amount;

    public WalletTransactionStatusEnum $status;

    public ?string $tracking_code;

    public ?Carbon $paid_at;

    public ?Carbon $created_at;

    public ?Carbon $updated_at;
}
