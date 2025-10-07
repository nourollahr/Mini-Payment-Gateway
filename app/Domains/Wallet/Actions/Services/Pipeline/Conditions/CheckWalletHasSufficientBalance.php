<?php

namespace App\Domains\Wallet\Actions\Services\Pipeline\Conditions;

use App\Exceptions\PaymentException;
use App\SharedKernel\DTOs\InvoiceDTO;
use App\SharedKernel\DTOs\WalletDTO;
use Closure;

class CheckWalletHasSufficientBalance
{
    /**
     * @throws PaymentException
     */
    public function handle($payload, Closure $next)
    {
        $invoice = $payload['invoice'];
        $wallet = $payload['wallet'];

        $invoiceDTO = InvoiceDTO::from($invoice);
        $walletDTO = WalletDTO::from($wallet);

        if ($walletDTO->balance < $invoiceDTO->amount) {
            throw PaymentException::insufficientBalance();
        }

        return $next($payload);
    }
}
