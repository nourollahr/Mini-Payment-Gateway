<?php

namespace App\Domains\Wallet\Repositories;

use App\Domains\Wallet\Contracts\WalletTransactionRepositoryInterface;
use App\Models\WalletTransaction;
use App\SharedKernel\Repositories\BaseRepository;

class WalletTransactionRepository extends BaseRepository implements WalletTransactionRepositoryInterface
{
    public function model(): string
    {
        return WalletTransaction::class;
    }
}
