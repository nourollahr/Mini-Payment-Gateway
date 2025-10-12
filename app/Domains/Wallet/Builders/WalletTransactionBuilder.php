<?php

namespace App\Domains\Wallet\Builders;

use App\Domains\Wallet\Enums\WalletTransactionStatusEnum;
use App\Domains\Wallet\Enums\WalletTransactionTypeEnum;
use App\SharedKernel\DTOs\WalletTransactionDTO;
use Illuminate\Support\Str;

class WalletTransactionBuilder
{
    protected array $attributes = [];

    public static function make(): self
    {
        return new self;
    }

    public function forWallet(int|string $walletId): self
    {
        $this->attributes['wallet_id'] = $walletId;

        return $this;
    }

    public function forInvoice(int|string $invoiceId): self
    {
        $this->attributes['invoice_id'] = $invoiceId;

        return $this;
    }

    public function ownedBy(string $ownerType, int|string $ownerId): self
    {
        $this->attributes['owner_type'] = $ownerType;
        $this->attributes['owner_id'] = $ownerId;

        return $this;
    }

    public function type(WalletTransactionTypeEnum $type): self
    {
        $this->attributes['type'] = $type->value;

        return $this;
    }

    public function amount(float $amount): self
    {
        $this->attributes['amount'] = $amount;

        return $this;
    }

    public function status(WalletTransactionStatusEnum $status): self
    {
        $this->attributes['status'] = $status->value;

        return $this;
    }

    public function trackingCode(?string $code = null): self
    {
        $this->attributes['tracking_code'] = $code ?? strtoupper(Str::random(12));

        return $this;
    }

    public function paidAt(?string $time = null): self
    {
        $this->attributes['paid_at'] = $time ?? now();

        return $this;
    }

    public function build(): WalletTransactionDTO
    {
        return WalletTransactionDTO::from($this->attributes);
    }
}
