<?php

namespace App\Domains\Invoice\Actions;

use App\Domains\Invoice\Contracts\InvoiceRepositoryInterface;
use App\Domains\Wallet\Actions\Services\Pipeline\PaymentPipeline;
use App\Http\Controllers\Controller;
use App\SharedKernel\DTOs\InvoiceDTO;
use App\SharedKernel\DTOs\UserDTO;
use App\SharedKernel\DTOs\WalletDTO;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class VerifyInvoiceController extends Controller
{
    public function __construct(protected InvoiceRepositoryInterface $invoiceRepository) {}

    public function verify(Request $request, PaymentPipeline $pipeline, $invoiceId): JsonResponse
    {
        try {
            $invoiceDTO = InvoiceDTO::from($this->invoiceRepository->findOrFail($invoiceId));
        } catch (ModelNotFoundException) {
            throw new ModelNotFoundException('Invoice not found');
        }

        try {
            $walletDTO = WalletDTO::from($this->walletRepository->findOrFail($request->user()->wallet->id));
        } catch (ModelNotFoundException) {
            throw new ModelNotFoundException('Wallet not found');
        }

        try {
            $userDTO = UserDTO::from($this->userRepository->findOrFail($request->user()->id));
        } catch (ModelNotFoundException) {
            throw new ModelNotFoundException('User not found');
        }

        $payload = [
            'user' => $userDTO,
            'wallet' => $walletDTO,
            'invoice' => $invoiceDTO,
            'verification_code' => $request->get('code'), // کد 2FA
        ];

        // Pipeline تایید نهایی و actual debit
        $pipeline->handleConfirm($payload);

        return response()->json(['message' => 'Invoice verified and paid successfully']);
    }
}
