<?php

namespace App\Domains\Wallet\Actions\Services\Pipeline\Conditions;

use App\Domains\Wallet\Contracts\DailyLimitRepositoryInterface;
use App\Exceptions\PaymentException;
use App\SharedKernel\DTOs\DailyLimitDTO;
use App\SharedKernel\DTOs\InvoiceDTO;
use App\SharedKernel\DTOs\UserDTO;
use Closure;
use Prettus\Validator\Exceptions\ValidatorException;

class CheckDailyLimit
{
    public function __construct(protected DailyLimitRepositoryInterface $dailyLimitRepository) {}

    /**
     * @throws PaymentException|ValidatorException
     */
    public function handle($payload, Closure $next)
    {
        /** @var InvoiceDTO $invoiceDTO */
        $invoiceDTO = $payload['invoice'];
        /** @var UserDTO $userDTO */
        $userDTO = $payload['user'];

        $dailyLimit = $this->dailyLimitRepository->firstWhere([
            'scope_id' => $userDTO->id,
            'scope_type' => get_class($userDTO),
            'date' => now()->toDateString(),
        ]);

        if (is_null($dailyLimit)) {
            $dailyLimit = $this->dailyLimitRepository->create(
                [
                    'limit_amount' => config('wallet.daily_limit', 5000000),
                    'spent_amount' => 0,
                ]
            );
        }

        $dailyLimitDTO = DailyLimitDTO::from($dailyLimit);

        $newTotal = $dailyLimitDTO->spent_amount + $invoiceDTO->amount;

        if ($newTotal > $dailyLimitDTO->limit_amount) {
            throw PaymentException::dailyLimitExceeded();
        }

        return $next($payload);
    }
}
