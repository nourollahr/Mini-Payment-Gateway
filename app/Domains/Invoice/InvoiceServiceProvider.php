<?php

namespace App\Domains\Invoice;

use App\Domains\Invoice\Contracts\InvoiceRepositoryInterface;
use App\Domains\Invoice\Contracts\InvoiceTransactionRepositoryInterface;
use App\Domains\Invoice\Repositories\InvoiceRepository;
use App\Domains\Invoice\Repositories\InvoiceTransactionRepository;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider;

class InvoiceServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        parent::register();

        $this->app->bind(InvoiceRepositoryInterface::class, InvoiceRepository::class);
        $this->app->bind(InvoiceTransactionRepositoryInterface::class, InvoiceTransactionRepository::class);
    }

    public function boot(): void
    {
        Route::prefix('api')
            ->middleware('api')
            ->group(__DIR__.'/routes/api.php');
    }
}
