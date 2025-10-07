<?php

namespace App\Domains\Wallet\Actions\Services\Pipeline;

use App\Domains\Wallet\Actions\Services\Pipeline\Conditions\CheckDailyLimit;
use App\Domains\Wallet\Actions\Services\Pipeline\Conditions\CheckInvoiceNotExpired;
use App\Domains\Wallet\Actions\Services\Pipeline\Conditions\CheckInvoiceOwnership;
use App\Domains\Wallet\Actions\Services\Pipeline\Conditions\CheckUserIsActive;
use App\Domains\Wallet\Actions\Services\Pipeline\Conditions\CheckWalletHasSufficientBalance;
use App\Domains\Wallet\Actions\Services\Pipeline\Conditions\CheckWalletIsActive;
use App\Domains\Wallet\Actions\Services\Pipeline\Conditions\ConfirmTwoStepVerification;
use App\Domains\Wallet\Actions\Services\Pipeline\Conditions\CreatePendingWalletTransaction;
use App\Domains\Wallet\Actions\Services\Pipeline\Conditions\ProcessPayment;
use Illuminate\Pipeline\Pipeline;

class PaymentPipeline
{
    //    public function handle(array $payload)
    //    {
    //        return app(Pipeline::class)
    //            ->send($payload)
    //            ->through([
    //                CheckUserIsActive::class,
    //                CheckWalletIsActive::class,
    //                CheckInvoiceOwnership::class,
    //                CheckInvoiceNotExpired::class,
    //                CheckWalletHasSufficientBalance::class,
    //                CheckDailyLimit::class,
    //                ConfirmTwoStepVerification::class,
    //                ProcessPayment::class,
    //            ])
    //            ->thenReturn();
    //    }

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
                CreatePendingWalletTransaction::class,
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
                ProcessPayment::class,
            ])
            ->thenReturn();
    }
}
