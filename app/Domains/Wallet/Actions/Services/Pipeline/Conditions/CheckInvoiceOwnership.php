<?php

namespace App\Domains\Wallet\Actions\Services\Pipeline\Conditions;

use App\Exceptions\PaymentException;
use App\SharedKernel\DTOs\InvoiceDTO;
use Closure;
use Illuminate\Support\Facades\Auth;

class CheckInvoiceOwnership
{
    /**
     * @throws PaymentException
     */
    public function handle($payload, Closure $next)
    {
        /** @var InvoiceDTO $invoiceDTO */
        $invoiceDTO = $payload['invoice'];

        if ($invoiceDTO->user_id !== Auth::id()) {
            throw PaymentException::invoiceIsNotOwnership();
        }

        return $next($payload);
    }
}
