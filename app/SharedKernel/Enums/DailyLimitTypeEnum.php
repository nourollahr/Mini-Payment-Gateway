<?php

namespace App\SharedKernel\Enums;

enum DailyLimitTypeEnum: string
{
    case USERS = 'users';
    case WALLETS = 'wallets';
    case ROLES = 'roles';
    case SYSTEMS = 'systems';
}
