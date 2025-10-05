<?php

namespace App\Domains\Invoice\Enums;

enum InvoiceStatusEnum: int
{
    case PENDING = 1;
    case FAILED = 2;
    case EXPIRED = 3;
    case PAID = 4;
}
