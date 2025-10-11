<?php

namespace App\Domains\Invoice\Enums;

enum NotificationTypeEnum: string
{
    case SMS = 'sms';
    case EMAIL = 'email';
}
