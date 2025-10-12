<?php

namespace App\Domains\Wallet\Builders;

use App\Domains\Wallet\Enums\DailyLimitTypeEnum;
use App\SharedKernel\DTOs\DailyLimitDTO;

class DailyLimitBuilder
{
    protected array $attributes = [];

    public static function make(): self
    {
        return new self;
    }

    public function forScope(string $scopeType, int|string $scopeId): self
    {
        $this->attributes['scope_type'] = $scopeType;
        $this->attributes['scope_id'] = $scopeId;

        return $this;
    }

    public function type(DailyLimitTypeEnum $type): self
    {
        $this->attributes['type'] = $type->value;

        return $this;
    }

    public function date(?string $date = null): self
    {
        $this->attributes['date'] = $date ?? now()->toDateString();

        return $this;
    }

    public function limit(float $limitAmount): self
    {
        $this->attributes['limit_amount'] = $limitAmount;

        return $this;
    }

    public function spent(float $spentAmount): self
    {
        $this->attributes['spent_amount'] = $spentAmount;

        return $this;
    }

    public function increaseSpent(float $amount): self
    {
        $this->attributes['spent_amount'] = ($this->attributes['spent_amount'] ?? 0) + $amount;

        return $this;
    }

    public function build(): DailyLimitDTO
    {
        return DailyLimitDTO::from($this->attributes);
    }
}
