<?php

namespace App\Domains\Invoice\Actions;

use App\Domains\Account\Contracts\UserRepositoryInterface;
use App\Domains\Invoice\Enums\InvoiceStatusEnum;
use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class InvoiceController extends Controller
{
    public function __construct(protected UserRepositoryInterface $userRepository) {}

    public function create(Request $request): JsonResponse
    {
        $data = $request->validate([
            'amount' => ['required', 'numeric', 'min:1'],
        ]);

        $invoice = $this->userRepository->create([
            'user_id' => auth()->id(),
            'amount' => $data['amount'],
            'status' => InvoiceStatusEnum::PENDING,
            'expires_at' => now()->addMinutes(30),
            'paid_at' => null,
        ]);

        return response()->json([
            'message' => 'Invoice created successfully.',
            'invoice' => $invoice,
        ]);
    }
}
