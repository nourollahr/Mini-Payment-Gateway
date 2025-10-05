<?php

namespace App\Domains\Account\Repositories;

use App\Domains\Account\Contracts\UserRepositoryInterface;
use App\Models\User;

class UserRepository implements UserRepositoryInterface
{
    public function model(): string
    {
        return User::class;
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
