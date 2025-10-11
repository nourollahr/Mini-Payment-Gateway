<?php

namespace App\SharedKernel\DTOs;

use App\Domains\Invoice\Enums\InvoiceTransactionStatusEnum;
use Carbon\Carbon;
use Spatie\LaravelData\Data;

class InvoiceTransactionDTO extends Data
{
    public int $id;

    public int $invoice_id;

    public ?int $wallet_id;

    public int $amount;

    public InvoiceTransactionStatusEnum $status;

    public ?Carbon $paid_at;

    public ?Carbon $created_at;

    public ?Carbon $updated_at;

    public ?InvoiceDTO $invoice;

    public ?WalletDTO $wallet;
}
