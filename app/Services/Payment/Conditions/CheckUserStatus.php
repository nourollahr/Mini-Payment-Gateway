<?php

namespace App\Services\Payment\Conditions;

use App\Exceptions\PaymentException;
use Closure;

class CheckUserStatus
{
    /**
     * @throws PaymentException
     */
    public function handle($payload, Closure $next)
    {
        $user = $payload['user'];

        if ($user->status !== 'active') {
            throw PaymentException::userIsNotActive();
        }

        return $next($payload);
    }
}
