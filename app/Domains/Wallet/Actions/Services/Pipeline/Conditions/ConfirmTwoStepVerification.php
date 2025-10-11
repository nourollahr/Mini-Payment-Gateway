<?php

namespace App\Domains\Wallet\Actions\Services\Pipeline\Conditions;

use App\Domains\Invoice\Contracts\InvoiceRepositoryInterface;
use App\Domains\Invoice\Enums\NotificationTypeEnum;
use App\Domains\Invoice\Notifications\NotifierResolver;
use App\Exceptions\PaymentException;
use App\SharedKernel\DTOs\InvoiceDTO;
use App\SharedKernel\DTOs\UserDTO;
use Closure;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;

class ConfirmTwoStepVerification
{
    public function __construct(
        protected InvoiceRepositoryInterface $invoiceRepository,
        protected NotifierResolver $resolver
    ) {}

    /**
     * @throws PaymentException
     */
    public function handle($payload, Closure $next)
    {
        /** @var InvoiceDTO $invoiceDTO */
        $invoiceDTO = $payload['invoice'];
        /** @var UserDTO $userDTO */
        $userDTO = $payload['user'];

        $channel = config('wallet.2fa_channel', NotificationTypeEnum::SMS->value);

        // for pay invoice
        if (empty($payload['verification_code'])) {
            $code = rand(100000, 999999);

            // store in cache for test environment
            Cache::put("verify_{$userDTO->id}_{$invoiceDTO->id}", $code, now()->addMinutes(10));

            // Strategy Design Pattern

            //            $notifier = match ($channel) {
            //                NotificationTypeEnum::SMS => app()->make(FakeSmsNotifier::class),
            //                NotificationTypeEnum::EMAIL => app()->make(FakeEmailNotifier::class),
            //                default => null
            //            };

            $notifier = $this->resolver->resolve($channel);
            $response = $notifier->sendVerification($userDTO, $invoiceDTO, $code);

            // TODO: log in table
            Log::info('Verification sent', [
                'channel' => $channel,
                'user_id' => $userDTO->id,
                'invoice_id' => $invoiceDTO->id,
                'notifier_response' => $response,
            ]);

            return $next($payload);
        }

        // for verify
        $cacheKey = "verify_{$userDTO->id}_{$invoiceDTO->id}";
        $cachedCode = Cache::get($cacheKey);

        if ($cachedCode !== $payload['verification_code']) {
            throw PaymentException::verificationNotConfirmed();
        }

        Cache::forget($cacheKey);

        return $next($payload);
    }
}
