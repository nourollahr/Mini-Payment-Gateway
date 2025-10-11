<?php

namespace App\Domains\Invoice\Notifications;

use App\SharedKernel\DTOs\InvoiceDTO;
use App\SharedKernel\DTOs\UserDTO;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class FakeEmailNotifier implements NotificationInterface
{
    public function sendVerification(UserDTO $user, InvoiceDTO $invoice, string $code): array
    {
        Log::info("FakeEmailNotifier: sendVerification to user={$user->id}, invoice={$invoice->id}, code={$code}");

        return [
            'ok' => true,
            'provider' => 'fake-email',
            'id' => 'FAKEEMAIL-'.Str::upper(Str::random(8)),
            'message' => "Fake Email sent (code {$code})",
        ];
    }
}
