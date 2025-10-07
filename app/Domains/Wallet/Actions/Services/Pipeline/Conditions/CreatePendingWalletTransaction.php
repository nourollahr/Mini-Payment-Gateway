<?php

namespace App\Domains\Wallet\Actions\Services\Pipeline\Conditions;

use App\Domains\Wallet\Enums\WalletTransactionStatusEnum;
use App\Domains\Wallet\Enums\WalletTransactionTypeEnum;
use App\Domains\Wallet\Repositories\WalletTransactionRepository;
use App\SharedKernel\DTOs\InvoiceDTO;
use App\SharedKernel\DTOs\UserDTO;
use App\SharedKernel\DTOs\WalletDTO;
use Closure;
use Prettus\Validator\Exceptions\ValidatorException;

class CreatePendingWalletTransaction
{
    public function __construct(protected WalletTransactionRepository $walletTransactionRepository) {}

    /**
     * @throws ValidatorException
     */
    public function handle($payload, Closure $next)
    {
        /** @var WalletDTO $walletDTO */
        $walletDTO = $payload['wallet'];
        /** @var InvoiceDTO $invoiceDTO */
        $invoiceDTO = $payload['invoice'];
        /** @var UserDTO $userDTO */
        $userDTO = $payload['user'];

        $this->walletTransactionRepository->create([
            'wallet_uuid' => $walletDTO->uuid,
            'invoice_id' => $invoiceDTO->id,
            'owner_id' => $userDTO->id,
            'owner_type' => get_class($userDTO),
            'type' => WalletTransactionTypeEnum::WITHDRAW,
            'amount' => $invoiceDTO->amount,
            'status' => WalletTransactionStatusEnum::PAYMENT_PENDING,
        ]);

        return $next($payload);
    }
}
