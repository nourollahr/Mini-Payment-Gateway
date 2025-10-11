<?php

namespace App\Domains\Wallet\Actions\Services\Pipeline\Conditions;

use App\Domains\Wallet\Contracts\DailyLimitRepositoryInterface;
use App\Exceptions\PaymentException;
use App\SharedKernel\DTOs\DailyLimitDTO;
use App\SharedKernel\DTOs\InvoiceDTO;
use Closure;

class CheckDailyLimit
{
    public function __construct(protected DailyLimitRepositoryInterface $dailyLimitRepository) {}

    public function handle($payload, Closure $next)
    {
        /** @var InvoiceDTO $invoiceDTO */
        $invoiceDTO = $payload['invoice'];
        /** @var DailyLimitDTO $dailyLimitDTO */
        $dailyLimitDTO = $payload['dailyLimit'];

        $newTotal = $dailyLimitDTO->spent_amount + $invoiceDTO->amount;

        if ($newTotal > $dailyLimitDTO->limit_amount) {
            throw PaymentException::dailyLimitExceeded();
        }

        return $next($payload);
    }
}
