<?php

namespace App\Domains\Invoice;

use App\Domains\Invoice\Contracts\InvoiceRepositoryInterface;
use App\Domains\Invoice\Contracts\InvoiceTransactionRepositoryInterface;
use App\Domains\Invoice\Notifications\FakeEmailNotifier;
use App\Domains\Invoice\Notifications\FakeSmsNotifier;
use App\Domains\Invoice\Notifications\NotificationInterface;
use App\Domains\Invoice\Notifications\NotifierResolver;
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

        $this->app->singleton('invoice.notifier.sms', function ($app) {
            return new FakeSmsNotifier;
        });

        $this->app->singleton('invoice.notifier.email', function ($app) {
            return new FakeEmailNotifier;
        });

        $this->app->singleton(NotifierResolver::class, function ($app) {
            return new NotifierResolver([
                'sms' => $app->make('invoice.notifier.sms'),
                'email' => $app->make('invoice.notifier.email'),
            ]);
        });

        $this->app->bind(NotificationInterface::class, function ($app) {
            return $app->make('invoice.notifier.sms'); // default
        });

        $this->loadJsonTranslationsFrom(__DIR__.'/lang'); // not working
    }

    public function boot(): void
    {
        Route::prefix('api')
            ->middleware(['api', 'auth:api'])
            ->group(__DIR__.'/routes/api.php');
    }
}
