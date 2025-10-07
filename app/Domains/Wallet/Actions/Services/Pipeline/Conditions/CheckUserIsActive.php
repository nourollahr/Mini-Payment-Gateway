<?php

namespace App\Domains\Wallet\Actions\Services\Pipeline\Conditions;

use App\Domains\Account\Enums\UserStatusEnum;
use App\Exceptions\PaymentException;
use App\SharedKernel\DTOs\UserDTO;
use Closure;

class CheckUserIsActive
{
    /**
     * @throws PaymentException
     */
    public function handle($payload, Closure $next)
    {
        /** @var UserDTO $userDTO */
        $userDTO = $payload['user'];

        if ($userDTO->status !== UserStatusEnum::ACTIVE) {
            throw PaymentException::userIsNotActive();
        }

        return $next($payload);
    }
}
