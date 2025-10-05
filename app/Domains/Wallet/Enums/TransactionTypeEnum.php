<?php

namespace App\Domains\Wallet\Enums;

enum TransactionTypeEnum: int
{
    case REFUND = 1;
    case WITHDRAW = 2;
    case DEPOSIT = 3;
}
