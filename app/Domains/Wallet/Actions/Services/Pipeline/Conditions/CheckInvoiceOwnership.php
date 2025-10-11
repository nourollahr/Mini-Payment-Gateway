<?php

namespace App\Domains\Wallet\Actions\Services\Pipeline\Conditions;

use App\Exceptions\PaymentException;
use App\SharedKernel\DTOs\InvoiceDTO;
use App\SharedKernel\DTOs\UserDTO;
use Closure;

class CheckInvoiceOwnership
{
    /**
     * @throws PaymentException
     */
    public function handle($payload, Closure $next)
    {
        /** @var InvoiceDTO $invoiceDTO */
        $invoiceDTO = $payload['invoice'];
        /** @var UserDTO $userDTO */
        $userDTO = $payload['user'];

        if ($invoiceDTO->user_id !== $userDTO->id) {
            throw PaymentException::invoiceIsNotOwnership();
        }

        return $next($payload);
    }
}
