<?php

namespace App\Domains\Wallet\Pipelines;

use App\Domains\Wallet\Pipelines\Conditions\CheckDailyLimit;
use App\Domains\Wallet\Pipelines\Conditions\CheckInvoiceNotExpired;
use App\Domains\Wallet\Pipelines\Conditions\CheckInvoiceOwnership;
use App\Domains\Wallet\Pipelines\Conditions\CheckUserIsActive;
use App\Domains\Wallet\Pipelines\Conditions\CheckWalletHasSufficientBalance;
use App\Domains\Wallet\Pipelines\Conditions\CheckWalletIsActive;
use App\Domains\Wallet\Pipelines\Conditions\ConfirmTwoStepVerification;
use Illuminate\Pipeline\Pipeline;

class PaymentPipeline
{
    public function handlePay(array $payload)
    {
        return app(Pipeline::class)
            ->send($payload)
            ->through([
                CheckUserIsActive::class,
                CheckWalletIsActive::class,
                CheckInvoiceOwnership::class,
                CheckInvoiceNotExpired::class,
                CheckWalletHasSufficientBalance::class,
                CheckDailyLimit::class,
                ConfirmTwoStepVerification::class,
            ])
            ->thenReturn();
    }

    public function handleConfirm(array $payload)
    {
        return app(Pipeline::class)
            ->send($payload)
            ->through([
                CheckUserIsActive::class,
                CheckWalletIsActive::class,
                CheckInvoiceOwnership::class,
                CheckInvoiceNotExpired::class,
                CheckDailyLimit::class,
                ConfirmTwoStepVerification::class, // تایید نهایی کد 2FA
            ])
            ->thenReturn();
    }
}
