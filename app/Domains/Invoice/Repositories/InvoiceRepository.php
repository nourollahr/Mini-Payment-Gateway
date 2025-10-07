<?php

namespace App\Domains\Invoice\Repositories;

use App\Domains\Invoice\Contracts\InvoiceRepositoryInterface;
use App\Models\Invoice;
use App\SharedKernel\Repositories\BaseRepository;

class InvoiceRepository extends BaseRepository implements InvoiceRepositoryInterface
{
    public function model(): string
    {
        return Invoice::class;
    }
}
