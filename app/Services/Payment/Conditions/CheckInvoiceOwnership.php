<?php

namespace App\Services\Payment\Conditions;

use App\Exceptions\PaymentException;
use Closure;
use Illuminate\Support\Facades\Auth;

class CheckInvoiceOwnership
{
    /**
     * @throws PaymentException
     */
    public function handle($payload, Closure $next)
    {
        $wallet = $payload['wallet'];

        if ($wallet->user_id !== Auth::id()) {
            throw PaymentException::invoiceIsOwnership();
        }

        return $next($payload);
    }
}
