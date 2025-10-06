<?php

namespace App\Domains\Wallet\Repositories;

use App\Domains\Wallet\Contracts\DailyLimitRepositoryInterface;
use App\Models\DailyLimit;

class DailyLimitRepository implements DailyLimitRepositoryInterface
{
    public function model(): string
    {
        return DailyLimit::class;
    }

    public function create(array $data): mixed
    {
        return $this->model()->create($data);
    }

    public function find(int $id): mixed
    {
        return $this->model()->find($id);
    }

    public function update(int $id, array $data): bool
    {
        $user = $this->find($id);
        if (! $user) {
            return false;
        }

        return $user->update($data);
    }
}
