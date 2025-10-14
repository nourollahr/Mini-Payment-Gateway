<?php

namespace App\Domains\Invoice\Actions;

use App\Domains\Account\Contracts\UserRepositoryInterface;
use App\Domains\Invoice\Contracts\InvoiceRepositoryInterface;
use App\Domains\Invoice\Contracts\InvoiceTransactionRepositoryInterface;
use App\Domains\Invoice\Enums\InvoiceTransactionStatusEnum;
use App\Domains\Wallet\Builders\DailyLimitBuilder;
use App\Domains\Wallet\Builders\WalletTransactionBuilder;
use App\Domains\Wallet\Contracts\DailyLimitRepositoryInterface;
use App\Domains\Wallet\Contracts\WalletRepositoryInterface;
use App\Domains\Wallet\Enums\DailyLimitTypeEnum;
use App\Domains\Wallet\Enums\WalletStatusEnum;
use App\Domains\Wallet\Enums\WalletTransactionStatusEnum;
use App\Domains\Wallet\Enums\WalletTransactionTypeEnum;
use App\Domains\Wallet\Pipelines\PaymentPipeline;
use App\Domains\Wallet\Repositories\WalletTransactionRepository;
use App\Http\Controllers\Controller;
use App\SharedKernel\Constants\MorphMapConstants;
use App\SharedKernel\DTOs\DailyLimitDTO;
use App\SharedKernel\DTOs\InvoiceDTO;
use App\SharedKernel\DTOs\UserDTO;
use App\SharedKernel\DTOs\WalletDTO;
use Illuminate\Contracts\Cache\LockTimeoutException;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

use function Illuminate\Filesystem\join_paths;

class PayInvoiceController extends Controller
{
    public function __construct(
        protected InvoiceTransactionRepositoryInterface $invoiceTransactionRepository,
        protected WalletTransactionRepository $walletTransactionRepository,
        protected DailyLimitRepositoryInterface $dailyLimitRepository,
        protected InvoiceRepositoryInterface $invoiceRepository,
        protected WalletRepositoryInterface $walletRepository,
        protected UserRepositoryInterface $userRepository,
    ) {}

    public function pay(Request $request, PaymentPipeline $pipeline): JsonResponse
    {
        try {
            $invoiceDTO = InvoiceDTO::from($this->invoiceRepository->findOrFail($request->route('invoiceId')));
        } catch (ModelNotFoundException) {
            throw new ModelNotFoundException('Invoice not found');
        }

        try {
            $userDTO = UserDTO::from($this->userRepository->with('wallet')->findOrFail(1)); // TODO: get id from request or login
        } catch (ModelNotFoundException) {
            throw new ModelNotFoundException('Wallet for this not found');
        }

        // TODO: add function firstOrCreate to repository
        try {
            $walletDTO = WalletDTO::from($this->walletRepository->findOrFail($userDTO->wallet?->id));
        } catch (ModelNotFoundException) {
            $walletDTO = WalletDTO::from($this->walletRepository->create([
                'user_id' => $userDTO->id,
                'balance' => 0,
                'status' => WalletStatusEnum::ACTIVE,
            ]));
        }

        $dailyLimit = $this->dailyLimitRepository->firstWhere([
            'scope_id' => $userDTO->id,
            'scope_type' => MorphMapConstants::USERS,
            'date' => now()->toDateString(),
        ]);

        if (is_null($dailyLimit)) {
            // Builder Design Pattern
            $limit = DailyLimitBuilder::make()
                ->forScope(MorphMapConstants::USERS, $userDTO->id)
                ->type(DailyLimitTypeEnum::USERS)
                ->date(now()->toDateString())
                ->limit(config('wallet.daily_limit', 5000000))
                ->spent(0)
                ->build();

            $dailyLimit = $this->dailyLimitRepository->create($limit->toArray());
        }

        $dailyLimitDTO = DailyLimitDTO::from($dailyLimit);

        $pipeline->handlePay([
            'user' => $userDTO,
            'wallet' => $walletDTO,
            'invoice' => $invoiceDTO,
            'dailyLimit' => $dailyLimitDTO,
        ]);

        try {
            Cache::lock(join_paths('invoice_pay', $userDTO->id), 5)
                ->block(1, function () use ($walletDTO, $invoiceDTO, $userDTO) {

                    return DB::transaction(function () use ($walletDTO, $invoiceDTO, $userDTO) {
                        $this->walletRepository->lockForUpdate()->update([
                            'balance' => $walletDTO->balance - $invoiceDTO->amount,
                            'balance_lock' => $walletDTO->balance_lock + $invoiceDTO->amount,
                        ], $walletDTO->id);

                        // Builder Design Pattern
                        $walletTransaction = WalletTransactionBuilder::make()
                            ->forWallet($walletDTO->id)
                            ->forInvoice($invoiceDTO->id)
                            ->ownedBy(MorphMapConstants::USERS, $userDTO->id)
                            ->type(WalletTransactionTypeEnum::WITHDRAW)
                            ->amount($invoiceDTO->amount)
                            ->status(WalletTransactionStatusEnum::PAYMENT_PENDING)
                            ->build();

                        $this->walletTransactionRepository->create($walletTransaction->toArray());

                        $this->invoiceTransactionRepository->create([
                            'invoice_id' => $invoiceDTO->id,
                            'wallet_id' => $walletDTO->id,
                            'amount' => $invoiceDTO->amount,
                            'status' => InvoiceTransactionStatusEnum::PAYMENT_PENDING,
                        ]);
                    });
                });
        } catch (LockTimeoutException) {
            //
        }

        return response()->json(['message' => __('Verification code sent. Please confirm your payment.')]);
    }
}
