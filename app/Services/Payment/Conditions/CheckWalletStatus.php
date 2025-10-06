<?php

namespace App\Services\Payment\Conditions;

use App\Domains\Wallet\Enums\WalletStatusEnum;
use App\Exceptions\PaymentException;
use Closure;

class CheckWalletStatus
{
    /**
     * @throws PaymentException
     */
    public function handle($payload, Closure $next)
    {
        $wallet = $payload['wallet'];

        if ($wallet->status !== WalletStatusEnum::ACTIVE) {
            throw PaymentException::walletIsNotActive();
        }

        return $next($payload);
    }
}
