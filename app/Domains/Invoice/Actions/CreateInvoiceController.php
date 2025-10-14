<?php

namespace App\Domains\Invoice\Actions;

use App\Domains\Invoice\Contracts\InvoiceRepositoryInterface;
use App\Domains\Invoice\Enums\InvoiceStatusEnum;
use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class CreateInvoiceController extends Controller
{
    public function __construct(protected InvoiceRepositoryInterface $invoiceRepository) {}

    public function create(Request $request): JsonResponse
    {
        $data = $request->validate([
            'amount' => ['required', 'numeric', 'min:1'],
        ]);

        $invoice = $this->invoiceRepository->create([
            'user_id' => auth()->id(),
            'amount' => $data['amount'],
            'status' => InvoiceStatusEnum::PAYMENT_PENDING,
            'expires_at' => now()->addMinutes(30),
            'paid_at' => null,
        ]);

        return response()->json([
            'message' => __('Invoice created successfully.'),
            'invoice' => $invoice,
        ]);
    }
}
