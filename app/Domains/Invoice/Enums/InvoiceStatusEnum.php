<?php

namespace App\Domains\Invoice\Enums;

enum InvoiceStatusEnum: int
{
    case PAYMENT_PENDING = 1;
    case CANCELED = 2;
    case EXPIRED = 3;
    case PAID = 4;
}
