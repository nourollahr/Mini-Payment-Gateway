<?php

namespace App\Services\Payment\Conditions;

use App\Domains\Account\Enums\UserStatusEnum;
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

        if ($user->status !== UserStatusEnum::ACTIVE) {
            throw PaymentException::userIsNotActive();
        }

        return $next($payload);
    }
}
