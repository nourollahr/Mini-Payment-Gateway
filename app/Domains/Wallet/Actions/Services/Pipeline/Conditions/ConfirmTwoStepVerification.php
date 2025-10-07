<?php

namespace App\Domains\Wallet\Actions\Services\Pipeline\Conditions;

use App\Domains\Invoice\Contracts\InvoiceRepositoryInterface;
use App\Domains\Invoice\Enums\InvoiceStatusEnum;
use App\Exceptions\PaymentException;
use App\SharedKernel\DTOs\InvoiceDTO;
use App\SharedKernel\DTOs\UserDTO;
use Closure;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use Prettus\Validator\Exceptions\ValidatorException;

class ConfirmTwoStepVerification
{
    public function __construct(protected InvoiceRepositoryInterface $invoiceRepository) {}

    /**
     * @throws PaymentException|ValidatorException
     */
    public function handle($payload, Closure $next)
    {
        /** @var InvoiceDTO $invoiceDTO */
        $invoiceDTO = $payload['invoice'];
        /** @var UserDTO $userDTO */
        $userDTO = $payload['user'];

        // for pay
        if (is_null($invoiceDTO->confirmed_at)) {
            $code = rand(100000, 999999);

            // store in cache
            Cache::put("verify_{$userDTO->id}_{$invoiceDTO->id}", $code, now()->addMinutes(10));

            // send email or sms
            // در دنیای واقعی پیامک/ایمیل می‌فرستیم — اینجا فقط log
            Log::info("2FA code for user {$userDTO->id} and invoice {$invoiceDTO->id}: {$code}");

            return $next($payload);
        }

        // for verify
        $code = $payload['verification_code'] ?? null;
        $cacheKey = "verify_{$userDTO->id}_{$invoiceDTO->id}";
        $cachedCode = Cache::get($cacheKey);

        if (! $code || $cachedCode !== $code) {
            throw PaymentException::verificationNotConfirmed();
        }

        $this->invoiceRepository->update([
            'confirmed_at' => now(),
            'status' => InvoiceStatusEnum::CONFIRMED,
        ], $invoiceDTO->id);

        Cache::forget($cacheKey);

        return $next($payload);
    }
}
