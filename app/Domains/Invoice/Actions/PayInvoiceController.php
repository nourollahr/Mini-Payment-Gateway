<?php

namespace App\Domains\Invoice\Actions;

use App\Domains\Account\Contracts\UserRepositoryInterface;
use App\Domains\Invoice\Contracts\InvoiceRepositoryInterface;
use App\Domains\Wallet\Actions\Services\Pipeline\PaymentPipeline;
use App\Domains\Wallet\Contracts\WalletRepositoryInterface;
use App\Http\Controllers\Controller;
use App\Models\Invoice;
use App\Services\Payment\Conditions\CheckInvoiceOwnership;
use App\Services\Payment\Conditions\CheckUserIsActive;
use App\Services\Payment\Conditions\CheckWalletIsActive;
use App\SharedKernel\DTOs\InvoiceDTO;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Pipeline;

class PayInvoiceController extends Controller
{
    public function __construct(
        protected InvoiceRepositoryInterface $invoiceRepository,
        protected WalletRepositoryInterface $walletRepository,
        protected UserRepositoryInterface $userRepository,
    ) {}

    public function pay(Request $request, PaymentPipeline $pipeline): JsonResponse
    {
        $payload = [
            'user' => $request->user(),
            'wallet' => $request->user()->wallet,
            'invoice' => Invoice::findOrFail($request->invoice_id),
            'verification_code' => $request->input('code'),
        ];

        $pipeline->handle($payload);

        try {
            $invoiceDTO = InvoiceDTO::from($this->invoiceRepository->find($invoice->id));
        } catch (ModelNotFoundException) {
            throw new ModelNotFoundException('Invoice not found');
        }

        try {
            $wallet = $this->walletRepository->find($invoiceDTO->user_id);
        } catch (ModelNotFoundException) {
            throw new ModelNotFoundException('Wallet for this not found');
        }

        try {
            $user = $this->userRepository->find($invoiceDTO->user_id);
        } catch (ModelNotFoundException) {
            throw new ModelNotFoundException('Wallet for this not found');
        }

        app(Pipeline::class)
            ->send(compact('user', 'wallet', 'invoice'))
            ->through([
                CheckUserIsActive::class,
                CheckWalletIsActive::class,
                CheckInvoiceOwnership::class,
                CheckInvoiceExpiration::class,
                CheckSufficientBalance::class,
                CheckDailyLimit::class,
            ])
            ->then(function ($payload) {
                // همه چک‌ها موفق بودن → تراکنش بساز
                $invoice = $payload['invoice'];
                $wallet = $payload['wallet'];

                return DB::transaction(function () use ($invoice, $wallet) {
                    $transaction = Transaction::create([
                        'invoice_id' => $invoice->id,
                        'wallet_id' => $wallet->id,
                        'type' => 'debit',
                        'amount' => $invoice->amount,
                        'status' => 'pending',
                        'confirmed' => false,
                    ]);

                    return $transaction;
                });
            });

        return response()->json(['message' => 'Invoice Paid with successful']);
    }
}
