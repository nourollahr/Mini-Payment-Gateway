<?php

namespace App\SharedKernel\Repositories;

interface RepositoryInterface
{
    public function create(array $data): mixed;

    public function find(int $id): mixed;

    public function update(int $id, array $data): bool;
}
