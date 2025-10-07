<?php

namespace App\Domains\Wallet\Repositories;

use App\Domains\Wallet\Contracts\DailyLimitRepositoryInterface;
use App\Models\DailyLimit;
use App\SharedKernel\Repositories\BaseRepository;

class DailyLimitRepository extends BaseRepository implements DailyLimitRepositoryInterface
{
    public function model(): string
    {
        return DailyLimit::class;
    }
}
