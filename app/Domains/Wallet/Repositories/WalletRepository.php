<?php

namespace App\Domains\Wallet\Repositories;

use App\Domains\Wallet\Contracts\WalletRepositoryInterface;
use App\Models\Wallet;
use App\SharedKernel\Repositories\BaseRepository;

class WalletRepository extends BaseRepository implements WalletRepositoryInterface
{
    public function model(): string
    {
        return Wallet::class;
    }
}
