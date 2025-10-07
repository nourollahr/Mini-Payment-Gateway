<?php

namespace App\Domains\Invoice\Enums;

enum InvoiceStatusEnum: int
{
    case PAYMENT_PENDING = 1;

    case CONFIRMED = 2;
    case EXPIRED = 80;
    case CANCELED = 90;
    case PAID = 100;
}
