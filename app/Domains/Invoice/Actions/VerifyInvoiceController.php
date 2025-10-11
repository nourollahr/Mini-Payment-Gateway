<?php

namespace App\Domains\Invoice\Actions;

use App\Domains\Account\Contracts\UserRepositoryInterface;
use App\Domains\Invoice\Contracts\InvoiceRepositoryInterface;
use App\Domains\Invoice\Contracts\InvoiceTransactionRepositoryInterface;
use App\Domains\Invoice\Enums\InvoiceStatusEnum;
use App\Domains\Invoice\Enums\InvoiceTransactionStatusEnum;
use App\Domains\Wallet\Actions\Services\Pipeline\PaymentPipeline;
use App\Domains\Wallet\Contracts\DailyLimitRepositoryInterface;
use App\Domains\Wallet\Contracts\WalletRepositoryInterface;
use App\Domains\Wallet\Contracts\WalletTransactionRepositoryInterface;
use App\Domains\Wallet\Enums\WalletTransactionStatusEnum;
use App\Http\Controllers\Controller;
use App\SharedKernel\Constants\MorphMapConstants;
use App\SharedKernel\DTOs\DailyLimitDTO;
use App\SharedKernel\DTOs\InvoiceDTO;
use App\SharedKernel\DTOs\UserDTO;
use App\SharedKernel\DTOs\WalletDTO;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class VerifyInvoiceController extends Controller
{
    public function __construct(
        protected InvoiceTransactionRepositoryInterface $invoiceTransactionRepository,
        protected WalletTransactionRepositoryInterface $walletTransactionRepository,
        protected DailyLimitRepositoryInterface $dailyLimitRepository,
        protected InvoiceRepositoryInterface $invoiceRepository,
        protected WalletRepositoryInterface $walletRepository,
        protected UserRepositoryInterface $userRepository,
    ) {}

    public function verify(Request $request, PaymentPipeline $pipeline): JsonResponse
    {
        try {
            $invoiceDTO = InvoiceDTO::from($this->invoiceRepository->findOrFail($request->route('invoiceId')));
        } catch (ModelNotFoundException) {
            throw new ModelNotFoundException('Invoice not found');
        }

        try {
            $userDTO = UserDTO::from($this->userRepository->with('wallet')->findOrFail(1));
        } catch (ModelNotFoundException) {
            throw new ModelNotFoundException('User not found');
        }

        try {
            $walletDTO = WalletDTO::from($this->walletRepository->findOrFail($userDTO->wallet?->id));
        } catch (ModelNotFoundException) {
            throw new ModelNotFoundException('Wallet not found');
        }

        $dailyLimit = $this->dailyLimitRepository->firstWhere([
            'scope_id' => $userDTO->id,
            'scope_type' => MorphMapConstants::USERS,
            'date' => now()->toDateString(),
        ]);

        if (! $dailyLimit) {
            throw new ModelNotFoundException('Daily Limit not found');
        }

        $dailyLimitDTO = DailyLimitDTO::from($dailyLimit);

        $payload = [
            'user' => $userDTO,
            'wallet' => $walletDTO,
            'invoice' => $invoiceDTO,
            'dailyLimit' => $dailyLimitDTO,
            'verification_code' => $request->get('code'),
        ];

        $pipeline->handleConfirm($payload);

        DB::transaction(function () use ($invoiceDTO, $walletDTO, $userDTO, $dailyLimitDTO) {
            $this->walletRepository->update([
                'balance_lock' => $walletDTO->balance_lock - $invoiceDTO->amount,
            ], $walletDTO->id);

            $this->walletTransactionRepository->updateWhere(
                where: [
                    'wallet_id' => $walletDTO->id,
                    'invoice_id' => $invoiceDTO->id,
                    'owner_id' => $userDTO->id,
                    'owner_type' => MorphMapConstants::USERS,
                    'status' => WalletTransactionStatusEnum::PAYMENT_PENDING,
                ],
                data: [
                    'status' => WalletTransactionStatusEnum::PAID,
                    'paid_at' => now(),
                ]
            );

            $this->invoiceTransactionRepository->updateWhere(
                where: [
                    'wallet_id' => $walletDTO->id,
                    'invoice_id' => $invoiceDTO->id,
                    'status' => InvoiceTransactionStatusEnum::PAYMENT_PENDING,
                ],
                data: [
                    'status' => InvoiceTransactionStatusEnum::PAID,
                    'paid_at' => now(),
                ]
            );

            $this->invoiceRepository->update([
                'status' => InvoiceStatusEnum::PAID,
                'confirmed_at' => now(),
                'paid_at' => now(),
            ], $invoiceDTO->id);

            $this->dailyLimitRepository->update([
                'spent_amount' => $dailyLimitDTO->spent_amount + $invoiceDTO->amount,
            ], $dailyLimitDTO->id);
        });

        return response()->json(['message' => 'Invoice verified and paid successfully']);
    }
}
