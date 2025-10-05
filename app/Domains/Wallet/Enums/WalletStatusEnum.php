<?php

namespace App\Domains\Wallet\Enums;

enum WalletStatusEnum: int
{
    case ACTIVE = 1;
    case INACTIVE = 2;
}
