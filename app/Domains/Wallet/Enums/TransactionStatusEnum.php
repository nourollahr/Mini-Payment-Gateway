<?php

namespace App\Domains\Wallet\Enums;

enum TransactionStatusEnum: int
{
    case REFUNDED = 1;
    case FAILED = 2;
    case SUCCESS = 3;
}
