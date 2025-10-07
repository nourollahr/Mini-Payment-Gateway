<?php

namespace App\Domains\Invoice\Repositories;

use App\Domains\Invoice\Contracts\InvoiceTransactionRepositoryInterface;
use App\Models\InvoiceTransaction;
use App\SharedKernel\Repositories\BaseRepository;

class InvoiceTransactionRepository extends BaseRepository implements InvoiceTransactionRepositoryInterface
{
    public function model(): string
    {
        return InvoiceTransaction::class;
    }
}
