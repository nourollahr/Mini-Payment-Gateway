<?php

namespace App\Domains\Invoice\Actions;

use App\Domains\Account\Contracts\UserRepositoryInterface;
use App\Domains\Invoice\Contracts\InvoiceRepositoryInterface;
use App\Domains\Wallet\Actions\Services\Pipeline\PaymentPipeline;
use App\Domains\Wallet\Contracts\WalletRepositoryInterface;
use App\Http\Controllers\Controller;
use App\SharedKernel\DTOs\InvoiceDTO;
use App\SharedKernel\DTOs\UserDTO;
use App\SharedKernel\DTOs\WalletDTO;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PayInvoiceController extends Controller
{
    public function __construct(
        protected InvoiceRepositoryInterface $invoiceRepository,
        protected WalletRepositoryInterface $walletRepository,
        protected UserRepositoryInterface $userRepository,
    ) {}

    public function pay(Request $request, PaymentPipeline $pipeline): JsonResponse
    {
        try {
            $invoiceDTO = InvoiceDTO::from($this->invoiceRepository->findOrFail($request->get('invoice_id')));
        } catch (ModelNotFoundException) {
            throw new ModelNotFoundException('Invoice not found');
        }

        try {
            $walletDTO = WalletDTO::from($this->walletRepository->findOrFail($request->user()->wallet->id));
        } catch (ModelNotFoundException) {
            throw new ModelNotFoundException('Wallet for this not found');
        }

        try {
            $userDTO = UserDTO::from($this->userRepository->findOrFail($request->user()->id));
        } catch (ModelNotFoundException) {
            throw new ModelNotFoundException('Wallet for this not found');
        }

        $payload = [
            'user' => $userDTO,
            'wallet' => $walletDTO,
            'invoice' => $invoiceDTO,
            //  'verification_code' => $data['code'],
        ];

        $pipeline->handlePay($payload);

        return response()->json(['message' => 'Invoice Paid with successful']);
    }
}
