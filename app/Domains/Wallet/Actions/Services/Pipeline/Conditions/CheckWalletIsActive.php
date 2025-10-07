<?php

namespace App\Domains\Wallet\Actions\Services\Pipeline\Conditions;

use App\Domains\Wallet\Enums\WalletStatusEnum;
use App\Exceptions\PaymentException;
use App\SharedKernel\DTOs\WalletDTO;
use Closure;

class CheckWalletIsActive
{
    /**
     * @throws PaymentException
     */
    public function handle($payload, Closure $next)
    {
        /** @var WalletDTO $walletDTO */
        $walletDTO = $payload['wallet'];

        if ($walletDTO->status !== WalletStatusEnum::ACTIVE) {
            throw PaymentException::walletIsNotActive();
        }

        return $next($payload);
    }
}
