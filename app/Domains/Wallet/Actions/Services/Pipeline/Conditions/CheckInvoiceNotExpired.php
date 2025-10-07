<?php

namespace App\Domains\Wallet\Actions\Services\Pipeline\Conditions;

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
        $invoice = $payload['invoice'];
        $invoiceDTO = InvoiceDTO::from($invoice);

        if ($invoiceDTO->expires_at >= now()) {
            throw PaymentException::invoiceIsExpired();
        }

        return $next($payload);
    }
}
