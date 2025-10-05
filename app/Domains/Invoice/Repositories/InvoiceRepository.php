<?php

namespace App\Domains\Invoice\Repositories;

use App\Domains\Invoice\Contracts\InvoiceRepositoryInterface;
use App\Models\Invoice;

class InvoiceRepository implements InvoiceRepositoryInterface
{
    public function model(): string
    {
        return Invoice::class;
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
