<?php

namespace App\Domains\Wallet\Pipelines\Conditions;

use App\Exceptions\PaymentException;
use App\SharedKernel\DTOs\InvoiceDTO;
use Closure;

class CheckInvoiceNotExpired
{
    /**
     * @throws PaymentException
     */
    public function handle($payload, Closure $next)
    {
        /** @var InvoiceDTO $invoiceDTO */
        $invoiceDTO = $payload['invoice'];

        if ($invoiceDTO->expires_at <= now()) {
            throw PaymentException::invoiceIsExpired();
        }

        return $next($payload);
    }
}
