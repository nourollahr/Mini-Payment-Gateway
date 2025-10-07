<?php

namespace App\Domains\Wallet\Actions\Services\Pipeline\Conditions;

use App\Exceptions\PaymentException;
use App\SharedKernel\DTOs\InvoiceDTO;
use Closure;

class ConfirmTwoStepVerification
{
    /**
     * @throws PaymentException
     */
    public function handle($payload, Closure $next)
    {
        $invoiceDTO = InvoiceDTO::from($payload['invoice']);

        if (is_null($invoiceDTO->confirmed_at)) {
            throw PaymentException::verificationNotConfirmed();
        }

        return $next($payload);
    }
}
