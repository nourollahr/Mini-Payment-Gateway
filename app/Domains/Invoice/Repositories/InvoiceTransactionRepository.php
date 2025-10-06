<?php

namespace App\Domains\Invoice\Repositories;

use App\Domains\Invoice\Contracts\InvoiceTransactionRepositoryInterface;
use App\Models\InvoiceTransaction;

class InvoiceTransactionRepository implements InvoiceTransactionRepositoryInterface
{
    public function model(): string
    {
        return InvoiceTransaction::class;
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
