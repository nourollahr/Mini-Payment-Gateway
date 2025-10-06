<?php

namespace App\Domains\Invoice\Enums;

enum InvoiceTransactionStatusEnum: int
{
    case PAYMENT_PENDING = 1;
    case CANCELED = 90;
    case PAID = 100;
}
