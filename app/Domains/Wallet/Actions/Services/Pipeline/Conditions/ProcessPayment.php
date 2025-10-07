<?php

namespace App\Domains\Wallet\Actions\Services\Pipeline\Conditions;

use App\Exceptions\PaymentException;
use Closure;

class ProcessPayment
{
    /**
     * @throws PaymentException
     */
    public function handle(array $payload, Closure $next) {}
}
