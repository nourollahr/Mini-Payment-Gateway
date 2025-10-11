<?php

namespace App\Domains\Invoice\Notifications;

use App\SharedKernel\DTOs\InvoiceDTO;
use App\SharedKernel\DTOs\UserDTO;

interface NotificationInterface
{
    public function sendVerification(UserDTO $user, InvoiceDTO $invoice, string $code): array;
}
