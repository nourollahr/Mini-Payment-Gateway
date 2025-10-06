<?php

namespace App\Domains\Wallet\Enums;

enum WalletTransactionStatusEnum: int
{
    case PAYMENT_PENDING = 1;
    case CANCELED = 90;
    case PAID = 100;
}
