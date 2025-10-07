<?php

namespace App\Domains\Wallet\Actions\Services\Pipeline\Conditions;

use App\Domains\Invoice\Contracts\InvoiceRepositoryInterface;
use App\Domains\Invoice\Enums\InvoiceStatusEnum;
use App\Domains\Wallet\Contracts\DailyLimitRepositoryInterface;
use App\Domains\Wallet\Contracts\WalletRepositoryInterface;
use App\Domains\Wallet\Contracts\WalletTransactionRepositoryInterface;
use App\Domains\Wallet\Enums\WalletTransactionStatusEnum;
use App\SharedKernel\DTOs\InvoiceDTO;
use App\SharedKernel\DTOs\UserDTO;
use App\SharedKernel\DTOs\WalletDTO;
use Closure;
use Illuminate\Support\Facades\DB;

class ProcessPayment
{
    public function __construct(
        protected DailyLimitRepositoryInterface $dailyLimitRepository,
        protected WalletTransactionRepositoryInterface $walletTransactionRepository,
        protected InvoiceRepositoryInterface $invoiceRepository,
        protected WalletRepositoryInterface $walletRepository,
    ) {}

    public function handle(array $payload, Closure $next)
    {
        DB::transaction(function () use ($payload) {
            /** @var WalletDTO $walletDTO */
            $walletDTO = $payload['wallet'];
            /** @var InvoiceDTO $invoiceDTO */
            $invoiceDTO = $payload['invoice'];
            /** @var UserDTO $userDTO */
            $userDTO = $payload['user'];

            $this->walletRepository->update([
                'balance' => $walletDTO->balance - $invoiceDTO->amount,
            ], $walletDTO->id);

            $walletTransaction = $this->walletTransactionRepository->firstWhere([
                'wallet_uuid' => $walletDTO->uuid,
                'invoice_id' => $invoiceDTO->id,
                'owner_id' => $userDTO->id,
                'owner_type' => get_class($userDTO),
                'status' => WalletTransactionStatusEnum::PAYMENT_PENDING,
            ]);

            $this->walletTransactionRepository->update([
                'status' => WalletTransactionStatusEnum::PAID,
                'paid_at' => now(),
            ], $walletTransaction->id);

            $this->invoiceRepository->update([
                'status' => InvoiceStatusEnum::PAID,
                'paid_at' => now(),
            ], $invoiceDTO->id);
        });

        return $next($payload);
    }
}
