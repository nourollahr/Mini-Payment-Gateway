<?php

namespace App\Domains\Invoice\Actions;

use App\Domains\Invoice\Contracts\InvoiceRepositoryInterface;
use App\Domains\Wallet\Contracts\WalletRepositoryInterface;
use App\Http\Controllers\Controller;
use App\Models\Invoice;
use App\SharedKernel\DTOs\InvoiceDTO;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PayInvoiceController extends Controller
{
    public function __construct(
        protected InvoiceRepositoryInterface $invoiceRepository,
        protected WalletRepositoryInterface $walletRepository,
    ) {}

    public function pay(Request $request, Invoice $invoice): JsonResponse
    {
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

    }
}
