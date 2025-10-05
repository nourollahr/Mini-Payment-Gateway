<?php

namespace App\Domains\Account\Enums;

enum UserStatusEnum: int
{
    case ACTIVE = 1;
    case INACTIVE = 2;
}
