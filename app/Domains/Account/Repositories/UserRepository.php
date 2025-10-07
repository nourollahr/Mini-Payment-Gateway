<?php

namespace App\Domains\Account\Repositories;

use App\Domains\Account\Contracts\UserRepositoryInterface;
use App\Models\User;
use App\SharedKernel\Repositories\BaseRepository;

class UserRepository extends BaseRepository implements UserRepositoryInterface
{
    public function model(): string
    {
        return User::class;
    }
}
